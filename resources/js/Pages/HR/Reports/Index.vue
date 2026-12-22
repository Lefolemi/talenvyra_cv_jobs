<script setup>
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import {
    FileBarChart2,
    Upload,
    Download,
    Printer,
    Filter,
    RotateCcw,
    FileSpreadsheet,
} from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatCard from '@/Components/StatCard.vue';
import AppButton from '@/Components/AppButton.vue';

const props = defineProps({
    applications: { type: Array, default: () => [] },
    jobs: { type: Array, default: () => [] },
    summary: { type: Object, default: () => ({ total: 0, screened: 0, hired: 0, rejected: 0, avg_score: 0 }) },
    statuses: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const dateFrom = ref(props.filters.date_from || '');
const dateTo = ref(props.filters.date_to || '');
const jobId = ref(props.filters.job_id || '');
const status = ref(props.filters.status || 'all');

const isImporting = ref(false);
const fileInput = ref(null);

const queryParams = computed(() => {
    const params = {};
    if (dateFrom.value) params.date_from = dateFrom.value;
    if (dateTo.value) params.date_to = dateTo.value;
    if (jobId.value) params.job_id = jobId.value;
    if (status.value && status.value !== 'all') params.status = status.value;
    return params;
});

const applyFilters = () => {
    router.get(route('hr.reports'), queryParams.value, {
        preserveState: true,
        preserveScroll: true,
    });
};

const resetFilters = () => {
    dateFrom.value = '';
    dateTo.value = '';
    jobId.value = '';
    status.value = 'all';
    applyFilters();
};

const exportCsvUrl = computed(() => route('hr.reports.export.csv', queryParams.value));
const exportPdfUrl = computed(() => route('hr.reports.export.pdf', queryParams.value));

const handleImportCsv = (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('csv_file', file);

    isImporting.value = true;
    router.post(route('hr.reports.import'), formData, {
        forceFormData: true,
        onFinish: () => {
            isImporting.value = false;
            if (fileInput.value) fileInput.value.value = '';
        },
    });
};
</script>

<template>
    <Head title="Reports & Exports - TALENVYRA" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="inline-flex items-center gap-2.5 text-2xl font-black tracking-tight text-brand-primary">
                        <FileBarChart2 class="h-6 w-6 text-brand-primary" />
                        <span>Recruitment Reports</span>
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Filtered application records, CSV/PDF exports, and historical CSV import.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <input
                        ref="fileInput"
                        type="file"
                        accept=".csv,.txt"
                        class="hidden"
                        @change="handleImportCsv"
                    />
                    <AppButton
                        variant="secondary"
                        :disabled="isImporting"
                        @click="fileInput?.click()"
                        class="inline-flex items-center gap-1.5"
                    >
                        <Upload class="h-3.5 w-3.5" />
                        <span>{{ isImporting ? 'Importing...' : 'Import CSV' }}</span>
                    </AppButton>
                    <a
                        :href="exportCsvUrl"
                        class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-brand-primary shadow-sm transition hover:bg-slate-50"
                    >
                        <Download class="h-3.5 w-3.5" />
                        <span>Export CSV</span>
                    </a>
                    <a
                        :href="exportPdfUrl"
                        target="_blank"
                        class="inline-flex items-center gap-1.5 rounded-full bg-brand-primary px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:brightness-110"
                    >
                        <Printer class="h-3.5 w-3.5" />
                        <span>Print / PDF</span>
                    </a>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- KPI Summary -->
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
                    <StatCard label="Total Applications" :value="summary.total" />
                    <StatCard label="Evaluated" :value="summary.screened" />
                    <StatCard label="Avg Match Score" :value="`${summary.avg_score}%`" />
                    <StatCard label="Accepted / Hired" :value="summary.hired" accent="text-emerald-600" />
                    <StatCard label="Rejected / Archived" :value="summary.rejected" accent="text-rose-600" />
                </div>

                <!-- Filters Bar -->
                <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-5">
                        <div>
                            <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-500">From Date</label>
                            <input
                                v-model="dateFrom"
                                type="date"
                                class="w-full rounded-xl border-slate-300 text-xs focus:border-brand-primary focus:ring-brand-primary"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-500">To Date</label>
                            <input
                                v-model="dateTo"
                                type="date"
                                class="w-full rounded-xl border-slate-300 text-xs focus:border-brand-primary focus:ring-brand-primary"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Job Position</label>
                            <select
                                v-model="jobId"
                                class="w-full rounded-xl border-slate-300 text-xs focus:border-brand-primary focus:ring-brand-primary"
                            >
                                <option value="">All Positions</option>
                                <option v-for="job in jobs" :key="job.id" :value="job.id">
                                    {{ job.title }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Status</label>
                            <select
                                v-model="status"
                                class="w-full rounded-xl border-slate-300 text-xs focus:border-brand-primary focus:ring-brand-primary"
                            >
                                <option value="all">All Statuses</option>
                                <option v-for="st in statuses" :key="st.value" :value="st.value">
                                    {{ st.label }}
                                </option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button
                                @click="applyFilters"
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-brand-secondary px-4 py-2 text-xs font-bold text-brand-primary transition hover:brightness-105"
                            >
                                <Filter class="h-3.5 w-3.5" />
                                <span>Filter</span>
                            </button>
                            <button
                                @click="resetFilters"
                                title="Reset filters"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                            >
                                <RotateCcw class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Ledger Table -->
                <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-brand-light/60 px-6 py-4">
                        <h2 class="inline-flex items-center gap-2 text-base font-bold text-brand-primary">
                            <FileSpreadsheet class="h-4 w-4" />
                            <span>Application Ledger</span>
                        </h2>
                        <p class="text-xs text-slate-500">
                            Showing {{ applications.length }} recorded application record(s).
                        </p>
                    </div>

                    <div v-if="applications.length" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-3.5 text-left">ID</th>
                                    <th class="px-5 py-3.5 text-left">Candidate</th>
                                    <th class="px-5 py-3.5 text-left">Position</th>
                                    <th class="px-5 py-3.5 text-center">Match %</th>
                                    <th class="px-5 py-3.5 text-center">Exp</th>
                                    <th class="px-5 py-3.5 text-left">Status</th>
                                    <th class="px-5 py-3.5 text-left">Applied</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <tr v-for="row in applications" :key="row.id" class="transition hover:bg-slate-50/80">
                                    <td class="px-5 py-3.5 text-xs font-bold text-slate-500">#{{ row.id }}</td>
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900">{{ row.candidate_name }}</div>
                                        <div class="text-xs text-slate-500">{{ row.candidate_email }}</div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="font-semibold text-slate-800">{{ row.job_title }}</div>
                                        <div class="text-xs text-slate-500">{{ row.department }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 text-center font-bold text-brand-primary">
                                        {{ row.match_score }}%
                                    </td>
                                    <td class="px-5 py-3.5 text-center text-xs text-slate-600">
                                        {{ row.experience_years }} yrs
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">
                                            {{ row.status_label }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-slate-500">{{ row.applied_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="p-12 text-center text-xs text-slate-500">
                        No records match the selected report filters.
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>