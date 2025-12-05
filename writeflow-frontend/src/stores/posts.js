import { defineStore } from 'pinia';
import apiClient from '../services/axios';

export const usePostStore = defineStore('posts', {
    state: () => ({
        posts: [],
        currentPost: null,
        loading: false,
        error: null,
        pagination: {
            current_page: 1,
            last_page: 1,
            total: 0
        }
    }),
    actions: {
        async fetchPosts(page = 1, filters = {}) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get('/posts', {
                    params: { page, ...filters }
                });
                this.posts = response.data.data;
                this.pagination = {
                    current_page: response.data.current_page,
                    last_page: response.data.last_page,
                    total: response.data.total
                };
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch posts';
            } finally {
                this.loading = false;
            }
        },
        async fetchPost(slug) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get(`/posts/${slug}`);
                this.currentPost = response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch post';
            } finally {
                this.loading = false;
            }
        },
        async fetchPostById(id) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get(`/posts/${id}`);
                this.currentPost = response.data;
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch post';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async createPost(postData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.post('/posts', postData);
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to create post';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async updatePost(id, postData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.put(`/posts/${id}`, postData);
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to update post';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async deletePost(id) {
            this.loading = true;
            this.error = null;
            try {
                await apiClient.delete(`/posts/${id}`);
                // Remove from local state
                this.posts = this.posts.filter(post => post.id !== id);
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to delete post';
                throw error;
            } finally {
                this.loading = false;
            }
        }
    }
});
