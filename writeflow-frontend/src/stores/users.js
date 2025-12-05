import { defineStore } from 'pinia';
import apiClient from '../services/axios';

export const useUserStore = defineStore('users', {
    state: () => ({
        users: [],
        currentUser: null,
        loading: false,
        error: null
    }),
    actions: {
        async fetchUsers() {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get('/users');
                this.users = response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch users';
            } finally {
                this.loading = false;
            }
        },
        async fetchUserById(id) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.get(`/users/${id}`);
                this.currentUser = response.data;
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch user';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async createUser(userData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.post('/users', userData);
                this.users.push(response.data);
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to create user';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async updateUser(id, userData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.put(`/users/${id}`, userData);
                const index = this.users.findIndex(user => user.id === id);
                if (index !== -1) {
                    this.users[index] = response.data;
                }
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to update user';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async updatePassword(id, passwordData) {
            this.loading = true;
            this.error = null;
            try {
                const response = await apiClient.put(`/users/${id}/password`, passwordData);
                return response.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to update password';
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async deleteUser(id) {
            this.loading = true;
            this.error = null;
            try {
                await apiClient.delete(`/users/${id}`);
                this.users = this.users.filter(user => user.id !== id);
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to delete user';
                throw error;
            } finally {
                this.loading = false;
            }
        }
    }
});
