<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/AppButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import StatCard from '@/Components/StatCard.vue';
import SearchFilterBar from '@/Components/SearchFilterBar.vue';
import FileDropzone from '@/Components/FileDropzone.vue';
import JobDetailModal from '@/Components/JobDetailModal.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    jobs: { type: Array, default: () => [] },
    applications: { type: Array, default: () => [] },
});

const searchQuery = ref('');
const selectedDepartment = ref('all');
const viewingJob = ref(null);
const applyingJob = ref(null);

const form = useForm({
    resume: null,
});

const departments = computed(() => {
    const unique = [...new Set(props.jobs.map((j) => j.department).filter(Boolean))];
    return unique.map((d) => ({ value: d, label: d }));
});

const filteredJobs = computed(() => {
    const q = searchQuery.value.toLowerCase().trim();
    return props.jobs.filter((job) => {
        const matchesDept = selectedDepartment.value === 'all' || job.department === selectedDepartment.value;
        const matchesQuery =
            !q ||
            job.title?.toLowerCase().includes(q) ||
            job.department?.toLowerCase().includes(q) ||
            job.location?.toLowerCase().includes(q) ||
            (job.required_skills || []).some((s) => s.toLowerCase().includes(q));
        return matchesDept && matchesQuery;
    });
});

const appliedJobIds = computed(() => {
    return new Set(props.applications.map((app) => app.job_listing_id ?? app.job?.id));
});

const kpis = computed(() => {
    const totalApplied = props.applications.length;
    const activeStage = props.applications.filter((a) => ['screening', 'interview'].includes(a.status)).length;
    const hiredCount = props.applications.filter((a) => a.status === 'hired').length;
    return {
        openJobs: props.jobs.length,
        totalApplied,
        activeStage,
        hiredCount,
    };
});

const openApplyModal = (job) => {
    viewingJob.value = null;
    applyingJob.value = job;
    form.clearErrors();
    form.reset();
};

const closeApplyModal = () => {
    applyingJob.value = null;
    form.reset();
};

const handleFilesSelected = (files) => {
    form.resume = files[0] || null;
};

const submitApplication = () => {
    if (!applyingJob.value) return;

    form.post(route('applications.store', applyingJob.value.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => closeApplyModal(),
    });
};
</script>

