<script setup>
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import {
    Archive,
    UserCheck,
    Search,
    Sparkles,
    Users,
} from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatCard from '@/Components/StatCard.vue';
import AcceptedTable from './Partials/AcceptedTable.vue';
import RejectedVaultTable from './Partials/RejectedVaultTable.vue';

const props = defineProps({
    jobs: { type: Array, default: () => [] },
    accepted: { type: Array, default: () => [] },
    talentPool: { type: Array, default: () => [] },
});

const activeTab = ref('accepted'); // 'accepted' | 'rejected'
const poolSearch = ref('');
const skillFilter = ref('');

const filterList = (list) => {
    const q = poolSearch.value.toLowerCase().trim();
    const sk = skillFilter.value.toLowerCase().trim();

    return (list || []).filter((c) => {
        const matchesQuery =
            !q ||
            c.candidate_name.toLowerCase().includes(q) ||
            c.candidate_email.toLowerCase().includes(q) ||
            c.previous_job_title?.toLowerCase().includes(q) ||
            (c.matched_skills || []).some((s) => s.toLowerCase().includes(q));

        const matchesSkill =
            !sk ||
            (c.matched_skills || []).some((s) => s.toLowerCase().includes(sk));

        return matchesQuery && matchesSkill;
    });
};

const filteredAccepted = computed(() => filterList(props.accepted));
const filteredRejected = computed(() => filterList(props.talentPool));

const highPotentialCount = computed(() =>
    (props.talentPool || []).filter((c) => Number(c.match_score || 0) >= 65).length
);
</script>

<template>
    <Head title="Talent Pool & Accepted Roster - TALENVYRA" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="inline-flex items-center gap-2.5 text-2xl font-black tracking-tight text-brand-primary">
                        <Users class="h-6 w-6 text-brand-primary" />
                        <span>Talent Pool &amp; Accepted Roster</span>
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        View hired candidates and retain past applicants with stored CVs for future vacancies.
                    </p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- KPI Strip -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <StatCard
                        label="Accepted / Hired Candidates"
                        :value="accepted.length"
                        accent="text-emerald-600"
                    />
                    <StatCard
                        label="Saved Vault Profiles"
                        :value="talentPool.length"
                        accent="text-brand-primary"
                    />
                    <StatCard
                        label="Silver Medalists (Past Score ≥65%)"
                        :value="highPotentialCount"
                        accent="text-indigo-600"
                    />
                </div>

                <!-- Tabbed Vault Card -->
                <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex flex-col gap-4 border-b border-slate-200 bg-slate-50/60 px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
                        <!-- Tabs -->
                        <div class="inline-flex w-full rounded-full border border-slate-200 bg-white p-1 sm:w-auto">
                            <button
                                type="button"
                                @click="activeTab = 'accepted'"
                                :class="activeTab === 'accepted'
                                    ? 'bg-emerald-600 text-white shadow-sm'
                                    : 'text-slate-600 hover:text-slate-900'"
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-bold transition sm:flex-none"
                            >
                                <UserCheck class="h-3.5 w-3.5" />
                                <span>Accepted / Hired ({{ filteredAccepted.length }})</span>
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'rejected'"
                                :class="activeTab === 'rejected'
                                    ? 'bg-brand-primary text-white shadow-sm'
                                    : 'text-slate-600 hover:text-slate-900'"
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-bold transition sm:flex-none"
                            >
                                <Archive class="h-3.5 w-3.5" />
                                <span>Rejected Vault ({{ filteredRejected.length }})</span>
                            </button>
                        </div>

                        <!-- Search & Skill Filters -->
                        <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                            <div class="relative w-full sm:w-64">
                                <Search class="pointer-events-none absolute left-3.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                                <input
                                    v-model="poolSearch"
                                    type="text"
                                    placeholder="Search candidate, email, or role..."
                                    class="w-full rounded-full border-slate-300 pl-9 text-xs focus:border-brand-primary focus:ring-brand-primary"
                                />
                            </div>
                            <div class="relative w-full sm:w-52">
                                <Sparkles class="pointer-events-none absolute left-3.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                                <input
                                    v-model="skillFilter"
                                    type="text"
                                    placeholder="Filter by skill (e.g. Laravel)..."
                                    class="w-full rounded-full border-slate-300 pl-9 text-xs focus:border-brand-primary focus:ring-brand-primary"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Partial Views -->
                    <AcceptedTable
                        v-if="activeTab === 'accepted'"
                        :candidates="filteredAccepted"
                    />
                    <RejectedVaultTable
                        v-else
                        :candidates="filteredRejected"
                        :jobs="jobs"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>