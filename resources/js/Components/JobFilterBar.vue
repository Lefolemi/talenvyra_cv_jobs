<script setup>
import { computed } from 'vue';

const props = defineProps({
    activeTab: { type: String, default: 'all' }, // 'all' | 'saved'
    totalCount: { type: Number, default: 0 },
    savedCount: { type: Number, default: 0 },
    search: { type: String, default: '' },
    department: { type: String, default: '' },
    location: { type: String, default: '' },
    workType: { type: String, default: '' },
    sortBy: { type: String, default: 'newest' },
    departments: { type: Array, default: () => [] },
    locations: { type: Array, default: () => [] },
});

const emit = defineEmits([
    'update:activeTab',
    'update:search',
    'update:department',
    'update:location',
    'update:workType',
    'update:sortBy',
    'reset',
]);

const workTypes = ['Full-Time', 'Contract', 'Remote', 'Onsite'];

const activeFilterChips = computed(() => {
    const chips = [];
    if (props.search.trim()) {
        chips.push({ key: 'search', label: `Keyword: "${props.search.trim()}"` });
    }
    if (props.department) {
        chips.push({ key: 'department', label: `Department: ${props.department}` });
    }
    if (props.location) {
        chips.push({ key: 'location', label: `Location: ${props.location}` });
    }
    if (props.workType) {
        chips.push({ key: 'workType', label: `Type: ${props.workType}` });
    }
    return chips;
});

const removeChip = (key) => {
    if (key === 'search') emit('update:search', '');
    if (key === 'department') emit('update:department', '');
    if (key === 'location') emit('update:location', '');
    if (key === 'workType') emit('update:workType', '');
};
</script>

<template>
    <section class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-4">
        <!-- Top Row: Segmented View Tabs + Sort -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div class="inline-flex rounded-2xl bg-slate-100 p-1">
                <button
                    type="button"
                    @click="emit('update:activeTab', 'all')"
                    :class="
                        activeTab === 'all'
                            ? 'bg-white text-brand-primary shadow-sm'
                            : 'text-slate-600 hover:text-brand-primary'
                    "
                    class="flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-extrabold transition"
                >
                    <span>All Open Positions</span>
                    <span
                        :class="
                            activeTab === 'all'
                                ? 'bg-brand-primary text-white'
                                : 'bg-slate-200/80 text-slate-600'
                        "
                        class="rounded-full px-2 py-0.5 text-[11px] font-black"
                    >
                        {{ totalCount }}
                    </span>
                </button>

                <button
                    type="button"
                    @click="emit('update:activeTab', 'saved')"
                    :class="
                        activeTab === 'saved'
                            ? 'bg-white text-brand-primary shadow-sm'
                            : 'text-slate-600 hover:text-brand-primary'
                    "
                    class="flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-extrabold transition"
                >
                    <svg
                        class="h-3.5 w-3.5"
                        :class="savedCount > 0 ? 'text-brand-secondary' : 'text-slate-400'"
                        :fill="savedCount > 0 ? 'currentColor' : 'none'"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"
                        />
                    </svg>
                    <span>Saved Jobs</span>
                    <span
                        :class="
                            activeTab === 'saved'
                                ? 'bg-brand-secondary text-white'
                                : 'bg-slate-200/80 text-slate-600'
                        "
                        class="rounded-full px-2 py-0.5 text-[11px] font-black"
                    >
                        {{ savedCount }}
                    </span>
                </button>
            </div>

            <!-- Sort Selector -->
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-400">Sort by:</span>
                <select
                    :value="sortBy"
                    @change="emit('update:sortBy', $event.target.value)"
                    class="rounded-xl border-slate-200 bg-slate-50/70 py-2 pl-3 pr-8 text-xs font-bold text-brand-primary focus:border-brand-primary focus:bg-white focus:ring-brand-primary"
                >
                    <option value="newest">Newest First</option>
                    <option value="exp_asc">Lowest Experience</option>
                    <option value="title_asc">Title (A–Z)</option>
                </select>
            </div>
        </div>

        <!-- Middle Row: Search & Clean Dropdown Filters -->
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <!-- Keyword Search -->
            <div class="relative lg:col-span-5">
                <svg
                    class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"
                    />
                </svg>
                <input
                    :value="search"
                    @input="emit('update:search', $event.target.value)"
                    type="text"
                    placeholder="Search role title, skill, or keyword..."
                    class="w-full rounded-xl border-slate-200 bg-slate-50/60 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-800 placeholder-slate-400 focus:border-brand-primary focus:bg-white focus:ring-brand-primary"
                />
            </div>

            <!-- Department Dropdown -->
            <div class="lg:col-span-3">
                <select
                    :value="department"
                    @change="emit('update:department', $event.target.value)"
                    class="w-full rounded-xl border-slate-200 bg-white py-2.5 pl-3.5 pr-9 text-xs font-semibold text-slate-700 focus:border-brand-primary focus:ring-brand-primary"
                >
                    <option value="">All Departments</option>
                    <option v-for="dept in departments" :key="dept" :value="dept">
                        {{ dept }}
                    </option>
                </select>
            </div>

            <!-- Location Dropdown -->
            <div class="lg:col-span-2">
                <select
                    :value="location"
                    @change="emit('update:location', $event.target.value)"
                    class="w-full rounded-xl border-slate-200 bg-white py-2.5 pl-3.5 pr-9 text-xs font-semibold text-slate-700 focus:border-brand-primary focus:ring-brand-primary"
                >
                    <option value="">All Locations</option>
                    <option v-for="loc in locations" :key="loc" :value="loc">
                        {{ loc }}
                    </option>
                </select>
            </div>

            <!-- Work Type Dropdown -->
            <div class="lg:col-span-2">
                <select
                    :value="workType"
                    @change="emit('update:workType', $event.target.value)"
                    class="w-full rounded-xl border-slate-200 bg-white py-2.5 pl-3.5 pr-9 text-xs font-semibold text-slate-700 focus:border-brand-primary focus:ring-brand-primary"
                >
                    <option value="">All Work Types</option>
                    <option v-for="type in workTypes" :key="type" :value="type">
                        {{ type }}
                    </option>
                </select>
            </div>
        </div>

        <!-- Bottom Row: Active Filter Chips (Only visible when filtering) -->
        <div v-if="activeFilterChips.length" class="flex flex-wrap items-center gap-2 pt-1">
            <span class="text-[11px] font-semibold text-slate-400">Active filters:</span>

            <button
                v-for="chip in activeFilterChips"
                :key="chip.key"
                type="button"
                @click="removeChip(chip.key)"
                class="inline-flex items-center gap-1.5 rounded-full bg-brand-primary/10 px-3 py-1 text-xs font-bold text-brand-primary transition hover:bg-brand-primary/20"
            >
                <span>{{ chip.label }}</span>
                <span class="text-sm leading-none">&times;</span>
            </button>

            <button
                type="button"
                @click="emit('reset')"
                class="ml-1 text-xs font-bold text-slate-500 underline-offset-2 hover:text-brand-primary hover:underline"
            >
                Clear all
            </button>
        </div>
    </section>
</template>