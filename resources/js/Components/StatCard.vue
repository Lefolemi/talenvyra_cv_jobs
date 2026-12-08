<script setup>
defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], required: true },
    accent: { type: String, default: 'text-slate-900' },
});
</script>

<template>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-medium text-slate-500">{{ label }}</p>
        <p :class="accent" class="mt-1 text-2xl font-extrabold">{{ value }}</p>
    </div>
</template>