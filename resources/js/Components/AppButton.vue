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
    },
});

const variantClasses = {
    primary: 'bg-emerald-600 text-white font-bold hover:bg-emerald-700 active:scale-[0.99] focus:ring-emerald-500',
    secondary: 'bg-brand-tertiary text-white font-bold hover:brightness-110 active:scale-[0.99] focus:ring-brand-tertiary',
    dark: 'bg-brand-primary text-white font-bold hover:brightness-110 active:scale-[0.99] focus:ring-brand-primary',
    outline: 'bg-white border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 active:scale-[0.99] focus:ring-slate-300',
};
</script>

<template>
    <button
        :type="type"
        :disabled="disabled || loading"
        class="inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-sm shadow-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-50"
        :class="variantClasses[variant]"
    >
        <svg v-if="loading" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <slot />
    </button>
</template>