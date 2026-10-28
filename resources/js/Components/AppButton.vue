<script setup>
defineProps({
    variant: {
        type: String,
        default: 'primary', // 'primary' | 'secondary' | 'dark' | 'outline'
    },
    loading: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    type: {
        type: String,
        default: 'button',
    }
});

const variantClasses = {
    primary: 'bg-brand-secondary text-brand-primary font-bold hover:brightness-105 active:scale-[0.99]',
    secondary: 'bg-brand-tertiary text-white font-bold hover:brightness-105 active:scale-[0.99]',
    dark: 'bg-brand-primary text-white font-bold hover:bg-brand-dark active:scale-[0.99]',
    outline: 'bg-transparent border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100',
};
</script>

<template>
    <button
        :type="type"
        :disabled="disabled || loading"
        class="px-6 py-2.5 rounded-full text-sm transition duration-150 ease-in-out flex items-center justify-center gap-2 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
        :class="variantClasses[variant]"
    >
        <svg v-if="loading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <slot />
    </button>
</template>