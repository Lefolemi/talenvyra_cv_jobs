<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
        default: true,
    },
    canRegister: {
        type: Boolean,
        default: true,
    },
    auth: {
        type: Object,
        default: () => ({ user: null }),
    },
});
</script>

<template>
    <Head title="Welcome to TALENVYRA" />

    <div class="min-h-screen bg-brand-light text-slate-800 font-sans antialiased selection:bg-brand-secondary selection:text-brand-primary">
        <!-- Top Navbar -->
        <header class="bg-brand-primary text-white sticky top-0 z-50 shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <!-- Brand Logo & Name -->
                <Link href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition">
                        <svg class="w-6 h-6 text-brand-secondary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-5l-4 2.25v-2.5l4-2.25V4.5l5 3v9l-5 2.25z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-black tracking-wider text-white">TALENVYRA</span>
                </Link>

                <!-- Navigation Controls -->
                <nav class="flex items-center gap-3 sm:gap-4">
                    <template v-if="auth.user">
                        <Link
                            :href="route('dashboard')"
                            class="px-5 py-2.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="px-4 py-2 rounded-full border border-white/20 text-white text-sm font-medium hover:bg-white/10 transition"
                        >
                            My Applications
                        </Link>

                        <!-- Help / Notification Icons -->
                        <button class="p-2 rounded-full text-slate-300 hover:text-white hover:bg-white/10 transition" title="Help">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </button>
                        <button class="p-2 rounded-full text-slate-300 hover:text-white hover:bg-white/10 transition" title="Notifications">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </button>

                        <Link
                            :href="route('login')"
                            class="ml-2 px-5 py-2.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            HR / Admin Login
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 space-y-24">
            
            <!-- Hero Section -->
            <section class="max-w-3xl">
                <!-- Main Heading -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-brand-primary tracking-tight leading-[1.15] mb-6">
                    Find the right role faster.<br />
                    Manage hiring with confidence.
                </h1>

                <!-- Subtitle -->
                <p class="text-lg text-slate-600 leading-relaxed mb-8">
                    TALENVYRA connects applicants with open opportunities and gives HR teams a clear path to publish jobs, track applications, and move candidates through each stage.
                </p>

                <!-- Hero Call To Action Buttons -->
                <div class="flex flex-wrap gap-4 mb-14">
                    <Link
                        :href="route('register')"
                        class="px-7 py-3 rounded-full bg-brand-secondary text-brand-primary font-bold text-base hover:brightness-105 transition shadow-sm"
                    >
                        Apply now
                    </Link>
                    <Link
                        :href="route('login')"
                        class="px-7 py-3 rounded-full bg-white border border-slate-300 text-slate-800 font-bold text-base hover:bg-slate-100 transition shadow-sm"
                    >
                        Post a job
                    </Link>
                </div>

                <!-- Hero Feature Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <span class="text-xs font-semibold text-amber-600 block mb-2">Applicants</span>
                        <p class="text-sm text-slate-600 leading-snug">
                            Search roles, save favorites, and keep every application in one place.
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <span class="text-xs font-semibold text-brand-tertiary block mb-2">HR teams</span>
                        <p class="text-sm text-slate-600 leading-snug">
                            Publish openings, review candidates, and coordinate hiring steps with your team.
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <span class="text-xs font-semibold text-[#5a8b1c] block mb-2">Shared workflow</span>
                        <p class="text-sm text-slate-600 leading-snug">
                            Use one platform to move from discovery to interviews and final decisions.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Two Clear Paths Section -->
            <section class="space-y-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-primary tracking-tight mb-2">
                        Two clear paths to get started
                    </h2>
                    <p class="text-slate-500 text-sm sm:text-base">
                        Whether you are looking for a role or managing recruitment, TALENVYRA gives you a focused experience from the first visit.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
                    <!-- Applicant Path Card -->
                    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-teal-50 text-brand-tertiary flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-brand-primary">For applicants</h3>
                                    <p class="text-xs text-slate-500">Search, apply, and track your progress in one place.</p>
                                </div>
                            </div>

                            <ul class="space-y-4 my-8 text-sm text-slate-600">
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-brand-tertiary shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    <span>Browse open roles by title, location, and industry.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-brand-tertiary shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                    <span>Save jobs you want to revisit later and keep them organized.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-brand-tertiary shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Submit applications and keep every status update in one view.</span>
                                </li>
                            </ul>
                        </div>

                        <Link
                            :href="route('register')"
                            class="inline-block w-fit px-6 py-3 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            Explore open roles
                        </Link>
                    </div>

                    <!-- HR Teams Path Card -->
                    <div class="bg-brand-primary text-white rounded-3xl p-8 shadow-xl flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-white/10 text-brand-secondary flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h6m-6 0V11m6 0V5"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-white">For HR teams</h3>
                                    <p class="text-xs text-slate-300">Publish jobs, manage candidates, and coordinate hiring with your team.</p>
                                </div>
                            </div>

                            <ul class="space-y-4 my-8 text-sm text-slate-200">
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-brand-secondary shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    <span>Publish new openings and make them visible to the right candidates.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-brand-secondary shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span>Review applicants, compare profiles, and move candidates through stages.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-brand-secondary shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Keep hiring activity organized and share updates with your team.</span>
                                </li>
                            </ul>
                        </div>

                        <Link
                            :href="route('login')"
                            class="inline-block w-fit px-6 py-3 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            Post a job opening
                        </Link>
                    </div>
                </div>
            </section>

            <!-- How TALENVYRA Works -->
            <section class="space-y-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-primary tracking-tight mb-2">
                        How TALENVYRA works
                    </h2>
                    <p class="text-slate-500 text-sm sm:text-base">
                        A simple workflow that helps applicants find opportunities and HR teams manage the hiring process from start to finish.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Step 1 -->
                    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                        <div class="w-9 h-9 rounded-full bg-lime-100 text-[#497014] text-sm font-bold flex items-center justify-center">
                            1
                        </div>
                        <h3 class="text-lg font-bold text-brand-primary">Search and apply</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Browse open roles, save jobs that fit your goals, and submit applications with a clear view of every step.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                        <div class="w-9 h-9 rounded-full bg-lime-100 text-[#497014] text-sm font-bold flex items-center justify-center">
                            2
                        </div>
                        <h3 class="text-lg font-bold text-brand-primary">Publish and manage</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Publish new openings, review applicants, and coordinate interviews and decisions with your recruitment team.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                        <div class="w-9 h-9 rounded-full bg-lime-100 text-[#497014] text-sm font-bold flex items-center justify-center">
                            3
                        </div>
                        <h3 class="text-lg font-bold text-brand-primary">Track and decide</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Keep every application, candidate, and hiring stage visible so the right people can act quickly.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Everything you need to know about the site -->
            <section class="space-y-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-primary tracking-tight mb-2">
                        Everything you need to know about the site
                    </h2>
                    <p class="text-slate-500 text-sm sm:text-base">
                        A quick overview of how TALENVYRA supports applicants and HR teams from discovery to decision.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Feature 1 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-brand-tertiary flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <h4 class="font-bold text-brand-primary text-sm">Browse open roles</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Search by role, location, and industry to find opportunities that match your skills and goals.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-brand-tertiary flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h6m-6 0V11m6 0V5"/></svg>
                        </div>
                        <h4 class="font-bold text-brand-primary text-sm">Publish job openings</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Share new roles with the right audience and make it easy for qualified candidates to apply.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-brand-tertiary flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h4 class="font-bold text-brand-primary text-sm">Track every application</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Keep applicant activity, interview schedules, and hiring decisions organized in one place.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-brand-tertiary flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h4 class="font-bold text-brand-primary text-sm">Secure and organized</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Use a structured workflow that helps applicants and HR teams stay on the same page without extra noise.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-brand-tertiary flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="font-bold text-brand-primary text-sm">Built for faster hiring</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Reduce manual follow-up and keep the hiring process moving with clear next steps for every role.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-brand-tertiary flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="font-bold text-brand-primary text-sm">Support when you need it</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Use the platform with confidence and get help when questions come up during the application or hiring process.
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-brand-light py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
                <p>TALENVYRA recruitment platform</p>
                <div class="flex items-center gap-6">
                    <a href="#" class="hover:text-slate-600 transition">Privacy</a>
                    <a href="#" class="hover:text-slate-600 transition">Terms</a>
                    <a href="#" class="hover:text-slate-600 transition">Help</a>
                </div>
            </div>
        </footer>
    </div>
</template>