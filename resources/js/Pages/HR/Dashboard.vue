<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CreateJobModal from '@/Components/CreateJobModal.vue';

const props = defineProps({
    kpis: { type: Object, required: true },
    pipeline: { type: Object, required: true },
    recentApplicants: { type: Array, default: () => [] },
    tasks: { type: Array, default: () => [] },
    insights: { type: Object, required: true },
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
                            Recruitment Dashboard
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            Track applicants, monitor AI screening pipelines, and optimize hiring workflows.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <Link
                            :href="route('hr.screening')"
                            class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-slate-800 shadow-sm hover:bg-slate-50 transition"
                        >
                            Open AI Screening
                        </Link>
                        <button
                            @click="showCreateModal = true"
                            class="rounded-full bg-brand-secondary px-5 py-2.5 text-xs font-bold text-brand-primary shadow-sm hover:brightness-105 transition"
                        >
                            + New Job
                        </button>
                    </div>
                </div>

                <!-- Top 4 KPI Cards (Matches Screenshot Layout) -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Open Roles</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-lime-100 text-lime-700 text-xs font-bold">
                                ●
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-black text-brand-primary">{{ kpis.open_roles }}</div>
                        <div class="mt-1 text-xs font-semibold text-emerald-600">
                            +{{ kpis.roles_this_week }} this week
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Total Applicants</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold">
                                ●
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-black text-brand-primary">{{ kpis.new_applicants }}</div>
                        <div class="mt-1 text-xs font-semibold text-emerald-600">
                            +{{ kpis.applicants_today }} today
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Pending AI Screening</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-teal-50 text-teal-600 text-xs font-bold">
                                ●
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-black text-brand-primary">{{ kpis.pending_screening }}</div>
                        <div class="mt-1 text-xs font-semibold text-amber-600">
                            Awaiting batch MPNet run
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">High-Fit Matches (≥70%)</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-50 text-amber-600 text-xs font-bold">
                                ●
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-black text-brand-primary">{{ kpis.high_fit_count }}</div>
                        <div class="mt-1 text-xs font-semibold text-emerald-600">
                            Qualified by hybrid engine
                        </div>
                    </div>
                </div>

                <!-- Main Two-Column Grid -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <!-- Left Column: Recruitment Pipeline & Recent Applicants -->
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm lg:col-span-8 space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-extrabold text-brand-primary">Recruitment Pipeline</h2>
                                <p class="text-xs text-slate-500">
                                    {{ pipeline.applied }} active candidates across {{ kpis.open_roles }} open roles
                                </p>
                            </div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                Live Database Sync
                            </span>
                        </div>

                        <!-- 4 Stage Progress Bars -->
                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 border-b border-slate-100 pb-6">
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="text-slate-500 font-medium">Applied</span>
                                    <span class="font-extrabold text-brand-primary">{{ pipeline.applied }}</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full bg-brand-secondary" style="width: 100%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="text-slate-500 font-medium">AI Screened</span>
                                    <span class="font-extrabold text-brand-primary">{{ pipeline.screening }}</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100">
                                    <div
                                        class="h-2 rounded-full bg-brand-tertiary"
                                        :style="{ width: pct(pipeline.screening, pipeline.applied) }"
                                    ></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="text-slate-500 font-medium">Interview</span>
                                    <span class="font-extrabold text-brand-primary">{{ pipeline.interview }}</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100">
                                    <div
                                        class="h-2 rounded-full bg-brand-primary"
                                        :style="{ width: pct(pipeline.interview, pipeline.applied) }"
                                    ></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="text-slate-500 font-medium">Accepted</span>
                                    <span class="font-extrabold text-brand-primary">{{ pipeline.hired }}</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100">
                                    <div
                                        class="h-2 rounded-full bg-emerald-500"
                                        :style="{ width: pct(pipeline.hired, pipeline.applied) }"
                                    ></div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Applicants List -->
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-extrabold text-brand-primary">Recent Applicants</h3>
                                <Link
                                    :href="route('hr.screening')"
                                    class="text-xs font-bold text-slate-500 hover:text-brand-primary"
                                >
                                    View all →
                                </Link>
                            </div>

                            <div v-if="recentApplicants.length" class="space-y-3">
                                <Link
                                    v-for="app in recentApplicants"
                                    :key="app.id"
                                    :href="route('hr.screening', { job_id: app.job_id })"
                                    class="flex items-center justify-between rounded-2xl bg-slate-50/80 px-4 py-3.5 hover:bg-slate-100/80 transition"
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
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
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

                    <!-- Right Column: Tasks & Hiring Insights -->
                    <div class="space-y-6 lg:col-span-4">
                        <!-- Tasks Card -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-4">
                            <div class="flex items-center justify-between">
                                <h2 class="text-base font-extrabold text-brand-primary">Screening Queue</h2>
                                <span class="text-xs font-semibold text-slate-400">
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
                                    <span class="mt-0.5 h-4 w-4 rounded border border-slate-300 bg-white shrink-0"></span>
                                    <div>
                                        <div class="text-xs font-bold text-brand-primary">{{ task.title }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ task.meta }}</div>
                                    </div>
                                </Link>
                            </div>
                            <div v-else class="rounded-2xl bg-slate-50 p-4 text-xs text-slate-500">
                                All incoming CVs have been screened by MPNet.
                            </div>
                        </div>

                        <!-- Hiring Insights Card -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-5">
                            <h2 class="text-base font-extrabold text-brand-primary">Hiring Insights</h2>

                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-slate-500">Average AI Match Score</span>
                                        <span class="font-extrabold text-brand-primary">{{ insights.avg_match_score }}%</span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-slate-100">
                                        <div
                                            class="h-2 rounded-full bg-brand-secondary"
                                            :style="{ width: `${Math.min(100, insights.avg_match_score)}%` }"
                                        ></div>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-slate-500">High-Fit Qualification Rate</span>
                                        <span class="font-extrabold text-brand-primary">{{ insights.qualified_rate }}%</span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-slate-100">
                                        <div
                                            class="h-2 rounded-full bg-brand-tertiary"
                                            :style="{ width: `${Math.min(100, insights.qualified_rate)}%` }"
                                        ></div>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-slate-500">Decision Completion Rate</span>
                                        <span class="font-extrabold text-brand-primary">{{ insights.processed_rate }}%</span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-slate-100">
                                        <div
                                            class="h-2 rounded-full bg-brand-primary"
                                            :style="{ width: `${Math.min(100, insights.processed_rate)}%` }"
                                        ></div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div class="text-xs font-extrabold text-brand-primary">Top Active Department</div>
                                <p class="mt-1 text-xs text-slate-500">
                                    <strong>{{ insights.top_department }}</strong> leads with {{ insights.top_dept_count }} total applications received.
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