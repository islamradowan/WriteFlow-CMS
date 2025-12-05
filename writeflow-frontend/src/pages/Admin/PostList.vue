<template>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Posts</h1>
                <p class="mt-1 text-slate-500">Manage your blog content and publications.</p>
            </div>
            <div class="flex gap-3">
                 <button v-if="currentTag" @click="clearFilter" class="flex items-center gap-2 bg-white text-slate-600 border border-slate-200 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Clear Filter: {{ currentTag }}
                </button>
                <router-link to="/admin/posts/create" class="flex items-center gap-2 bg-black text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 transition-all active:scale-95 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Post
                </router-link>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th scope="col" class="py-4 pl-6 pr-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Title</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Author</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Tags</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Category</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Date</th>
                            <th scope="col" class="relative py-4 pl-3 pr-6">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr v-for="post in postStore.posts" :key="post.id" class="group hover:bg-slate-50/50 transition-colors">
                            <td class="whitespace-nowrap py-4 pl-6 pr-3">
                                <div class="font-semibold text-slate-900">{{ post.title }}</div>
                                <div class="text-xs text-slate-400 mt-0.5 truncate max-w-[200px]">{{ post.excerpt || 'No excerpt' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-500">
                                        {{ post.author?.name.charAt(0) }}
                                    </div>
                                    {{ post.author?.name }}
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border" :class="{
                                    'bg-emerald-50 text-emerald-700 border-emerald-100': post.status === 'published',
                                    'bg-amber-50 text-amber-700 border-amber-100': post.status === 'draft',
                                    'bg-slate-50 text-slate-600 border-slate-100': post.status === 'archived'
                                }">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="{
                                        'bg-emerald-500': post.status === 'published',
                                        'bg-amber-500': post.status === 'draft',
                                        'bg-slate-400': post.status === 'archived'
                                    }"></span>
                                    {{ post.status.charAt(0).toUpperCase() + post.status.slice(1) }}
                                </span>
                            </td>
                             <td class="px-3 py-4 text-sm">
                                <div class="flex flex-wrap gap-1 max-w-[200px]">
                                    <router-link 
                                        v-for="tag in post.tags" 
                                        :key="tag.id"
                                        :to="{ query: { tag: tag.slug } }"
                                        class="text-xs px-2 py-0.5 bg-slate-100 text-slate-600 rounded hover:bg-black hover:text-white transition-colors"
                                    >
                                        #{{ tag.name }}
                                    </router-link>
                                    <span v-if="!post.tags?.length" class="text-slate-400 text-xs">—</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">
                                {{ post.category?.name || 'Uncategorized' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                                {{ post.published_at ? new Date(post.published_at).toLocaleDateString() : '—' }}
                            </td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <router-link :to="`/admin/posts/${post.id}/edit`" class="text-slate-400 hover:text-violet-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </router-link>
                                    <button @click="deletePost(post.id)" class="text-slate-400 hover:text-red-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Empty State -->
            <div v-if="postStore.posts.length === 0" class="text-center py-20">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <h3 class="text-lg font-medium text-slate-900">No posts found</h3>
                <p class="mt-1 text-slate-500">Get started by creating your first blog post.</p>
                <div class="mt-6">
                    <router-link to="/admin/posts/create" class="inline-flex items-center gap-2 px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-black hover:bg-slate-800">
                        Create Post
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, watch, computed } from 'vue';
import { usePostStore } from '../../stores/posts';
import { useRoute, useRouter } from 'vue-router';

const postStore = usePostStore();
const route = useRoute();
const router = useRouter();

const currentTag = computed(() => route.query.tag);

const loadPosts = () => {
    const params = {
        admin_view: true // Tell backend this is admin context
    };
    if (route.query.tag) {
        params.tag_slug = route.query.tag;
    }
    postStore.fetchPosts(1, params); // Pass page as first arg, filters as second
};

onMounted(() => {
    loadPosts();
});

watch(() => route.query.tag, () => {
    loadPosts();
});

const clearFilter = () => {
    router.push({ query: {} });
};

const deletePost = async (id) => {
    if (confirm('Are you sure you want to delete this post?')) {
        try {
            await postStore.deletePost(id);
        } catch (error) {
            alert('Failed to delete post: ' + error.message);
        }
    }
};
</script>
