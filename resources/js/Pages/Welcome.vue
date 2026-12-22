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
    featuredJobs: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="TALENVYRA — Careers at PT Talenvyra Sinergi Indonesia" />

    <div class="min-h-screen bg-brand-light font-sans text-slate-800 antialiased selection:bg-brand-secondary selection:text-brand-primary">
        <!-- Top Brand Navigation (Matches Official Site & AuthenticatedLayout) -->
        <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white">
            <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Logo & Two-Tone Wordmark -->
                <Link href="/" class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center">
                        <img
                            src="/talenvyra_logo.png"
                            alt="TALENVYRA"
                            class="h-full w-full object-contain"
                        />
                    </div>
                    <span class="text-xl font-black tracking-wide">
                        <span class="text-brand-primary">TALEN</span><span class="text-brand-secondary">VYRA</span>
                    </span>
                </Link>

                <!-- Right-Aligned Navigation & Auth Actions -->
                <div class="flex items-center gap-7">
                    <nav class="hidden items-center gap-7 text-sm font-semibold text-slate-500 md:flex">
                        <a href="#open-roles" class="border-b-2 border-transparent pb-1 transition hover:text-brand-primary">
                            Open Positions
                        </a>
                        <a href="#why-us" class="border-b-2 border-transparent pb-1 transition hover:text-brand-primary">
                            Why Join Us
                        </a>
                        <a href="#hiring-process" class="border-b-2 border-transparent pb-1 transition hover:text-brand-primary">
                            Hiring Process
                        </a>
                    </nav>

                    <div class="hidden h-5 w-px bg-slate-200 md:block"></div>

                    <div class="flex items-center gap-3">
                        <template v-if="auth?.user">
                            <Link
                                :href="route('dashboard')"
                                class="rounded-full bg-brand-primary px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:brightness-110"
                            >
                                Go to Workspace
                            </Link>
                        </template>
                        <template v-else>
                            <Link
                                v-if="canLogin"
                                :href="route('login')"
                                class="rounded-full border border-slate-200 bg-slate-50 px-5 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-100"
                            >
                                Sign In
                            </Link>
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="rounded-full bg-brand-secondary px-5 py-2 text-xs font-bold text-brand-primary shadow-sm transition hover:brightness-105"
                            >
                                Create Account
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </header>

        <!-- Split Hero Section -->
        <section class="relative overflow-hidden bg-brand-primary text-white">
            <!-- Subtle decorative glow -->
            <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-brand-secondary/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-72 w-72 rounded-full bg-teal-400/10 blur-3xl"></div>

            <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-24">
                <!-- Left Copy -->
                <div class="lg:col-span-6 space-y-6">
                    <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Build your next chapter with <span class="text-brand-secondary">Talenvyra.</span>
                    </h1>

                    <p class="max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        Join a growing team driving meaningful impact across technology, operations, and business. Explore open positions and apply in minutes.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a
                            href="#open-roles"
                            class="inline-flex items-center gap-2 rounded-full bg-brand-secondary px-7 py-3.5 text-sm font-extrabold text-brand-primary shadow-lg transition hover:brightness-105"
                        >
                            <span>Explore Open Roles</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <Link
                            :href="auth?.user ? route('dashboard') : route('register')"
                            class="rounded-full border border-white/25 bg-white/5 px-7 py-3.5 text-sm font-bold text-white transition hover:bg-white/10"
                        >
                            {{ auth?.user ? 'Open Workspace' : 'Submit Your CV' }}
                        </Link>
                    </div>

                    <!-- Trust Strip -->
                    <div class="grid grid-cols-3 gap-6 border-t border-white/10 pt-8">
                        <div>
                            <div class="text-2xl font-black text-white">{{ featuredJobs.length || 'Multiple' }}</div>
                            <div class="text-xs font-medium text-slate-300">Open Positions</div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-white">Fast</div>
                            <div class="text-xs font-medium text-slate-300">Fair CV Review</div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-white">Hybrid</div>
                            <div class="text-xs font-medium text-slate-300">Jakarta &amp; Remote</div>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Image -->
                <div class="lg:col-span-6">
                    <div class="relative mx-auto max-w-lg lg:max-w-none">
                        <div class="overflow-hidden rounded-[2rem] border border-white/15 bg-gradient-to-br from-slate-800 to-brand-primary shadow-2xl">
                            <img
                                src="/images/hero-team.jpg"
                                alt="PT Talenvyra Sinergi Indonesia Team"
                                class="h-[360px] w-full object-cover sm:h-[420px]"
                                @error="$event.target.style.display = 'none'"
                            />
                        </div>

                        <!-- Floating Status Card -->
                        <div class="absolute -bottom-5 -left-4 hidden items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-800 shadow-xl sm:flex">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-extrabold text-brand-primary">Live Status Updates</div>
                                <div class="text-[11px] text-slate-500">Email notifications at every stage</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <main class="mx-auto max-w-7xl space-y-24 px-4 py-20 sm:px-6 lg:px-8">
            <!-- Open Positions -->
            <section id="open-roles" class="scroll-mt-24 space-y-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand-tertiary">Careers</span>
                        <h2 class="mt-1 text-3xl font-black tracking-tight text-brand-primary">
                            Current Open Positions
                        </h2>
                        <p class="mt-2 text-sm text-slate-500 sm:text-base">
                            Find a role that matches your strengths and apply directly online.
                        </p>
                    </div>
                    <Link
                        :href="auth?.user ? route('dashboard') : route('register')"
                        class="inline-flex items-center gap-1.5 text-sm font-bold text-brand-primary transition hover:text-brand-tertiary"
                    >
                        <span>{{ auth?.user ? 'View all in Career Portal' : 'Create account to apply' }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>

                <div v-if="featuredJobs.length" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="job in featuredJobs"
                        :key="job.id"
                        class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-primary/30 hover:shadow-md"
                    >
                        <div>
                            <div class="mb-4 flex items-center justify-between gap-2">
                                <span class="rounded-full bg-brand-primary/10 px-3 py-1 text-xs font-bold text-brand-primary">
                                    {{ job.department || 'General' }}
                                </span>
                                <span class="text-xs font-semibold text-slate-400">
                                    Min. {{ job.min_experience_years }} yrs
                                </span>
                            </div>

                            <h3 class="text-lg font-extrabold text-brand-primary">
                                {{ job.title }}
                            </h3>

                            <div class="mt-1.5 mb-3 flex items-center gap-1.5 text-xs font-medium text-slate-500">
                                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ job.location || 'Jakarta / Hybrid' }}</span>
                            </div>

                            <p class="mb-4 line-clamp-3 text-xs leading-relaxed text-slate-600">
                                {{ job.description }}
                            </p>

                            <div v-if="job.required_skills?.length" class="mb-6 flex flex-wrap gap-1.5">
                                <span
                                    v-for="skill in job.required_skills.slice(0, 4)"
                                    :key="skill"
                                    class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700"
                                >
                                    {{ skill }}
                                </span>
                            </div>
                        </div>

                        <Link
                            :href="auth?.user ? route('dashboard') : route('register')"
                            class="block w-full rounded-full bg-brand-secondary px-5 py-2.5 text-center text-xs font-extrabold text-brand-primary transition hover:brightness-105"
                        >
                            Apply Now
                        </Link>
                    </div>
                </div>

                <div v-else class="rounded-3xl border border-slate-200/80 bg-white p-12 text-center shadow-sm">
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-light text-brand-primary">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="text-base font-extrabold text-brand-primary">
                        New openings are published regularly
                    </p>
                    <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                        Create an account to stay updated and submit your CV as soon as new positions open.
                    </p>
                    <Link
                        :href="route('register')"
                        class="mt-5 inline-block rounded-full bg-brand-secondary px-6 py-2.5 text-xs font-extrabold text-brand-primary transition hover:brightness-105"
                    >
                        Create Applicant Account
                    </Link>
                </div>
            </section>

            <!-- Why Join Us -->
            <section id="why-us" class="scroll-mt-24 space-y-8">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-tertiary">Culture &amp; Values</span>
                    <h2 class="mt-1 text-3xl font-black tracking-tight text-brand-primary">
                        Why build your career with us
                    </h2>
                    <p class="mt-2 text-sm text-slate-500 sm:text-base">
                        We focus on clarity, collaboration, and growth—from your very first application.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-sm">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-brand-tertiary">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-brand-primary">Collaborative Team</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Work alongside supportive specialists who value ownership, clear communication, and shared success.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-sm">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-primary/10 text-brand-primary">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-brand-primary">Fast, Fair Selection</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Every CV is reviewed objectively against role requirements so strong candidates never get lost in the inbox.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-sm">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-brand-primary">Transparent Progress</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Track your application stage online anytime and receive email updates when you move forward.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Hiring Process -->
            <section id="hiring-process" class="scroll-mt-24 rounded-[2rem] bg-brand-primary p-8 text-white shadow-xl sm:p-12">
                <div class="mb-10 max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-secondary">How It Works</span>
                    <h2 class="mt-1 text-3xl font-black tracking-tight text-white">
                        Simple, straightforward hiring
                    </h2>
                    <p class="mt-2 text-sm text-slate-300">
                        Three clear steps from submitting your CV to joining the team.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                        <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-brand-secondary text-sm font-black text-brand-primary">
                            1
                        </div>
                        <h3 class="text-lg font-bold text-white">Apply Online</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">
                            Pick a position and upload your latest CV in PDF or DOCX format in under two minutes.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                        <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-brand-secondary text-sm font-black text-brand-primary">
                            2
                        </div>
                        <h3 class="text-lg font-bold text-white">Screening &amp; Interview</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">
                            Our hiring team evaluates your qualifications and invites shortlisted candidates for an interview.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                        <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-brand-secondary text-sm font-black text-brand-primary">
                            3
                        </div>
                        <h3 class="text-lg font-bold text-white">Offer &amp; Onboarding</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">
                            Successful candidates receive an official offer and a structured onboarding plan with the team.
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-white py-10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <div class="flex items-center gap-2.5">
                    <img src="/talenvyra_logo.png" alt="TALENVYRA" class="h-6 w-6 object-contain" />
                    <span class="font-bold text-brand-primary">TALENVYRA</span>
                    <span>• PT Talenvyra Sinergi Indonesia</span>
                </div>
                <div class="flex items-center gap-6 font-medium">
                    <a href="#open-roles" class="transition hover:text-brand-primary">Careers</a>
                    <Link v-if="canLogin" :href="route('login')" class="transition hover:text-brand-primary">Sign In</Link>
                    <Link v-if="canRegister" :href="route('register')" class="transition hover:text-brand-primary">Register</Link>
                </div>
            </div>
        </footer>
    </div>
</template>