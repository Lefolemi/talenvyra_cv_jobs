<script setup>
import AppButton from '@/Components/AppButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    candidate: { type: Object, default: null },
    neighbors: { type: Array, default: () => [] },
    loadingNeighbors: { type: Boolean, default: false },
});

const emit = defineEmits(['close']);
</script>

<template>
    <div v-if="candidate" class="fixed inset-0 z-50 flex justify-end bg-slate-900/50 backdrop-blur-xs" @click.self="emit('close')">
        <div class="flex h-full w-full max-w-lg flex-col justify-between overflow-y-auto bg-white p-6 shadow-2xl">
            <div class="space-y-6">
                <div class="flex items-start justify-between border-b border-slate-200 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">AI Candidate Profile</span>
                        <h3 class="mt-1 text-xl font-bold text-slate-900">{{ candidate.candidate_name }}</h3>
                        <p class="text-xs text-slate-500">{{ candidate.candidate_email }}</p>
                    </div>
                    <button @click="emit('close')" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700">✕</button>
                </div>

                <!-- Score Summary Grid -->
                <div class="grid grid-cols-3 gap-3 rounded-xl bg-slate-50 p-4 text-center">
                    <div>
                        <p class="text-[11px] font-medium text-slate-500">Hybrid Score</p>
                        <p class="mt-0.5 text-lg font-extrabold text-indigo-600">{{ candidate.match_score }}%</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium text-slate-500">MPNet Cosine</p>
                        <p class="mt-0.5 text-lg font-extrabold text-slate-900">{{ candidate.semantic_sim_pct }}%</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium text-slate-500">Experience</p>
                        <p class="mt-0.5 text-lg font-extrabold text-slate-900">{{ candidate.experience_years }} yrs</p>
                    </div>
                </div>

                <!-- K-NN Lookalike Cluster -->
                <div>
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">K-NN Vector Lookalikes</h4>
                        <span class="text-[11px] text-slate-400">768-dim Cosine Neighbors</span>
                    </div>

                    <div v-if="loadingNeighbors" class="mt-3 text-xs text-indigo-600">
                        Querying nearest neighbors in 768-dim vector space...
                    </div>
                    <div v-else-if="neighbors.length" class="mt-3 space-y-2">
                        <div
                            v-for="n in neighbors"
                            :key="n.id"
                            class="flex items-center justify-between rounded-xl border border-indigo-100 bg-indigo-50/50 px-4 py-2.5 text-xs"
                        >
                            <span class="font-semibold text-slate-800">{{ n.name }}</span>
                            <StatusBadge :status="`${n.similarity_pct}% similar`" />
                        </div>
                    </div>
                    <p v-else class="mt-2 rounded-lg bg-slate-50 p-3 text-xs text-slate-500">
                        Upload at least 2 CVs for this vacancy to discover similar candidate clusters via K-NN.
                    </p>
                </div>

                <!-- Knowledge Graph Skill Verification -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Knowledge Graph Skill Extraction</h4>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        <span
                            v-for="s in candidate.matched_skills"
                            :key="s"
                            class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20"
                        >
                            ✓ {{ s }}
                        </span>
                        <span
                            v-for="m in candidate.missing_skills"
                            :key="m"
                            class="rounded-lg bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-600/20"
                        >
                            ✕ Missing: {{ m }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200 pt-4">
                <AppButton class="w-full justify-center" @click="emit('close')">
                    Close Inspector
                </AppButton>
            </div>
        </div>
    </div>
</template>