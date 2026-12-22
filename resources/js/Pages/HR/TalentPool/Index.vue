<script setup>
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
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
                    <h1 class="text-2xl font-black text-brand-primary tracking-tight">
                        Talent Pool &amp; Accepted Roster
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        View hired candidates and retain past applicants with stored CVs for instant re-scoring on new vacancies.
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
                        label="Rejected Vault Profiles"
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
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-slate-50/60 px-6 py-4">
                        <!-- Tabs -->
                        <div class="inline-flex rounded-full border border-slate-200 bg-white p-1">
                            <button
                                type="button"
                                @click="activeTab = 'accepted'"
                                :class="activeTab === 'accepted'
                                    ? 'bg-emerald-600 text-white shadow-sm'
                                    : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                            >
                                Accepted / Hired ({{ filteredAccepted.length }})
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'rejected'"
                                :class="activeTab === 'rejected'
                                    ? 'bg-brand-primary text-white shadow-sm'
                                    : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                            >
                                Rejected Vault ({{ filteredRejected.length }})
                            </button>
                        </div>

                        <!-- Search & Skill Filters -->
                        <div class="flex flex-wrap items-center gap-2.5">
                            <input
                                v-model="poolSearch"
                                type="text"
                                placeholder="Search candidate, email, or role..."
                                class="w-full rounded-full border-slate-300 text-xs focus:border-brand-primary focus:ring-brand-primary sm:w-64"
                            />
                            <input
                                v-model="skillFilter"
                                type="text"
                                placeholder="Filter by skill (e.g. Laravel)..."
                                class="w-full rounded-full border-slate-300 text-xs focus:border-brand-primary focus:ring-brand-primary sm:w-52"
                            />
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