<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/AppButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Modal from '@/Components/Modal.vue';
import SearchFilterBar from '@/Components/SearchFilterBar.vue';
import FileDropzone from '@/Components/FileDropzone.vue';

const props = defineProps({
    jobs: {
        type: Array,
        default: () => [],
    },
    applications: {
        type: Array,
        default: () => [],
    },
});

const selectedJob = ref(null);
const isModalOpen = ref(false);
const searchQuery = ref('');

const form = useForm({
    resume: null,
});

const filteredJobs = computed(() => {
    const q = searchQuery.value.toLowerCase().trim();
    if (!q) return props.jobs;

    return props.jobs.filter((job) =>
        job.title?.toLowerCase().includes(q) ||
        job.department?.toLowerCase().includes(q) ||
        job.location?.toLowerCase().includes(q) ||
        (job.required_skills || []).some((s) => s.toLowerCase().includes(q))
    );
});

const appliedJobIds = computed(() => {
    return new Set(
        props.applications.map((app) => app.job_listing_id ?? app.job_id ?? app.job?.id)
    );
});

const openApplyModal = (job) => {
    selectedJob.value = job;
    form.clearErrors();
    form.reset();
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    selectedJob.value = null;
    form.reset();
};

const handleFilesSelected = (files) => {
    form.resume = files[0] || null;
};

const submitApplication = () => {
    if (!selectedJob.value) return;

    form.post(route('applications.store', selectedJob.value.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => closeModal(),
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
                        Candidate Portal
                    </h1>
                    <p class="text-slate-500 text-xs mt-0.5">
                        Explore job openings, submit your CV (.PDF or .DOCX), and track application statuses.
                    </p>
                </div>

                <SearchFilterBar
                    v-model:search="searchQuery"
                    :show-score-slider="false"
                    placeholder="Search title, skill, or location..."
                />
            </div>
        </template>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
            <!-- Flash Alerts -->
            <div
                v-if="$page.props.flash?.success"
                class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium"
            >
                {{ $page.props.flash.success }}
            </div>
            <div
                v-if="$page.props.flash?.error"
                class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium"
            >
                {{ $page.props.flash.error }}
            </div>

            <!-- Open Positions Section -->
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-brand-primary tracking-tight">
                        Open Positions ({{ filteredJobs.length }})
                    </h2>
                </div>

                <div
                    v-if="filteredJobs.length === 0"
                    class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-8 text-center text-slate-500 text-sm"
                >
                    No matching job listings available at the moment.
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="job in filteredJobs"
                        :key="job.id"
                        class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-6 flex flex-col justify-between space-y-4 hover:shadow-md transition"
                    >
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-lg font-bold text-brand-primary">{{ job.title }}</h3>
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-600">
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
                                    v-for="skill in job.required_skills"
                                    :key="skill"
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-brand-primary/5 text-brand-primary"
                                >
                                    {{ skill }}
                                </span>
                            </div>
                        </div>

                        <div class="pt-2">
                            <span
                                v-if="appliedJobIds.has(job.id)"
                                class="block w-full text-center py-2.5 px-4 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200"
                            >
                                ✓ Application Submitted
                            </span>
                            <AppButton
                                v-else
                                class="w-full justify-center rounded-full"
                                @click="openApplyModal(job)"
                            >
                                Apply Now
                            </AppButton>
                        </div>
                    </div>
                </div>
            </section>

            <!-- My Applications Section -->
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-8 space-y-6">
                <h2 class="text-lg font-bold text-brand-primary">
                    My Applications ({{ applications.length }})
                </h2>

                <div v-if="applications.length === 0" class="text-sm text-slate-500">
                    You haven't submitted any applications yet.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-4 font-semibold">Job Title</th>
                                <th class="py-3 px-4 font-semibold">Department</th>
                                <th class="py-3 px-4 font-semibold">Submitted On</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="app in applications" :key="app.id" class="hover:bg-slate-50/50">
                                <td class="py-4 px-4 font-semibold text-slate-800">
                                    {{ app.job?.title || app.job_listing?.title || 'N/A' }}
                                </td>
                                <td class="py-4 px-4 text-slate-500">
                                    {{ app.job?.department || app.job_listing?.department || '—' }}
                                </td>
                                <td class="py-4 px-4 text-slate-500">
                                    {{ new Date(app.created_at).toLocaleDateString() }}
                                </td>
                                <td class="py-4 px-4">
                                    <StatusBadge :status="app.status_label || app.status" />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Application Modal -->
        <Modal :show="isModalOpen" max-width="lg" @close="closeModal">
            <div class="p-6 space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-brand-primary">
                            Apply for {{ selectedJob?.title }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ selectedJob?.department }} • {{ selectedJob?.location }}
                        </p>
                    </div>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600 text-xl font-bold">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitApplication" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                            Upload Resume / CV (PDF or DOCX, Max 10MB)
                        </label>

                        <FileDropzone
                            :multiple="false"
                            :loading="form.processing"
                            :title="form.resume ? `Selected: ${form.resume.name}` : 'Drop your PDF or DOCX CV here, or browse'"
                            subtitle="Parsed locally with AI skill & experience extraction"
                            loading-text="Uploading & Analyzing CV..."
                            @files-selected="handleFilesSelected"
                        />

                        <p v-if="form.errors.resume" class="text-rose-500 text-xs mt-1.5 font-medium">
                            {{ form.errors.resume }}
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <AppButton type="button" variant="secondary" @click="closeModal">
                            Cancel
                        </AppButton>
                        <AppButton type="submit" :disabled="form.processing || !form.resume">
                            {{ form.processing ? 'Uploading & Parsing...' : 'Submit Application' }}
                        </AppButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>