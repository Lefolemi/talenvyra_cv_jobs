<script setup>
import { computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    show: { type: Boolean, default: false },
    jobTitle: { type: String, default: 'Selected Position' },
    fileName: { type: String, default: 'Candidate_CV_Batch.pdf' },
    fileMeta: { type: String, default: 'MPNet-base-v2 • 768-dim pgvector' },
    percentage: { type: Number, default: 0 },
    completedCount: { type: Number, default: 0 },
    totalCount: { type: Number, default: 0 },
    skillsCount: { type: Number, default: 5 },
});

// Block Escape key so HR cannot close modal mid-screening
const handleKeydown = (e) => {
    if (props.show && e.key === 'Escape') {
        e.preventDefault();
        e.stopPropagation();
    }
};

onMounted(() => window.addEventListener('keydown', handleKeydown, true));
onUnmounted(() => window.removeEventListener('keydown', handleKeydown, true));

const step1Status = computed(() => (props.percentage >= 25 ? 'done' : 'active'));
const step2Status = computed(() => {
    if (props.percentage >= 85) return 'done';
    if (props.percentage >= 25) return 'active';
    return 'waiting';
});
const step3Status = computed(() => {
    if (props.percentage >= 100) return 'done';
    if (props.percentage >= 85) return 'active';
    return 'waiting';
});
</script>

<template>
    <Teleport to="body">
        <div
            v-if="show"
            class="fixed inset-0 z-50 flex items-center justify-center bg-brand-primary/65 p-4 backdrop-blur-sm select-none"
            @click.stop
        >
            <div
                class="w-full max-w-lg rounded-3xl border border-slate-200/80 bg-white p-7 sm:p-8 shadow-2xl space-y-6"
                @click.stop
            >
                <!-- Top Scanner Icon & Title -->
                <div class="text-center space-y-2">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-primary/10 text-brand-primary">
                        <svg class="h-6 w-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V6a2 2 0 012-2h2M4 16v2a2 2 0 002 2h2m8-16h2a2 2 0 012 2v2m0 8v2a2 2 0 01-2 2h-2M8 12h8" />
                        </svg>
                    </div>

                    <h2 class="text-xl font-black tracking-tight text-brand-primary">
                        Screening &amp; Ranking CVs...
                    </h2>
                    <p class="text-xs text-slate-500">
                        Matching candidate experience &amp; skills against <span class="font-bold text-brand-primary">{{ jobTitle }}</span>.
                    </p>
                </div>

                <!-- File / Batch Card -->
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/90 bg-brand-light px-4 py-3.5">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-primary text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-extrabold text-brand-primary">
                                {{ fileName }}
                            </p>
                            <p class="truncate text-[11px] text-slate-500">
                                {{ fileMeta }}
                                <span v-if="totalCount > 0" class="font-bold text-brand-primary">
                                    • {{ completedCount }} / {{ totalCount }} CVs
                                </span>
                            </p>
                        </div>
                    </div>

                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-brand-primary shadow-sm border border-slate-200/70">
                        <svg class="h-3 w-3 text-brand-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Local AI
                    </span>
                </div>

                <!-- Live Progress Bar -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-brand-primary">
                            Analysis in progress
                        </span>
                        <span class="text-lg font-black text-brand-secondary">
                            {{ Math.min(100, Math.max(0, percentage)) }}%
                        </span>
                    </div>

                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                        <div
                            class="h-full rounded-full bg-gradient-to-r from-brand-primary to-brand-secondary transition-all duration-500 ease-out"
                            :style="{ width: `${Math.min(100, Math.max(5, percentage))}%` }"
                        />
                    </div>
                </div>

                <!-- 3-Stage Stepper Checklist -->
                <div class="divide-y divide-slate-100 border-t border-b border-slate-100">
                    <!-- Step 1 -->
                    <div class="flex items-center justify-between gap-3 py-3.5">
                        <div class="flex items-start gap-3">
                            <span
                                v-if="step1Status === 'done'"
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-secondary/15 text-brand-secondary"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span
                                v-else
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-primary/10 text-brand-primary"
                            >
                                <span class="h-3.5 w-3.5 animate-spin rounded-full border-2 border-brand-primary border-t-transparent" />
                            </span>

                            <div>
                                <p class="text-xs font-bold text-brand-primary">
                                    Contact &amp; Text Extraction
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    Extracting candidate profile, experience, and document text.
                                </p>
                            </div>
                        </div>

                        <span
                            :class="step1Status === 'done' ? 'text-brand-secondary' : 'text-brand-primary'"
                            class="shrink-0 text-[11px] font-extrabold"
                        >
                            {{ step1Status === 'done' ? 'Completed' : 'Processing' }}
                        </span>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex items-center justify-between gap-3 py-3.5">
                        <div class="flex items-start gap-3">
                            <span
                                v-if="step2Status === 'done'"
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-secondary/15 text-brand-secondary"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span
                                v-else-if="step2Status === 'active'"
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-primary/10 text-brand-primary"
                            >
                                <span class="h-3.5 w-3.5 animate-spin rounded-full border-2 border-brand-primary border-t-transparent" />
                            </span>
                            <span
                                v-else
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-400"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>

                            <div>
                                <p
                                    :class="step2Status === 'waiting' ? 'text-slate-400' : 'text-brand-primary'"
                                    class="text-xs font-bold"
                                >
                                    Semantic Embedding &amp; Skill Matching
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    Comparing 768-dim vectors against {{ skillsCount }} required qualifications.
                                </p>
                            </div>
                        </div>

                        <span
                            :class="{
                                'text-brand-secondary': step2Status === 'done',
                                'text-brand-primary': step2Status === 'active',
                                'text-slate-400': step2Status === 'waiting',
                            }"
                            class="shrink-0 text-[11px] font-extrabold"
                        >
                            {{ step2Status === 'done' ? 'Completed' : step2Status === 'active' ? 'Processing' : 'Waiting' }}
                        </span>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex items-center justify-between gap-3 py-3.5">
                        <div class="flex items-start gap-3">
                            <span
                                v-if="step3Status === 'done'"
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-secondary/15 text-brand-secondary"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span
                                v-else-if="step3Status === 'active'"
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-primary/10 text-brand-primary"
                            >
                                <span class="h-3.5 w-3.5 animate-spin rounded-full border-2 border-brand-primary border-t-transparent" />
                            </span>
                            <span
                                v-else
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-400"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>

                            <div>
                                <p
                                    :class="step3Status === 'waiting' ? 'text-slate-400' : 'text-brand-primary'"
                                    class="text-xs font-bold"
                                >
                                    Ranking &amp; Match Score Summary
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    Leaderboard rankings and skill breakdown will appear shortly.
                                </p>
                            </div>
                        </div>

                        <span
                            :class="{
                                'text-brand-secondary': step3Status === 'done',
                                'text-brand-primary': step3Status === 'active',
                                'text-slate-400': step3Status === 'waiting',
                            }"
                            class="shrink-0 text-[11px] font-extrabold"
                        >
                            {{ step3Status === 'done' ? 'Completed' : step3Status === 'active' ? 'Processing' : 'Waiting' }}
                        </span>
                    </div>
                </div>

                <!-- Footer Notice -->
                <div class="flex items-center justify-center gap-1.5 text-center text-[11px] font-medium text-slate-400">
                    <svg class="h-3.5 w-3.5 shrink-0 text-brand-primary/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Please stay on this page until batch screening completes.</span>
                </div>
            </div>
        </div>
    </Teleport>
</template>