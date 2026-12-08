<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import FileDropzone from '@/Components/FileDropzone.vue';

const props = defineProps({
    jobs: { type: Array, default: () => [] },
    appliedJobIds: { type: Array, default: () => [] },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);

const searchQuery = ref('');
const selectedDepartment = ref('');
const selectedWorkFilter = ref(''); // 'Full-Time' | 'Contract' | 'Remote' | 'Onsite'
const savedJobIds = ref([]);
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
        const matchesQuery =
            !q ||
            job.title.toLowerCase().includes(q) ||
            job.department.toLowerCase().includes(q) ||
            job.location.toLowerCase().includes(q) ||
            (job.required_skills || []).some((s) => s.toLowerCase().includes(q));

        const matchesDept =
            !selectedDepartment.value ||
            job.department.toLowerCase() === selectedDepartment.value.toLowerCase();

        const matchesWork =
            !selectedWorkFilter.value ||
            job.employment_type === selectedWorkFilter.value ||
            job.work_mode === selectedWorkFilter.value ||
            job.location.toLowerCase().includes(selectedWorkFilter.value.toLowerCase());

        return matchesQuery && matchesDept && matchesWork;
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
};

const resetFilters = () => {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedWorkFilter.value = '';
};

const selectJob = (jobId) => {
    selectedJobId.value = jobId;
    showApplyBox.value = false;
    applyForm.reset();
};

