<template>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Comments</h1>
                <p class="mt-1 text-slate-500">Moderation queue for user interactions.</p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="border-b border-slate-200">
             <nav class="-mb-px flex space-x-6 overflow-x-auto" aria-label="Tabs">
                <button 
                    v-for="status in statuses" 
                    :key="status.value"
                    @click="currentStatus = status.value"
                    :class="[
                        currentStatus === status.value 
                            ? 'border-black text-black' 
                            : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300',
                        'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors'
                    ]"
                >
                    {{ status.label }}
                </button>
            </nav>
        </div>

        <!-- Content -->
        <div>
             <div v-if="loading" class="text-center py-20">
                <div class="w-8 h-8 border-2 border-slate-200 border-t-black rounded-full animate-spin mx-auto mb-2"></div>
                <p class="text-slate-500">Loading comments...</p>
            </div>

            <div v-else-if="error" class="text-center py-20 text-red-500">
                {{ error }}
            </div>

            <div v-else-if="!comments.length" class="text-center py-20 bg-slate-50 rounded-xl border border-slate-200 border-dashed">
                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <p class="text-slate-500">No {{ currentStatus }} comments found.</p>
            </div>

            <div v-else class="space-y-4">
                <div v-for="comment in comments" :key="comment.id" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 transition-colors">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4 mb-4">
                        <div class="flex items-start gap-3">
                             <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-sm font-bold text-slate-600 shrink-0">
                                {{ (comment.user?.name || comment.author_name || '?').charAt(0) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900">
                                    {{ comment.user?.name || comment.author_name }}
                                    <span v-if="!comment.user" class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600">Guest</span>
                                </h3>
                                <div class="text-sm text-slate-500">{{ comment.author_email || comment.user?.email }}</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-2">
                             <span :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border',
                                comment.status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' :
                                comment.status === 'spam' ? 'bg-red-50 text-red-700 border-red-100' :
                                'bg-amber-50 text-amber-700 border-amber-100'
                            ]">
                                {{ comment.status.charAt(0).toUpperCase() + comment.status.slice(1) }}
                            </span>
                            <span class="text-xs text-slate-400">{{ formatDate(comment.created_at) }}</span>
                        </div>
                    </div>

                    <div class="prose prose-sm text-slate-600 mb-6 max-w-none">
                        <p>{{ comment.body }}</p>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-center pt-4 border-t border-slate-100 gap-4">
                         <div class="text-sm text-slate-500">
                            On: 
                            <router-link :to="`/posts/${comment.post.slug}`" class="font-medium text-slate-900 hover:text-violet-600 transition-colors">
                                {{ comment.post.title }}
                            </router-link>
                        </div>
                        
                        <div class="flex gap-2">
                            <button 
                                v-if="comment.status !== 'approved'"
                                @click="updateStatus(comment.id, 'approved')"
                                :disabled="actionLoading[`${comment.id}-approved`]"
                                class="flex items-center gap-1.5 px-3 py-1.5 bg-black text-white text-xs font-bold rounded-lg hover:bg-slate-800 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                            >
                                <span v-if="actionLoading[`${comment.id}-approved`]" class="w-3 h-3 border-2 border-white/20 border-t-white rounded-full animate-spin"></span>
                                {{ actionLoading[`${comment.id}-approved`] ? 'Approving...' : 'Approve' }}
                            </button>
                             <button 
                                v-if="comment.status !== 'pending'"
                                @click="updateStatus(comment.id, 'pending')"
                                :disabled="actionLoading[`${comment.id}-pending`]"
                                class="flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 text-slate-700 text-xs font-bold rounded-lg hover:bg-slate-50 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                            >
                                <span v-if="actionLoading[`${comment.id}-pending`]" class="w-3 h-3 border-2 border-slate-400 border-t-transparent rounded-full animate-spin"></span>
                                {{ actionLoading[`${comment.id}-pending`] ? 'Processing...' : 'Needs Review' }}
                            </button>
                            <button 
                                v-if="comment.status !== 'spam'"
                                @click="updateStatus(comment.id, 'spam')"
                                :disabled="actionLoading[`${comment.id}-spam`]"
                                class="flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 text-red-600 text-xs font-bold rounded-lg hover:bg-red-50 hover:border-red-100 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                            >
                                <span v-if="actionLoading[`${comment.id}-spam`]" class="w-3 h-3 border-2 border-red-400 border-t-transparent rounded-full animate-spin"></span>
                                {{ actionLoading[`${comment.id}-spam`] ? 'Marking...' : 'Spam' }}
                            </button>
                            <button 
                                @click="deleteComment(comment.id)"
                                :disabled="actionLoading[`${comment.id}-delete`]"
                                class="flex items-center gap-1.5 px-3 py-1.5 text-slate-400 text-xs font-bold hover:text-red-600 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                            >
                                <span v-if="actionLoading[`${comment.id}-delete`]" class="w-3 h-3 border-2 border-red-400 border-t-transparent rounded-full animate-spin"></span>
                                {{ actionLoading[`${comment.id}-delete`] ? 'Deleting...' : 'Delete' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import apiClient from '../../services/axios';

const statuses = [
    { label: 'Pending', value: 'pending' },
    { label: 'Approved', value: 'approved' },
    { label: 'Spam', value: 'spam' },
    { label: 'All', value: '' }
];

const currentStatus = ref('pending');
const comments = ref([]);
const loading = ref(false);
const error = ref(null);
const actionLoading = ref({}); // Track loading state per comment action

const fetchComments = async () => {
    loading.value = true;
    error.value = null;
    try {
        const params = {};
        if (currentStatus.value) {
            params.status = currentStatus.value;
        }
        
        console.log('Fetching comments with params:', params); 
        const response = await apiClient.get('/comments/moderate', { params });
        comments.value = response.data.data;
    } catch (e) {
        console.error('Error fetching comments:', e);
        error.value = 'Failed to load comments';
    } finally {
        loading.value = false;
    }
};

const updateStatus = async (id, status) => {
    const key = `${id}-${status}`;
    actionLoading.value[key] = true;
    try {
        await apiClient.put(`/comments/${id}/status`, { status });
        // Refresh list to reflect changes immediately
        await fetchComments();
    } catch (e) {
        alert('Failed to update status');
    } finally {
        actionLoading.value[key] = false;
    }
};

const deleteComment = async (id) => {
    if (confirm('Are you sure you want to delete this comment?')) {
        actionLoading.value[`${id}-delete`] = true;
        try {
            await apiClient.delete(`/comments/${id}`);
            await fetchComments();
        } catch (e) {
            alert('Failed to delete comment');
        } finally {
            actionLoading.value[`${id}-delete`] = false;
        }
    }
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

onMounted(() => {
    fetchComments();
});

watch(currentStatus, () => {
    console.log('Status changed to:', currentStatus.value);
    fetchComments();
});
</script>
