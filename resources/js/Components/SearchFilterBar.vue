<script setup>
defineProps({
    search: { type: String, default: '' },
    status: { type: String, default: 'all' },
    minScore: { type: [Number, String], default: 0 },
    statuses: { type: Array, default: () => [] },
    placeholder: { type: String, default: 'Search name, email, or skill...' },
    showScoreSlider: { type: Boolean, default: true },
});

const emit = defineEmits(['update:search', 'update:status', 'update:minScore']);
</script>

<template>
    <div class="flex flex-wrap items-center gap-3">
        <div class="relative">
            <input
                :value="search"
                @input="emit('update:search', $event.target.value)"
                type="text"
                :placeholder="placeholder"
                class="w-56 rounded-lg border-slate-300 pl-3 pr-8 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            />
            <button
                v-if="search"
                @click="emit('update:search', '')"
                type="button"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs text-slate-400 hover:text-slate-700"
            >
                ✕
            </button>
        </div>

        <select
            v-if="statuses.length"
            :value="status"
            @change="emit('update:status', $event.target.value)"
            class="rounded-lg border-slate-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
            <option value="all">All Stages</option>
            <option v-for="st in statuses" :key="st.value" :value="st.value">
                {{ st.label }}
            </option>
        </select>

        <div
            v-if="showScoreSlider"
            class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs"
        >
            <span class="text-slate-500">Min Score:</span>
            <input
                :value="minScore"
                @input="emit('update:minScore', Number($event.target.value))"
                type="range"
                min="0"
                max="90"
                step="5"
                class="w-20 accent-indigo-600"
            />
            <span class="w-8 font-bold text-indigo-600">{{ minScore }}%</span>
        </div>
    </div>
</template>