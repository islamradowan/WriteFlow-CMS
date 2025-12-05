<template>
    <div class="rich-text-editor">
        <!-- Toolbar -->
        <div v-if="editor" class="toolbar">
            <button @click="editor.chain().focus().toggleBold().run()" :class="{ 'is-active': editor.isActive('bold') }" type="button">
                <strong>B</strong>
            </button>
            <button @click="editor.chain().focus().toggleItalic().run()" :class="{ 'is-active': editor.isActive('italic') }" type="button">
                <em>I</em>
            </button>
            <button @click="editor.chain().focus().toggleHeading({ level: 2 }).run()" :class="{ 'is-active': editor.isActive('heading', { level: 2 }) }" type="button">
                H2
            </button>
            <button @click="editor.chain().focus().toggleHeading({ level: 3 }).run()" :class="{ 'is-active': editor.isActive('heading', { level: 3 }) }" type="button">
                H3
            </button>
            <button @click="editor.chain().focus().toggleBulletList().run()" :class="{ 'is-active': editor.isActive('bulletList') }" type="button">
                • List
            </button>
            <button @click="editor.chain().focus().toggleOrderedList().run()" :class="{ 'is-active': editor.isActive('orderedList') }" type="button">
                1. List
            </button>
            <button @click="editor.chain().focus().toggleBlockquote().run()" :class="{ 'is-active': editor.isActive('blockquote') }" type="button">
                " Quote
            </button>
            <button @click="addLink" type="button">
                🔗 Link
            </button>
            <button @click="openImageSelector" type="button">
                🖼️ Image
            </button>
        </div>

        <!-- Editor Content -->
        <editor-content :editor="editor" class="editor-content" />

        <!-- Image Selector Modal -->
        <MediaSelector v-if="showImageSelector" @select="insertImage" @close="showImageSelector = false" />
    </div>
</template>

<script setup>
import { ref, watch, onBeforeUnmount } from 'vue';
import { useEditor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import Link from '@tiptap/extension-link';
import MediaSelector from './MediaSelector.vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['update:modelValue']);

const showImageSelector = ref(false);

const editor = useEditor({
    content: props.modelValue,
    extensions: [
        StarterKit,
        Image.configure({
            HTMLAttributes: {
                class: 'editor-image',
            },
        }),
        Link.configure({
            openOnClick: false,
            HTMLAttributes: {
                class: 'editor-link',
            },
        }),
    ],
    onUpdate: ({ editor }) => {
        emit('update:modelValue', editor.getHTML());
    },
});

watch(() => props.modelValue, (value) => {
    if (editor.value && value !== editor.value.getHTML()) {
        editor.value.commands.setContent(value, false);
    }
});

const addLink = () => {
    const url = prompt('Enter URL:');
    if (url) {
        editor.value.chain().focus().setLink({ href: url }).run();
    }
};

const openImageSelector = () => {
    showImageSelector.value = true;
};

const insertImage = (media) => {
    if (media && media.url) {
        editor.value.chain().focus().setImage({ src: media.url }).run();
    }
    showImageSelector.value = false;
};

onBeforeUnmount(() => {
    if (editor.value) {
        editor.value.destroy();
    }
});
</script>

<style scoped>
.rich-text-editor {
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    overflow: hidden;
}

.toolbar {
    display: flex;
    gap: 0.25rem;
    padding: 0.5rem;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
    flex-wrap: wrap;
}

.toolbar button {
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    background: white;
    border-radius: 0.25rem;
    cursor: pointer;
    font-size: 0.875rem;
    transition: all 0.15s;
}

.toolbar button:hover {
    background: #f3f4f6;
}

.toolbar button.is-active {
    background: #6366f1;
    color: white;
    border-color: #6366f1;
}

.editor-content {
    padding: 1rem;
    min-height: 300px;
}

:deep(.ProseMirror) {
    outline: none;
    min-height: 300px;
}

:deep(.ProseMirror p) {
    margin-bottom: 1rem;
}

:deep(.ProseMirror h2) {
    font-size: 1.5rem;
    font-weight: 600;
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}

:deep(.ProseMirror h3) {
    font-size: 1.25rem;
    font-weight: 600;
    margin-top: 1.25rem;
    margin-bottom: 0.75rem;
}

:deep(.ProseMirror ul),
:deep(.ProseMirror ol) {
    padding-left: 1.5rem;
    margin-bottom: 1rem;
}

:deep(.ProseMirror li) {
    margin-bottom: 0.25rem;
}

:deep(.ProseMirror blockquote) {
    border-left: 3px solid #6366f1;
    padding-left: 1rem;
    margin-left: 0;
    font-style: italic;
    color: #6b7280;
}

:deep(.editor-image) {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    margin: 1rem 0;
}

:deep(.editor-link) {
    color: #6366f1;
    text-decoration: underline;
}
</style>
