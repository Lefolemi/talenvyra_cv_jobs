<script setup>
import { ref, computed, watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FileDropzone from '@/Components/FileDropzone.vue';

const props = defineProps({
    jobs: { type: Array, default: () => [] },
    appliedJobIds: { type: Array, default: () => [] },
});

const searchQuery = ref('');
const selectedDepartment = ref('');
const selectedWorkFilter = ref(''); // 'Full-Time' | 'Contract' | 'Remote' | 'Onsite'
const showSavedOnly = ref(false);
const savedJobIds = ref(JSON.parse(localStorage.getItem('talenvyra_saved_jobs') || '[]'));
const showApplyBox = ref(false);

const departments = computed(() => {
    const base = ['Engineering', 'Marketing', 'Finance', 'HR'];
    const dynamic = (props.jobs || []).map((j) => j.department).filter(Boolean);
    return [...new Set([...base, ...dynamic])];
});

const workFilterPills = ['Full-Time', 'Contract', 'Remote', 'Onsite'];

const filteredJobs = computed(() => {
    const q = searchQuery.value.toLowerCase().trim();

    return (props.jobs || []).filter((job) => {
        const matchesSaved = !showSavedOnly.value || savedJobIds.value.includes(job.id);

        const matchesQuery =
            !q ||
            job.title?.toLowerCase().includes(q) ||
            job.department?.toLowerCase().includes(q) ||
            job.location?.toLowerCase().includes(q) ||
            (job.required_skills || []).some((s) => s.toLowerCase().includes(q));

        const matchesDept =
            !selectedDepartment.value ||
            job.department?.toLowerCase() === selectedDepartment.value.toLowerCase();

        const matchesWork =
            !selectedWorkFilter.value ||
            job.employment_type === selectedWorkFilter.value ||
            job.work_mode === selectedWorkFilter.value ||
            job.location?.toLowerCase().includes(selectedWorkFilter.value.toLowerCase());

        return matchesSaved && matchesQuery && matchesDept && matchesWork;
    });
});

const selectedJobId = ref(props.jobs[0]?.id ?? null);

watch(
    filteredJobs,
    (list) => {
        if (!list.length) {
            selectedJobId.value = null;
            return;
        }
        if (!list.some((j) => j.id === selectedJobId.value)) {
            selectedJobId.value = list[0].id;
        }
    },
    { immediate: true }
);

const activeJob = computed(
    () => filteredJobs.value.find((j) => j.id === selectedJobId.value) || null
);

const isApplied = (jobId) => (props.appliedJobIds || []).includes(jobId);
const isSaved = (jobId) => savedJobIds.value.includes(jobId);

const toggleSaveJob = (jobId) => {
    if (isSaved(jobId)) {
        savedJobIds.value = savedJobIds.value.filter((id) => id !== jobId);
    } else {
        savedJobIds.value.push(jobId);
    }
    localStorage.setItem('talenvyra_saved_jobs', JSON.stringify(savedJobIds.value));
};

const resetFilters = () => {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedWorkFilter.value = '';
    showSavedOnly.value = false;
};

const applyForm = useForm({
    resume: null,
});

const selectJob = (jobId) => {
    selectedJobId.value = jobId;
    showApplyBox.value = false;
    applyForm.reset();
};

const handleResumeSelect = (files) => {
    if (files && files[0]) {
        applyForm.resume = files[0];
    }
};

const submitApplication = () => {
    if (!activeJob.value || !applyForm.resume) return;

    applyForm.post(route('applicant.jobs.apply', activeJob.value.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            showApplyBox.value = false;
            applyForm.reset();
        },
    });
};

const parsedBullets = (text) => {
    if (!text) return [];
    return text
        .split(/\r?\n/)
        .map((line) => line.replace(/^[-•*]\s*/, '').trim())
        .filter(Boolean);
};
</script>

