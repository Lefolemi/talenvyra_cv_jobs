<script setup>
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import AppButton from '@/Components/AppButton.vue';

defineProps({
    show: { type: Boolean, default: false },
});

const emit = defineEmits(['close']);

const form = useForm({
    title: '',
    department: 'Engineering',
    location: 'Jakarta / Hybrid',
    description: '',
    requirements: '',
    required_skills: 'PHP, Laravel, PostgreSQL, Vue, Docker',
    min_experience_years: 2,
});

const submit = () => {
    form.post(route('hr.jobs.store'), {
        onSuccess: () => {
            form.reset();
            emit('close');
        },
    });
};
</script>

<template>
    <Modal :show="show" max-width="xl" @close="emit('close')">
        <div class="p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Publish New Job Requisition</h3>
                    <p class="text-xs text-slate-500">Generates a 768-dim MPNet vector embedding upon save</p>
                </div>
                <button @click="emit('close')" class="text-slate-400 hover:text-slate-700">✕</button>
            </div>

            <form @submit.prevent="submit" class="mt-4 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700">Job Title</label>
                    <input v-model="form.title" type="text" required class="mt-1 w-full rounded-xl border-slate-300 text-sm" placeholder="Senior Full Stack Engineer" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700">Department</label>
                        <input v-model="form.department" type="text" class="mt-1 w-full rounded-xl border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700">Min Experience (Years)</label>
                        <input v-model="form.min_experience_years" type="number" min="0" class="mt-1 w-full rounded-xl border-slate-300 text-sm" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700">Required Skills (Comma-Separated)</label>
                    <input v-model="form.required_skills" type="text" class="mt-1 w-full rounded-xl border-slate-300 text-sm" placeholder="PHP, Laravel, PostgreSQL, Vue, Docker" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700">Job Description</label>
                    <textarea v-model="form.description" rows="3" required class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700">Requirements</label>
                    <textarea v-model="form.requirements" rows="3" required class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <AppButton type="button" variant="secondary" @click="emit('close')">Cancel</AppButton>
                    <AppButton type="submit" :disabled="form.processing">
                        {{ form.processing ? 'Vectorizing...' : 'Publish & Vectorize' }}
                    </AppButton>
                </div>
            </form>
        </div>
    </Modal>
</template>