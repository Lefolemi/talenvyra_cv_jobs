<script setup>
import { ref, computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();
const showingNavigationDropdown = ref(false);

const locale = computed(() => page.props.locale || 'en');
const translations = computed(() => page.props.translations || {});
const t = (key, fallback = key) => translations.value[key] ?? fallback;

const switchLocale = (lang) => {
    if (locale.value === lang) return;
    router.post(route('locale.switch', lang), {}, { preserveScroll: true });
};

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
    <div class="min-h-screen bg-brand-light font-sans text-slate-800 antialiased">
        <!-- Top Brand Navigation (Matches Official Site) -->
        <nav class="sticky top-0 z-30 border-b border-slate-200/80 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-20 items-center justify-between">
                    <!-- Brand Logo & Two-Tone Wordmark -->
                    <Link :href="homeRoute" class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center">
                            <ApplicationLogo class="h-full w-full" />
                        </div>
                        <span class="text-xl font-black tracking-wide">
                            <span class="text-brand-primary">TALEN</span><span class="text-brand-secondary">VYRA</span>
                        </span>
                    </Link>

                    <!-- Right-Aligned Navigation Links & User Menu -->
                    <div class="hidden sm:flex sm:items-center sm:gap-7">
                        <!-- HR Navigation Links -->
                        <template v-if="isHr">
                            <Link
                                :href="route('hr.dashboard')"
                                :class="route().current('hr.dashboard')
                                    ? 'border-b-2 border-brand-primary text-brand-primary'
                                    : 'border-b-2 border-transparent text-slate-500 hover:text-brand-primary'"
                                class="pb-1 text-sm font-semibold transition"
                            >
                                {{ t('nav.dashboard', 'Dashboard') }}
                            </Link>
                            <Link
                                :href="route('hr.screening')"
                                :class="route().current('hr.screening')
                                    ? 'border-b-2 border-brand-primary text-brand-primary'
                                    : 'border-b-2 border-transparent text-slate-500 hover:text-brand-primary'"
                                class="pb-1 text-sm font-semibold transition"
                            >
                                {{ t('nav.screening', 'AI CV Screening') }}
                            </Link>
                            <Link
                                :href="route('hr.talent-pool')"
                                :class="route().current('hr.talent-pool')
                                    ? 'border-b-2 border-brand-primary text-brand-primary'
                                    : 'border-b-2 border-transparent text-slate-500 hover:text-brand-primary'"
                                class="pb-1 text-sm font-semibold transition"
                            >
                                {{ t('nav.talent_pool', 'Talent Pool') }}
                            </Link>
                            <Link
                                :href="route('hr.reports')"
                                :class="route().current('hr.reports')
                                    ? 'border-b-2 border-brand-primary text-brand-primary'
                                    : 'border-b-2 border-transparent text-slate-500 hover:text-brand-primary'"
                                class="pb-1 text-sm font-semibold transition"
                            >
                                {{ t('nav.reports', 'Reports') }}
                            </Link>
                            <Link
                                :href="route('hr.team')"
                                :class="route().current('hr.team')
                                    ? 'border-b-2 border-brand-primary text-brand-primary'
                                    : 'border-b-2 border-transparent text-slate-500 hover:text-brand-primary'"
                                class="pb-1 text-sm font-semibold transition"
                            >
                                {{ t('nav.team', 'Team & Roles') }}
                            </Link>
                        </template>

                        <!-- Applicant Navigation Links -->
                        <template v-else>
                            <Link
                                :href="applicantJobsRoute"
                                :class="route().current('applicant.jobs') || route().current('applicant.dashboard') || route().current('dashboard')
                                    ? 'border-b-2 border-brand-primary text-brand-primary'
                                    : 'border-b-2 border-transparent text-slate-500 hover:text-brand-primary'"
                                class="pb-1 text-sm font-semibold transition"
                            >
                                {{ t('nav.jobs', 'Career Portal') }}
                            </Link>
                            <Link
                                :href="applicantApplicationsRoute"
                                :class="route().current('applicant.applications')
                                    ? 'border-b-2 border-brand-primary text-brand-primary'
                                    : 'border-b-2 border-transparent text-slate-500 hover:text-brand-primary'"
                                class="pb-1 text-sm font-semibold transition"
                            >
                                {{ t('nav.applications', 'My Applications') }}
                            </Link>
                        </template>

                        <!-- Divider -->
                        <div class="h-5 w-px bg-slate-200" />

                        <!-- Language Selector (EN | ID) -->
                        <div class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5 text-xs font-semibold">
                            <button
                                type="button"
                                @click="switchLocale('en')"
                                :class="locale === 'en' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                                class="rounded-md px-2 py-1 transition"
                            >
                                EN
                            </button>
                            <button
                                type="button"
                                @click="switchLocale('id')"
                                :class="locale === 'id' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                                class="rounded-md px-2 py-1 transition"
                            >
                                ID
                            </button>
                        </div>

                        <!-- User Dropdown -->
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-100 focus:outline-none"
                                >
                                    <span>{{ user?.name }}</span>
                                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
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
                                    {{ t('nav.profile', 'Profile Settings') }}
                                </DropdownLink>
                                <DropdownLink :href="route('logout')" method="post" as="button">
                                    {{ t('auth.logout', 'Log Out') }}
                                </DropdownLink>
                            </template>
                        </Dropdown>
                    </div>

                    <!-- Mobile Hamburger -->
                    <div class="-me-2 flex items-center sm:hidden">
                        <button
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="inline-flex items-center justify-center rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-brand-primary focus:outline-none"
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
            <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="border-t border-slate-200 bg-white sm:hidden">
                <div v-if="isHr" class="space-y-1 px-4 pb-3 pt-2">
                    <Link :href="route('hr.dashboard')" class="block rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-primary">
                        {{ t('nav.dashboard', 'Dashboard') }}
                    </Link>
                    <Link :href="route('hr.screening')" class="block rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-primary">
                        {{ t('nav.screening', 'AI CV Screening') }}
                    </Link>
                    <Link :href="route('hr.talent-pool')" class="block rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-primary">
                        {{ t('nav.talent_pool', 'Talent Pool') }}
                    </Link>
                    <Link :href="route('hr.reports')" class="block rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-primary">
                        {{ t('nav.reports', 'Reports') }}
                    </Link>
                    <Link :href="route('hr.team')" class="block rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-primary">
                        {{ t('nav.team', 'Team & Roles') }}
                    </Link>
                </div>
                <div v-else class="space-y-1 px-4 pb-3 pt-2">
                    <Link :href="applicantJobsRoute" class="block rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-primary">
                        {{ t('nav.jobs', 'Career Portal') }}
                    </Link>
                    <Link :href="applicantApplicationsRoute" class="block rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-primary">
                        {{ t('nav.applications', 'My Applications') }}
                    </Link>
                </div>

                <!-- Mobile Language Selector -->
                <div class="flex items-center justify-between border-t border-slate-200 px-4 py-3">
                    <span class="text-xs font-semibold text-slate-500">{{ t('common.language', 'Language') }}</span>
                    <div class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5 text-xs font-semibold">
                        <button
                            type="button"
                            @click="switchLocale('en')"
                            :class="locale === 'en' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                            class="rounded-md px-2.5 py-1 transition"
                        >
                            EN
                        </button>
                        <button
                            type="button"
                            @click="switchLocale('id')"
                            :class="locale === 'id' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                            class="rounded-md px-2.5 py-1 transition"
                        >
                            ID
                        </button>
                    </div>
                </div>

                <div class="border-t border-slate-200 pb-3 pt-3">
                    <div class="px-4">
                        <div class="text-sm font-bold text-brand-primary">{{ user?.name }}</div>
                        <div class="text-xs text-slate-500">{{ user?.email }}</div>
                    </div>
                    <div class="mt-3 space-y-1 px-2">
                        <ResponsiveNavLink :href="route('profile.edit')">
                            {{ t('nav.profile', 'Profile Settings') }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button">
                            {{ t('auth.logout', 'Log Out') }}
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