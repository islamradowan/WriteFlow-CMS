import { defineStore } from "pinia";
import axios from "axios";
import apiClient from "../services/axios";

export const useAuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        authenticated: false,
    }),
    actions: {
        async login(credentials) {
            // First get CSRF cookie from Laravel
            await axios.get('http://localhost:8000/sanctum/csrf-cookie', {
                withCredentials: true
            });
            
            // Then attempt login
            const response = await apiClient.post("/auth/login", credentials);
            this.user = response.data.user;
            this.authenticated = true;
        },
        async logout() {
            await apiClient.post("/auth/logout");
            this.user = null;
            this.authenticated = false;
        },
        async fetchUser() {
            try {
                const response = await apiClient.get("/auth/user");
                this.user = response.data;
                this.authenticated = true;
            } catch (error) {
                this.user = null;
                this.authenticated = false;
            }
        },
    },
});
