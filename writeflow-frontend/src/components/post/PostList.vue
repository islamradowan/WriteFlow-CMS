<template>
    <div class="w-full">
        <!-- Loading State -->
        <div v-if="postStore.loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="i in 6" :key="i" class="h-80 bg-slate-100 rounded-2xl animate-pulse"></div>
        </div>

        <!-- Error State -->
        <div v-else-if="postStore.error" class="bg-red-50 border border-red-200 text-red-600 p-8 rounded-2xl text-center">
            <p>{{ postStore.error }}</p>
        </div>

        <!-- Posts Grid -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <article v-for="post in postStore.posts" :key="post.id" class="group bg-white rounded-2xl border border-slate-100 overflow-hidden hover:shadow-xl hover:shadow-slate-200/50 hover:border-slate-200 transition-all duration-300 flex flex-col h-full">
                <div class="p-8 flex-1 flex flex-col">
                    <div class="flex items-center gap-3 mb-4">
                        <span v-if="post.category" class="px-3 py-1 bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider rounded-full border border-slate-100">
                            {{ post.category.name }}
                        </span>
                        <time class="text-xs text-slate-400 font-medium">
                            {{ new Date(post.published_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) }}
                        </time>
                    </div>

                    <h2 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-violet-600 transition-colors leading-tight">
                        <router-link :to="{ name: 'Post', params: { slug: post.slug }}">
                            {{ post.title }}
                        </router-link>
                    </h2>
                    
                    <p class="text-slate-500 mb-6 leading-relaxed line-clamp-3">
                        {{ post.excerpt || post.body.substring(0, 150) + '...' }}
                    </p>
                    
                    <div class="mt-auto pt-6 border-t border-slate-50 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                             <div class="w-6 h-6 rounded-full bg-gradient-to-br from-violet-500 to-indigo-500 flex items-center justify-center text-white text-xs font-bold">
                                {{ post.author ? post.author.name.charAt(0) : 'U' }}
                             </div>
                             <span v-if="post.author" class="text-xs font-medium text-slate-500">{{ post.author.name }}</span>
                        </div>

                        <div v-if="post.tags && post.tags.length" class="flex gap-2">
                            <span v-for="tag in post.tags.slice(0, 2)" :key="tag.id" class="text-xs text-slate-400">#{{ tag.name }}</span>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- Pagination -->
        <div v-if="postStore.pagination.last_page > 1" class="flex justify-center items-center gap-4 mt-16 pb-12">
            <button 
                :disabled="postStore.pagination.current_page === 1"
                @click="changePage(postStore.pagination.current_page - 1)"
                class="px-5 py-2 rounded-lg border border-slate-200 text-slate-600 font-medium hover:bg-slate-50 hover:text-black disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
            >
                ← Previous
            </button>
            <span class="font-mono text-sm text-slate-400">
                <span class="text-black font-bold">{{ postStore.pagination.current_page }}</span> / {{ postStore.pagination.last_page }}
            </span>
            <button 
                :disabled="postStore.pagination.current_page === postStore.pagination.last_page"
                @click="changePage(postStore.pagination.current_page + 1)"
                class="px-5 py-2 rounded-lg border border-slate-200 text-slate-600 font-medium hover:bg-slate-50 hover:text-black disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
            >
                Next →
            </button>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { usePostStore } from '../../stores/posts';

const postStore = usePostStore();

onMounted(() => {
    postStore.fetchPosts();
});

const changePage = (page) => {
    postStore.fetchPosts(page);
    window.scrollTo({ top: 0, behavior: 'smooth' });
};
</script>
