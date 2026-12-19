<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    // Expected: [{ date: 'Mon', total: 42, qualified: 18 }, ...]
    series: {
        type: Array,
        default: () => [],
    },
});

const activePoint = ref(null);

const chartData = computed(() => {
    const fallback = [
        { date: 'D-6', total: 0, qualified: 0 },
        { date: 'D-5', total: 0, qualified: 0 },
        { date: 'D-4', total: 0, qualified: 0 },
        { date: 'D-3', total: 0, qualified: 0 },
        { date: 'D-2', total: 0, qualified: 0 },
        { date: 'Yesterday', total: 0, qualified: 0 },
        { date: 'Today', total: 0, qualified: 0 },
    ];
    return props.series.length ? props.series : fallback;
});

const width = 460;
const height = 150;
const padX = 16;
const padY = 18;

const maxVal = computed(() =>
    Math.max(...chartData.value.map((d) => Math.max(d.total || 0, d.qualified || 0)), 5)
);

const coords = computed(() => {
    const len = chartData.value.length;
    const stepX = len > 1 ? (width - padX * 2) / (len - 1) : 0;

    return chartData.value.map((d, i) => {
        const x = padX + i * stepX;
        const yTotal = height - padY - ((d.total || 0) / maxVal.value) * (height - padY * 2);
        const yQual = height - padY - ((d.qualified || 0) / maxVal.value) * (height - padY * 2);
        return { ...d, x, yTotal, yQual };
    });
});

const totalLinePath = computed(() =>
    coords.value.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x} ${p.yTotal}`).join(' ')
);

const totalAreaPath = computed(() => {
    if (!coords.value.length) return '';
    const first = coords.value[0];
    const last = coords.value[coords.value.length - 1];
    return `${totalLinePath.value} L ${last.x} ${height - padY} L ${first.x} ${height - padY} Z`;
});

const qualLinePath = computed(() =>
    coords.value.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x} ${p.yQual}`).join(' ')
);
</script>

<template>
    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm flex flex-col justify-between">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-brand-primary">Intake & Screening Velocity</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Incoming CVs vs. AI-qualified candidates over recent days
                </p>
            </div>

            <div class="flex items-center gap-4 text-[11px] font-bold">
                <span class="flex items-center gap-1.5 text-slate-600">
                    <span class="h-2.5 w-2.5 rounded-full bg-indigo-500"></span> Total CVs
                </span>
                <span class="flex items-center gap-1.5 text-emerald-700">
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> High-Fit (≥70%)
                </span>
            </div>
        </div>

        <div class="relative mt-4">
            <svg :viewBox="`0 0 ${width} ${height}`" class="w-full h-40 overflow-visible">
                <defs>
                    <linearGradient id="cvAreaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#6366f1" stop-opacity="0.22" />
                        <stop offset="100%" stop-color="#6366f1" stop-opacity="0.0" />
                    </linearGradient>
                </defs>

                <!-- Horizontal Guide Lines -->
                <line :x1="padX" :y1="padY" :x2="width - padX" :y2="padY" stroke="#f1f5f9" stroke-dasharray="4" />
                <line :x1="padX" :y1="height / 2" :x2="width - padX" :y2="height / 2" stroke="#f1f5f9" stroke-dasharray="4" />
                <line :x1="padX" :y1="height - padY" :x2="width - padX" :y2="height - padY" stroke="#e2e8f0" />

                <!-- Area & Lines -->
                <path :d="totalAreaPath" fill="url(#cvAreaGrad)" />
                <path :d="totalLinePath" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" />
                <path :d="qualLinePath" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" />

                <!-- Interactive Data Points -->
                <g v-for="(pt, idx) in coords" :key="pt.date">
                    <circle
                        :cx="pt.x"
                        :cy="pt.yTotal"
                        r="4"
                        fill="#ffffff"
                        stroke="#6366f1"
                        stroke-width="2.5"
                    />
                    <circle
                        :cx="pt.x"
                        :cy="pt.yQual"
                        r="3.5"
                        fill="#10b981"
                    />
                    <rect
                        :x="pt.x - 18"
                        y="0"
                        width="36"
                        :height="height"
                        fill="transparent"
                        class="cursor-pointer"
                        @mouseenter="activePoint = idx"
                        @mouseleave="activePoint = null"
                    />
                </g>
            </svg>

            <!-- Hover Pill -->
            <div
                v-if="activePoint !== null && coords[activePoint]"
                class="mt-1 flex items-center justify-between rounded-xl bg-slate-900 px-3 py-1.5 text-[11px] font-semibold text-white"
            >
                <span>{{ coords[activePoint].date }}</span>
                <span>
                    {{ coords[activePoint].total }} submitted •
                    <strong class="text-emerald-400">{{ coords[activePoint].qualified }} qualified</strong>
                </span>
            </div>

            <!-- Date Labels -->
            <div v-else class="mt-1 flex justify-between px-2 text-[11px] font-medium text-slate-400">
                <span v-for="pt in coords" :key="pt.date">{{ pt.date }}</span>
            </div>
        </div>
    </div>
</template>