import { defineStore } from 'pinia';
import apiClient from '../services/axios';

export const useCategoryStore = defineStore('categories', {
    state: () => ({
        categories: [],
        currentCategory: null,
        loading: false,
        error: null
    }),
    actions: {
        async fetchCategories() {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get('/categories');
                this.categories = response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch categories';
            } finally {
                this.loading = false;
            }
        },
        async fetchCategoryById(id) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get(`/categories/${id}`);
                this.currentCategory = response.data;
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch category';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async createCategory(categoryData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.post('/categories', categoryData);
                this.categories.push(response.data);
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to create category';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async updateCategory(id, categoryData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.put(`/categories/${id}`, categoryData);
                const index = this.categories.findIndex(cat => cat.id === id);
                if (index !== -1) {
                    this.categories[index] = response.data;
                }
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to update category';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async deleteCategory(id) {
            this.loading = true;
            this.error = null;
            try {
                await apiClient.delete(`/categories/${id}`);
                this.categories = this.categories.filter(cat => cat.id !== id);
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to delete category';
                throw error;
            } finally {
                this.loading = false;
            }
        }
    }
});
