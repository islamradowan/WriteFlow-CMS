<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form @submit.prevent="handleSubmit">
            <!-- Header Actions -->
            <div class="flex items-center justify-between mb-8 sticky top-0 z-20 bg-slate-50/95 backdrop-blur-sm py-4 border-b border-slate-200">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 flex items-center gap-2">
                    <router-link to="/admin/posts" class="text-slate-400 hover:text-black transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </router-link>
                    {{ isEditing ? 'Edit Story' : 'New Story' }}
                </h1>
                
                <div class="flex items-center gap-4">
                    <router-link to="/admin/posts" class="text-sm font-medium text-slate-500 hover:text-black transition-colors">Cancel</router-link>
                    <button type="submit" :disabled="loading" class="flex items-center gap-2 bg-black text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-slate-800 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span v-if="loading" class="w-4 h-4 border-2 border-white/20 border-t-white rounded-full animate-spin"></span>
                        {{ loading ? 'Saving...' : 'Publish Changes' }}
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Writing Area -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Title Input -->
                    <div class="group">
                        <label for="title" class="sr-only">Title</label>
                        <input 
                            type="text" 
                            id="title" 
                            v-model="form.title" 
                            required 
                            placeholder="Enter your story title..."
                            class="block w-full text-4xl md:text-5xl font-extrabold text-slate-900 border-none bg-transparent placeholder-slate-300 focus:ring-0 px-0 leading-tight tracking-tight transition-colors"
                        >
                    </div>
                    
                    <!-- Excerpt -->
                     <div>
                        <label for="excerpt" class="block text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Subtitle / Excerpt</label>
                        <textarea 
                            id="excerpt" 
                            v-model="form.excerpt" 
                            rows="2" 
                            placeholder="A brief summary of your post..."
                            class="block w-full text-lg text-slate-600 border-none bg-transparent placeholder-slate-300 focus:ring-0 px-0 resize-none"
                        ></textarea>
                    </div>

                    <!-- Editor -->
                    <div class="prose prose-lg max-w-none">
                        <RichTextEditor v-model="form.body" class="min-h-[500px]" />
                    </div>
                </div>

                <!-- Sidebar Metadata -->
                <div class="space-y-8 lg:mt-8">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-6 sticky top-32">
                        <h3 class="font-bold text-slate-900 mb-4">Publishing Details</h3>
                        
                         <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                             <select id="status" v-model="form.status" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        
                         <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                            <select id="category" v-model="form.category_id" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm">
                                <option :value="null">Select a category...</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                        </div>

                         <!-- Published At -->
                        <div v-if="form.status === 'published'">
                             <label for="published_at" class="block text-sm font-medium text-slate-700 mb-2">Publish Date</label>
                             <input type="datetime-local" id="published_at" v-model="form.published_at" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm">
                        </div>
                        
                        <!-- Slug (Read Only) -->
                        <div v-if="isEditing">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Slug</label>
                            <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-500 font-mono truncate">
                                {{ form.slug }}
                            </div>
                        </div>

                        <div v-if="error" class="p-3 bg-red-50 border border-red-100 rounded-lg text-sm text-red-600">
                            {{ error }}
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { usePostStore } from '../../stores/posts';
import { useCategoryStore } from '../../stores/categories';
import RichTextEditor from '../../components/RichTextEditor.vue';

const route = useRoute();
const router = useRouter();
const postStore = usePostStore();
const categoryStore = useCategoryStore();

const isEditing = computed(() => !!route.params.id);
const loading = ref(false);
const error = ref(null);
const categories = ref([]);

const form = ref({
    title: '',
    slug: '',
    category_id: null,
    status: 'draft',
    published_at: null,
    excerpt: '',
    body: '',
    tags: []
});

const loadCategories = async () => {
    try {
        await categoryStore.fetchCategories();
        categories.value = categoryStore.categories;
    } catch (e) {
        console.error('Failed to load categories', e);
    }
};

const loadPost = async () => {
    if (!isEditing.value) return;
    loading.value = true;
    try {
        const post = await postStore.fetchPostById(route.params.id);
        form.value = {
            title: post.title,
            slug: post.slug, // READ ONLY
            category_id: post.category?.id || null,
            status: post.status,
            published_at: post.published_at ? post.published_at.slice(0, 16) : null, // format for datetime-local
            excerpt: post.excerpt,
            body: post.body,
            tags: post.tags?.map(t => t.id) || []
        };
    } catch (e) {
        error.value = 'Failed to load post';
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    loadCategories();
    loadPost();
});

const handleSubmit = async () => {
    loading.value = true;
    error.value = null;
    try {
        if (isEditing.value) {
            await postStore.updatePost(route.params.id, form.value);
        } else {
            await postStore.createPost(form.value);
        }
        router.push('/admin/posts');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to save post';
    } finally {
        loading.value = false;
    }
};
</script>
