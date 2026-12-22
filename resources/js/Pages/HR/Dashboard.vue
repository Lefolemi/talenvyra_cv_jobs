<script setup>
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    Briefcase,
    Users,
    Clock,
    CheckCircle2,
    Plus,
    ArrowRight,
    FileSearch,
    Archive,
    AlertCircle,
    TrendingUp,
} from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CreateJobModal from '@/Components/CreateJobModal.vue';
import MatchDistributionChart from '@/Components/MatchDistributionChart.vue';
import ApplicationTrendChart from '@/Components/ApplicationTrendChart.vue';
import CandidateBreakdownDonut from '@/Components/CandidateBreakdownDonut.vue';

const props = defineProps({
    kpis: { type: Object, required: true },
    pipeline: { type: Object, required: true },
    recentApplicants: { type: Array, default: () => [] },
    tasks: { type: Array, default: () => [] },
    insights: { type: Object, required: true },
    charts: { type: Object, default: () => ({}) },
});

const showCreateModal = ref(false);

const pct = (part, total) => {
    if (!total) return '0%';
    return `${Math.min(100, Math.round((part / total) * 100))}%`;
};

const initials = (name) =>
    (name || 'CV')
        .split(' ')
        .slice(0, 2)
        .map((n) => n[0]?.toUpperCase())
        .join('');

const outcomeSegments = computed(() => {
    if (props.charts?.outcomes?.length) {
        return props.charts.outcomes;
    }
    const matched = props.kpis?.high_fit_count ?? 0;
    const pending = props.kpis?.pending_screening ?? 0;
    const screened = Math.max(0, (props.pipeline?.screening ?? 0) - matched);
    const rejected = Math.max(
        0,
        (props.pipeline?.applied ?? 0) - matched - pending - screened
    );

    return [
        { label: 'High-Fit Matched', count: matched, color: '#10b981' },
        { label: 'Screened', count: screened, color: '#6366f1' },
        { label: 'Pending Review', count: pending, color: '#f59e0b' },
        { label: 'Filtered Out', count: rejected, color: '#cbd5e1' },
    ];
});
</script>

