<script setup>
import { ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatCard from '@/Components/StatCard.vue';

const props = defineProps({
    users: { type: Array, default: () => [] },
    roles: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ total_users: 0, hr_count: 0, applicant_count: 0 }) },
    filters: { type: Object, default: () => ({ search: '', role: 'all' }) },
});

const search = ref(props.filters.search || '');
const roleFilter = ref(props.filters.role || 'all');
const updatingUserId = ref(null);

let searchTimer = null;
watch([search, roleFilter], () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get(
            route('hr.team'),
            {
                search: search.value || undefined,
                role: roleFilter.value !== 'all' ? roleFilter.value : undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true }
        );
    }, 250);
});

const isHrRole = (name) => ['recruiter', 'admin'].includes(name);

const changeRole = (user, newRoleName) => {
    if (updatingUserId.value) return;
    updatingUserId.value = user.id;

    router.patch(
        route('hr.team.update-role', user.id),
        { role_name: newRoleName },
        {
            preserveScroll: true,
            onFinish: () => {
                updatingUserId.value = null;
            },
        }
    );
};
</script>

<template>
    <Head title="Team & Roles - TALENVYRA" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-brand-primary tracking-tight">
                        Team &amp; Role Management
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Appoint HRD / Recruiters or manage account access levels across TALENVYRA.
                    </p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- KPI Strip -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <StatCard label="Total Registered Users" :value="stats.total_users" />
                    <StatCard
                        label="Active HR / Recruiters"
                        :value="stats.hr_count"
                        accent="text-brand-secondary"
                    />
                    <StatCard label="Applicants" :value="stats.applicant_count" />
                </div>

                <!-- Users Table Card -->
                <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-brand-light/60 px-6 py-4">
                        <div>
                            <h2 class="text-base font-bold text-brand-primary">
                                Directory &amp; Permissions
                            </h2>
                            <p class="text-xs text-slate-500">
                                Showing {{ users.length }} account(s)
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search name or email..."
                                class="w-60 rounded-xl border-slate-300 bg-white py-2 px-3 text-xs text-slate-800 shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                            />
                            <select
                                v-model="roleFilter"
                                class="rounded-xl border-slate-300 bg-white py-2 pl-3 pr-8 text-xs font-semibold text-slate-700 shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                            >
                                <option value="all">All Roles</option>
                                <option
                                    v-for="r in roles"
                                    :key="r.id"
                                    :value="r.name"
                                >
                                    {{ r.label }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div v-if="users.length" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-6 py-3.5 text-left">User</th>
                                    <th class="px-6 py-3.5 text-left">Current Role</th>
                                    <th class="px-6 py-3.5 text-left">Joined</th>
                                    <th class="px-6 py-3.5 text-right">Assign Role</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <tr
                                    v-for="user in users"
                                    :key="user.id"
                                    class="hover:bg-slate-50/80 transition"
                                >
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-900">{{ user.name }}</span>
                                            <span
                                                v-if="user.is_self"
                                                class="rounded-full bg-brand-primary/10 px-2 py-0.5 text-[10px] font-bold text-brand-primary"
                                            >
                                                You
                                            </span>
                                        </div>
                                        <div class="text-xs text-slate-500">{{ user.email }}</div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span
                                            :class="
                                                isHrRole(user.role_name)
                                                    ? 'bg-brand-secondary/20 text-brand-primary border border-brand-secondary/40'
                                                    : 'bg-slate-100 text-slate-600 border border-slate-200'
                                            "
                                            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold"
                                        >
                                            {{ user.role_label }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-xs text-slate-500">
                                        {{ user.joined_at }}
                                    </td>

                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <select
                                            :value="user.role_name"
                                            :disabled="updatingUserId === user.id || user.is_self"
                                            @change="changeRole(user, $event.target.value)"
                                            class="rounded-xl border-slate-300 py-1.5 pl-3 pr-8 text-xs font-semibold text-slate-700 shadow-sm focus:border-brand-primary focus:ring-brand-primary disabled:opacity-50"
                                        >
                                            <option
                                                v-for="r in roles"
                                                :key="r.id"
                                                :value="r.name"
                                            >
                                                {{ r.label }}
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="p-12 text-center text-xs text-slate-500">
                        No users match your search or filter.
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>