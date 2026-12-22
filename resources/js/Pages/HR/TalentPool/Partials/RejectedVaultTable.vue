<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppButton from '@/Components/AppButton.vue';

defineProps({
    candidates: { type: Array, default: () => [] },
    jobs: { type: Array, default: () => [] },
});

const reuseTargetJobs = ref({});

const reuseFromPool = (poolCandidate) => {
    const targetJobId = reuseTargetJobs.value[poolCandidate.id];
    if (!targetJobId) return;

    router.post(
        route('hr.applications.reuse', poolCandidate.id),
        { target_job_id: targetJobId },
        { preserveScroll: true }
    );
};
</script>

<template>
    <div v-if="candidates.length" class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 text-left">Candidate</th>
                    <th class="px-5 py-3.5 text-left">Previous Role &amp; Past Score</th>
                    <th class="px-5 py-3.5 text-center">Experience</th>
                    <th class="px-5 py-3.5 text-left">Extracted Skills</th>
                    <th class="px-5 py-3.5 text-left">Stored CV</th>
                    <th class="px-5 py-3.5 text-right">Reuse in Another Vacancy</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <tr v-for="item in candidates" :key="item.id" class="hover:bg-slate-50/80">
                    <td class="px-5 py-4">
                        <div class="font-bold text-slate-900">{{ item.candidate_name }}</div>
                        <div class="text-xs text-slate-500">{{ item.candidate_email }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-800">{{ item.previous_job_title }}</div>
                        <div class="text-xs text-slate-400">
                            Past Match: {{ item.match_score }}% • Archived {{ item.archived_at }}
                        </div>
                    </td>
                    <td class="px-5 py-4 text-center text-xs font-bold text-slate-700">
                        {{ item.experience_years }} yrs
                    </td>
                    <td class="max-w-xs px-5 py-4">
                        <div v-if="item.matched_skills?.length" class="flex flex-wrap gap-1">
                            <span
                                v-for="s in item.matched_skills"
                                :key="s"
                                class="rounded-full bg-indigo-50 px-2 py-0.5 text-[11px] font-medium text-indigo-700"
                            >
                                {{ s }}
                            </span>
                        </div>
                        <span v-else class="text-xs text-slate-400">No skills extracted</span>
                    </td>
                    <td class="px-5 py-4">
                        <a
                            v-if="item.has_resume"
                            :href="route('hr.applications.resume', item.id)"
                            target="_blank"
                            class="text-xs font-semibold text-indigo-600 hover:underline"
                        >
                            Download CV
                        </a>
                        <span v-else class="text-xs text-slate-400">Unavailable</span>
                    </td>
                    <td class="whitespace-nowrap px-5 py-4 text-right">
                        <div class="inline-flex items-center gap-2">
                            <select
                                v-model="reuseTargetJobs[item.id]"
                                class="rounded-full border-slate-300 py-1.5 text-xs font-semibold"
                            >
                                <option :value="undefined" disabled>Select Target Job...</option>
                                <option
                                    v-for="j in jobs"
                                    :key="j.id"
                                    :value="j.id"
                                    :disabled="j.id === item.previous_job_id"
                                >
                                    {{ j.title }}
                                </option>
                            </select>
                            <AppButton :disabled="!reuseTargetJobs[item.id]" @click="reuseFromPool(item)">
                                Re-Assign &amp; Score
                            </AppButton>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div v-else class="p-12 text-center text-xs text-slate-500">
        No rejected CVs in the Talent Pool match your search.
    </div>
</template>