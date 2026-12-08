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
    talentPool: { type: Array, default: () => [] },
    overview: { type: Object, default: () => ({}) },
    statuses: { type: Array, default: () => [] },
});

const activeTab = ref('pipeline'); // 'pipeline' | 'talent_pool'
const showCreateModal = ref(false);
const isUploading = ref(false);
const isBatchScreening = ref(false);

const searchQuery = ref('');
const statusFilter = ref('all');
const minScoreFilter = ref(0);

const poolSearch = ref('');
const reuseTargetJobs = ref({});

const inspectedCandidate = ref(null);
const lookalikesMap = ref({});
const loadingLookalikesId = ref(null);

const pendingInJob = computed(() =>
    (props.candidates || []).filter((c) => c.parsing_status === 'pending').length
);

const stats = computed(() => {
    const list = props.candidates || [];
    const total = list.length;
    const screened = list.filter((c) => c.parsing_status !== 'pending');
    const topScore = screened.length ? Math.max(...screened.map((c) => Number(c.match_score || 0))) : 0;
    const avgScore = screened.length
        ? (screened.reduce((acc, c) => acc + Number(c.match_score || 0), 0) / screened.length).toFixed(1)
        : '0.0';
    const qualified = screened.filter((c) => Number(c.match_score || 0) >= 70).length;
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
        const matchesScore =
            c.parsing_status === 'pending' && Number(minScoreFilter.value) === 0
                ? true
                : Number(c.match_score || 0) >= Number(minScoreFilter.value);
        return matchesSearch && matchesStatus && matchesScore;
    });
});

