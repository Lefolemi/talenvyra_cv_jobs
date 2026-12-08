<script setup>
import { ref } from 'vue';

const props = defineProps({
    disabled: { type: Boolean, default: false },
    loading: { type: Boolean, default: false },
    multiple: { type: Boolean, default: true },
    accept: { type: String, default: '.pdf,.docx' },
    title: { type: String, default: 'Drop PDF or DOCX resumes here, or browse' },
    subtitle: { type: String, default: 'Multi-file batch supported • 60% Semantic + 40% Rule Weighting' },
    loadingText: { type: String, default: 'Extracting & Vectorizing with MPNet...' },
});

const emit = defineEmits(['files-selected']);
const isDragging = ref(false);

const handleInput = (e) => {
    if (e.target.files?.length) {
        emit('files-selected', e.target.files);
        e.target.value = '';
    }
};

const handleDrop = (e) => {
    isDragging.value = false;
    if (!props.disabled && !props.loading && e.dataTransfer.files?.length) {
        emit('files-selected', e.dataTransfer.files);
    }
};
</script>

<template>
    <label
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="handleDrop"
        :class="[
            isDragging ? 'border-indigo-500 bg-indigo-50' : 'border-slate-300 bg-slate-50/70 hover:border-indigo-400 hover:bg-indigo-50/40',
            disabled || loading ? 'pointer-events-none opacity-60' : 'cursor-pointer'
        ]"
        class="flex min-h-[140px] flex-col items-center justify-center rounded-xl border-2 border-dashed px-4 py-6 text-center transition"
    >
        <p class="text-sm font-semibold text-slate-800">
            {{ loading ? loadingText : title }}
        </p>
        <p class="mt-1 text-xs text-slate-500">{{ subtitle }}</p>
        <input
            type="file"
            :multiple="multiple"
            :accept="accept"
            :disabled="disabled || loading"
            @change="handleInput"
            class="hidden"
        />
    </label>
</template>