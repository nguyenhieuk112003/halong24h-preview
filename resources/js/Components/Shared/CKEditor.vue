<script setup>
import { ref, watch, onMounted, onBeforeUnmount, nextTick } from 'vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue']);
const editorRef = ref(null);
const loading = ref(true);
const error = ref(null);
let editorInstance = null;
let ClassicEditor = null;

async function initEditor() {
    try {
        // Dynamic import to avoid SSR issues
        const module = await import('@ckeditor/ckeditor5-build-classic');
        ClassicEditor = module.default;

        if (!editorRef.value) return;

        if (editorInstance) {
            await editorInstance.destroy();
            editorInstance = null;
        }

        editorInstance = await ClassicEditor.create(editorRef.value, {
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', '|',
                    'bulletedList', 'numberedList', '|',
                    'outdent', 'indent', '|',
                    'blockQuote', 'insertTable', '|',
                    'link', '|',
                    'undo', 'redo'
                ],
                shouldNotGroupWhenFull: true
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                    { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                ]
            },
        });

        editorInstance.setData(props.modelValue || '');

        editorInstance.model.document.on('change:data', () => {
            emit('update:modelValue', editorInstance.getData());
        });

        loading.value = false;
    } catch (err) {
        console.error('CKEditor init error:', err);
        error.value = err.message;
        loading.value = false;
    }
}

watch(() => props.modelValue, (newVal) => {
    if (editorInstance && editorInstance.getData() !== newVal) {
        editorInstance.setData(newVal || '');
    }
});

onMounted(() => {
    nextTick(() => initEditor());
});

onBeforeUnmount(() => {
    if (editorInstance) {
        editorInstance.destroy().catch(() => {});
        editorInstance = null;
    }
});
</script>

<template>
    <div>
        <div v-if="loading && !error" class="border border-gray-300 rounded-lg p-4 text-gray-400 text-sm">
            Loading editor...
        </div>
        <div v-if="error" class="border border-red-300 rounded-lg p-2">
            <p class="text-red-500 text-xs mb-2">Editor error: {{ error }}</p>
            <textarea
                :value="modelValue"
                @input="$emit('update:modelValue', $event.target.value)"
                rows="6"
                class="w-full border border-gray-300 rounded p-2 text-sm"
                placeholder="Nhap noi dung..."
            ></textarea>
        </div>
        <div v-show="!loading && !error" ref="editorRef"></div>
    </div>
</template>

<style>
.ck-editor__editable {
    min-height: 200px;
}
</style>
