<script setup>
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/AppButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import StatCard from '@/Components/StatCard.vue';
import SearchFilterBar from '@/Components/SearchFilterBar.vue';
import FileDropzone from '@/Components/FileDropzone.vue';
import CandidateInspectorDrawer from '@/Components/CandidateInspectorDrawer.vue';
import CreateJobModal from '@/Components/CreateJobModal.vue';

const props = defineProps({
    jobs: { type: Array, default: () => [] },
    selectedJob: { type: Object, default: null },
    candidates: { type: Array, default: () => [] },
    statuses: { type: Array, default: () => [] },
});

const showCreateModal = ref(false);
const isUploading = ref(false);
const searchQuery = ref('');
const statusFilter = ref('all');
const minScoreFilter = ref(0);

const inspectedCandidate = ref(null);
const lookalikesMap = ref({});
const loadingLookalikesId = ref(null);

const stats = computed(() => {
    const list = props.candidates || [];
    const total = list.length;
    const topScore = total ? Math.max(...list.map((c) => Number(c.match_score || 0))) : 0;
    const avgScore = total
        ? (list.reduce((acc, c) => acc + Number(c.match_score || 0), 0) / total).toFixed(1)
        : '0.0';
    const qualified = list.filter((c) => Number(c.match_score || 0) >= 70).length;
    return { total, topScore, avgScore, qualified };
});

const filteredCandidates = computed(() => {
    return (props.candidates || []).filter((c) => {
        const q = searchQuery.value.toLowerCase();
        const matchesSearch =
            !q ||
            c.candidate_name.toLowerCase().includes(q) ||
            c.candidate_email.toLowerCase().includes(q) ||
            (c.matched_skills || []).some((s) => s.toLowerCase().includes(q));
        const matchesStatus = statusFilter.value === 'all' || c.status === statusFilter.value;
        const matchesScore = Number(c.match_score || 0) >= Number(minScoreFilter.value);
        return matchesSearch && matchesStatus && matchesScore;
    });
});

const selectJob = (jobId) => {
    lookalikesMap.value = {};
    inspectedCandidate.value = null;
    router.get(route('hr.dashboard'), { job_id: jobId }, { preserveState: true });
};

const handleBatchFiles = (files) => {
    if (!props.selectedJob) return;
    const formData = new FormData();
    for (let i = 0; i < files.length; i++) formData.append('cvs[]', files[i]);

    isUploading.value = true;
    router.post(route('hr.jobs.upload-cvs', props.selectedJob.id), formData, {
        forceFormData: true,
        onFinish: () => { isUploading.value = false; },
    });
};

const updateStatus = (candidateId, newStatus) => {
    router.patch(route('hr.applications.status', candidateId), { status: newStatus }, { preserveScroll: true });
};

const openInspector = async (candidate) => {
    inspectedCandidate.value = candidate;
    if (!lookalikesMap.value[candidate.id]) {
        loadingLookalikesId.value = candidate.id;
        try {
            const res = await axios.get(route('hr.applications.lookalikes', candidate.id));
            lookalikesMap.value[candidate.id] = res.data.neighbors;
        } finally {
            loadingLookalikesId.value = null;
        }
    }
};
</script>

