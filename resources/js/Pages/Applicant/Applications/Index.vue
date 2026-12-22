<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatCard from '@/Components/StatCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    applications: { type: Array, default: () => [] },
});

const search = ref('');
const statusFilter = ref('all');

const stages = ['new', 'screening', 'interview', 'hired'];

const stageIndex = (status) => {
    const val = String(status || '').toLowerCase();
    if (val === 'rejected') return -1;
    const idx = stages.indexOf(val);
    return idx === -1 ? 0 : idx;
};

const stats = computed(() => {
    const list = props.applications || [];
    return {
        total: list.length,
        active: list.filter((a) => ['new', 'screening', 'interview'].includes(String(a.status).toLowerCase())).length,
        interview: list.filter((a) => String(a.status).toLowerCase() === 'interview').length,
        hired: list.filter((a) => String(a.status).toLowerCase() === 'hired').length,
    };
});

const filteredApplications = computed(() => {
    const q = search.value.toLowerCase().trim();
    const st = statusFilter.value;

    return (props.applications || []).filter((app) => {
        const matchesQuery =
            !q ||
            app.job_title?.toLowerCase().includes(q) ||
            app.department?.toLowerCase().includes(q) ||
            app.location?.toLowerCase().includes(q);

        const matchesStatus =
            st === 'all' || String(app.status).toLowerCase() === st;

        return matchesQuery && matchesStatus;
    });
});
</script>

<template>
    <Head title="My Applications - TALENVYRA" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-brand-primary">
                        My Applications
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Track your submitted CVs and live recruitment stages at PT Talenvyra Sinergi Indonesia.
                    </p>
                </div>

                <Link
                    :href="route('applicant.jobs')"
                    class="rounded-full bg-brand-primary px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:brightness-110"
                >
                    Browse Open Positions
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- KPI Strip -->
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <StatCard label="Total Applied" :value="stats.total" />
                    <StatCard label="Active Processes" :value="stats.active" accent="text-brand-primary" />
                    <StatCard label="Interview Stage" :value="stats.interview" accent="text-indigo-600" />
                    <StatCard label="Accepted / Hired" :value="stats.hired" accent="text-emerald-600" />
                </div>

                <!-- Filter Bar -->
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-slate-200/80 bg-white p-4 shadow-sm">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search job title, department, or location..."
                        class="w-full rounded-full border-slate-300 px-4 py-2 text-xs text-slate-800 focus:border-brand-primary focus:ring-brand-primary sm:w-80"
                    />

                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            v-for="tab in [
                                { key: 'all', label: 'All' },
                                { key: 'new', label: 'Submitted' },
                                { key: 'screening', label: 'Screening' },
                                { key: 'interview', label: 'Interview' },
                                { key: 'hired', label: 'Hired' },
                                { key: 'rejected', label: 'Archived' },
                            ]"
                            :key="tab.key"
                            type="button"
                            @click="statusFilter = tab.key"
                            :class="
                                statusFilter === tab.key
                                    ? 'bg-brand-primary text-white shadow-sm'
                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'
                            "
                            class="rounded-full px-3.5 py-1.5 text-xs font-bold transition"
                        >
                            {{ tab.label }}
                        </button>
                    </div>
                </div>

                <!-- Applications List -->
                <div v-if="filteredApplications.length" class="space-y-4">
                    <div
                        v-for="app in filteredApplications"
                        :key="app.id"
                        class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:border-brand-primary/30 hover:shadow-md"
                    >
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-brand-light px-3 py-0.5 text-[11px] font-bold text-brand-primary">
                                        {{ app.department }}
                                    </span>
                                    <span class="text-xs text-slate-400">
                                        {{ app.location }} • Applied {{ app.applied_at }} ({{ app.applied_ago }})
                                    </span>
                                </div>

                                <h2 class="text-lg font-extrabold text-brand-primary">
                                    {{ app.job_title }}
                                </h2>

                                <div v-if="app.matched_skills?.length" class="flex flex-wrap gap-1.5 pt-1">
                                    <span
                                        v-for="skill in app.matched_skills"
                                        :key="skill"
                                        class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700"
                                    >
                                        ✓ {{ skill }}
                                    </span>
                                </div>
                            </div>

                            <div class="text-right">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Current Stage
                                </div>
                                <div class="mt-1">
                                    <StatusBadge :status="app.status_label" />
                                </div>
                            </div>
                        </div>

                        <!-- Visual Stage Progress -->
                        <div v-if="stageIndex(app.status) >= 0" class="mt-5 border-t border-slate-100 pt-4">
                            <div class="grid grid-cols-4 gap-2">
                                <div
                                    v-for="(label, idx) in ['Submitted', 'AI Screening', 'Interview', 'Hired']"
                                    :key="label"
                                    class="space-y-1.5"
                                >
                                    <div
                                        :class="
                                            idx <= stageIndex(app.status)
                                                ? 'bg-brand-secondary'
                                                : 'bg-slate-200'
                                        "
                                        class="h-1.5 w-full rounded-full transition-colors"
                                    />
                                    <div
                                        :class="
                                            idx <= stageIndex(app.status)
                                                ? 'text-brand-primary font-bold'
                                                : 'text-slate-400 font-medium'
                                        "
                                        class="text-[10px] uppercase tracking-wider"
                                    >
                                        {{ label }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-else class="mt-5 border-t border-slate-100 pt-4">
                            <p class="text-xs text-slate-500">
                                This application was not selected for this role, but your profile remains stored in our Talent Pool for future openings.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="rounded-3xl border border-slate-200/80 bg-white p-14 text-center shadow-sm">
                    <p class="text-base font-extrabold text-brand-primary">
                        {{ applications.length ? 'No applications match your filter.' : "You haven't applied to any roles yet." }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        {{
                            applications.length
                                ? 'Try clearing your search or switching status tabs.'
                                : 'Explore open positions and submit your CV in seconds.'
                        }}
                    </p>
                    <Link
                        v-if="!applications.length"
                        :href="route('applicant.jobs')"
                        class="mt-5 inline-flex rounded-full bg-brand-secondary px-6 py-2.5 text-xs font-extrabold text-brand-primary shadow-sm transition hover:brightness-105"
                    >
                        Explore Open Positions
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>