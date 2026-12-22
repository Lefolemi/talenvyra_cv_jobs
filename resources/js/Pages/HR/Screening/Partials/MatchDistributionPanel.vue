<script setup>
import { computed, ref } from 'vue';
import { BarChart3, ChevronDown, ChevronUp } from 'lucide-vue-next';
import MatchDistributionChart from '@/Components/MatchDistributionChart.vue';
import CandidateBreakdownDonut from '@/Components/CandidateBreakdownDonut.vue';

const props = defineProps({
    candidates: { type: Array, default: () => [] },
    jobTitle: { type: String, default: 'Selected Position' },
});

const isExpanded = ref(true);

const screenedCandidates = computed(() =>
    (props.candidates || []).filter((c) => c.parsing_status !== 'pending')
);

const scoreDistribution = computed(() => {
    const list = screenedCandidates.value;
    const ranges = [
        { label: '0–49%', min: 0, max: 49.99, color: '#ef4444' },
        { label: '50–69%', min: 50, max: 69.99, color: '#f59e0b' },
        { label: '70–84%', min: 70, max: 84.99, color: '#6366f1' },
        { label: '85–100%', min: 85, max: 100, color: '#10b981' },
    ];

    return ranges.map((r) => {
        const count = list.filter((c) => {
            const s = Number(c.match_score || 0);
            return s >= r.min && s <= r.max;
        }).length;
        return {
            label: r.label,
            range: r.label,
            count,
            color: r.color,
        };
    });
});

const outcomeSegments = computed(() => {
    const list = props.candidates || [];
    const pending = list.filter((c) => c.parsing_status === 'pending').length;
    const highFit = screenedCandidates.value.filter(
        (c) => Number(c.match_score || 0) >= 70
    ).length;
    const moderateFit = screenedCandidates.value.filter((c) => {
        const s = Number(c.match_score || 0);
        return s >= 50 && s < 70;
    }).length;
    const lowFit = screenedCandidates.value.filter(
        (c) => Number(c.match_score || 0) < 50
    ).length;

    return [
        { label: 'High-Fit (≥70%)', count: highFit, color: '#10b981' },
        { label: 'Moderate (50–69%)', count: moderateFit, color: '#6366f1' },
        { label: 'Low Fit (<50%)', count: lowFit, color: '#cbd5e1' },
        { label: 'Pending Review', count: pending, color: '#f59e0b' },
    ];
});
</script>

<template>
    <div class="rounded-3xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
        <!-- Header Bar -->
        <button
            type="button"
            @click="isExpanded = !isExpanded"
            class="flex w-full items-center justify-between px-6 py-4 text-left hover:bg-slate-50/70 transition"
        >
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-brand-primary/10 text-brand-primary">
                    <BarChart3 class="h-4 w-4" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-brand-primary">
                        Match Distribution &amp; Readiness
                    </h3>
                    <p class="text-[11px] text-slate-500">
                        Score spread across {{ screenedCandidates.length }} evaluated candidates for {{ jobTitle }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                <span class="hidden sm:inline">{{ isExpanded ? 'Hide charts' : 'Show charts' }}</span>
                <ChevronUp v-if="isExpanded" class="h-4 w-4" />
                <ChevronDown v-else class="h-4 w-4" />
            </div>
        </button>

        <!-- Charts Grid -->
        <div
            v-show="isExpanded"
            class="border-t border-slate-100 bg-slate-50/40 p-5 sm:p-6"
        >
            <div
                v-if="candidates.length"
                class="grid grid-cols-1 gap-6 lg:grid-cols-12"
            >
                <div class="lg:col-span-7">
                    <MatchDistributionChart :buckets="scoreDistribution" />
                </div>
                <div class="lg:col-span-5">
                    <CandidateBreakdownDonut :segments="outcomeSegments" />
                </div>
            </div>

            <div v-else class="py-8 text-center text-xs text-slate-400">
                Upload or receive CVs for this position to view match distributions.
            </div>
        </div>
    </div>
</template>