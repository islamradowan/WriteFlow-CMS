<template>
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Tags</h1>
                <p class="mt-1 text-slate-500">Keywords and metadata for your posts.</p>
            </div>
            <router-link to="/admin/tags/create" class="flex items-center gap-2 bg-black text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-800 transition-all active:scale-95 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Tag
            </router-link>
        </div>

        <div v-if="tagStore.loading" class="text-center py-20">
            <div class="w-8 h-8 border-2 border-slate-200 border-t-black rounded-full animate-spin mx-auto mb-2"></div>
            <p class="text-slate-500">Loading tags...</p>
        </div>

        <div v-else-if="tagStore.error" class="bg-red-50 border border-red-100 p-4 rounded-xl text-red-600 text-center">
            {{ tagStore.error }}
        </div>

        <div v-else-if="tagStore.tags.length === 0" class="text-center py-20 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
            <p class="text-slate-500 mb-4">No tags created yet.</p>
            <router-link to="/admin/tags/create" class="inline-flex items-center gap-2 text-sm font-bold text-black border-b border-black pb-0.5 hover:text-violet-600 hover:border-violet-600 transition-colors">
                Create your first tag
            </router-link>
        </div>

        <div v-else class="flex flex-wrap gap-4">
            <div v-for="tag in tagStore.tags" :key="tag.id" class="group bg-white border border-slate-200 rounded-lg px-4 py-3 hover:border-slate-300 hover:shadow-sm transition-all flex items-center gap-3">
                
                <div class="flex flex-col">
                    <span class="font-bold text-slate-900 text-sm">#{{ tag.name }}</span>
                    <span class="text-xs text-slate-400">{{ tag.posts_count || 0 }} posts</span>
                </div>
                
                <div class="flex items-center gap-1 border-l border-slate-100 pl-3 ml-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <router-link :to="`/admin/tags/${tag.id}/edit`" class="p-1 text-slate-400 hover:text-black rounded transition-colors" title="Edit">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </router-link>
                    <button @click="deleteTag(tag.id)" class="p-1 text-slate-400 hover:text-red-600 rounded transition-colors" title="Delete">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useTagStore } from '../../stores/tags';

const tagStore = useTagStore();

onMounted(() => {
    tagStore.fetchTags();
});

const deleteTag = async (id) => {
    if (confirm('Are you sure you want to delete this tag?')) {
        try {
            await tagStore.deleteTag(id);
        } catch (error) {
            alert('Failed to delete tag: ' + (error.response?.data?.message || error.message));
        }
    }
};
</script>
