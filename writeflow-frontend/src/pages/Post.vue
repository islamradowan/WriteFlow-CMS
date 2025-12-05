<template>
    <div class="min-h-screen bg-slate-50 py-12 sm:py-20">
        <!-- Loading State -->
        <div v-if="postStore.loading" class="max-w-3xl mx-auto px-6">
            <div class="space-y-4 animate-pulse">
                <div class="h-8 bg-slate-200 rounded w-3/4"></div>
                <div class="h-6 bg-slate-200 rounded w-1/4"></div>
                <div class="space-y-3 pt-8">
                    <div class="h-4 bg-slate-200 rounded"></div>
                    <div class="h-4 bg-slate-200 rounded"></div>
                    <div class="h-4 bg-slate-200 rounded w-5/6"></div>
                </div>
            </div>
        </div>

        <!-- Error State -->
        <div v-else-if="postStore.error" class="max-w-md mx-auto px-6 text-center py-20">
            <div class="bg-red-50 border border-red-100 rounded-2xl p-6">
                <div class="text-4xl mb-4">⚠️</div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Unavailable</h3>
                <p class="text-slate-600 mb-6">{{ postStore.error }}</p>
                <router-link to="/" class="inline-flex items-center justify-center bg-black text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-800 transition-all">
                    Back to Home
                </router-link>
            </div>
        </div>

        <!-- Article Content -->
        <article v-else-if="postStore.currentPost" class="max-w-3xl mx-auto px-6">
            <!-- Back Navigation -->
            <div class="mb-8">
                <router-link to="/" class="group inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-black transition-colors">
                    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to all posts
                </router-link>
            </div>

            <!-- Article Header -->
            <header class="mb-12 border-b border-slate-200 pb-12">
                <div class="flex flex-wrap gap-2 mb-6">
                     <span v-if="postStore.currentPost.category" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-violet-50 text-violet-700 tracking-wide uppercase">
                        {{ postStore.currentPost.category.name }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                        {{ Math.ceil((postStore.currentPost.body?.length || 0) / 1000) }} min read
                    </span>
                </div>

                <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.1] mb-6">
                    {{ postStore.currentPost.title }}
                </h1>
                
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 font-bold border border-slate-200">
                        {{ postStore.currentPost.author?.name.charAt(0) }}
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 leading-tight">
                            {{ postStore.currentPost.author?.name }}
                        </div>
                        <time class="text-sm text-slate-500 font-medium">
                            {{ new Date(postStore.currentPost.published_at).toLocaleDateString('en-US', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric' 
                            }) }}
                        </time>
                    </div>
                </div>
            </header>

            <!-- Example Featured Image (if available) -->
             <div v-if="postStore.currentPost.featured_image" class="mb-12 rounded-2xl overflow-hidden shadow-sm border border-slate-200">
                <img :src="postStore.currentPost.featured_image" alt="Featured Image" class="w-full h-auto object-cover">
            </div>

            <!-- Article Body -->
            <div class="prose prose-lg prose-slate max-w-none mb-16">
                <!-- Helper to handle Tiptap HTML or Markdown -->
                <div v-html="formattedBody"></div>
            </div>

            <!-- Tags -->
            <div v-if="postStore.currentPost.tags?.length" class="flex flex-wrap gap-2 mb-16 pt-8 border-t border-slate-200">
                <span v-for="tag in postStore.currentPost.tags" :key="tag.id" class="text-sm font-bold text-slate-500">#{{ tag.name }}</span>
            </div>

            <!-- Related Posts -->
            <div v-if="relatedPosts.length > 0" class="mb-16">
                <h3 class="text-2xl font-bold text-slate-900 mb-6">Read Next</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <router-link 
                        v-for="post in relatedPosts" 
                        :key="post.id"
                        :to="`/posts/${post.slug}`" 
                        class="group block p-6 bg-white border border-slate-200 rounded-2xl hover:border-slate-300 hover:shadow-md transition-all"
                    >
                        <span class="text-xs font-bold text-violet-600 mb-2 block">{{ post.category?.name }}</span>
                        <h4 class="font-bold text-slate-900 group-hover:text-violet-600 transition-colors mb-2 line-clamp-2">
                            {{ post.title }}
                        </h4>
                        <p class="text-sm text-slate-500 line-clamp-2">{{ post.excerpt }}</p>
                    </router-link>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="pt-12 border-t border-slate-200">
                <h3 class="text-2xl font-bold text-slate-900 mb-8">Discussion</h3>
                <CommentSection :postId="postStore.currentPost.id" />
            </div>
        </article>
    </div>
</template>

<script setup>
import { onMounted, watch, computed, ref } from 'vue';
import { useRoute } from 'vue-router';
import { usePostStore } from '../stores/posts';
import CommentSection from '../components/CommentSection.vue';
import MarkdownIt from 'markdown-it';

const route = useRoute();
const postStore = usePostStore();
const md = new MarkdownIt({
    html: true,
    linkify: true,
    typographer: true
});
const relatedPosts = ref([]);

const formattedBody = computed(() => {
    if (!postStore.currentPost?.body) return '';
    // If body contains HTML tags, assume it's pre-rendered (Tiptap). 
    // Otherwise render as markdown.
    // Tiptap usually produces <p>, <h2> etc.
    const hasHtml = /<[a-z][\s\S]*>/i.test(postStore.currentPost.body);
    if (hasHtml) {
        return postStore.currentPost.body;
    }
    return md.render(postStore.currentPost.body);
});

const loadPost = async () => {
    if (route.params.slug) {
        await postStore.fetchPost(route.params.slug);
        fetchRelatedPosts();
    }
};

const fetchRelatedPosts = async () => {
    if (!postStore.currentPost?.category?.slug) return;
    
    try {
        // Direct fetch to avoid store conflicts
        // Ensure we point to correct API URL
        const response = await fetch(`http://localhost:8000/api/v1/posts?category_slug=${postStore.currentPost.category.slug}&per_page=3`, {
             headers: {
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        // Filter out current post and limit to 2
        relatedPosts.value = data.data.filter(p => p.id !== postStore.currentPost.id).slice(0, 2);
    } catch (e) {
        console.error("Failed to fetch related posts", e);
    }
};

onMounted(() => {
    loadPost();
});

watch(() => route.params.slug, () => {
    loadPost();
    window.scrollTo(0, 0);
});
</script>

<style>
/* Typography overrides for prose */
.prose h2 {
    font-size: 1.75rem;
    font-weight: 800;
    margin-top: 2.5rem;
    margin-bottom: 1.25rem;
    color: var(--color-text);
    letter-spacing: -0.025em;
}

.prose p {
    margin-bottom: 1.5rem;
    line-height: 1.8; 
}

.prose a {
    color: #7c3aed; /* violet-600 */
    text-decoration: underline;
    text-underline-offset: 4px;
}

/* Ensure code blocks look decent */
.prose pre {
    background-color: #1e293b;
    color: #e2e8f0;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
}
</style>
