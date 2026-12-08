<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    applications: { type: Array, default: () => [] },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);
</script>

<template>
    <Head title="My Applications - TALENVYRA" />

    <div class="min-h-screen bg-[#f4f7fb] font-sans text-slate-800 antialiased">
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
                        :href="route('applicant.jobs')"
                        class="rounded-xl bg-white px-4 py-2.5 text-xs font-extrabold text-[#0d254c] shadow-sm transition hover:bg-slate-100"
                    >
                        ← Browse Open Jobs
                    </Link>

                    <Link
                        :href="route('profile.edit')"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-white/5 text-xs font-bold text-white hover:bg-white/15"
                    >
                        {{ user?.name?.charAt(0)?.toUpperCase() || '?' }}
                    </Link>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-[#0d254c]">
                        My Applications ({{ applications.length }})
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Track your submitted CVs and live recruitment stages at PT Talenvyra Sinergi Indonesia
                    </p>
                </div>
            </div>

            <div v-if="applications.length" class="space-y-4">
                <div
                    v-for="app in applications"
                    :key="app.id"
                    class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm"
                >
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-slate-100 px-3 py-0.5 text-xs font-bold text-[#0d254c]">
                                {{ app.department }}
                            </span>
                            <span class="text-xs text-slate-400">
                                • {{ app.location }} • Applied {{ app.applied_at }} ({{ app.applied_ago }})
                            </span>
                        </div>

                        <h2 class="text-lg font-extrabold text-[#0d254c]">
                            {{ app.job_title }}
                        </h2>

                        <div v-if="app.matched_skills?.length" class="flex flex-wrap gap-1.5 pt-1">
                            <span
                                v-for="skill in app.matched_skills"
                                :key="skill"
                                class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700"
                            >
                                ✓ {{ skill }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                Current Stage
                            </div>
                            <div class="mt-1">
                                <StatusBadge :status="app.status_label" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="rounded-3xl border border-slate-200/80 bg-white p-12 text-center shadow-sm">
                <p class="text-sm font-bold text-[#0d254c]">You haven't applied to any roles yet.</p>
                <p class="mt-1 text-xs text-slate-500">
                    Explore open positions and submit your CV in seconds.
                </p>
                <Link
                    :href="route('applicant.jobs')"
                    class="mt-5 inline-block rounded-xl bg-[#74b82a] px-5 py-2.5 text-xs font-extrabold text-white shadow-sm hover:bg-[#65a322]"
                >
                    Explore Open Positions
                </Link>
            </div>
        </main>
    </div>
</template>