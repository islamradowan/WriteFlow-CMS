<template>
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Categories</h1>
                <p class="mt-1 text-slate-500">Organize your content with broad structure.</p>
            </div>
            <router-link to="/admin/categories/create" class="flex items-center gap-2 bg-black text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-800 transition-all active:scale-95 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Category
            </router-link>
        </div>

        <div v-if="categoryStore.loading" class="text-center py-20">
            <div class="w-8 h-8 border-2 border-slate-200 border-t-black rounded-full animate-spin mx-auto mb-2"></div>
            <p class="text-slate-500">Loading categories...</p>
        </div>

        <div v-else-if="categoryStore.error" class="bg-red-50 border border-red-100 p-4 rounded-xl text-red-600 text-center">
            {{ categoryStore.error }}
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="category in categoryStore.categories" :key="category.id" class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-slate-300 hover:shadow-md transition-all">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center text-violet-600">
                        <span class="text-lg font-bold">{{ category.name.charAt(0) }}</span>
                    </div>
                    
                    <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <router-link :to="`/admin/categories/${category.id}/edit`" class="p-2 text-slate-400 hover:text-black hover:bg-slate-50 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </router-link>
                        <button @click="deleteCategory(category.id)" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>

                <h3 class="text-lg font-bold text-slate-900 mb-1">{{ category.name }}</h3>
                <p class="text-sm text-slate-400 font-mono mb-6">/{{ category.slug }}</p>

                <div class="flex items-center justify-between text-sm py-3 border-t border-slate-50">
                    <span class="text-slate-500">Related content</span>
                    <span class="font-bold text-slate-900">{{ category.posts_count || 0 }} posts</span>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="categoryStore.categories.length === 0" class="col-span-full text-center py-20 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                <p class="text-slate-500 mb-4">No categories created yet.</p>
                <router-link to="/admin/categories/create" class="inline-flex items-center gap-2 text-sm font-bold text-black border-b border-black pb-0.5 hover:text-violet-600 hover:border-violet-600 transition-colors">
                    Create your first category
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useCategoryStore } from '../../stores/categories';

const categoryStore = useCategoryStore();

onMounted(() => {
    categoryStore.fetchCategories();
});

const deleteCategory = async (id) => {
    if (confirm('Are you sure you want to delete this category?')) {
        try {
            await categoryStore.deleteCategory(id);
        } catch (error) {
            alert('Failed to delete category: ' + (error.response?.data?.message || error.message));
        }
    }
};
</script>
