<script setup>
import Modal from '@/Components/Modal.vue';
import AppButton from '@/Components/AppButton.vue';

defineProps({
    job: { type: Object, default: null },
    hasApplied: { type: Boolean, default: false },
});

const emit = defineEmits(['close', 'apply']);
</script>

<template>
    <Modal :show="Boolean(job)" max-width="2xl" @close="emit('close')">
        <div v-if="job" class="p-6 sm:p-8 space-y-6">
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-brand-primary/10 px-3 py-0.5 text-xs font-bold text-brand-primary">
                            {{ job.department || 'General' }}
                        </span>
                        <span class="text-xs text-slate-500">
                            {{ job.location || 'Remote' }} • Min {{ job.min_experience_years ?? 0 }} yrs experience
                        </span>
                    </div>
                    <h3 class="mt-2 text-2xl font-black text-brand-primary">{{ job.title }}</h3>
                </div>
                <button @click="emit('close')" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">
                    &times;
                </button>
            </div>

            <div class="space-y-4 text-sm text-slate-600">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Role Overview</h4>
                    <p class="mt-1.5 whitespace-pre-line leading-relaxed">{{ job.description }}</p>
                </div>

                <div v-if="job.requirements">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Qualifications & Requirements</h4>
                    <p class="mt-1.5 whitespace-pre-line leading-relaxed">{{ job.requirements }}</p>
                </div>

                <div v-if="job.required_skills?.length">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Key Skills Evaluated</h4>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <span
                            v-for="skill in job.required_skills"
                            :key="skill"
                            class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"
                        >
                            {{ skill }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <AppButton type="button" variant="secondary" @click="emit('close')">
                    Close
                </AppButton>
                <span
                    v-if="hasApplied"
                    class="rounded-full bg-emerald-50 px-5 py-2.5 text-xs font-bold text-emerald-700 border border-emerald-200"
                >
                    ✓ Already Applied
                </span>
                <AppButton v-else @click="emit('apply', job)">
                    Apply for This Position
                </AppButton>
            </div>
        </div>
    </Modal>
</template>