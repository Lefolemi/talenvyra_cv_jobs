<script setup>
import { ref, computed, onUnmounted } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { Plus, Sparkles } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/AppButton.vue';
import StatCard from '@/Components/StatCard.vue';
import CandidateInspectorDrawer from '@/Components/CandidateInspectorDrawer.vue';
import CreateJobModal from '@/Components/CreateJobModal.vue';
import ScreeningProgressModal from '@/Components/ScreeningProgressModal.vue';
import ActivePositionCard from './Partials/ActivePositionCard.vue';
import MatchDistributionPanel from './Partials/MatchDistributionPanel.vue';
import CandidateRankingsTable from './Partials/CandidateRankingsTable.vue';

const props = defineProps({
    jobs: { type: Array, default: () => [] },
    selectedJob: { type: Object, default: null },
    candidates: { type: Array, default: () => [] },
    statuses: { type: Array, default: () => [] },
});

const page = usePage();
const t = (key) => page.props.translations?.[key] || key;

const showCreateModal = ref(false);
const isUploading = ref(false);
const isBatchScreening = ref(false);

const searchQuery = ref('');
const statusFilter = ref('all');
const minScoreFilter = ref(0);

const inspectedCandidate = ref(null);
const lookalikesMap = ref({});
const loadingLookalikesId = ref(null);

const screeningModal = ref({
    show: false,
    percentage: 0,
    completed: 0,
    total: 0,
    fileName: 'Candidate_Batch.pdf',
});

let pollTimer = null;

const stopPolling = () => {
    if (pollTimer) {
        clearInterval(pollTimer);
        pollTimer = null;
    }
};

onUnmounted(() => stopPolling());

const startProgressPolling = (jobId, initialLabel = 'Evaluating CVs...') => {
    stopPolling();
    screeningModal.value = {
        show: true,
        percentage: 10,
        completed: 0,
        total: 0,
        fileName: initialLabel,
    };

    pollTimer = setInterval(async () => {
        try {
            const { data } = await axios.get(
                route('hr.jobs.screening-progress', jobId)
            );
            screeningModal.value.completed = data.completed;
            screeningModal.value.total = data.total;
            screeningModal.value.fileName = data.current_file || initialLabel;
            screeningModal.value.percentage = Math.max(
                screeningModal.value.percentage,
                data.percentage
            );

            if (data.is_done) {
                screeningModal.value.percentage = 100;
                stopPolling();
                setTimeout(() => {
                    screeningModal.value.show = false;
                    router.reload({ preserveScroll: true });
                }, 700);
            }
        } catch {
            // Keep polling silently on transient network hiccup
        }
    }, 1200);
};

const pendingInJob = computed(() =>
    (props.candidates || []).filter((c) => c.parsing_status === 'pending').length
);

const stats = computed(() => {
    const list = props.candidates || [];
    const total = list.length;
    const screened = list.filter((c) => c.parsing_status !== 'pending');
    const topScore = screened.length
        ? Math.max(...screened.map((c) => Number(c.match_score || 0)))
        : 0;
    const avgScore = screened.length
        ? (
              screened.reduce((acc, c) => acc + Number(c.match_score || 0), 0) /
              screened.length
          ).toFixed(1)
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
        const matchesStatus =
            statusFilter.value === 'all' || c.status === statusFilter.value;
        const matchesScore =
            c.parsing_status === 'pending' && Number(minScoreFilter.value) === 0
                ? true
                : Number(c.match_score || 0) >= Number(minScoreFilter.value);
        return matchesSearch && matchesStatus && matchesScore;
    });
});

const selectJob = (jobId) => {
    lookalikesMap.value = {};
    inspectedCandidate.value = null;
    router.get(route('hr.screening'), { job_id: jobId }, { preserveState: true });
};

const handleBatchFiles = (files) => {
    if (!props.selectedJob) return;
    const formData = new FormData();
    for (let i = 0; i < files.length; i++) formData.append('cvs[]', files[i]);

    isUploading.value = true;
    router.post(route('hr.jobs.upload-cvs', props.selectedJob.id), formData, {
        forceFormData: true,
        onFinish: () => {
            isUploading.value = false;
        },
    });
};

