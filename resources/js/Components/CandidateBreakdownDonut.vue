<script setup>
import { computed } from 'vue';

const props = defineProps({
    // Expected: [{ label: 'Matched', count: 45, color: '#10b981' }, ...]
    segments: {
        type: Array,
        default: () => [],
    },
});

const radius = 52;
const circumference = 2 * Math.PI * radius;

const computedSegments = computed(() => {
    const total = props.segments.reduce((acc, s) => acc + (s.count || 0), 0);
    let cumulativePct = 0;

    return {
        total,
        items: props.segments.map((seg) => {
            const pct = total ? (seg.count / total) * 100 : 0;
            const dashArray = `${(pct / 100) * circumference} ${circumference}`;
            const dashOffset = -((cumulativePct / 100) * circumference);
            cumulativePct += pct;
            return {
                ...seg,
                pct: Math.round(pct),
                dashArray,
                dashOffset,
            };
        }),
    };
});
</script>

<template>
    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-brand-primary">Screening Outcomes</h2>
                <p class="text-xs text-slate-500 mt-0.5">K-NN & Rule-Based status split</p>
            </div>
        </div>

        <div class="mt-5 flex items-center gap-6">
            <!-- SVG Ring -->
            <div class="relative h-32 w-32 shrink-0">
                <svg viewBox="0 0 130 130" class="h-full w-full -rotate-90">
                    <circle
                        cx="65"
                        cy="65"
                        :r="radius"
                        fill="transparent"
                        stroke="#f1f5f9"
                        stroke-width="14"
                    />
                    <circle
                        v-for="seg in computedSegments.items"
                        :key="seg.label"
                        cx="65"
                        cy="65"
                        :r="radius"
                        fill="transparent"
                        :stroke="seg.color"
                        stroke-width="14"
                        stroke-linecap="round"
                        :stroke-dasharray="seg.dashArray"
                        :stroke-dashoffset="seg.dashOffset"
                        class="transition-all duration-500"
                    />
                </svg>

                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                    <span class="text-xl font-black text-brand-primary">{{ computedSegments.total }}</span>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Total CVs</span>
                </div>
            </div>

            <!-- Legend -->
            <div class="flex-1 space-y-2.5">
                <div
                    v-for="seg in computedSegments.items"
                    :key="seg.label"
                    class="flex items-center justify-between text-xs"
                >
                    <div class="flex items-center gap-2">
                        <span
                            class="h-2.5 w-2.5 rounded-full shrink-0"
                            :style="{ backgroundColor: seg.color }"
                        ></span>
                        <span class="font-medium text-slate-600">{{ seg.label }}</span>
                    </div>
                    <div class="font-extrabold text-brand-primary">
                        {{ seg.count }}
                        <span class="text-[11px] font-normal text-slate-400">({{ seg.pct }}%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>