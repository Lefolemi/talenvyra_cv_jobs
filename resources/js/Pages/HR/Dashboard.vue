<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    auth: Object,
});
</script>

<template>
    <Head title="HR Dashboard - TALENVYRA" />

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
                    <span class="ml-2 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-brand-tertiary text-white">
                        Recruiter Workspace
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
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="mb-8">
                <h1 class="text-3xl font-black text-brand-primary tracking-tight">Recruiter Overview</h1>
                <p class="text-slate-500 text-sm mt-1">Manage active job listings, review incoming applications, and monitor NLP screening pipelines.</p>
            </div>

            <!-- Stats Grid Placeholder -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Active Job Posts</p>
                    <p class="text-3xl font-black text-brand-primary mt-2">0</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total CVs Parsed</p>
                    <p class="text-3xl font-black text-brand-tertiary mt-2">0</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Shortlisted Candidates</p>
                    <p class="text-3xl font-black text-brand-secondary mt-2">0</p>
                </div>
            </div>
        </main>
    </div>
</template>