<template>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Media Library</h1>
                <p class="mt-1 text-slate-500">Manage your uploaded assets.</p>
            </div>
            <label class="flex items-center gap-2 bg-black text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 transition-all active:scale-95 shadow-sm cursor-pointer">
                <input type="file" @change="handleFileUpload" accept="image/*,application/pdf,.doc,.docx" class="hidden" multiple>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Upload Files
            </label>
        </div>

        <!-- Upload Progress -->
        <div v-if="uploading" class="bg-violet-50 border border-violet-100 p-4 rounded-xl flex items-center gap-3">
             <div class="w-5 h-5 border-2 border-violet-200 border-t-violet-600 rounded-full animate-spin"></div>
            <p class="text-sm font-medium text-violet-700">Uploading files... {{ uploadProgress }}%</p>
        </div>

        <!-- Media Grid -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 min-h-[400px]">
            <div v-if="mediaStore.loading && !mediaStore.media.length" class="text-center py-20">
                <div class="w-8 h-8 border-2 border-slate-200 border-t-black rounded-full animate-spin mx-auto mb-2"></div>
                <p class="text-slate-500">Loading media...</p>
            </div>

            <div v-else-if="mediaStore.error" class="text-center py-20 text-red-500">
                {{ mediaStore.error }}
            </div>

            <div v-else-if="!mediaStore.media.length" class="text-center py-20 border-2 border-dashed border-slate-100 rounded-xl">
                 <svg class="w-12 h-12 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-slate-500 font-medium">No media files yet.</p>
                <p class="text-slate-400 text-sm mt-1">Upload images or documents to get started.</p>
            </div>

            <div v-else class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                <div v-for="item in mediaStore.media" :key="item.id" class="group relative bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all hover:border-slate-300">
                    <div class="aspect-square bg-slate-50 relative overflow-hidden">
                        <img v-if="item.mime_type.startsWith('image')" :src="item.url" :alt="item.original_name" class="w-full h-full object-cover transition-transform group-hover:scale-105">
                        <div v-else class="flex flex-col items-center justify-center h-full text-slate-400">
                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="text-xs font-medium uppercase">{{ item.mime_type.split('/')[1] }}</span>
                        </div>
                        
                        <!-- Overlay Actions -->
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                             <a :href="item.url" target="_blank" class="p-2 bg-white rounded-full text-slate-900 hover:text-violet-600 transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <button @click="deleteMedia(item.id)" class="p-2 bg-white rounded-full text-slate-900 hover:text-red-600 transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="p-3">
                        <p class="text-sm font-medium text-slate-700 truncate" :title="item.original_name">{{ item.original_name }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ formatFileSize(item.size) }}</p>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="mediaStore.pagination.last_page > 1" class="mt-8 flex justify-center space-x-2">
                <button v-for="page in mediaStore.pagination.last_page" :key="page" @click="changePage(page)" :class="[
                    'px-3 py-1 rounded-lg text-sm font-medium transition-colors',
                    page === mediaStore.pagination.current_page ? 'bg-black text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                ]">
                    {{ page }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useMediaStore } from '../../stores/media';

const mediaStore = useMediaStore();
const uploading = ref(false);
const uploadProgress = ref(0);

onMounted(() => {
    mediaStore.fetchMedia();
});

const handleFileUpload = async (event) => {
    const files = Array.from(event.target.files);
    
    for (const file of files) {
        uploading.value = true;
        uploadProgress.value = 0;
        
        try {
            await mediaStore.uploadMedia(file);
            uploadProgress.value = 100;
        } catch (error) {
            alert('Failed to upload: ' + error.message);
        }
    }
    
    uploading.value = false;
    event.target.value = ''; // Reset input
};

const deleteMedia = async (id) => {
    if (confirm('Are you sure you want to delete this file?')) {
        try {
            await mediaStore.deleteMedia(id);
        } catch (error) {
            alert('Failed to delete: ' + error.message);
        }
    }
};

const changePage = (page) => {
    mediaStore.fetchMedia(page);
};

const formatFileSize = (bytes) => {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
};
</script>