const runBatchScreening = (mode = 'pending') => {
    if (!props.selectedJob || isBatchScreening.value) return;

    isBatchScreening.value = true;
    const label =
        mode === 'all'
            ? `${props.selectedJob.title} — Full Re-evaluation`
            : `${props.selectedJob.title} — Candidate Screening`;

    startProgressPolling(props.selectedJob.id, label);

    router.post(
        route('hr.jobs.run-screening', props.selectedJob.id),
        { mode },
        {
            preserveScroll: true,
            onError: () => {
                stopPolling();
                screeningModal.value.show = false;
            },
            onFinish: () => {
                isBatchScreening.value = false;
            },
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

const openInspector = async (candidate) => {
    inspectedCandidate.value = candidate;
    if (!lookalikesMap.value[candidate.id]) {
        loadingLookalikesId.value = candidate.id;
        try {
            const res = await axios.get(
                route('hr.applications.lookalikes', candidate.id)
            );
            lookalikesMap.value[candidate.id] = res.data.neighbors;
        } finally {
            loadingLookalikesId.value = null;
        }
    }
};
</script>

<template>
    <Head :title="t('Candidate Screening & Ranking - TALENVYRA')" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-brand-primary">
                        {{ t('Candidate Screening & Ranking') }}
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ t('Review, evaluate, and rank applicants against role requirements.') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <AppButton
                        v-if="selectedJob"
                        variant="secondary"
                        :disabled="isBatchScreening"
                        @click="runBatchScreening('pending')"
                        class="inline-flex items-center gap-1.5"
                    >
                        <Sparkles class="h-4 w-4" />
                        <span>
                            {{
                                isBatchScreening
                                    ? 'Screening...'
                                    : `${t('Open Screening')} (${pendingInJob} ${t('Pending')})`
                            }}
                        </span>
                    </AppButton>

                    <AppButton
                        @click="showCreateModal = true"
                        class="inline-flex items-center gap-1.5"
                    >
                        <Plus class="h-4 w-4" />
                        <span>{{ t('Create Job Position') }}</span>
                    </AppButton>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <ActivePositionCard
                    :jobs="jobs"
                    :selected-job="selectedJob"
                    :candidates-count="candidates.length"
                    :is-uploading="isUploading"
                    :is-batch-screening="isBatchScreening"
                    @select-job="selectJob"
                    @re-evaluate="runBatchScreening('all')"
                    @files-selected="handleBatchFiles"
                />

                <div
                    v-if="selectedJob"
                    class="grid grid-cols-2 gap-4 sm:grid-cols-4"
                >
                    <StatCard :label="t('Total Applicants')" :value="stats.total" />
                    <StatCard
                        label="Top Match Score"
                        :value="`${stats.topScore}%`"
                        accent="text-emerald-600"
                    />
                    <StatCard
                        label="Average Score"
                        :value="`${stats.avgScore}%`"
                        accent="text-indigo-600"
                    />
                    <StatCard
                        :label="t('High-Fit Matches (≥70%)')"
                        :value="stats.qualified"
                    />
                </div>

                <MatchDistributionPanel
                    v-if="selectedJob"
                    :candidates="candidates"
                    :job-title="selectedJob.title"
                />

                <CandidateRankingsTable
                    v-if="selectedJob"
                    v-model:search="searchQuery"
                    v-model:status="statusFilter"
                    v-model:minScore="minScoreFilter"
                    :candidates="filteredCandidates"
                    :total-count="candidates.length"
                    :pending-count="pendingInJob"
                    :statuses="statuses"
                    @update-status="updateStatus"
                    @inspect="openInspector"
                />
            </div>
        </div>

        <CandidateInspectorDrawer
            :candidate="inspectedCandidate"
            :neighbors="
                inspectedCandidate
                    ? lookalikesMap[inspectedCandidate.id] || []
                    : []
            "
            :loading-neighbors="
                Boolean(
                    inspectedCandidate &&
                        loadingLookalikesId === inspectedCandidate.id
                )
            "
            @close="inspectedCandidate = null"
        />

        <CreateJobModal
            :show="showCreateModal"
            @close="showCreateModal = false"
        />

        <ScreeningProgressModal
            :show="screeningModal.show"
            :job-title="selectedJob?.title || 'Job Role'"
            :file-name="screeningModal.fileName"
            :percentage="screeningModal.percentage"
            :completed-count="screeningModal.completed"
            :total-count="screeningModal.total"
            :skills-count="selectedJob?.required_skills?.length || 5"
        />
    </AuthenticatedLayout>
</template>