<template>
    <Head title="Recruitment Dashboard - TALENVYRA" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- Header Row -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-black text-brand-primary tracking-tight">
                            Recruitment Overview
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Monitor active vacancies, candidate evaluations, and hiring progress.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <Link
                            :href="route('hr.talent-pool')"
                            class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition"
                        >
                            <Archive class="h-4 w-4 text-slate-500" />
                            <span>Talent Pool</span>
                        </Link>
                        <Link
                            :href="route('hr.screening')"
                            class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-slate-800 shadow-sm hover:bg-slate-50 transition"
                        >
                            <FileSearch class="h-4 w-4 text-brand-primary" />
                            <span>Open Screening</span>
                        </Link>
                        <button
                            @click="showCreateModal = true"
                            class="inline-flex items-center gap-1.5 rounded-full bg-brand-secondary px-5 py-2.5 text-xs font-bold text-brand-primary shadow-sm hover:brightness-105 transition"
                        >
                            <Plus class="h-4 w-4" />
                            <span>New Job</span>
                        </button>
                    </div>
                </div>

                <!-- Top 4 KPI Cards -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Open Roles</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-lime-100 text-lime-700">
                                <Briefcase class="h-4 w-4" />
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-black text-brand-primary">{{ kpis.open_roles }}</div>
                        <div class="mt-1 text-xs font-semibold text-emerald-600">
                            +{{ kpis.roles_this_week }} added this week
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Total Applicants</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <Users class="h-4 w-4" />
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-black text-brand-primary">{{ kpis.new_applicants }}</div>
                        <div class="mt-1 text-xs font-semibold text-emerald-600">
                            +{{ kpis.applicants_today }} received today
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Pending Review</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <Clock class="h-4 w-4" />
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-black text-brand-primary">{{ kpis.pending_screening }}</div>
                        <div class="mt-1 text-xs font-semibold text-amber-600">
                            Awaiting screening
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">High-Fit Matches (≥70%)</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <CheckCircle2 class="h-4 w-4" />
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-black text-brand-primary">{{ kpis.high_fit_count }}</div>
                        <div class="mt-1 text-xs font-semibold text-emerald-600">
                            {{ insights.qualified_rate }}% qualification rate
                        </div>
                    </div>
                </div>

                <!-- Visual Analytics Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <ApplicationTrendChart :series="charts.daily_trend || []" />
                    </div>
                    <div class="lg:col-span-5">
                        <MatchDistributionChart :buckets="charts.score_distribution || []" />
                    </div>
                </div>

                <!-- Main Operational Grid -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <!-- Left 8 Cols: Pipeline Funnel + Recent Candidates -->
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm lg:col-span-8 space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-extrabold text-brand-primary">Hiring Pipeline</h2>
                                <p class="text-xs text-slate-500">
                                    Stage-by-stage conversion across {{ kpis.open_roles }} active positions
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                <TrendingUp class="h-3.5 w-3.5 text-brand-primary" />
                                Avg Match: {{ insights.avg_match_score }}%
                            </span>
                        </div>

                        <!-- 4 Stage Conversion Cards -->
                        <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-4 border-b border-slate-100 pb-6">
                            <div class="rounded-2xl bg-slate-50/90 p-3.5">
                                <div class="text-[11px] font-semibold text-slate-500">1. Applied</div>
                                <div class="mt-1 flex items-baseline justify-between">
                                    <span class="text-xl font-black text-brand-primary">{{ pipeline.applied }}</span>
                                    <span class="text-[11px] font-bold text-slate-400">100%</span>
                                </div>
                                <div class="mt-2 h-1.5 w-full rounded-full bg-slate-200">
                                    <div class="h-1.5 rounded-full bg-brand-secondary" style="width: 100%"></div>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-slate-50/90 p-3.5">
                                <div class="text-[11px] font-semibold text-slate-500">2. Screened</div>
                                <div class="mt-1 flex items-baseline justify-between">
                                    <span class="text-xl font-black text-brand-primary">{{ pipeline.screening }}</span>
                                    <span class="text-[11px] font-bold text-indigo-600">{{ pct(pipeline.screening, pipeline.applied) }}</span>
                                </div>
                                <div class="mt-2 h-1.5 w-full rounded-full bg-slate-200">
                                    <div
                                        class="h-1.5 rounded-full bg-brand-tertiary"
                                        :style="{ width: pct(pipeline.screening, pipeline.applied) }"
                                    ></div>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-slate-50/90 p-3.5">
                                <div class="text-[11px] font-semibold text-slate-500">3. Interview</div>
                                <div class="mt-1 flex items-baseline justify-between">
                                    <span class="text-xl font-black text-brand-primary">{{ pipeline.interview }}</span>
                                    <span class="text-[11px] font-bold text-brand-primary">{{ pct(pipeline.interview, pipeline.applied) }}</span>
                                </div>
                                <div class="mt-2 h-1.5 w-full rounded-full bg-slate-200">
                                    <div
                                        class="h-1.5 rounded-full bg-brand-primary"
                                        :style="{ width: pct(pipeline.interview, pipeline.applied) }"
                                    ></div>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-emerald-50/60 p-3.5">
                                <div class="text-[11px] font-semibold text-emerald-700">4. Accepted</div>
                                <div class="mt-1 flex items-baseline justify-between">
                                    <span class="text-xl font-black text-emerald-800">{{ pipeline.hired }}</span>
                                    <span class="text-[11px] font-bold text-emerald-700">{{ pct(pipeline.hired, pipeline.applied) }}</span>
                                </div>
                                <div class="mt-2 h-1.5 w-full rounded-full bg-emerald-200/70">
                                    <div
                                        class="h-1.5 rounded-full bg-emerald-500"
                                        :style="{ width: pct(pipeline.hired, pipeline.applied) }"
                                    ></div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Applicants List -->
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-extrabold text-brand-primary">Recent Candidates</h3>
                                <Link
                                    :href="route('hr.screening')"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-slate-500 hover:text-brand-primary transition"
                                >
                                    <span>View all rankings</span>
                                    <ArrowRight class="h-3.5 w-3.5" />
                                </Link>
                            </div>

                            <div v-if="recentApplicants.length" class="space-y-2.5">
                                <Link
                                    v-for="app in recentApplicants"
                                    :key="app.id"
                                    :href="route('hr.screening', { job_id: app.job_id })"
                                    class="flex items-center justify-between rounded-2xl bg-slate-50/80 px-4 py-3 hover:bg-slate-100/80 transition"
                                >
                                    <div class="flex items-center gap-3.5">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-brand-primary">
                                            {{ initials(app.name) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-brand-primary">{{ app.name }}</div>
                                            <div class="text-xs text-slate-500">{{ app.role }}</div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <span
                                            class="rounded-full px-3 py-1 text-xs font-bold"
                                            :class="
                                                app.match_score >= 70
                                                    ? 'bg-emerald-50 text-emerald-700'
                                                    : 'bg-slate-200/70 text-slate-700'
                                            "
                                        >
                                            {{ app.match_score > 0 ? `${app.match_score}% • ` : '' }}{{ app.status_label }}
                                        </span>
                                        <span class="hidden sm:inline text-xs text-slate-400">
                                            {{ app.submitted_at }}
                                        </span>
                                    </div>
                                </Link>
                            </div>

                            <p v-else class="py-8 text-center text-xs text-slate-400">
                                No applications received yet.
                            </p>
                        </div>
                    </div>

                    <!-- Right 4 Cols: Donut Chart + Action Queue + Top Department -->
                    <div class="space-y-6 lg:col-span-4">
                        <CandidateBreakdownDonut :segments="outcomeSegments" />

                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-4">
                            <div class="flex items-center justify-between">
                                <h2 class="text-base font-extrabold text-brand-primary">Action Queue</h2>
                                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-700">
                                    {{ tasks.length }} active
                                </span>
                            </div>

                            <div v-if="tasks.length" class="space-y-2.5">
                                <Link
                                    v-for="task in tasks"
                                    :key="task.id"
                                    :href="route('hr.screening', { job_id: task.job_id })"
                                    class="flex items-start gap-3 rounded-2xl bg-slate-50 p-3.5 hover:bg-slate-100 transition"
                                >
                                    <AlertCircle class="mt-0.5 h-4 w-4 text-amber-500 shrink-0" />
                                    <div>
                                        <div class="text-xs font-bold text-brand-primary">{{ task.title }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ task.meta }}</div>
                                    </div>
                                </Link>
                            </div>
                            <div v-else class="flex items-center gap-2 rounded-2xl bg-emerald-50/70 p-4 text-xs font-medium text-emerald-800">
                                <CheckCircle2 class="h-4 w-4 shrink-0 text-emerald-600" />
                                <span>All incoming CVs have been reviewed.</span>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-extrabold text-brand-primary">Top Active Department</span>
                                    <span class="font-bold text-indigo-600">{{ insights.top_dept_count }} CVs</span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">
                                    <strong>{{ insights.top_department }}</strong> leads overall candidate volume, with a <strong>{{ insights.processed_rate }}%</strong> review completion rate.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <CreateJobModal :show="showCreateModal" @close="showCreateModal = false" />
    </AuthenticatedLayout>
</template>