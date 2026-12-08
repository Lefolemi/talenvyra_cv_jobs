<script setup>
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/AppButton.vue';
import StatCard from '@/Components/StatCard.vue';

const props = defineProps({
    jobs: { type: Array, default: () => [] },
    talentPool: { type: Array, default: () => [] },
});

const poolSearch = ref('');
const skillFilter = ref('');
const reuseTargetJobs = ref({});

const uniqueSkillsCount = computed(() => {
    const set = new Set();
    (props.talentPool || []).forEach((c) =>
        (c.matched_skills || []).forEach((s) => set.add(s))
    );
    return set.size;
});

const highPotentialCount = computed(() =>
    (props.talentPool || []).filter((c) => Number(c.match_score || 0) >= 65).length
);

const filteredTalentPool = computed(() => {
    const q = poolSearch.value.toLowerCase().trim();
    const sk = skillFilter.value.toLowerCase().trim();

    return (props.talentPool || []).filter((c) => {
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
});

const reuseFromPool = (poolCandidate) => {
    const targetJobId = reuseTargetJobs.value[poolCandidate.id];
    if (!targetJobId) return;

    router.post(
        route('hr.applications.reuse', poolCandidate.id),
        { target_job_id: targetJobId },
        { preserveScroll: true }
    );
};
</script>

<template>
    <Head title="Talent Pool Vault - TALENVYRA" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-brand-primary tracking-tight">
                        Rejected Talent Pool Vault
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Retain past applicants with stored CVs and 768-dim MPNet embeddings for instant re-scoring on new vacancies
                    </p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- Talent Pool KPI Strip -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <StatCard
                        label="Archived Talent Profiles"
                        :value="talentPool.length"
                        accent="text-brand-primary"
                    />
                    <StatCard
                        label="Silver Medalists (Past Score ≥65%)"
                        :value="highPotentialCount"
                        accent="text-indigo-600"
                    />
                    <StatCard
                        label="Indexed Candidate Skills"
                        :value="uniqueSkillsCount"
                        accent="text-emerald-600"
                    />
                </div>

                <!-- Search & Vault Table -->
                <div
                    class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-slate-50/60 px-6 py-5"
                    >
                        <div>
                            <h3 class="text-base font-bold text-brand-primary">
                                Saved Candidate Archive ({{ filteredTalentPool.length }})
                            </h3>
                            <p class="text-xs text-slate-500">
                                Select an open vacancy and click <strong>Re-Assign & Score</strong> to evaluate a stored CV against new requirements.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <input
                                v-model="poolSearch"
                                type="text"
                                placeholder="Search candidate, email, or past role..."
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

                    <div
                        v-if="filteredTalentPool.length"
                        class="overflow-x-auto"
                    >
                        <table
                            class="min-w-full divide-y divide-slate-200 text-sm"
                        >
                            <thead
                                class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500"
                            >
                                <tr>
                                    <th class="px-5 py-3.5 text-left">
                                        Candidate
                                    </th>
                                    <th class="px-5 py-3.5 text-left">
                                        Previous Role & Past Score
                                    </th>
                                    <th class="px-5 py-3.5 text-center">
                                        Experience
                                    </th>
                                    <th class="px-5 py-3.5 text-left">
                                        Extracted Skills
                                    </th>
                                    <th class="px-5 py-3.5 text-left">
                                        Stored CV
                                    </th>
                                    <th class="px-5 py-3.5 text-right">
                                        Reuse in Another Vacancy
                                    </th>
                                </tr>
                            </thead>
                            <tbody
                                class="divide-y divide-slate-100 bg-white"
                            >
                                <tr
                                    v-for="item in filteredTalentPool"
                                    :key="item.id"
                                    class="hover:bg-slate-50/80"
                                >
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-slate-900">
                                            {{ item.candidate_name }}
                                        </div>
                                        <div class="text-xs text-slate-500">
                                            {{ item.candidate_email }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div
                                            class="font-semibold text-slate-800"
                                        >
                                            {{ item.previous_job_title }}
                                        </div>
                                        <div class="text-xs text-slate-400">
                                            Past Match: {{ item.match_score }}% •
                                            Archived {{ item.rejected_at }}
                                        </div>
                                    </td>
                                    <td
                                        class="px-5 py-4 text-center text-xs font-bold text-slate-700"
                                    >
                                        {{ item.experience_years }} yrs
                                    </td>
                                    <td class="max-w-xs px-5 py-4">
                                        <div
                                            v-if="item.matched_skills?.length"
                                            class="flex flex-wrap gap-1"
                                        >
                                            <span
                                                v-for="s in item.matched_skills"
                                                :key="s"
                                                class="rounded-full bg-indigo-50 px-2 py-0.5 text-[11px] font-medium text-indigo-700"
                                            >
                                                {{ s }}
                                            </span>
                                        </div>
                                        <span
                                            v-else
                                            class="text-xs text-slate-400"
                                        >
                                            No skills extracted
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <a
                                            v-if="item.has_resume"
                                            :href="
                                                route(
                                                    'hr.applications.resume',
                                                    item.id
                                                )
                                            "
                                            target="_blank"
                                            class="text-xs font-semibold text-indigo-600 hover:underline"
                                        >
                                            Download CV
                                        </a>
                                        <span
                                            v-else
                                            class="text-xs text-slate-400"
                                        >
                                            Unavailable
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div
                                            class="inline-flex items-center gap-2"
                                        >
                                            <select
                                                v-model="
                                                    reuseTargetJobs[item.id]
                                                "
                                                class="rounded-full border-slate-300 py-1.5 text-xs font-semibold"
                                            >
                                                <option
                                                    :value="undefined"
                                                    disabled
                                                >
                                                    Select Target Job...
                                                </option>
                                                <option
                                                    v-for="j in jobs"
                                                    :key="j.id"
                                                    :value="j.id"
                                                    :disabled="
                                                        j.id ===
                                                        item.previous_job_id
                                                    "
                                                >
                                                    {{ j.title }}
                                                </option>
                                            </select>
                                            <AppButton
                                                :disabled="
                                                    !reuseTargetJobs[item.id]
                                                "
                                                @click="reuseFromPool(item)"
                                            >
                                                Re-Assign & Score
                                            </AppButton>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div
                        v-else
                        class="p-12 text-center text-xs text-slate-500"
                    >
                        No rejected CVs in the Talent Pool match your search.
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>