const filteredTalentPool = computed(() => {
    const q = poolSearch.value.toLowerCase().trim();
    if (!q) return props.talentPool;
    return props.talentPool.filter(
        (c) =>
            c.candidate_name.toLowerCase().includes(q) ||
            c.candidate_email.toLowerCase().includes(q) ||
            c.previous_job_title?.toLowerCase().includes(q) ||
            (c.matched_skills || []).some((s) => s.toLowerCase().includes(q))
    );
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

const runBatchScreening = (mode = 'pending') => {
    if (!props.selectedJob) return;
    isBatchScreening.value = true;
    router.post(
        route('hr.jobs.run-screening', props.selectedJob.id),
        { mode },
        {
            preserveScroll: true,
            onFinish: () => { isBatchScreening.value = false; },
        }
    );
};

const updateStatus = (candidateId, newStatus) => {
    router.patch(
        route('hr.applications.status', candidateId),
        { status: newStatus },
        { preserveScroll: true }
    );
};

const reuseFromPool = (poolCandidate) => {
    const targetJobId = reuseTargetJobs.value[poolCandidate.id];
    if (!targetJobId) return;

    router.post(
        route('hr.applications.reuse', poolCandidate.id),
        { target_job_id: targetJobId },
        { preserveScroll: true }
    );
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
    <Head title="HR AI Screening Workspace - TALENVYRA" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-brand-primary tracking-tight">
                        Talenvyra AI CV Screening & Ranking
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Local MPNet (768-dim) + PostgreSQL pgvector + Batch Screening & Talent Pool Vault
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <AppButton
                        v-if="selectedJob"
                        variant="secondary"
                        :disabled="isBatchScreening"
                        @click="runBatchScreening('pending')"
                    >
                        {{ isBatchScreening ? 'Running Batch AI...' : `Run Batch Screening (${pendingInJob} Pending)` }}
                    </AppButton>

                    <AppButton @click="showCreateModal = true">
                        + Create Job Position
                    </AppButton>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- Global HRD Workspace KPIs -->
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
                    <StatCard label="Open Vacancies" :value="overview.total_jobs ?? jobs.length" accent="text-brand-primary" />
                    <StatCard label="Total CVs Received" :value="overview.total_applications ?? 0" />
                    <StatCard label="Pending AI Screening" :value="overview.pending_screenings ?? 0" accent="text-amber-600" />
                    <StatCard label="Accepted Hires" :value="overview.accepted_total ?? 0" accent="text-emerald-600" />
                    <StatCard label="Saved Talent Pool" :value="overview.talent_pool_total ?? 0" accent="text-indigo-600" />
                </div>

                <!-- Workspace Tabs -->
                <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
                    <button
                        @click="activeTab = 'pipeline'"
                        :class="activeTab === 'pipeline'
                            ? 'bg-brand-primary text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-100'"
                        class="rounded-full px-5 py-2 text-xs font-bold transition"
                    >
                        Active Job Pipeline ({{ candidates.length }})
                    </button>
                    <button
                        @click="activeTab = 'talent_pool'"
                        :class="activeTab === 'talent_pool'
                            ? 'bg-brand-primary text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-100'"
                        class="rounded-full px-5 py-2 text-xs font-bold transition"
                    >
                        Rejected Talent Pool Vault ({{ talentPool.length }})
                    </button>
                </div>

                <!-- TAB 1: ACTIVE JOB PIPELINE -->
                <template v-if="activeTab === 'pipeline'">
                    <!-- Active Vacancy & Bulk Upload -->
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <div class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm lg:col-span-7">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-brand-primary">
                                        Active Requisition
                                    </span>
                                    <button
                                        v-if="selectedJob && candidates.length"
                                        @click="runBatchScreening('all')"
                                        :disabled="isBatchScreening"
                                        class="text-xs font-semibold text-indigo-600 hover:underline disabled:opacity-50"
                                    >
                                        Re-screen all {{ candidates.length }} CVs
                                    </button>
                                </div>

                                <select
                                    v-if="jobs.length"
                                    :value="selectedJob?.id"
                                    @change="selectJob($event.target.value)"
                                    class="mt-2 block w-full rounded-2xl border-slate-300 bg-slate-50 text-base font-bold text-slate-900 shadow-sm focus:border-brand-primary focus:bg-white focus:ring-brand-primary"
                                >
                                    <option v-for="job in jobs" :key="job.id" :value="job.id">
                                        {{ job.title }} — {{ job.department }} ({{ job.applications_count }} CVs • {{ job.pending_count ?? 0 }} Pending)
                                    </option>
                                </select>
                                <p v-else class="mt-2 text-sm text-slate-500">
                                    No job vacancies yet. Click <strong>+ Create Job Position</strong> to start.
                                </p>
                                <p v-if="selectedJob" class="mt-3 line-clamp-2 text-xs text-slate-600">
                                    {{ selectedJob.description }}
                                </p>
                            </div>

                            <div v-if="selectedJob" class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    Min Exp: {{ selectedJob.min_experience_years }} yrs
                                </span>
                                <span
                                    v-for="skill in (selectedJob.required_skills || [])"
                                    :key="skill"
                                    class="rounded-full bg-brand-primary/10 px-3 py-1 text-xs font-semibold text-brand-primary"
                                >
                                    {{ skill }}
                                </span>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm lg:col-span-5">
                            <span class="mb-3 block text-xs font-bold uppercase tracking-wider text-slate-500">
                                Bulk CV Queue Ingestion (.PDF / .DOCX)
                            </span>
                            <FileDropzone
                                :disabled="!selectedJob"
                                :loading="isUploading"
                                title="Drop multiple CVs here to add to screening queue"
                                @files-selected="handleBatchFiles"
                            />
                        </div>
                    </div>

                    <!-- Job-Level KPI Strip -->
                    <div v-if="selectedJob" class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <StatCard label="Job Applicants" :value="stats.total" />
                        <StatCard label="Top Hybrid Match" :value="`${stats.topScore}%`" accent="text-emerald-600" />
                        <StatCard label="Screened Average" :value="`${stats.avgScore}%`" accent="text-indigo-600" />
                        <StatCard label="High-Fit (≥70%)" :value="stats.qualified" />
                    </div>

                    <!-- Candidate Leaderboard -->
                    <div v-if="selectedJob" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-slate-50/60 px-6 py-4">
                            <div>
                                <h3 class="text-base font-bold text-brand-primary">AI Candidate Leaderboard</h3>
                                <p class="text-xs text-slate-500">
                                    Showing {{ filteredCandidates.length }} of {{ candidates.length }} profiles ({{ pendingInJob }} awaiting AI screening)
                                </p>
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
                                        <th class="px-5 py-3.5 text-left">Candidate & CV</th>
                                        <th class="px-5 py-3.5 text-center">Hybrid</th>
                                        <th class="px-5 py-3.5 text-left">Breakdown</th>
                                        <th class="px-5 py-3.5 text-center">Exp</th>
                                        <th class="px-5 py-3.5 text-left">Skills</th>
                                        <th class="px-5 py-3.5 text-left">Stage</th>
                                        <th class="px-5 py-3.5 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    <tr v-for="(c, idx) in filteredCandidates" :key="c.id" class="hover:bg-slate-50/80">
                                        <td class="px-5 py-4 font-extrabold text-slate-700">#{{ idx + 1 }}</td>
                                        <td class="px-5 py-4">
                                            <div class="font-bold text-slate-900">{{ c.candidate_name }}</div>
                                            <div class="text-xs text-slate-500">{{ c.candidate_email }}</div>
                                            <a
                                                v-if="c.has_resume"
                                                :href="route('hr.applications.resume', c.id)"
                                                target="_blank"
                                                class="mt-1 inline-block text-xs font-semibold text-indigo-600 hover:underline"
                                            >
                                                Download CV
                                            </a>
                                        </td>
                                        <td class="px-5 py-4 text-center">
                                            <span
                                                v-if="c.parsing_status === 'pending'"
                                                class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700"
                                            >
                                                Pending AI
                                            </span>
                                            <StatusBadge v-else :status="`${c.match_score}%`" />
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
                                            <div v-if="c.parsing_status === 'pending'" class="text-xs text-slate-400">
                                                Run batch screening to extract
                                            </div>
                                            <div v-else class="flex flex-wrap gap-1">
                                                <span v-for="s in c.matched_skills" :key="s" class="rounded bg-emerald-50 px-1.5 py-0.5 text-[11px] font-medium text-emerald-700">✓ {{ s }}</span>
                                                <span v-for="m in c.missing_skills" :key="m" class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] text-slate-500 line-through">{{ m }}</span>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4">
                                            <select
                                                :value="c.status"
                                                @change="updateStatus(c.id, $event.target.value)"
                                                class="rounded-xl border-slate-300 py-1.5 text-xs font-semibold"
                                            >
                                                <option v-for="st in statuses" :key="st.value" :value="st.value">{{ st.label }}</option>
                                            </select>
                                        </td>
                                        <td class="px-5 py-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button
                                                    @click="updateStatus(c.id, 'hired')"
                                                    :class="c.status === 'hired'
                                                        ? 'bg-emerald-600 text-white'
                                                        : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'"
                                                    class="rounded-full px-3 py-1.5 text-xs font-bold transition"
                                                >
                                                    Accept
                                                </button>
                                                <button
                                                    @click="updateStatus(c.id, 'rejected')"
                                                    :class="c.status === 'rejected'
                                                        ? 'bg-rose-600 text-white'
                                                        : 'bg-rose-50 text-rose-700 hover:bg-rose-100'"
                                                    class="rounded-full px-3 py-1.5 text-xs font-bold transition"
                                                >
                                                    Reject
                                                </button>
                                                <AppButton variant="secondary" @click="openInspector(c)">
                                                    Inspect AI
                                                </AppButton>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-else class="p-12 text-center text-xs text-slate-500">
                            No candidates match your filter criteria.
                        </div>
                    </div>
                </template>

                <!-- TAB 2: REJECTED TALENT POOL VAULT -->
                <div v-else class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-slate-50/60 px-6 py-5">
                        <div>
                            <h3 class="text-base font-bold text-brand-primary">Saved Talent Pool (Archived CVs)</h3>
                            <p class="text-xs text-slate-500">
                                Rejected CVs are retained with their vector embeddings so you can re-assign and score them for other vacancies anytime.
                            </p>
                        </div>
                        <input
                            v-model="poolSearch"
                            type="text"
                            placeholder="Search candidate, skill, or past role..."
                            class="w-full sm:w-72 rounded-full border-slate-300 text-xs focus:border-brand-primary focus:ring-brand-primary"
                        />
                    </div>

                    <div v-if="filteredTalentPool.length" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-3.5 text-left">Candidate</th>
                                    <th class="px-5 py-3.5 text-left">Previous Role & Score</th>
                                    <th class="px-5 py-3.5 text-left">Extracted Skills</th>
                                    <th class="px-5 py-3.5 text-left">CV File</th>
                                    <th class="px-5 py-3.5 text-right">Reuse in Another Vacancy</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <tr v-for="item in filteredTalentPool" :key="item.id" class="hover:bg-slate-50/80">
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-slate-900">{{ item.candidate_name }}</div>
                                        <div class="text-xs text-slate-500">{{ item.candidate_email }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-slate-800">{{ item.previous_job_title }}</div>
                                        <div class="text-xs text-slate-400">
                                            Past Match: {{ item.match_score }}% • Archived {{ item.rejected_at }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 max-w-xs">
                                        <div class="flex flex-wrap gap-1">
                                            <span
                                                v-for="s in (item.matched_skills || [])"
                                                :key="s"
                                                class="rounded-full bg-indigo-50 px-2 py-0.5 text-[11px] font-medium text-indigo-700"
                                            >
                                                {{ s }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <a
                                            v-if="item.has_resume"
                                            :href="route('hr.applications.resume', item.id)"
                                            target="_blank"
                                            class="text-xs font-semibold text-indigo-600 hover:underline"
                                        >
                                            Download CV
                                        </a>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <select
                                                v-model="reuseTargetJobs[item.id]"
                                                class="rounded-full border-slate-300 py-1.5 text-xs font-semibold"
                                            >
                                                <option :value="undefined" disabled>Select Target Job...</option>
                                                <option
                                                    v-for="j in jobs"
                                                    :key="j.id"
                                                    :value="j.id"
                                                    :disabled="j.id === item.previous_job_id"
                                                >
                                                    {{ j.title }}
                                                </option>
                                            </select>
                                            <AppButton
                                                :disabled="!reuseTargetJobs[item.id]"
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
                    <div v-else class="p-12 text-center text-xs text-slate-500">
                        No rejected CVs in the Talent Pool yet.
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