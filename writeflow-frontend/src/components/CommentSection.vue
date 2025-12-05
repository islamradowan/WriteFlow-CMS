<template>
    <div class="comments-section mt-12 pt-8 border-t">
        <h3 class="text-2xl font-bold mb-6">Comments ({{ commentStore.comments.length }})</h3>

        <!-- Comment Form -->
        <CommentForm :postId="postId" @submitted="handleCommentSubmitted" />

        <!-- Comments List -->
        <div v-if="commentStore.loading && !commentStore.comments.length" class="text-center py-8">
            <p>Loading comments...</p>
        </div>

        <div v-else-if="commentStore.error" class="text-red-500 py-4">
            {{ commentStore.error }}
        </div>

        <div v-else-if="!commentStore.comments.length" class="text-gray-500 py-8 text-center">
            No comments yet. Be the first to comment!
        </div>

        <div v-else class="space-y-6 mt-8">
            <Comment 
                v-for="comment in commentStore.comments" 
                :key="comment.id" 
                :comment="comment"
                :postId="postId"
                @reply-submitted="handleCommentSubmitted"
            />
        </div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useCommentStore } from '../stores/comments';
import CommentForm from './CommentForm.vue';
import Comment from './Comment.vue';

const props = defineProps({
    postId: {
        type: Number,
        required: true
    }
});

const commentStore = useCommentStore();

onMounted(() => {
    commentStore.fetchComments(props.postId);
});

const handleCommentSubmitted = () => {
    commentStore.fetchComments(props.postId);
};
</script>