<template>
    <Head title="Career Portal - TALENVYRA" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-7xl space-y-6 px-4 py-7 sm:px-6 lg:px-8">
            <!-- Filter Bar Container -->
            <section class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Search Box -->
                    <div class="relative min-w-[240px] flex-1">
                        <svg
                            class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"
                            />
                        </svg>
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search by job title, skills, or keywords..."
                            class="w-full rounded-xl border-slate-200 bg-slate-50/60 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-800 placeholder-slate-400 focus:border-brand-primary focus:bg-white focus:ring-brand-primary"
                        />
                    </div>

                    <!-- Department Dropdown -->
                    <select
                        v-model="selectedDepartment"
                        class="rounded-xl border-slate-200 bg-white py-2.5 pl-3.5 pr-9 text-xs font-semibold text-slate-700 focus:border-brand-primary focus:ring-brand-primary"
                    >
                        <option value="">Department / Category</option>
                        <option v-for="dept in departments" :key="dept" :value="dept">
                            {{ dept }}
                        </option>
                    </select>

                    <!-- Work Type Filter Pills -->
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            v-for="pill in workFilterPills"
                            :key="pill"
                            type="button"
                            @click="selectedWorkFilter = selectedWorkFilter === pill ? '' : pill"
                            :class="
                                selectedWorkFilter === pill
                                    ? 'border-brand-secondary bg-brand-secondary text-white'
                                    : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'
                            "
                            class="rounded-full border px-3.5 py-1.5 text-xs font-bold transition"
                        >
                            {{ pill }}
                        </button>
                    </div>

                    <!-- Saved Jobs Toggle & Reset Filters -->
                    <div class="ml-auto flex items-center gap-2">
                        <button
                            type="button"
                            @click="showSavedOnly = !showSavedOnly"
                            :class="
                                showSavedOnly
                                    ? 'border-brand-primary bg-brand-primary text-white'
                                    : 'border-slate-200 bg-white text-brand-primary hover:bg-slate-50'
                            "
                            class="rounded-xl border px-4 py-2 text-xs font-bold transition"
                        >
                            Saved Jobs ({{ savedJobIds.length }})
                        </button>

                        <button
                            type="button"
                            @click="resetFilters"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-brand-primary transition hover:bg-slate-50"
                        >
                            Reset Filters
                        </button>
                    </div>
                </div>

                <!-- Quick Department Pills Row -->
                <div class="mt-3.5 flex flex-wrap items-center gap-2">
                    <button
                        v-for="dept in departments"
                        :key="dept"
                        type="button"
                        @click="selectedDepartment = selectedDepartment === dept ? '' : dept"
                        :class="
                            selectedDepartment === dept
                                ? 'border-brand-secondary bg-brand-secondary text-white'
                                : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'
                        "
                        class="rounded-full border px-3.5 py-1 text-xs font-bold transition"
                    >
                        {{ dept }}
                    </button>
                </div>
            </section>

            <!-- Master-Detail Split Workspace -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Left Column: Open Positions List -->
                <aside class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm lg:col-span-4">
                    <div class="mb-4">
                        <h2 class="text-lg font-black text-brand-primary">
                            {{ filteredJobs.length }} {{ showSavedOnly ? 'Saved' : 'Open' }} Positions
                        </h2>
                        <p class="text-xs text-slate-400">
                            Select a role to review the details
                        </p>
                    </div>

                    <div v-if="filteredJobs.length" class="max-h-[720px] space-y-3 overflow-y-auto pr-1">
                        <button
                            v-for="job in filteredJobs"
                            :key="job.id"
                            type="button"
                            @click="selectJob(job.id)"
                            :class="
                                activeJob?.id === job.id
                                    ? 'border-brand-secondary bg-emerald-50/40 ring-1 ring-brand-secondary/30'
                                    : 'border-slate-200/90 bg-white hover:border-slate-300 hover:bg-slate-50/60'
                            "
                            class="w-full rounded-2xl border p-4 text-left transition"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-sm font-extrabold text-brand-primary">
                                    {{ job.title }}
                                </span>
                                <span class="shrink-0 text-[11px] text-slate-400">
                                    Posted {{ job.posted_ago }}
                                </span>
                            </div>

                            <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-bold text-brand-primary">
                                    {{ job.department }}
                                </span>
                                <span>• {{ job.location }}</span>
                                <span>• {{ job.employment_type }}</span>
                            </div>
                        </button>
                    </div>

                    <div v-else class="rounded-2xl border border-dashed border-slate-200 p-8 text-center text-xs text-slate-500">
                        {{ showSavedOnly ? 'You have no saved jobs yet.' : 'No open roles match your current filter.' }}
                    </div>
                </aside>

                <!-- Right Column: Detailed Role View & CV Submission -->
                <section class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-sm lg:col-span-8">
                    <template v-if="activeJob">
                        <!-- Top Detail Card -->
                        <div class="rounded-2xl border border-slate-200/80 p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                        <span class="rounded-full bg-slate-100 px-3 py-0.5 font-bold text-brand-primary">
                                            {{ activeJob.department }}
                                        </span>
                                        <span>• {{ activeJob.location }}</span>
                                        <span>• {{ activeJob.employment_type }}</span>
                                    </div>

                                    <h1 class="mt-2.5 text-3xl font-black tracking-tight text-brand-primary">
                                        {{ activeJob.title }}
                                    </h1>
                                </div>

                                <!-- Bookmark Icon -->
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="toggleSaveJob(activeJob.id)"
                                        :class="
                                            isSaved(activeJob.id)
                                                ? 'border-brand-secondary bg-emerald-50 text-brand-secondary'
                                                : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'
                                        "
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border transition"
                                        title="Bookmark Role"
                                    >
                                        <svg
                                            class="h-4 w-4"
                                            :fill="isSaved(activeJob.id) ? 'currentColor' : 'none'"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Primary CTA Buttons -->
                            <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <button
                                    v-if="isApplied(activeJob.id)"
                                    type="button"
                                    disabled
                                    class="rounded-xl bg-emerald-100 py-3 text-sm font-extrabold text-emerald-800"
                                >
                                    ✓ Application Submitted
                                </button>
                                <button
                                    v-else
                                    type="button"
                                    @click="showApplyBox = !showApplyBox"
                                    class="rounded-xl bg-brand-secondary py-3 text-sm font-extrabold text-white shadow-sm transition hover:opacity-90"
                                >
                                    {{ showApplyBox ? 'Close Application Form' : 'Apply Now' }}
                                </button>

                                <button
                                    type="button"
                                    @click="toggleSaveJob(activeJob.id)"
                                    class="rounded-xl border border-slate-200 bg-white py-3 text-sm font-extrabold text-brand-primary transition hover:bg-slate-50"
                                >
                                    {{ isSaved(activeJob.id) ? 'Saved to Bookmarks' : 'Save Job' }}
                                </button>
                            </div>

                            <!-- Expandable CV Upload Drawer -->
                            <div
                                v-if="showApplyBox && !isApplied(activeJob.id)"
                                class="mt-5 rounded-2xl border border-brand-secondary/40 bg-emerald-50/40 p-5"
                            >
                                <h3 class="text-sm font-extrabold text-brand-primary">
                                    Submit Your CV for {{ activeJob.title }}
                                </h3>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Upload your latest resume (.PDF or .DOCX, max 10MB). Our local MPNet engine will parse and score your profile automatically.
                                </p>

                                <div class="mt-3">
                                    <FileDropzone
                                        :multiple="false"
                                        title="Drop your CV (.PDF or .DOCX) here or click to browse"
                                        @files-selected="handleResumeSelect"
                                    />
                                </div>

                                <div v-if="applyForm.resume" class="mt-3 flex items-center justify-between rounded-xl bg-white px-4 py-2.5 text-xs">
                                    <span class="font-bold text-brand-primary">
                                        Selected: {{ applyForm.resume.name }}
                                    </span>
                                    <button
                                        type="button"
                                        :disabled="applyForm.processing"
                                        @click="submitApplication"
                                        class="rounded-lg bg-brand-primary px-4 py-2 font-bold text-white hover:opacity-90 disabled:opacity-50"
                                    >
                                        {{ applyForm.processing ? 'Submitting...' : 'Confirm & Submit CV' }}
                                    </button>
                                </div>

                                <p v-if="applyForm.errors.resume" class="mt-2 text-xs font-semibold text-rose-600">
                                    {{ applyForm.errors.resume }}
                                </p>
                            </div>
                        </div>

                        <!-- Job Overview -->
                        <div class="mt-7 space-y-6">
                            <div>
                                <h2 class="text-base font-extrabold text-brand-primary">
                                    Job Overview
                                </h2>
                                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                                    {{ activeJob.description }}
                                </p>
                            </div>

                            <!-- Key Responsibilities / Requirements -->
                            <div v-if="parsedBullets(activeJob.requirements).length">
                                <h2 class="text-base font-extrabold text-brand-primary">
                                    Key Responsibilities & Requirements
                                </h2>
                                <ul class="mt-2.5 space-y-2 text-sm text-slate-600">
                                    <li
                                        v-for="(item, idx) in parsedBullets(activeJob.requirements)"
                                        :key="idx"
                                        class="flex items-start gap-2.5"
                                    >
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-secondary"></span>
                                        <span>{{ item }}</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Requirements & Qualifications Grid -->
                            <div>
                                <h2 class="text-base font-extrabold text-brand-primary">
                                    Qualifications & Required Skills
                                </h2>
                                <div class="mt-3 grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <div>
                                        <div class="text-xs font-extrabold text-brand-primary">
                                            Minimum Experience
                                        </div>
                                        <p class="mt-1 text-xs text-slate-600">
                                            {{ activeJob.min_experience_years }}+ years of relevant industry experience in {{ activeJob.department }}.
                                        </p>
                                    </div>

                                    <div>
                                        <div class="text-xs font-extrabold text-brand-primary">
                                            Core Technical Skills
                                        </div>
                                        <div v-if="activeJob.required_skills?.length" class="mt-1.5 flex flex-wrap gap-1.5">
                                            <span
                                                v-for="skill in activeJob.required_skills"
                                                :key="skill"
                                                class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-brand-primary"
                                            >
                                                {{ skill }}
                                            </span>
                                        </div>
                                        <p v-else class="mt-1 text-xs text-slate-500">
                                            Listed in job description above.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div v-else class="flex h-96 items-center justify-center text-sm text-slate-400">
                        Select a job position on the left to inspect details and apply.
                    </div>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>