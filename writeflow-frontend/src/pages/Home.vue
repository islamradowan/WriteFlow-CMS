<template>
    <div class="min-h-screen flex flex-col bg-white text-slate-900 font-sans selection:bg-black selection:text-white">
        <!-- Minimal Header -->
        <header class="border-b border-black/10 py-6 sticky top-0 z-50 bg-white/80 backdrop-blur-md">
            <div class="container mx-auto px-6 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-black rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">W</span>
                    </div>
                    <h1 class="text-xl font-bold tracking-tight">WriteFlow</h1>
                </div>

                <nav class="flex items-center gap-6 text-sm font-medium">
                    <router-link to="/" class="hover:text-violet-600 transition-colors">Journal</router-link>
                    
                    <template v-if="authStore.authenticated">
                        <span class="text-slate-500 hidden sm:inline-block">
                            Hi, <span class="font-bold text-black">{{ authStore.user?.name }}</span>
                            <span class="text-xs uppercase bg-slate-100 px-2 py-0.5 rounded ml-2">{{ authStore.user?.role }}</span>
                        </span>
                        <router-link to="/admin/dashboard" class="flex items-center gap-2 hover:text-violet-600 transition-colors">
                            Dashboard
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </router-link>
                        <button @click="handleLogout" :disabled="isLoggingOut" class="text-slate-500 hover:text-red-600 transition-colors flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span v-if="isLoggingOut" class="w-4 h-4 border-2 border-slate-400 border-t-transparent rounded-full animate-spin"></span>
                            {{ isLoggingOut ? 'Signing out...' : 'Sign Out' }}
                        </button>
                    </template>
                    
                    <template v-else>
                        <router-link to="/login" class="px-5 py-2.5 bg-black text-white rounded-full hover:bg-slate-800 transition-transform active:scale-95 shadow-sm">
                            Sign In
                        </router-link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <div class="bg-slate-50 border-b border-black/5 py-24">
            <div class="container mx-auto px-6 max-w-4xl text-center">
                <span class="inline-block px-3 py-1 mb-6 text-xs font-semibold tracking-wider text-violet-600 uppercase bg-violet-50 rounded-full border border-violet-100">
                    The Modern CMS
                </span>
                <h2 class="text-5xl md:text-7xl font-bold tracking-tighter text-slate-900 mb-8 leading-tight">
                    Crafting narratives <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-violet-600 to-indigo-600">for the digital age.</span>
                </h2>
                <p class="text-xl text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed">
                    A minimal, focused environment for your thoughts. Distraction-free writing with powerful management tools.
                </p>
                <div class="flex justify-center gap-4">
                    <a href="#posts" class="px-8 py-3 bg-black text-white font-medium rounded-full hover:shadow-lg hover:-translate-y-1 transition-all">Start Reading</a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main id="posts" class="flex-1 container mx-auto px-6 py-20">
            <div class="flex justify-between items-end mb-12 border-b border-gray-100 pb-4">
                <h3 class="text-3xl font-bold tracking-tight">Latest Stories</h3>
                <div class="text-sm text-slate-500 font-medium">Curated for you</div>
            </div>
            <PostList />
        </main>

        <!-- Minimal Footer -->
        <footer class="border-t border-gray-100 py-12">
            <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500">
                <p>&copy; 2025 WriteFlow CMS. Crafted with precision.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-black transition-colors">Privacy</a>
                    <a href="#" class="hover:text-black transition-colors">Terms</a>
                    <a href="#" class="hover:text-black transition-colors">Twitter</a>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import PostList from '../components/post/PostList.vue';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();
const router = useRouter();
const isLoggingOut = ref(false);

const handleLogout = async () => {
    isLoggingOut.value = true;
    await new Promise(resolve => setTimeout(resolve, 500));
    await authStore.logout();
    router.push('/login');
};
</script>
