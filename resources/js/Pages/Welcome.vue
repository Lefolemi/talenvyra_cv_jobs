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
    <Head title="TALENVYRA — AI Recruitment & CV Screening Platform" />

    <div class="min-h-screen bg-brand-light text-slate-800 font-sans antialiased selection:bg-brand-secondary selection:text-brand-primary">
        <!-- Top Navbar -->
        <header class="bg-brand-primary text-white sticky top-0 z-50 shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <!-- Official TALENVYRA Brand Logo & Name -->
                <Link href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full bg-white/10 p-1.5 flex items-center justify-center group-hover:bg-white/20 transition">
                        <img
                            src="/talenvyra_logo.png"
                            alt="TALENVYRA"
                            class="w-full h-full object-contain"
                        />
                    </div>
                    <span class="text-2xl font-black tracking-wider text-white">TALENVYRA</span>
                </Link>

                <!-- Navigation Controls -->
                <nav class="flex items-center gap-3">
                    <template v-if="auth?.user">
                        <Link
                            :href="route('dashboard')"
                            class="px-5 py-2.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            Go to Workspace
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            v-if="canLogin"
                            :href="route('login')"
                            class="px-5 py-2 rounded-full border border-white/20 text-white text-sm font-semibold hover:bg-white/10 transition"
                        >
                            Sign In
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="px-5 py-2.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            Create Account
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-24 space-y-24">
            <!-- Hero Section -->
            <section class="max-w-4xl">
                <div class="inline-flex items-center gap-2 rounded-full bg-brand-primary/5 border border-brand-primary/10 px-4 py-1.5 text-xs font-bold text-brand-primary mb-6">
                    <span>PT Talenvyra Sinergi Indonesia • Intelligent Talent Acquisition</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-brand-primary tracking-tight leading-[1.12] mb-6">
                    Hire the right talent faster.<br />
                    Screen every CV with precision.
                </h1>

                <p class="text-lg text-slate-600 leading-relaxed mb-8 max-w-2xl">
                    TALENVYRA pairs semantic AI resume analysis with structured hiring pipelines—helping applicants submit CVs effortlessly and enabling HR teams to rank, evaluate, and retain top candidates at scale.
                </p>

                <!-- Hero Call To Action Buttons -->
                <div class="flex flex-wrap gap-4 mb-14">
                    <Link
                        :href="auth?.user ? route('dashboard') : route('register')"
                        class="px-7 py-3.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm sm:text-base hover:brightness-105 transition shadow-sm"
                    >
                        {{ auth?.user ? 'Open Workspace' : 'Browse & Apply for Roles' }}
                    </Link>
                    <a
                        href="#open-roles"
                        class="px-7 py-3.5 rounded-full bg-white border border-slate-300 text-slate-800 font-bold text-sm sm:text-base hover:bg-slate-50 transition shadow-sm"
                    >
                        View Open Positions
                    </a>
                </div>

                <!-- Hero Highlights -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80">
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-tertiary block mb-2">
                            For Candidates
                        </span>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Explore open vacancies, submit your PDF or DOCX resume in seconds, and track your real-time application stage.
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80">
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-primary block mb-2">
                            AI Batch Screening
                        </span>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Automatically extract skills, experience years, and 768-dimensional semantic similarity scores across hundreds of CVs.
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 block mb-2">
                            Reusable Talent Pool
                        </span>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Archive strong past applicants and re-score them against newly opened positions with a single click.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Live Open Roles Preview -->
            <section id="open-roles" class="space-y-8 scroll-mt-24">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-primary tracking-tight mb-2">
                            Current Open Positions
                        </h2>
                        <p class="text-slate-500 text-sm sm:text-base">
                            Explore active vacancies at PT Talenvyra Sinergi Indonesia and apply directly with your CV.
                        </p>
                    </div>
                    <Link
                        :href="auth?.user ? route('dashboard') : route('register')"
                        class="text-sm font-bold text-brand-primary hover:underline"
                    >
                        {{ auth?.user ? 'Go to Career Portal →' : 'Sign up to apply →' }}
                    </Link>
                </div>

                <div v-if="featuredJobs.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="job in featuredJobs"
                        :key="job.id"
                        class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:border-brand-primary/30 transition"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="rounded-full bg-brand-primary/10 px-3 py-1 text-xs font-bold text-brand-primary">
                                    {{ job.department || 'General' }}
                                </span>
                                <span class="text-xs font-semibold text-slate-400">
                                    Min {{ job.min_experience_years }} yrs exp
                                </span>
                            </div>

                            <h3 class="text-lg font-extrabold text-brand-primary mb-1">
                                {{ job.title }}
                            </h3>
                            <p class="text-xs font-medium text-slate-500 mb-3">
                                {{ job.location || 'Jakarta / Remote' }}
                            </p>
                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed mb-4">
                                {{ job.description }}
                            </p>

                            <div v-if="job.required_skills?.length" class="flex flex-wrap gap-1.5 mb-6">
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
                            class="w-full text-center px-5 py-2.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-xs hover:brightness-105 transition"
                        >
                            Apply for this Role
                        </Link>
                    </div>
                </div>

                <div v-else class="bg-white rounded-3xl p-10 border border-slate-200/80 text-center space-y-3">
                    <p class="text-sm font-bold text-brand-primary">
                        New openings are published regularly
                    </p>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Create an applicant account to view active listings as soon as HR publishes them and submit your CV.
                    </p>
                    <div class="pt-2">
                        <Link
                            :href="route('register')"
                            class="inline-block px-6 py-2.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-xs hover:brightness-105 transition"
                        >
                            Create Applicant Account
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Two Clear Paths Section -->
            <section class="space-y-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-primary tracking-tight mb-2">
                        Built for both sides of hiring
                    </h2>
                    <p class="text-slate-500 text-sm sm:text-base">
                        One unified recruitment workspace tailored to each role's exact workflow.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
                    <!-- Applicant Path Card -->
                    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-brand-tertiary flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-brand-primary">Candidate Portal</h3>
                                    <p class="text-xs text-slate-500">Fast CV submission and transparent status tracking.</p>
                                </div>
                            </div>

                            <ul class="space-y-4 my-8 text-sm text-slate-600">
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 text-brand-tertiary font-bold">✓</span>
                                    <span>Filter active roles by department, location, and required skills.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 text-brand-tertiary font-bold">✓</span>
                                    <span>Upload your resume in PDF or DOCX format directly to the role.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 text-brand-tertiary font-bold">✓</span>
                                    <span>Monitor your application progress from submission to final decision.</span>
                                </li>
                            </ul>
                        </div>

                        <Link
                            :href="route('register')"
                            class="inline-block w-fit px-6 py-3 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            Get Started as Applicant
                        </Link>
                    </div>

                    <!-- HR Teams Path Card -->
                    <div class="bg-brand-primary text-white rounded-3xl p-8 shadow-xl flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-2xl bg-white/10 text-brand-secondary flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-white">HR Recruitment Command</h3>
                                    <p class="text-xs text-slate-300">Semantic ranking, batch screening, and talent retention.</p>
                                </div>
                            </div>

                            <ul class="space-y-4 my-8 text-sm text-slate-200">
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 text-brand-secondary font-bold">✓</span>
                                    <span>Publish job requisitions with automatic MPNet vector embedding.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 text-brand-secondary font-bold">✓</span>
                                    <span>Run batch AI screening across incoming CVs with hybrid skill & experience scoring.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 text-brand-secondary font-bold">✓</span>
                                    <span>Find k-NN lookalike profiles and re-assign archived Talent Pool CVs to new roles.</span>
                                </li>
                            </ul>
                        </div>

                        <Link
                            :href="route('login')"
                            class="inline-block w-fit px-6 py-3 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            Sign In to HR Workspace
                        </Link>
                    </div>
                </div>
            </section>

            <!-- How TALENVYRA Works -->
            <section class="space-y-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-primary tracking-tight mb-2">
                        End-to-end recruitment workflow
                    </h2>
                    <p class="text-slate-500 text-sm sm:text-base">
                        From job publication to AI-assisted shortlisting and talent pool reuse.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                        <div class="w-10 h-10 rounded-full bg-brand-secondary/30 text-brand-primary text-sm font-black flex items-center justify-center">
                            1
                        </div>
                        <h3 class="text-lg font-bold text-brand-primary">Publish & Apply</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            HR publishes open vacancies while candidates discover roles and submit their PDF or DOCX CVs directly online.
                        </p>
                    </div>

                    <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                        <div class="w-10 h-10 rounded-full bg-brand-secondary/30 text-brand-primary text-sm font-black flex items-center justify-center">
                            2
                        </div>
                        <h3 class="text-lg font-bold text-brand-primary">Batch AI Screening</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Local MPNet embeddings and rule-based skill/experience checks score and rank every applicant without external API costs.
                        </p>
                    </div>

                    <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                        <div class="w-10 h-10 rounded-full bg-brand-secondary/30 text-brand-primary text-sm font-black flex items-center justify-center">
                            3
                        </div>
                        <h3 class="text-lg font-bold text-brand-primary">Decide & Retain Talent</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Accept top candidates into your team or archive rejected profiles in the Talent Pool for instant reuse on future roles.
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-white py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <div class="flex items-center gap-2.5">
                    <img src="/talenvyra_logo.png" alt="TALENVYRA" class="w-5 h-5 object-contain" />
                    <span class="font-bold text-brand-primary">TALENVYRA</span>
                    <span>• PT Talenvyra Sinergi Indonesia</span>
                </div>
                <div class="flex items-center gap-6">
                    <Link v-if="canLogin" :href="route('login')" class="hover:text-brand-primary transition">Sign In</Link>
                    <Link v-if="canRegister" :href="route('register')" class="hover:text-brand-primary transition">Register</Link>
                </div>
            </div>
        </footer>
    </div>
</template>