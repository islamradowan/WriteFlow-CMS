<template>
    <div class="min-h-screen bg-slate-50 flex font-sans text-slate-900">
        <!-- Sidebar -->
        <aside class="w-64 bg-black text-white shrink-0 hidden md:flex flex-col fixed inset-y-0 z-30">
            <div class="p-6 border-b border-white/10">
                <router-link to="/" class="flex items-center gap-3 group">
                    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-black font-bold text-lg group-hover:scale-105 transition-transform">W</div>
                    <span class="text-lg font-bold tracking-tight">WriteFlow</span>
                </router-link>
            </div>

            <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">
                <router-link to="/admin/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors" active-class="bg-white/15 text-white font-medium shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Dashboard
                </router-link>

                <div v-if="authStore.user?.role !== 'viewer'" class="pt-4 pb-2 px-3 text-xs font-bold text-slate-500 uppercase tracking-wider">Content</div>
                
                <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/posts" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors" active-class="bg-white/15 text-white font-medium shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    Posts
                </router-link>

                <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/categories" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors" active-class="bg-white/15 text-white font-medium shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    Categories
                </router-link>

                <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/tags" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors" active-class="bg-white/15 text-white font-medium shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Tags
                </router-link>
                
                 <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/media" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors" active-class="bg-white/15 text-white font-medium shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Media Library
                </router-link>

                <div class="pt-4 pb-2 px-3 text-xs font-bold text-slate-500 uppercase tracking-wider">Management</div>

                <router-link to="/admin/comments" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors" active-class="bg-white/15 text-white font-medium shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    {{ authStore.user?.role === 'viewer' ? 'My Comments' : 'Comments' }}
                </router-link>

                <router-link v-if="authStore.user?.role === 'admin'" to="/admin/users" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors" active-class="bg-white/15 text-white font-medium shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Users
                </router-link>
            </nav>

            <div class="p-4 border-t border-white/10">
                <button @click="handleLogout" :disabled="isLoggingOut" class="flex items-center gap-3 px-3 py-2.5 w-full rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <span v-if="isLoggingOut" class="w-5 h-5 border-2 border-slate-400 border-t-white rounded-full animate-spin"></span>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    {{ isLoggingOut ? 'Signing out...' : 'Sign Out' }}
                </button>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 md:ml-64 flex flex-col min-h-screen">
            <!-- Mobile Header -->
            <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 p-4 flex md:hidden items-center justify-between sticky top-0 z-20">
                 <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-black rounded-lg flex items-center justify-center text-white font-bold text-lg">W</div>
                    <span class="text-lg font-bold">WriteFlow</span>
                </div>
                <button class="text-slate-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 lg:p-10 max-w-7xl mx-auto w-full">
                <router-view></router-view>
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const router = useRouter();
const authStore = useAuthStore();
const isLoggingOut = ref(false);

const handleLogout = async () => {
    isLoggingOut.value = true;
    // Small delay for better UX
    await new Promise(resolve => setTimeout(resolve, 500));
    await authStore.logout();
    router.push('/login');
};
</script>