<template>
    <Head title="HR AI Screening Workspace" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold leading-tight text-slate-900">
                        Talenvyra AI CV Screening & Ranking
                    </h2>
                    <p class="text-xs text-slate-500">
                        Local MPNet (768-dim) + PostgreSQL pgvector + Hybrid Rule Engine
                    </p>
                </div>
                <AppButton @click="showCreateModal = true">
                    + Create Job Position
                </AppButton>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <!-- Active Vacancy & Batch Upload -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-7">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Active Requisition</span>
                            <select
                                v-if="jobs.length"
                                :value="selectedJob?.id"
                                @change="selectJob($event.target.value)"
                                class="mt-2 block w-full rounded-xl border-slate-300 bg-slate-50 text-base font-bold text-slate-900 shadow-sm focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                            >
                                <option v-for="job in jobs" :key="job.id" :value="job.id">
                                    {{ job.title }} — {{ job.department }} ({{ job.applications_count }} CVs)
                                </option>
                            </select>
                            <p v-else class="mt-2 text-sm text-slate-500">
                                No job vacancies yet. Click <strong>+ Create Job Position</strong> to start.
                            </p>
                            <p v-if="selectedJob" class="mt-3 line-clamp-2 text-xs text-slate-600">{{ selectedJob.description }}</p>
                        </div>

                        <div v-if="selectedJob" class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                Min Exp: {{ selectedJob.min_experience_years }} yrs
                            </span>
                            <span
                                v-for="skill in (selectedJob.required_skills || [])"
                                :key="skill"
                                class="rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700"
                            >
                                {{ skill }}
                            </span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-5">
                        <span class="mb-3 block text-xs font-bold uppercase tracking-wider text-slate-500">
                            Batch AI Resume Ingestion
                        </span>
                        <FileDropzone
                            :disabled="!selectedJob"
                            :loading="isUploading"
                            @files-selected="handleBatchFiles"
                        />
                    </div>
                </div>

                <!-- KPI Strip -->
                <div v-if="selectedJob" class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <StatCard label="Total Screened CVs" :value="stats.total" />
                    <StatCard label="Top Hybrid Match" :value="`${stats.topScore}%`" accent="text-emerald-600" />
                    <StatCard label="Pool Average Score" :value="`${stats.avgScore}%`" accent="text-indigo-600" />
                    <StatCard label="High-Fit Candidates (≥70%)" :value="stats.qualified" />
                </div>

                <!-- Leaderboard -->
                <div v-if="selectedJob" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-slate-50/60 px-6 py-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">AI Candidate Leaderboard</h3>
                            <p class="text-xs text-slate-500">Showing {{ filteredCandidates.length }} of {{ candidates.length }} profiles</p>
                        </div>
                        <SearchFilterBar
                            v-model:search="searchQuery"
                            v-model:status="statusFilter"
                            v-model:minScore="minScoreFilter"
                            :statuses="statuses"
                        />
                    </div>

                    <div v-if="filteredCandidates.length" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-3.5 text-left">Rank</th>
                                    <th class="px-5 py-3.5 text-left">Candidate</th>
                                    <th class="px-5 py-3.5 text-center">Hybrid</th>
                                    <th class="px-5 py-3.5 text-left">Breakdown</th>
                                    <th class="px-5 py-3.5 text-center">Exp</th>
                                    <th class="px-5 py-3.5 text-left">Skills</th>
                                    <th class="px-5 py-3.5 text-left">Stage</th>
                                    <th class="px-5 py-3.5 text-right">Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <tr v-for="(c, idx) in filteredCandidates" :key="c.id" class="hover:bg-slate-50/80">
                                    <td class="px-5 py-4 font-extrabold text-slate-700">#{{ idx + 1 }}</td>
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-slate-900">{{ c.candidate_name }}</div>
                                        <div class="text-xs text-slate-500">{{ c.candidate_email }}</div>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <StatusBadge :status="`${c.match_score}%`" />
                                    </td>
                                    <td class="px-5 py-4 min-w-[160px] text-[11px] space-y-1">
                                        <div class="flex justify-between"><span>MPNet</span><b>{{ c.semantic_sim_pct }}%</b></div>
                                        <div class="h-1.5 w-full rounded-full bg-slate-100">
                                            <div class="h-1.5 rounded-full bg-indigo-500" :style="{ width: `${Math.min(100, c.semantic_sim_pct)}%` }"></div>
                                        </div>
                                        <div class="flex justify-between"><span>Skills</span><b>{{ c.skill_coverage }}%</b></div>
                                        <div class="h-1.5 w-full rounded-full bg-slate-100">
                                            <div class="h-1.5 rounded-full bg-cyan-500" :style="{ width: `${Math.min(100, c.skill_coverage)}%` }"></div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center font-bold text-xs">{{ c.experience_years }} yrs</td>
                                    <td class="px-5 py-4 max-w-xs">
                                        <div class="flex flex-wrap gap-1">
                                            <span v-for="s in c.matched_skills" :key="s" class="rounded bg-emerald-50 px-1.5 py-0.5 text-[11px] font-medium text-emerald-700">✓ {{ s }}</span>
                                            <span v-for="m in c.missing_skills" :key="m" class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] text-slate-500 line-through">{{ m }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <select
                                            :value="c.status"
                                            @change="updateStatus(c.id, $event.target.value)"
                                            class="rounded-lg border-slate-300 py-1.5 text-xs font-semibold"
                                        >
                                            <option v-for="st in statuses" :key="st.value" :value="st.value">{{ st.label }}</option>
                                        </select>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <AppButton variant="secondary" @click="openInspector(c)">
                                            Inspect AI
                                        </AppButton>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-else class="p-12 text-center text-xs text-slate-500">
                        No candidates match your filter criteria.
                    </div>
                </div>
            </div>
        </div>

        <CandidateInspectorDrawer
            :candidate="inspectedCandidate"
            :neighbors="inspectedCandidate ? (lookalikesMap[inspectedCandidate.id] || []) : []"
            :loading-neighbors="Boolean(inspectedCandidate && loadingLookalikesId === inspectedCandidate.id)"
            @close="inspectedCandidate = null"
        />

        <CreateJobModal :show="showCreateModal" @close="showCreateModal = false" />
    </AuthenticatedLayout>
</template>