<template>
    <Head title="Applicant Portal - TALENVYRA" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-brand-primary tracking-tight">
                        Candidate Career Portal
                    </h1>
                    <p class="text-slate-500 text-xs mt-0.5">
                        Browse open vacancies, upload your CV (.PDF or .DOCX), and track your application progress.
                    </p>
                </div>

                <SearchFilterBar
                    v-model:search="searchQuery"
                    v-model:status="selectedDepartment"
                    :statuses="departments"
                    :show-score-slider="false"
                    placeholder="Search role, skill, or location..."
                />
            </div>
        </template>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
            <!-- Personal KPI Strip -->
            <section class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                <StatCard label="Open Positions" :value="kpis.openJobs" accent="text-brand-primary" />
                <StatCard label="My Applications" :value="kpis.totalApplied" />
                <StatCard label="In Screening / Interview" :value="kpis.activeStage" accent="text-indigo-600" />
                <StatCard label="Offers / Hired" :value="kpis.hiredCount" accent="text-emerald-600" />
            </section>

            <!-- Open Positions Grid -->
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-brand-primary tracking-tight">
                        Open Positions ({{ filteredJobs.length }})
                    </h2>
                </div>

                <div
                    v-if="filteredJobs.length === 0"
                    class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-10 text-center text-slate-500 text-sm"
                >
                    No job listings match your search filter.
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="job in filteredJobs"
                        :key="job.id"
                        class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-6 flex flex-col justify-between space-y-5 hover:shadow-md transition"
                    >
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-lg font-bold text-brand-primary">{{ job.title }}</h3>
                                <span class="shrink-0 px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-600">
                                    {{ job.department || 'General' }}
                                </span>
                            </div>

                            <p class="text-xs text-slate-400 mt-1">
                                {{ job.location || 'Remote' }} • Min {{ job.min_experience_years ?? 0 }} yrs exp
                            </p>

                            <p class="text-sm text-slate-600 mt-3 line-clamp-3">
                                {{ job.description }}
                            </p>

                            <div v-if="job.required_skills?.length" class="mt-4 flex flex-wrap gap-1.5">
                                <span
                                    v-for="skill in job.required_skills.slice(0, 5)"
                                    :key="skill"
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-brand-primary/5 text-brand-primary"
                                >
                                    {{ skill }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            <AppButton
                                type="button"
                                variant="secondary"
                                class="flex-1 justify-center rounded-full"
                                @click="viewingJob = job"
                            >
                                Details
                            </AppButton>

                            <span
                                v-if="appliedJobIds.has(job.id)"
                                class="flex-1 text-center py-2 px-3 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200"
                            >
                                ✓ Applied
                            </span>
                            <AppButton
                                v-else
                                class="flex-1 justify-center rounded-full"
                                @click="openApplyModal(job)"
                            >
                                Apply Now
                            </AppButton>
                        </div>
                    </div>
                </div>
            </section>

            <!-- My Applications Tracker -->
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-6 sm:p-8 space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-brand-primary">My Applications</h2>
                        <p class="text-xs text-slate-500">Live recruitment pipeline status and skills detected from your CV</p>
                    </div>
                </div>

                <div v-if="applications.length === 0" class="rounded-2xl bg-slate-50 p-6 text-center text-sm text-slate-500">
                    You haven't submitted any applications yet. Select a position above to apply.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-4 font-semibold">Position</th>
                                <th class="py-3 px-4 font-semibold">Detected Skills</th>
                                <th class="py-3 px-4 font-semibold">Submitted</th>
                                <th class="py-3 px-4 font-semibold">Stage</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="app in applications" :key="app.id" class="hover:bg-slate-50/50">
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-800">{{ app.job?.title || 'N/A' }}</div>
                                    <div class="text-xs text-slate-400">
                                        {{ app.job?.department }} • {{ app.job?.location }}
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div v-if="app.matched_skills?.length" class="flex flex-wrap gap-1">
                                        <span
                                            v-for="skill in app.matched_skills"
                                            :key="skill"
                                            class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700"
                                        >
                                            ✓ {{ skill }}
                                        </span>
                                    </div>
                                    <span v-else class="text-xs text-slate-400">CV received</span>
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-500 whitespace-nowrap">
                                    {{ new Date(app.created_at).toLocaleDateString() }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <StatusBadge :status="app.status_label || app.status" />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Job Details Modal -->
        <JobDetailModal
            :job="viewingJob"
            :has-applied="viewingJob ? appliedJobIds.has(viewingJob.id) : false"
            @close="viewingJob = null"
            @apply="openApplyModal"
        />

        <!-- Application Upload Modal -->
        <Modal :show="Boolean(applyingJob)" max-width="lg" @close="closeApplyModal">
            <div class="p-6 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-lg font-bold text-brand-primary">
                            Apply for {{ applyingJob?.title }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ applyingJob?.department }} • {{ applyingJob?.location }}
                        </p>
                    </div>
                    <button @click="closeApplyModal" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitApplication" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                            Upload Resume / CV (.PDF or .DOCX, Max 10MB)
                        </label>

                        <FileDropzone
                            :multiple="false"
                            :loading="form.processing"
                            :title="form.resume ? `Selected: ${form.resume.name}` : 'Drop your PDF or DOCX CV here, or browse'"
                            subtitle="Automatically parsed for skills & work experience"
                            loading-text="Uploading & Analyzing CV..."
                            @files-selected="handleFilesSelected"
                        />

                        <p v-if="form.errors.resume" class="text-rose-500 text-xs mt-1.5 font-medium">
                            {{ form.errors.resume }}
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <AppButton type="button" variant="secondary" @click="closeApplyModal">
                            Cancel
                        </AppButton>
                        <AppButton type="submit" :disabled="form.processing || !form.resume">
                            {{ form.processing ? 'Submitting...' : 'Submit Application' }}
                        </AppButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>