const applyForm = useForm({
    resume: null,
});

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

    <div class="min-h-screen bg-[#f4f7fb] font-sans text-slate-800 antialiased">
        <!-- Top Brand Header matching mockup -->
        <header class="sticky top-0 z-30 bg-[#0d254c] text-white shadow-md">
            <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link :href="route('applicant.jobs')" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 p-1.5">
                        <ApplicationLogo class="h-full w-full" />
                    </div>
                    <span class="text-2xl font-black tracking-wider text-white">TALENVYRA</span>
                </Link>

                <div class="flex items-center gap-3">
                    <Link
                        :href="route('applicant.applications')"
                        class="rounded-xl bg-white px-4 py-2.5 text-xs font-extrabold text-[#0d254c] shadow-sm transition hover:bg-slate-100"
                    >
                        My Applications
                        <span
                            v-if="appliedJobIds.length"
                            class="ml-1.5 rounded-full bg-[#74b82a] px-2 py-0.5 text-[10px] font-black text-white"
                        >
                            {{ appliedJobIds.length }}
                        </span>
                    </Link>

                    <Link
                        :href="route('profile.edit')"
                        title="Profile & Account"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-white/5 text-xs font-bold text-white transition hover:bg-white/15"
                    >
                        {{ user?.name?.charAt(0)?.toUpperCase() || '?' }}
                    </Link>

                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="rounded-xl bg-[#74b82a] px-4 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:bg-[#65a322]"
                    >
                        Sign Out
                    </Link>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl space-y-6 px-4 py-7 sm:px-6 lg:px-8">
            <!-- Flash Banners -->
            <div
                v-if="page.props.flash?.success"
                class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
            >
                {{ page.props.flash.success }}
            </div>
            <div
                v-if="page.props.flash?.error"
                class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800"
            >
                {{ page.props.flash.error }}
            </div>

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
                            class="w-full rounded-xl border-slate-200 bg-slate-50/60 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-800 placeholder-slate-400 focus:border-[#0d254c] focus:bg-white focus:ring-[#0d254c]"
                        />
                    </div>

                    <!-- Department Dropdown -->
                    <select
                        v-model="selectedDepartment"
                        class="rounded-xl border-slate-200 bg-white py-2.5 pl-3.5 pr-9 text-xs font-semibold text-slate-700 focus:border-[#0d254c] focus:ring-[#0d254c]"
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
                                    ? 'border-[#74b82a] bg-[#74b82a] text-white'
                                    : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'
                            "
                            class="rounded-full border px-3.5 py-1.5 text-xs font-bold transition"
                        >
                            {{ pill }}
                        </button>
                    </div>

                    <!-- Reset Filters -->
                    <button
                        type="button"
                        @click="resetFilters"
                        class="ml-auto rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-[#0d254c] transition hover:bg-slate-50"
                    >
                        Reset Filters
                    </button>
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
                                ? 'border-[#74b82a] bg-[#74b82a] text-white'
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
                        <h2 class="text-lg font-black text-[#0d254c]">
                            {{ filteredJobs.length }} Open Positions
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
                                    ? 'border-[#74b82a] bg-[#f7fced] ring-1 ring-[#74b82a]/30'
                                    : 'border-slate-200/90 bg-white hover:border-slate-300 hover:bg-slate-50/60'
                            "
                            class="w-full rounded-2xl border p-4 text-left transition"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-sm font-extrabold text-[#0d254c]">
                                    {{ job.title }}
                                </span>
                                <span class="shrink-0 text-[11px] text-slate-400">
                                    Posted {{ job.posted_ago }}
                                </span>
                            </div>

                            <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-bold text-[#0d254c]">
                                    {{ job.department }}
                                </span>
                                <span>• {{ job.location }}</span>
                                <span>• {{ job.employment_type }}</span>
                            </div>
                        </button>
                    </div>

                    <div v-else class="rounded-2xl border border-dashed border-slate-200 p-8 text-center text-xs text-slate-500">
                        No open roles match your current filter.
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
                                        <span class="rounded-full bg-slate-100 px-3 py-0.5 font-bold text-[#0d254c]">
                                            {{ activeJob.department }}
                                        </span>
                                        <span>• {{ activeJob.location }}</span>
                                        <span>• {{ activeJob.employment_type }}</span>
                                    </div>

                                    <h1 class="mt-2.5 text-3xl font-black tracking-tight text-[#0d254c]">
                                        {{ activeJob.title }}
                                    </h1>
                                </div>

                                <!-- Bookmark & Share Icons -->
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="toggleSaveJob(activeJob.id)"
                                        :class="
                                            isSaved(activeJob.id)
                                                ? 'border-[#74b82a] bg-[#f7fced] text-[#74b82a]'
                                                : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'
                                        "
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border transition"
                                        title="Bookmark Role"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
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
                                    class="rounded-xl bg-[#74b82a] py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#65a322]"
                                >
                                    {{ showApplyBox ? 'Close Application Form' : 'Apply Now' }}
                                </button>

                                <button
                                    type="button"
                                    @click="toggleSaveJob(activeJob.id)"
                                    class="rounded-xl border border-slate-200 bg-white py-3 text-sm font-extrabold text-[#0d254c] transition hover:bg-slate-50"
                                >
                                    {{ isSaved(activeJob.id) ? 'Saved to Bookmarks' : 'Save Job' }}
                                </button>
                            </div>

                            <!-- Expandable CV Upload Drawer -->
                            <div
                                v-if="showApplyBox && !isApplied(activeJob.id)"
                                class="mt-5 rounded-2xl border border-[#74b82a]/40 bg-[#f7fced] p-5"
                            >
                                <h3 class="text-sm font-extrabold text-[#0d254c]">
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
                                    <span class="font-bold text-[#0d254c]">
                                        Selected: {{ applyForm.resume.name }}
                                    </span>
                                    <button
                                        type="button"
                                        :disabled="applyForm.processing"
                                        @click="submitApplication"
                                        class="rounded-lg bg-[#0d254c] px-4 py-2 font-bold text-white hover:bg-[#16386e] disabled:opacity-50"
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
                                <h2 class="text-base font-extrabold text-[#0d254c]">
                                    Job Overview
                                </h2>
                                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                                    {{ activeJob.description }}
                                </p>
                            </div>

                            <!-- Key Responsibilities / Requirements -->
                            <div v-if="parsedBullets(activeJob.requirements).length">
                                <h2 class="text-base font-extrabold text-[#0d254c]">
                                    Key Responsibilities & Requirements
                                </h2>
                                <ul class="mt-2.5 space-y-2 text-sm text-slate-600">
                                    <li
                                        v-for="(item, idx) in parsedBullets(activeJob.requirements)"
                                        :key="idx"
                                        class="flex items-start gap-2.5"
                                    >
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#74b82a]"></span>
                                        <span>{{ item }}</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Requirements & Qualifications Grid -->
                            <div>
                                <h2 class="text-base font-extrabold text-[#0d254c]">
                                    Qualifications & Required Skills
                                </h2>
                                <div class="mt-3 grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <div>
                                        <div class="text-xs font-extrabold text-[#0d254c]">
                                            Minimum Experience
                                        </div>
                                        <p class="mt-1 text-xs text-slate-600">
                                            {{ activeJob.min_experience_years }}+ years of relevant industry experience in {{ activeJob.department }}.
                                        </p>
                                    </div>

                                    <div>
                                        <div class="text-xs font-extrabold text-[#0d254c]">
                                            Core Technical Skills
                                        </div>
                                        <div v-if="activeJob.required_skills?.length" class="mt-1.5 flex flex-wrap gap-1.5">
                                            <span
                                                v-for="skill in activeJob.required_skills"
                                                :key="skill"
                                                class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-[#0d254c]"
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
        </main>
    </div>
</template>