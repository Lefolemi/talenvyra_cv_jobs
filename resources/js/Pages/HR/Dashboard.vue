<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import axios from 'axios';

const props = defineProps({
    jobs: Array,
    selectedJob: Object,
    candidates: Array,
});

const showCreateModal = ref(false);
const isUploading = ref(false);
const lookalikesMap = ref({});
const loadingLookalikesId = ref(null);

const jobForm = useForm({
    title: '',
    department: 'Engineering',
    location: 'Jakarta / Hybrid',
    description: '',
    requirements: '',
    required_skills: 'PHP, Laravel, PostgreSQL, Vue, Docker',
    min_experience_years: 2,
});

const selectJob = (jobId) => {
    lookalikesMap.value = {};
    router.get(route('hr.dashboard'), { job_id: jobId }, { preserveState: true });
};

const submitJob = () => {
    jobForm.post(route('hr.jobs.store'), {
        onSuccess: () => {
            showCreateModal.value = false;
            jobForm.reset();
        },
    });
};

const handleBulkUpload = (event) => {
    const files = event.target.files;
    if (!files.length || !props.selectedJob) return;

    const formData = new FormData();
    for (let i = 0; i < files.length; i++) {
        formData.append('cvs[]', files[i]);
    }

    isUploading.value = true;
    router.post(route('hr.jobs.upload-cvs', props.selectedJob.id), formData, {
        forceFormData: true,
        onFinish: () => {
            isUploading.value = false;
            event.target.value = '';
        },
    });
};

const updateCandidateStatus = (candidateId, newStatus) => {
    router.patch(route('hr.applications.status', candidateId), { status: newStatus }, { preserveScroll: true });
};

const fetchLookalikes = async (candidateId) => {
    loadingLookalikesId.value = candidateId;
    try {
        const res = await axios.get(route('hr.applications.lookalikes', candidateId));
        lookalikesMap.value[candidateId] = res.data.neighbors;
    } finally {
        loadingLookalikesId.value = null;
    }
};

const scoreBadgeClass = (score) => {
    if (score >= 75) return 'bg-emerald-100 text-emerald-800 border-emerald-200';
    if (score >= 50) return 'bg-amber-100 text-amber-800 border-amber-200';
    return 'bg-rose-100 text-rose-800 border-rose-200';
};
</script>

