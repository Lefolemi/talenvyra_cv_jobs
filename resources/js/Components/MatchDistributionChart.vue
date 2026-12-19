<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    // Expected: [{ label: '<50%', count: 120 }, { label: '50-59%', count: 85 }, ...]
    buckets: {
        type: Array,
        default: () => [],
    },
});

const hoveredIndex = ref(null);

const normalized = computed(() => {
    const items = props.buckets.length
        ? props.buckets
        : [
              { label: '<50%', count: 0, tier: 'low' },
              { label: '50–59%', count: 0, tier: 'mid' },
              { label: '60–69%', count: 0, tier: 'mid' },
              { label: '70–84%', count: 0, tier: 'high' },
              { label: '85–100%', count: 0, tier: 'top' },
          ];
    const maxVal = Math.max(...items.map((i) => i.count), 1);
    const total = items.reduce((sum, i) => sum + i.count, 0);

    return items.map((item) => ({
        ...item,
        heightPct: Math.max(8, Math.round((item.count / maxVal) * 100)),
        sharePct: total ? Math.round((item.count / total) * 100) : 0,
    }));
});

const barColor = (label, idx) => {
    if (idx >= 3 || label.includes('70') || label.includes('85')) {
        return 'bg-emerald-500 group-hover:bg-emerald-400';
    }
    if (idx === 2 || label.includes('60')) {
        return 'bg-amber-400 group-hover:bg-amber-300';
    }
    return 'bg-slate-300 group-hover:bg-slate-400';
};
</script>

<template>
    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm flex flex-col justify-between">
        <div class="flex items-start justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-brand-primary">AI Score Distribution</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    MPNet + Rule-Based hybrid score spread (≥70% threshold)
                </p>
            </div>
            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                70% Cutoff
            </span>
        </div>

        <!-- Column Histogram -->
        <div class="mt-6 grid grid-cols-5 items-end gap-3 h-44 pt-6 border-b border-slate-100 pb-3">
            <div
                v-for="(bucket, idx) in normalized"
                :key="bucket.label"
                @mouseenter="hoveredIndex = idx"
                @mouseleave="hoveredIndex = null"
                class="group relative flex h-full flex-col items-center justify-end cursor-pointer"
            >
                <!-- Floating Tooltip -->
                <div
                    v-if="hoveredIndex === idx"
                    class="absolute -top-7 z-10 whitespace-nowrap rounded-lg bg-slate-900 px-2 py-1 text-[10px] font-bold text-white shadow"
                >
                    {{ bucket.count }} CVs ({{ bucket.sharePct }}%)
                </div>

                <span class="mb-1.5 text-[11px] font-extrabold text-brand-primary">
                    {{ bucket.count }}
                </span>

                <div class="w-full max-w-[44px] flex items-end h-28 rounded-t-xl bg-slate-50 p-1">
                    <div
                        class="w-full rounded-lg transition-all duration-500"
                        :class="barColor(bucket.label, idx)"
                        :style="{ height: `${bucket.heightPct}%` }"
                    ></div>
                </div>
            </div>
        </div>

        <!-- X-Axis Labels -->
        <div class="mt-2.5 grid grid-cols-5 gap-3 text-center">
            <span
                v-for="bucket in normalized"
                :key="bucket.label"
                class="text-[11px] font-semibold text-slate-500"
            >
                {{ bucket.label }}
            </span>
        </div>
    </div>
</template>