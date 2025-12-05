import { defineStore } from 'pinia';
import apiClient from '../services/axios';

export const useCommentStore = defineStore('comments', {
    state: () => ({
        comments: [],
        loading: false,
        error: null
    }),
    actions: {
        async fetchComments(postId) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get(`/posts/${postId}/comments`);
                this.comments = response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch comments';
            } finally {
                this.loading = false;
            }
        },
        async submitComment(commentData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.post('/comments', commentData);
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to submit comment';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async deleteComment(id) {
            this.loading = true;
            this.error = null;
            try {
                await apiClient.delete(`/comments/${id}`);
                // Remove from local state
                const removeComment = (comments) => {
                    return comments.filter(comment => {
                        if (comment.id === id) return false;
                        if (comment.replies) {
                            comment.replies = removeComment(comment.replies);
                        }
                        return true;
                    });
                };
                this.comments = removeComment(this.comments);
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to delete comment';
                throw error;
            } finally {
                this.loading = false;
            }
        }
    }
});
