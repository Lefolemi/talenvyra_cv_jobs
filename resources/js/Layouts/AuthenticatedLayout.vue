<script setup>
import { ref, computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const showingNavigationDropdown = ref(false);

const user = computed(() => page.props.auth?.user);
const isHr = computed(() => {
    if (route().current('hr.*')) return true;

    const rawRoles = [
        ...(Array.isArray(page.props.auth?.roles) ? page.props.auth.roles : []),
        ...(Array.isArray(user.value?.roles) ? user.value.roles.map((r) => r?.slug || r?.name || r) : []),
        user.value?.role,
    ].filter(Boolean);

    return rawRoles.some((r) => ['recruiter', 'hr', 'admin'].includes(String(r).toLowerCase()));
});

const applicantJobsRoute = computed(() => {
    if (route().has('applicant.jobs')) return route('applicant.jobs');
    if (route().has('applicant.dashboard')) return route('applicant.dashboard');
    return route('dashboard');
});

const applicantApplicationsRoute = computed(() => {
    if (route().has('applicant.applications')) return route('applicant.applications');
    return applicantJobsRoute.value;
});

const homeRoute = computed(() => {
    if (route().has('hr.dashboard') && isHr.value) return route('hr.dashboard');
    return applicantJobsRoute.value;
});
</script>

<template>
    <div class="min-h-screen bg-brand-light text-slate-800 font-sans antialiased">
        <!-- Top Brand Navigation -->
        <nav class="sticky top-0 z-30 bg-brand-primary text-white shadow-md">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-20 items-center justify-between">
                    <!-- Brand & Navigation -->
                    <div class="flex items-center gap-3">
                        <Link :href="homeRoute" class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 p-1.5">
                                <ApplicationLogo class="h-full w-full" />
                            </div>
                            <span class="text-2xl font-black tracking-wider text-white">TALENVYRA</span>
                        </Link>

                        <!-- HR Navigation Links -->
                        <div v-if="isHr" class="hidden sm:ms-8 sm:flex sm:items-center sm:space-x-2">
                            <Link
                                :href="route('hr.dashboard')"
                                :class="route().current('hr.dashboard')
                                    ? 'bg-white/15 text-white'
                                    : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                                class="rounded-full px-4 py-2 text-xs font-bold transition"
                            >
                                Dashboard
                            </Link>
                            <Link
                                :href="route('hr.screening')"
                                :class="route().current('hr.screening')
                                    ? 'bg-white/15 text-white'
                                    : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                                class="rounded-full px-4 py-2 text-xs font-bold transition"
                            >
                                AI CV Screening
                            </Link>
                            <Link
                                :href="route('hr.talent-pool')"
                                :class="route().current('hr.talent-pool')
                                    ? 'bg-white/15 text-white'
                                    : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                                class="rounded-full px-4 py-2 text-xs font-bold transition"
                            >
                                Talent Pool
                            </Link>
                            <Link
                                :href="route('hr.reports')"
                                :class="route().current('hr.reports')
                                    ? 'bg-white/15 text-white'
                                    : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                                class="rounded-full px-4 py-2 text-xs font-bold transition"
                            >
                                Reports
                            </Link>
                            <Link
                                :href="route('hr.team')"
                                :class="route().current('hr.team')
                                    ? 'bg-white/15 text-white'
                                    : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                                class="rounded-full px-4 py-2 text-xs font-bold transition"
                            >
                                Team &amp; Roles
                            </Link>
                        </div>

                        <!-- Applicant Navigation Links -->
                        <div v-else class="hidden sm:ms-8 sm:flex sm:items-center sm:space-x-2">
                            <Link
                                :href="applicantJobsRoute"
                                :class="route().current('applicant.jobs') || route().current('applicant.dashboard') || route().current('dashboard')
                                    ? 'bg-white/15 text-white'
                                    : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                                class="rounded-full px-4 py-2 text-xs font-bold transition"
                            >
                                Career Portal
                            </Link>
                            <Link
                                :href="applicantApplicationsRoute"
                                :class="route().current('applicant.applications')
                                    ? 'bg-white/15 text-white'
                                    : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                                class="rounded-full px-4 py-2 text-xs font-bold transition"
                            >
                                My Applications
                            </Link>
                        </div>
                    </div>

                    <!-- Right User Menu -->
                    <div class="hidden sm:ms-6 sm:flex sm:items-center gap-3">
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10 focus:outline-none"
                                >
                                    <span>{{ user?.name }}</span>
                                    <svg class="h-4 w-4 text-slate-300" viewBox="0 0 20 20" fill="currentColor">
                                        <path
                                            fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </button>
                            </template>

                            <template #content>
                                <DropdownLink :href="route('profile.edit')">
                                    Profile Settings
                                </DropdownLink>
                                <DropdownLink :href="route('logout')" method="post" as="button">
                                    Log Out
                                </DropdownLink>
                            </template>
                        </Dropdown>
                    </div>

                    <!-- Mobile Hamburger -->
                    <div class="-me-2 flex items-center sm:hidden">
                        <button
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="inline-flex items-center justify-center rounded-lg p-2 text-slate-200 transition hover:bg-white/10 hover:text-white focus:outline-none"
                        >
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path
                                    :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                                <path
                                    :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Responsive Menu -->
            <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="border-t border-white/10 bg-brand-primary sm:hidden">
                <div v-if="isHr" class="space-y-1 px-4 pb-3 pt-2">
                    <Link :href="route('hr.dashboard')" class="block rounded-xl px-3 py-2 text-sm font-bold text-white hover:bg-white/10">
                        Dashboard
                    </Link>
                    <Link :href="route('hr.screening')" class="block rounded-xl px-3 py-2 text-sm font-bold text-white hover:bg-white/10">
                        AI CV Screening
                    </Link>
                    <Link :href="route('hr.talent-pool')" class="block rounded-xl px-3 py-2 text-sm font-bold text-white hover:bg-white/10">
                        Talent Pool
                    </Link>
                    <Link :href="route('hr.reports')" class="block rounded-xl px-3 py-2 text-sm font-bold text-white hover:bg-white/10">
                        Reports
                    </Link>
                    <Link :href="route('hr.team')" class="block rounded-xl px-3 py-2 text-sm font-bold text-white hover:bg-white/10">
                        Team &amp; Roles
                    </Link>
                </div>
                <div v-else class="space-y-1 px-4 pb-3 pt-2">
                    <Link :href="applicantJobsRoute" class="block rounded-xl px-3 py-2 text-sm font-bold text-white hover:bg-white/10">
                        Career Portal
                    </Link>
                    <Link :href="applicantApplicationsRoute" class="block rounded-xl px-3 py-2 text-sm font-bold text-white hover:bg-white/10">
                        My Applications
                    </Link>
                </div>

                <div class="border-t border-white/10 pb-3 pt-3">
                    <div class="px-4">
                        <div class="text-sm font-bold text-white">{{ user?.name }}</div>
                        <div class="text-xs text-slate-300">{{ user?.email }}</div>
                    </div>
                    <div class="mt-3 space-y-1 px-2">
                        <ResponsiveNavLink :href="route('profile.edit')" class="!text-slate-200 hover:!bg-white/10">
                            Profile Settings
                        </ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button" class="!text-slate-200 hover:!bg-white/10">
                            Log Out
                        </ResponsiveNavLink>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <header v-if="$slots.header" class="border-b border-slate-200/80 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Global Flash Banners -->
        <div v-if="page.props.flash?.success || page.props.flash?.error" class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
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
        </div>

        <!-- Page Content -->
        <main>
            <slot />
        </main>
    </div>
</template>