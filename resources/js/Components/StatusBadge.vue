<script setup>
const props = defineProps({
    status: {
        type: String,
        required: true, // 'new' | 'screening' | 'interview' | 'hired' | 'rejected'
    }
});

const statusMap = {
    new: { label: 'New Applicant', bg: 'bg-blue-100 text-blue-800 border-blue-200' },
    screening: { label: 'In Review', bg: 'bg-amber-100 text-amber-800 border-amber-200' },
    interview: { label: 'Interviewing', bg: 'bg-purple-100 text-purple-800 border-purple-200' },
    hired: { label: 'Hired', bg: 'bg-emerald-100 text-emerald-800 border-emerald-200' },
    rejected: { label: 'Rejected', bg: 'bg-rose-100 text-rose-800 border-rose-200' },
};
</script>

<template>
    <span 
        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border"
        :class="statusMap[props.status]?.bg || 'bg-slate-100 text-slate-700 border-slate-200'"
    >
        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
        {{ statusMap[props.status]?.label || props.status }}
    </span>
</template>