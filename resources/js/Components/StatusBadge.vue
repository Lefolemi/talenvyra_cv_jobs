<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
        required: true, // 'new' | 'screening' | 'hired' | 'rejected' | '85%'
    },
});

const page = usePage();
const t = (key) => page.props.translations?.[key] || key;

const statusMap = {
    new: { label: 'New Applicant', bg: 'bg-blue-100 text-blue-800 border-blue-200' },
    screening: { label: 'In Review', bg: 'bg-amber-100 text-amber-800 border-amber-200' },
    hired: { label: 'Accepted', bg: 'bg-emerald-100 text-emerald-800 border-emerald-200' },
    accepted: { label: 'Accepted', bg: 'bg-emerald-100 text-emerald-800 border-emerald-200' },
    rejected: { label: 'Rejected', bg: 'bg-rose-100 text-rose-800 border-rose-200' },
};

const resolved = computed(() => {
    const key = String(props.status || '').toLowerCase();
    return statusMap[key] || {
        label: props.status,
        bg: 'bg-slate-100 text-slate-700 border-slate-200',
    };
});
</script>

<template>
    <span
        class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full border px-3 py-1 text-xs font-semibold"
        :class="resolved.bg"
    >
        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
        {{ t(resolved.label) }}
    </span>
</template>