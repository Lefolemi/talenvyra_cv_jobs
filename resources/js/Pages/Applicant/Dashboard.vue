<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    auth: Object,
    jobs: {
        type: Array,
        default: () => [],
    },
    applications: {
        type: Array,
        default: () => [],
    },
});

// Selected job state for application modal
const selectedJob = ref(null);
const isModalOpen = ref(false);

const form = useForm({
    resume: null,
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

const handleFileUpload = (event) => {
    form.resume = event.target.files[0];
};

const submitApplication = () => {
    if (!selectedJob.value) return;

    form.post(route('applications.store', selectedJob.value.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
        },
    });
};

const getStatusBadgeClass = (status) => {
    switch (status?.toLowerCase()) {
        case 'pending':
            return 'bg-amber-100 text-amber-800 border-amber-200';
        case 'reviewing':
        case 'shortlisted':
            return 'bg-blue-100 text-blue-800 border-blue-200';
        case 'accepted':
            return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        case 'rejected':
            return 'bg-rose-100 text-rose-800 border-rose-200';
        default:
            return 'bg-slate-100 text-slate-800 border-slate-200';
    }
};
</script>

<template>
    <Head title="Applicant Portal - TALENVYRA" />

    <div class="min-h-screen bg-brand-light text-slate-800 font-sans antialiased">
        <!-- Top Navigation -->
        <header class="bg-brand-primary text-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-brand-secondary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-5l-4 2.25v-2.5l4-2.25V4.5l5 3v9l-5 2.25z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-black tracking-wider text-white">TALENVYRA</span>
                    <span class="ml-2 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-white/10 text-slate-200">
                        Applicant Portal
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-slate-200">{{ $page.props.auth.user.name }}</span>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="px-4 py-2 rounded-full border border-white/20 text-white text-xs font-medium hover:bg-white/10 transition"
                    >
                        Log Out
                    </Link>
                </div>
            </div>
        </header>

        <!-- Main Content Workspace -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
            <div>
                <h1 class="text-3xl font-black text-brand-primary tracking-tight">Candidate Portal</h1>
                <p class="text-slate-500 text-sm mt-1">Explore job openings, submit your CV, and track active application statuses.</p>
            </div>

            <!-- Flash Success Message -->
            <div v-if="$page.props.flash?.success" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ $page.props.flash.success }}
            </div>

            <!-- Active Openings Section -->
            <section class="space-y-4">
                <h2 class="text-xl font-bold text-brand-primary tracking-tight">Open Positions</h2>

                <div v-if="jobs.length === 0" class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-8 text-center text-slate-500 text-sm">
                    No active job listings available at the moment.
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div 
                        v-for="job in jobs" 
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
                            <p class="text-xs text-slate-400 mt-1">📍 {{ job.location || 'Remote' }}</p>
                            <p class="text-sm text-slate-600 mt-3 line-clamp-3">{{ job.description }}</p>
                        </div>

                        <button 
                            @click="openApplyModal(job)"
                            class="w-full py-2.5 px-4 rounded-full bg-brand-primary text-white text-xs font-bold hover:bg-brand-primary/90 transition shadow-sm"
                        >
                            Apply Now
                        </button>
                    </div>
                </div>
            </section>

            <!-- My Applications Section -->
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-8 space-y-6">
                <h2 class="text-lg font-bold text-brand-primary">My Applications</h2>

                <div v-if="applications.length === 0" class="text-sm text-slate-500">
                    You haven't submitted any applications yet.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-4 font-semibold">Job Title</th>
                                <th class="py-3 px-4 font-semibold">Submitted On</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="app in applications" :key="app.id" class="hover:bg-slate-50/50">
                                <td class="py-4 px-4 font-semibold text-slate-800">{{ app.job?.title || 'N/A' }}</td>
                                <td class="py-4 px-4 text-slate-500">{{ new Date(app.created_at).toLocaleDateString() }}</td>
                                <td class="py-4 px-4">
                                    <span 
                                        class="px-3 py-1 rounded-full text-xs font-bold border capitalize"
                                        :class="getStatusBadgeClass(app.status)"
                                    >
                                        {{ app.status }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>

        <!-- Application Modal -->
        <div 
            v-if="isModalOpen" 
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4"
        >
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-6 shadow-xl border border-slate-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-brand-primary">
                        Apply for {{ selectedJob?.title }}
                    </h3>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600 text-xl font-bold">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitApplication" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                            Upload Resume / CV (PDF, Max 5MB)
                        </label>
                        <input 
                            type="file" 
                            accept=".pdf"
                            @change="handleFileUpload"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-brand-primary/10 file:text-brand-primary hover:file:bg-brand-primary/20 cursor-pointer"
                        />
                        <p v-if="form.errors.resume" class="text-rose-500 text-xs mt-1.5 font-medium">
                            {{ form.errors.resume }}
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button 
                            type="button" 
                            @click="closeModal"
                            class="px-5 py-2.5 rounded-full border border-slate-300 text-xs font-bold text-slate-600 hover:bg-slate-50 transition"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="px-5 py-2.5 rounded-full bg-brand-primary text-white text-xs font-bold hover:bg-brand-primary/90 transition shadow-sm disabled:opacity-50"
                        >
                            {{ form.processing ? 'Uploading & Parsing...' : 'Submit Application' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>