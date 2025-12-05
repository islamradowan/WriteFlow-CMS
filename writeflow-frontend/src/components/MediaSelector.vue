<template>
    <div class="media-selector">
        <!-- Trigger Button (slot for custom trigger) -->
        <slot name="trigger" :open="openModal">
            <button @click="openModal" type="button" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded border">
                Select Image
            </button>
        </slot>

        <!-- Modal -->
        <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto" @click.self="closeModal">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-black opacity-30" @click="closeModal"></div>
                
                <div class="relative bg-white rounded-lg max-w-4xl w-full p-6 z-10">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Select Media</h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Upload button -->
                    <div class="mb-4">
                        <label class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 cursor-pointer">
                            <input type="file" @change="handleUpload" accept="image/*" class="hidden">
                            Upload New Image
                        </label>
                    </div>

                    <!-- Media Grid -->
                    <div v-if="mediaStore.loading" class="text-center py-10">
                        <p>Loading...</p>
                    </div>

                    <div v-else-if="!filteredImages.length" class="text-center py-10 text-gray-500">
                        <p>No images available. Upload one to get started!</p>
                    </div>

                    <div v-else class="grid grid-cols-3 md:grid-cols-4 gap-3 max-h-96 overflow-y-auto">
                        <div v-for="item in filteredImages" :key="item.id" @click="selectMedia(item)" :class="[
                            'aspect-square bg-gray-100 rounded-lg overflow-hidden cursor-pointer border-2 transition-all',
                            selectedId === item.id ? 'border-indigo-600' : 'border-transparent hover:border-gray-300'
                        ]">
                            <img :src="item.url" :alt="item.original_name" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-6 flex justify-end space-x-3">
                        <button @click="closeModal" class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50">
                            Cancel
                        </button>
                        <button @click="confirmSelection" :disabled="!selectedMedia" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            Insert
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useMediaStore } from '../stores/media';

const props = defineProps({
    modelValue: {
        type: [Object, String],
        default: null
    }
});

const emit = defineEmits(['update:modelValue', 'select']);

const mediaStore = useMediaStore();
const isOpen = ref(false);
const selectedMedia = ref(null);
const selectedId = ref(null);

// Filter only images
const filteredImages = computed(() => {
    return mediaStore.media.filter(item => item.mime_type.startsWith('image'));
});

onMounted(() => {
    mediaStore.fetchMedia();
});

const openModal = () => {
    isOpen.value = true;
    mediaStore.fetchMedia();
};

const closeModal = () => {
    isOpen.value = false;
    selectedMedia.value = null;
    selectedId.value = null;
};

const selectMedia = (item) => {
    selectedMedia.value = item;
    selectedId.value = item.id;
};

const confirmSelection = () => {
    if (selectedMedia.value) {
        emit('update:modelValue', selectedMedia.value.url);
        emit('select', selectedMedia.value);
        closeModal();
    }
};

const handleUpload = async (event) => {
    const file = event.target.files[0];
    if (file) {
        try {
            await mediaStore.uploadMedia(file);
            event.target.value = '';
        } catch (error) {
            alert('Upload failed: ' + error.message);
        }
    }
};
</script>
