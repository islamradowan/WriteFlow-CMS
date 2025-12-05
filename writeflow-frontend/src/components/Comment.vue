<template>
    <div class="comment">
        <div class="flex gap-4">
            <!-- Avatar -->
            <div class="flex-shrink-0">
                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                    <span class="text-indigo-600 font-semibold">{{ authorInitial }}</span>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1">
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-semibold text-gray-900">{{ authorName }}</p>
                            <p class="text-xs text-gray-500">{{ formattedDate }}</p>
                        </div>
                        <button 
                            v-if="canDelete" 
                            @click="handleDelete"
                            class="text-red-600 hover:text-red-800 text-sm"
                        >
                            Delete
                        </button>
                    </div>
                    <p class="text-gray-700">{{ comment.body }}</p>
                </div>

                <!-- Reply button -->
                <button 
                    v-if="!showReplyForm" 
                    @click="showReplyForm = true"
                    class="text-sm text-indigo-600 hover:text-indigo-800 mt-2"
                >
                    Reply
                </button>

                <!-- Reply form -->
                <div v-if="showReplyForm" class="mt-4">
                    <CommentForm 
                        :postId="postId" 
                        :parentId="comment.id"
                        @submitted="handleReplySubmitted"
                        @cancel="showReplyForm = false"
                    />
                </div>

                <!-- Nested replies -->
                <div v-if="comment.replies && comment.replies.length" class="mt-4 space-y-4">
                    <Comment 
                        v-for="reply in comment.replies" 
                        :key="reply.id" 
                        :comment="reply"
                        :postId="postId"
                        @reply-submitted="$emit('reply-submitted')"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useCommentStore } from '../stores/comments';
import { useAuthStore } from '../stores/auth';
import CommentForm from './CommentForm.vue';

const props = defineProps({
    comment: {
        type: Object,
        required: true
    },
    postId: {
        type: Number,
        required: true
    }
});

const emit = defineEmits(['reply-submitted']);

const commentStore = useCommentStore();
const authStore = useAuthStore();

const showReplyForm = ref(false);

const authorName = computed(() => {
    return props.comment.user?.name || props.comment.author_name || 'Anonymous';
});

const authorInitial = computed(() => {
    return authorName.value.charAt(0).toUpperCase();
});

const formattedDate = computed(() => {
    const date = new Date(props.comment.created_at);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
});

const canDelete = computed(() => {
    if (!authStore.authenticated) return false;
    return authStore.user?.id === props.comment.user_id || authStore.user?.role === 'admin';
});

const handleDelete = async () => {
    if (confirm('Are you sure you want to delete this comment?')) {
        try {
            await commentStore.deleteComment(props.comment.id);
        } catch (error) {
            alert('Failed to delete comment');
        }
    }
};

const handleReplySubmitted = () => {
    showReplyForm.value = false;
    emit('reply-submitted');
};
</script>
