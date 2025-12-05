<template>
    <div class="space-y-8">
        <!-- Welcome Section -->
        <div class="bg-black text-white rounded-2xl p-8 md:p-12 shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-violet-600 rounded-full blur-[100px] opacity-30 -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <h1 class="text-4xl md:text-5xl font-bold tracking-tighter mb-4">Hello, {{ authStore.user?.name || 'Editor' }}</h1>
                <p class="text-slate-300 text-lg max-w-xl">Welcome to your collaborative workspace. Create content, manage media, and oversee your digital publication.</p>
                <div class="mt-8 flex gap-4">
                     <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/posts/create" class="bg-white text-black px-6 py-3 rounded-lg font-bold hover:bg-slate-200 transition-colors">
                        Write New Story
                    </router-link>
                     <router-link to="/" class="px-6 py-3 rounded-lg font-bold text-white border border-white/20 hover:bg-white/10 transition-colors">
                        View Live Site
                    </router-link>
                </div>
            </div>
        </div>
        
        <!-- Navigation Grid -->
        <h2 class="text-xl font-bold tracking-tight text-slate-900 mt-12 mb-6">Quick Access</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Posts -->
            <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/posts" class="group bg-white p-6 rounded-xl border border-slate-200 hover:border-violet-500 hover:shadow-lg transition-all hover:-translate-y-1">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-violet-50 transition-colors">
                     <svg class="w-6 h-6 text-slate-700 group-hover:text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-violet-900">Posts</h3>
                <p class="text-sm text-slate-500">Manage articles, edit content, and publish stories.</p>
            </router-link>
            
            <!-- Categories -->
            <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/categories" class="group bg-white p-6 rounded-xl border border-slate-200 hover:border-violet-500 hover:shadow-lg transition-all hover:-translate-y-1">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-violet-50 transition-colors">
                    <svg class="w-6 h-6 text-slate-700 group-hover:text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-violet-900">Categories</h3>
                <p class="text-sm text-slate-500">Organize content into structured sections.</p>
            </router-link>
            
            <!-- Tags -->
            <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/tags" class="group bg-white p-6 rounded-xl border border-slate-200 hover:border-violet-500 hover:shadow-lg transition-all hover:-translate-y-1">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-violet-50 transition-colors">
                     <svg class="w-6 h-6 text-slate-700 group-hover:text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-violet-900">Tags</h3>
                <p class="text-sm text-slate-500">Manage descriptive keywords.</p>
            </router-link>
            
            <!-- Users -->
            <router-link v-if="authStore.user?.role === 'admin'" to="/admin/users" class="group bg-white p-6 rounded-xl border border-slate-200 hover:border-violet-500 hover:shadow-lg transition-all hover:-translate-y-1">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-violet-50 transition-colors">
                    <svg class="w-6 h-6 text-slate-700 group-hover:text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-violet-900">Users</h3>
                <p class="text-sm text-slate-500">Manage team members and permissions.</p>
            </router-link>
            
             <!-- Media -->
            <router-link v-if="authStore.user?.role !== 'viewer'" to="/admin/media" class="group bg-white p-6 rounded-xl border border-slate-200 hover:border-violet-500 hover:shadow-lg transition-all hover:-translate-y-1">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-violet-50 transition-colors">
                    <svg class="w-6 h-6 text-slate-700 group-hover:text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-violet-900">Media Library</h3>
                <p class="text-sm text-slate-500">Upload and organize images.</p>
            </router-link>
            
            <!-- Comments -->
            <router-link to="/admin/comments" class="group bg-white p-6 rounded-xl border border-slate-200 hover:border-violet-500 hover:shadow-lg transition-all hover:-translate-y-1">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-violet-50 transition-colors">
                    <svg class="w-6 h-6 text-slate-700 group-hover:text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-violet-900">
                    {{ authStore.user?.role === 'viewer' ? 'My Comments' : 'Comments' }}
                </h3>
                <p class="text-sm text-slate-500">Moderate discussions.</p>
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { useAuthStore } from '../../stores/auth';

const authStore = useAuthStore();
</script>
