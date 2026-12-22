<script setup>
import { ref, watch } from 'vue';
import {
    Briefcase,
    RefreshCw,
    UploadCloud,
    MapPin,
    Building2,
    Clock,
    Users,
    ChevronDown,
    ChevronUp,
} from 'lucide-vue-next';
import FileDropzone from '@/Components/FileDropzone.vue';

const props = defineProps({
    jobs: { type: Array, default: () => [] },
    selectedJob: { type: Object, default: null },
    candidatesCount: { type: Number, default: 0 },
    isUploading: { type: Boolean, default: false },
    isBatchScreening: { type: Boolean, default: false },
});

const emit = defineEmits(['select-job', 're-evaluate', 'files-selected']);

const showFullDescription = ref(false);

watch(
    () => props.selectedJob?.id,
    () => {
        showFullDescription.value = false;
    }
);
</script>

<template>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Active Position Card -->
        <div
            class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm lg:col-span-7"
        >
            <div class="space-y-4">
                <!-- Top Bar -->
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-primary"
                    >
                        <Briefcase class="h-3.5 w-3.5" />
                        <span>Active Position</span>
                    </span>
                    <button
                        v-if="selectedJob && candidatesCount"
                        type="button"
                        @click="emit('re-evaluate')"
                        :disabled="isBatchScreening"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:underline disabled:opacity-50"
                    >
                        <RefreshCw class="h-3.5 w-3.5" />
                        <span>Re-evaluate all {{ candidatesCount }} CVs</span>
                    </button>
                </div>

                <!-- Job Selector -->
                <select
                    v-if="jobs.length"
                    :value="selectedJob?.id"
                    @change="emit('select-job', $event.target.value)"
                    class="block w-full rounded-2xl border-slate-300 bg-slate-50 text-sm sm:text-base font-bold text-slate-900 shadow-sm focus:border-brand-primary focus:bg-white focus:ring-brand-primary"
                >
                    <option
                        v-for="job in jobs"
                        :key="job.id"
                        :value="job.id"
                    >
                        {{ job.title }} — {{ job.department }} ({{ job.applications_count }} CVs • {{ job.pending_count ?? 0 }} Pending)
                    </option>
                </select>
                <p v-else class="text-sm text-slate-500">
                    No job vacancies yet. Click <strong>Create Job Position</strong> to start.
                </p>

                <!-- Structured Job Details -->
                <template v-if="selectedJob">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700"
                        >
                            <Building2 class="h-3.5 w-3.5 text-slate-500" />
                            {{ selectedJob.department || 'General' }}
                        </span>
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700"
                        >
                            <MapPin class="h-3.5 w-3.5 text-slate-500" />
                            {{ selectedJob.location || 'Jakarta / Hybrid' }}
                        </span>
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700"
                        >
                            <Clock class="h-3.5 w-3.5 text-slate-500" />
                            Min. {{ selectedJob.min_experience_years }} yrs exp
                        </span>
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-3 py-1 font-semibold text-indigo-700"
                        >
                            <Users class="h-3.5 w-3.5" />
                            {{ selectedJob.applications_count ?? candidatesCount }} CVs
                        </span>
                        <span
                            v-if="(selectedJob.pending_count ?? 0) > 0"
                            class="rounded-full bg-amber-50 px-3 py-1 font-semibold text-amber-700"
                        >
                            {{ selectedJob.pending_count }} pending review
                        </span>
                    </div>

                    <!-- Description with Expand Toggle -->
                    <div class="rounded-2xl bg-slate-50/80 p-3.5 border border-slate-100">
                        <p
                            class="whitespace-pre-line text-xs leading-relaxed text-slate-600"
                            :class="showFullDescription ? '' : 'line-clamp-3'"
                        >
                            {{ selectedJob.description || 'No description provided for this position.' }}
                        </p>
                        <button
                            v-if="selectedJob.description && selectedJob.description.length > 160"
                            type="button"
                            @click="showFullDescription = !showFullDescription"
                            class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold text-brand-primary hover:underline"
                        >
                            <span>{{ showFullDescription ? 'Show less' : 'Show full description' }}</span>
                            <ChevronUp v-if="showFullDescription" class="h-3.5 w-3.5" />
                            <ChevronDown v-else class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </template>
            </div>

            <!-- Required Skills -->
            <div
                v-if="selectedJob"
                class="mt-4 border-t border-slate-100 pt-4"
            >
                <span class="mb-2 block text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Required Skills
                </span>
                <div v-if="selectedJob.required_skills?.length" class="flex flex-wrap gap-1.5">
                    <span
                        v-for="skill in selectedJob.required_skills"
                        :key="skill"
                        class="rounded-full bg-brand-primary/10 px-3 py-1 text-xs font-semibold text-brand-primary"
                    >
                        {{ skill }}
                    </span>
                </div>
                <p v-else class="text-xs text-slate-400">No specific skills listed.</p>
            </div>
        </div>

        <!-- Bulk CV Dropzone -->
        <div
            class="flex flex-col rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm lg:col-span-5"
        >
            <span
                class="mb-3 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-500"
            >
                <UploadCloud class="h-4 w-4 text-slate-400" />
                <span>Bulk CV Upload (.PDF / .DOCX)</span>
            </span>
            <FileDropzone
                class="flex-1"
                :disabled="!selectedJob"
                :loading="isUploading"
                title="Drop multiple CVs here to add to the review queue"
                @files-selected="emit('files-selected', $event)"
            />
        </div>
    </div>
</template>