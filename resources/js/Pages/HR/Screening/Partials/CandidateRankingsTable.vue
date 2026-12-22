<script setup>
import { Check, Download, Eye, Users, X } from 'lucide-vue-next';
import AppButton from '@/Components/AppButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import SearchFilterBar from '@/Components/SearchFilterBar.vue';

const props = defineProps({
    candidates: { type: Array, default: () => [] },
    totalCount: { type: Number, default: 0 },
    pendingCount: { type: Number, default: 0 },
    statuses: { type: Array, default: () => [] },
    search: { type: String, default: '' },
    status: { type: String, default: 'all' },
    minScore: { type: [Number, String], default: 0 },
});

const emit = defineEmits([
    'update:search',
    'update:status',
    'update:minScore',
    'update-status',
    'inspect',
]);
</script>

<template>
    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
        <!-- Header & Filter Bar -->
        <div
            class="flex flex-col gap-4 border-b border-slate-200 bg-slate-50/60 px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between"
        >
            <div>
                <h3 class="inline-flex items-center gap-2 text-base font-bold text-brand-primary">
                    <Users class="h-4 w-4" />
                    <span>Candidate Rankings</span>
                </h3>
                <p class="text-xs text-slate-500">
                    Showing {{ candidates.length }} of {{ totalCount }} profiles ({{ pendingCount }} pending review)
                </p>
            </div>
            <SearchFilterBar
                :search="search"
                :status="status"
                :minScore="minScore"
                :statuses="statuses"
                @update:search="emit('update:search', $event)"
                @update:status="emit('update:status', $event)"
                @update:minScore="emit('update:minScore', $event)"
            />
        </div>

        <template v-if="candidates.length">
            <!-- Mobile & Tablet Stacked Cards (hidden on lg+) -->
            <div class="divide-y divide-slate-100 lg:hidden">
                <div
                    v-for="(c, idx) in candidates"
                    :key="`mobile-${c.id}`"
                    class="space-y-4 p-5"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-extrabold text-slate-400">#{{ idx + 1 }}</span>
                                <h4 class="truncate text-sm font-bold text-slate-900">
                                    {{ c.candidate_name }}
                                </h4>
                            </div>
                            <p class="truncate text-xs text-slate-500">{{ c.candidate_email }}</p>
                            <a
                                v-if="c.has_resume"
                                :href="route('hr.applications.resume', c.id)"
                                target="_blank"
                                class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:underline"
                            >
                                <Download class="h-3.5 w-3.5" />
                                <span>Download CV</span>
                            </a>
                        </div>

                        <div class="shrink-0">
                            <span
                                v-if="c.parsing_status === 'pending'"
                                class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700"
                            >
                                Pending
                            </span>
                            <StatusBadge v-else :status="`${c.match_score}%`" />
                        </div>
                    </div>

                    <!-- Breakdown Bars -->
                    <div class="grid grid-cols-3 gap-3 rounded-2xl bg-slate-50 p-3 text-[11px]">
                        <div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Relevance</span>
                                <b>{{ c.semantic_sim_pct }}%</b>
                            </div>
                            <div class="mt-1 h-1.5 w-full rounded-full bg-slate-200/70">
                                <div
                                    class="h-1.5 rounded-full bg-indigo-500"
                                    :style="{ width: `${Math.min(100, c.semantic_sim_pct)}%` }"
                                ></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Skills</span>
                                <b>{{ c.skill_coverage }}%</b>
                            </div>
                            <div class="mt-1 h-1.5 w-full rounded-full bg-slate-200/70">
                                <div
                                    class="h-1.5 rounded-full bg-cyan-500"
                                    :style="{ width: `${Math.min(100, c.skill_coverage)}%` }"
                                ></div>
                            </div>
                        </div>
                        <div class="flex flex-col items-end justify-center">
                            <span class="text-slate-500">Experience</span>
                            <b class="text-xs text-slate-800">{{ c.experience_years }} yrs</b>
                        </div>
                    </div>

                    <!-- Skills -->
                    <div v-if="c.parsing_status !== 'pending' && (c.matched_skills?.length || c.missing_skills?.length)" class="flex flex-wrap gap-1">
                        <span
                            v-for="s in c.matched_skills"
                            :key="s"
                            class="inline-flex items-center gap-0.5 rounded bg-emerald-50 px-1.5 py-0.5 text-[11px] font-medium text-emerald-700"
                        >
                            <Check class="h-3 w-3" />
                            <span>{{ s }}</span>
                        </span>
                        <span
                            v-for="m in c.missing_skills"
                            :key="m"
                            class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] text-slate-500 line-through"
                        >
                            {{ m }}
                        </span>
                    </div>

                    <!-- Stage & Actions -->
                    <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center sm:justify-between">
                        <select
                            :value="c.status"
                            @change="emit('update-status', c.id, $event.target.value)"
                            class="w-full rounded-xl border-slate-300 py-1.5 text-xs font-semibold sm:w-44"
                        >
                            <option
                                v-for="st in statuses"
                                :key="st.value"
                                :value="st.value"
                            >
                                {{ st.label }}
                            </option>
                        </select>

                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                @click="emit('update-status', c.id, 'hired')"
                                :class="
                                    c.status === 'hired'
                                        ? 'bg-emerald-600 text-white'
                                        : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
                                "
                                class="inline-flex flex-1 items-center justify-center gap-1 rounded-full px-3 py-1.5 text-xs font-bold transition sm:flex-none"
                            >
                                <Check class="h-3.5 w-3.5" />
                                <span>Accept</span>
                            </button>
                            <button
                                type="button"
                                @click="emit('update-status', c.id, 'rejected')"
                                :class="
                                    c.status === 'rejected'
                                        ? 'bg-rose-600 text-white'
                                        : 'bg-rose-50 text-rose-700 hover:bg-rose-100'
                                "
                                class="inline-flex flex-1 items-center justify-center gap-1 rounded-full px-3 py-1.5 text-xs font-bold transition sm:flex-none"
                            >
                                <X class="h-3.5 w-3.5" />
                                <span>Reject</span>
                            </button>
                            <AppButton
                                variant="secondary"
                                @click="emit('inspect', c)"
                                class="inline-flex items-center gap-1"
                            >
                                <Eye class="h-3.5 w-3.5" />
                                <span>Details</span>
                            </AppButton>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Table (visible on lg+) -->
            <div class="hidden overflow-x-auto lg:block">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 text-left">Rank</th>
                            <th class="px-5 py-3.5 text-left">Candidate &amp; CV</th>
                            <th class="px-5 py-3.5 text-center">Match</th>
                            <th class="px-5 py-3.5 text-left">Score Breakdown</th>
                            <th class="px-5 py-3.5 text-center">Exp</th>
                            <th class="px-5 py-3.5 text-left">Skills</th>
                            <th class="px-5 py-3.5 text-left">Stage</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr
                            v-for="(c, idx) in candidates"
                            :key="c.id"
                            class="transition hover:bg-slate-50/80"
                        >
                            <td class="px-5 py-4 font-extrabold text-slate-700">
                                #{{ idx + 1 }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ c.candidate_name }}</div>
                                <div class="text-xs text-slate-500">{{ c.candidate_email }}</div>
                                <a
                                    v-if="c.has_resume"
                                    :href="route('hr.applications.resume', c.id)"
                                    target="_blank"
                                    class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:underline"
                                >
                                    <Download class="h-3.5 w-3.5" />
                                    <span>Download CV</span>
                                </a>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span
                                    v-if="c.parsing_status === 'pending'"
                                    class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700"
                                >
                                    Pending
                                </span>
                                <StatusBadge v-else :status="`${c.match_score}%`" />
                            </td>
                            <td class="min-w-[160px] space-y-1 px-5 py-4 text-[11px]">
                                <div class="flex justify-between">
                                    <span>Relevance</span>
                                    <b>{{ c.semantic_sim_pct }}%</b>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-slate-100">
                                    <div
                                        class="h-1.5 rounded-full bg-indigo-500"
                                        :style="{ width: `${Math.min(100, c.semantic_sim_pct)}%` }"
                                    ></div>
                                </div>
                                <div class="flex justify-between">
                                    <span>Skills</span>
                                    <b>{{ c.skill_coverage }}%</b>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-slate-100">
                                    <div
                                        class="h-1.5 rounded-full bg-cyan-500"
                                        :style="{ width: `${Math.min(100, c.skill_coverage)}%` }"
                                    ></div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-center text-xs font-bold">
                                {{ c.experience_years }} yrs
                            </td>
                            <td class="max-w-xs px-5 py-4">
                                <div v-if="c.parsing_status === 'pending'" class="text-xs text-slate-400">
                                    Run screening to extract
                                </div>
                                <div v-else class="flex flex-wrap gap-1">
                                    <span
                                        v-for="s in c.matched_skills"
                                        :key="s"
                                        class="inline-flex items-center gap-0.5 rounded bg-emerald-50 px-1.5 py-0.5 text-[11px] font-medium text-emerald-700"
                                    >
                                        <Check class="h-3 w-3" />
                                        <span>{{ s }}</span>
                                    </span>
                                    <span
                                        v-for="m in c.missing_skills"
                                        :key="m"
                                        class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] text-slate-500 line-through"
                                    >
                                        {{ m }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <select
                                    :value="c.status"
                                    @change="emit('update-status', c.id, $event.target.value)"
                                    class="rounded-xl border-slate-300 py-1.5 text-xs font-semibold"
                                >
                                    <option
                                        v-for="st in statuses"
                                        :key="st.value"
                                        :value="st.value"
                                    >
                                        {{ st.label }}
                                    </option>
                                </select>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="emit('update-status', c.id, 'hired')"
                                        :class="
                                            c.status === 'hired'
                                                ? 'bg-emerald-600 text-white'
                                                : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
                                        "
                                        class="inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-xs font-bold transition"
                                    >
                                        <Check class="h-3.5 w-3.5" />
                                        <span>Accept</span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="emit('update-status', c.id, 'rejected')"
                                        :class="
                                            c.status === 'rejected'
                                                ? 'bg-rose-600 text-white'
                                                : 'bg-rose-50 text-rose-700 hover:bg-rose-100'
                                        "
                                        class="inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-xs font-bold transition"
                                    >
                                        <X class="h-3.5 w-3.5" />
                                        <span>Reject</span>
                                    </button>
                                    <AppButton
                                        variant="secondary"
                                        @click="emit('inspect', c)"
                                        class="inline-flex items-center gap-1"
                                    >
                                        <Eye class="h-3.5 w-3.5" />
                                        <span>Details</span>
                                    </AppButton>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </template>

        <div v-else class="p-12 text-center text-xs text-slate-500">
            No candidates match your filter criteria.
        </div>
    </div>
</template>