<template>
    <Head title="HR AI Screening Workspace" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold leading-tight text-gray-900">
                        Talenvyra AI CV Screening & Ranking
                    </h2>
                    <p class="text-xs text-gray-500">
                        Local MPNet (768-dim) + PostgreSQL pgvector + Hybrid Rule Engine
                    </p>
                </div>
                <button
                    @click="showCreateModal = true"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
                >
                    + Create Job Position
                </button>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

                <!-- Job Selector & Bulk CV Upload Card -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Active Job Vacancy
                            </label>
                            <select
                                v-if="jobs.length"
                                :value="selectedJob?.id"
                                @change="selectJob($event.target.value)"
                                class="mt-2 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option v-for="job in jobs" :key="job.id" :value="job.id">
                                    {{ job.title }} ({{ job.applications_count }} CVs)
                                </option>
                            </select>
                            <p v-else class="mt-2 text-sm text-gray-500">
                                No job vacancies yet. Click "+ Create Job Position" to start.
                            </p>

                            <div v-if="selectedJob" class="mt-3 flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                <span class="rounded bg-gray-100 px-2 py-1 font-medium">
                                    Min Exp: {{ selectedJob.min_experience_years }} yrs
                                </span>
                                <span
                                    v-for="skill in (selectedJob.required_skills || [])"
                                    :key="skill"
                                    class="rounded bg-indigo-50 px-2 py-1 font-medium text-indigo-700"
                                >
                                    {{ skill }}
                                </span>
                            </div>
                        </div>

                        <!-- Bulk CV Upload Dropzone -->
                        <div v-if="selectedJob" class="flex flex-col justify-center">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Bulk Upload Candidate CVs (.PDF / .DOCX)
                            </label>
                            <label
                                class="mt-2 flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed border-indigo-300 bg-indigo-50/40 px-4 py-5 text-center transition hover:bg-indigo-50"
                            >
                                <span class="text-sm font-semibold text-indigo-700">
                                    {{ isUploading ? 'Extracting & Vectorizing CVs with MPNet...' : 'Click to select PDF or DOCX files (Multi-file supported)' }}
                                </span>
                                <span class="mt-1 text-xs text-gray-500">
                                    Automatically ranks candidates via 60% Semantic + 40% Skill Coverage
                                </span>
                                <input
                                    type="file"
                                    multiple
                                    accept=".pdf,.docx"
                                    :disabled="isUploading"
                                    @change="handleBulkUpload"
                                    class="hidden"
                                />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Ranked Candidate Leaderboard -->
                <div v-if="selectedJob" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">
                            Candidate Ranking Leaderboard ({{ candidates.length }})
                        </h3>
                        <span class="text-xs text-gray-500">Sorted by Hybrid Match Score (Descending)</span>
                    </div>

                    <div v-if="candidates.length" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-600">
                                <tr>
                                    <th class="px-4 py-3 text-left">Rank</th>
                                    <th class="px-4 py-3 text-left">Candidate</th>
                                    <th class="px-4 py-3 text-center">Hybrid Score</th>
                                    <th class="px-4 py-3 text-center">Semantic (MPNet)</th>
                                    <th class="px-4 py-3 text-center">Skill Match</th>
                                    <th class="px-4 py-3 text-center">Experience</th>
                                    <th class="px-4 py-3 text-left">Skills Breakdown</th>
                                    <th class="px-4 py-3 text-left">Stage & K-NN</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template v-for="(c, index) in candidates" :key="c.id">
                                    <tr class="hover:bg-gray-50/70">
                                        <td class="px-4 py-4 font-bold text-gray-700">#{{ index + 1 }}</td>
                                        <td class="px-4 py-4">
                                            <div class="font-semibold text-gray-900">{{ c.candidate_name }}</div>
                                            <div class="text-xs text-gray-500">{{ c.candidate_email }}</div>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <span
                                                :class="scoreBadgeClass(c.match_score)"
                                                class="inline-block rounded-full border px-3 py-1 text-xs font-bold"
                                            >
                                                {{ c.match_score }}%
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-center font-medium text-gray-700">
                                            {{ c.semantic_sim_pct }}%
                                        </td>
                                        <td class="px-4 py-4 text-center font-medium text-gray-700">
                                            {{ c.skill_coverage }}%
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <span
                                                :class="c.meets_min_exp ? 'text-emerald-700 font-semibold' : 'text-rose-600 font-semibold'"
                                            >
                                                {{ c.experience_years }} yrs
                                            </span>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="flex flex-wrap gap-1">
                                                <span
                                                    v-for="s in c.matched_skills"
                                                    :key="s"
                                                    class="rounded bg-emerald-50 px-1.5 py-0.5 text-[11px] font-medium text-emerald-700"
                                                >
                                                    ✓ {{ s }}
                                                </span>
                                                <span
                                                    v-for="m in c.missing_skills"
                                                    :key="m"
                                                    class="rounded bg-rose-50 px-1.5 py-0.5 text-[11px] font-medium text-rose-600"
                                                >
                                                    ✕ {{ m }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 space-y-2">
                                            <select
                                                :value="c.status"
                                                @change="updateCandidateStatus(c.id, $event.target.value)"
                                                class="block w-full rounded-md border-gray-300 py-1 text-xs"
                                            >
                                                <option value="screening">Screening</option>
                                                <option value="shortlisted">Shortlisted</option>
                                                <option value="interview">Interview</option>
                                                <option value="offered">Offered</option>
                                                <option value="rejected">Rejected</option>
                                            </select>
                                            <button
                                                @click="fetchLookalikes(c.id)"
                                                :disabled="loadingLookalikesId === c.id"
                                                class="w-full rounded border border-indigo-200 bg-indigo-50 px-2 py-1 text-[11px] font-semibold text-indigo-700 hover:bg-indigo-100"
                                            >
                                                {{ loadingLookalikesId === c.id ? 'Querying K-NN...' : 'K-NN Lookalikes' }}
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- K-NN Lookalike Expandable Row -->
                                    <tr v-if="lookalikesMap[c.id]" class="bg-indigo-50/40">
                                        <td colspan="8" class="px-6 py-3 text-xs text-gray-700">
                                            <span class="font-bold text-indigo-800">Nearest K-NN Lookalike Candidates: </span>
                                            <span v-if="!lookalikesMap[c.id].length" class="text-gray-500">
                                                Upload at least 2 CVs to compute K-NN neighbors.
                                            </span>
                                            <span
                                                v-for="n in lookalikesMap[c.id]"
                                                :key="n.id"
                                                class="mr-3 inline-flex items-center rounded-full bg-white px-2.5 py-0.5 font-medium text-indigo-700 shadow-sm"
                                            >
                                                {{ n.name }} ({{ n.similarity_pct }}% cosine)
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="p-10 text-center text-sm text-gray-500">
                        No CVs uploaded for this vacancy yet. Use the bulk upload box above to screen PDF or DOCX resumes.
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Job Modal -->
        <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-xl rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-gray-900">Create New Job Vacancy</h3>
                <form @submit.prevent="submitJob" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Job Title</label>
                        <input v-model="jobForm.title" type="text" required class="mt-1 w-full rounded-lg border-gray-300 text-sm" placeholder="Senior Full Stack Engineer" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700">Department</label>
                            <input v-model="jobForm.department" type="text" class="mt-1 w-full rounded-lg border-gray-300 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700">Min Experience (Years)</label>
                            <input v-model="jobForm.min_experience_years" type="number" min="0" class="mt-1 w-full rounded-lg border-gray-300 text-sm" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Required Skills (Comma-Separated for Rule Engine)</label>
                        <input v-model="jobForm.required_skills" type="text" class="mt-1 w-full rounded-lg border-gray-300 text-sm" placeholder="PHP, Laravel, PostgreSQL, Vue, Docker" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Job Description</label>
                        <textarea v-model="jobForm.description" rows="3" required class="mt-1 w-full rounded-lg border-gray-300 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Requirements</label>
                        <textarea v-model="jobForm.requirements" rows="3" required class="mt-1 w-full rounded-lg border-gray-300 text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="showCreateModal = false" class="rounded-lg border px-4 py-2 text-sm text-gray-600">
                            Cancel
                        </button>
                        <button type="submit" :disabled="jobForm.processing" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            {{ jobForm.processing ? 'Vectorizing...' : 'Save & Vectorize Job' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>