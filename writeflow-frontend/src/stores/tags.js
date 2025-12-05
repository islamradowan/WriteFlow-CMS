import { defineStore } from 'pinia';
import apiClient from '../services/axios';

export const useTagStore = defineStore('tags', {
    state: () => ({
        tags: [],
        currentTag: null,
        loading: false,
        error: null
    }),
    actions: {
        async fetchTags() {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get('/tags');
                this.tags = response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch tags';
            } finally {
                this.loading = false;
            }
        },
        async fetchTagById(id) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get(`/tags/${id}`);
                this.currentTag = response.data;
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch tag';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async createTag(tagData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.post('/tags', tagData);
                this.tags.push(response.data);
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to create tag';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async updateTag(id, tagData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.put(`/tags/${id}`, tagData);
                const index = this.tags.findIndex(tag => tag.id === id);
                if (index !== -1) {
                    this.tags[index] = response.data;
                }
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to update tag';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async deleteTag(id) {
            this.loading = true;
            this.error = null;
            try {
                await apiClient.delete(`/tags/${id}`);
                this.tags = this.tags.filter(tag => tag.id !== id);
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to delete tag';
                throw error;
            } finally {
                this.loading = false;
            }
        }
    }
});
