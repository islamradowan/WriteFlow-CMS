import { defineStore } from 'pinia';
import apiClient from '../services/axios';

export const useMediaStore = defineStore('media', {
    state: () => ({
        media: [],
        currentMedia: null,
        loading: false,
        error: null,
        pagination: {
            current_page: 1,
            last_page: 1,
            total: 0
        }
    }),
    actions: {
        async fetchMedia(page = 1, type = null) {
            this.loading = true;
            this.error = null;
            try {
                const params = { page };
                if (type) params.type = type;
                
                const response = await apiClient.get('/media', { params });
                this.media = response.data.data;
                this.pagination = {
                    current_page: response.data.current_page,
                    last_page: response.data.last_page,
                    total: response.data.total
                };
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch media';
            } finally {
                this.loading = false;
            }
        },
        async uploadMedia(file) {
            this.loading = true;
            this.error = null;
            try {
                const formData = new FormData();
                formData.append('file', file);
                
                const response = await apiClient.post('/media', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });
                
                this.media.unshift(response.data);
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to upload file';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async deleteMedia(id) {
            this.loading = true;
            this.error = null;
            try {
                await apiClient.delete(`/media/${id}`);
                this.media = this.media.filter(item => item.id !== id);
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to delete media';
                throw error;
            } finally {
                this.loading = false;
            }
        }
    }
});
