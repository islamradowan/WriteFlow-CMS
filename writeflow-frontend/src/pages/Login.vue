<template>
  <div class="min-h-screen bg-slate-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl border border-slate-100">
      <div>
        <div class="mx-auto h-12 w-12 bg-black rounded-xl flex items-center justify-center text-white font-bold text-xl">W</div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-slate-900 tracking-tight">
          Welcome back
        </h2>
        <p class="mt-2 text-center text-sm text-slate-600">
          Sign in to access your dashboard
        </p>
        <div class="mt-4 text-center">
            <router-link to="/" class="text-sm font-medium text-violet-600 hover:text-violet-500">
                &larr; Back to Home
            </router-link>
        </div>
      </div>

      <form class="mt-8 space-y-6" @submit.prevent="handleLogin">
        <div class="rounded-md shadow-sm -space-y-px">
          <div class="mb-4">
            <label for="email-address" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
            <input 
                id="email-address" 
                name="email" 
                type="email" 
                v-model="email" 
                required 
                class="appearance-none relative block w-full px-3 py-3 border border-slate-300 placeholder-slate-400 text-slate-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent focus:z-10 sm:text-sm transition-all" 
                placeholder="admin@example.com" 
            />
          </div>
          <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input 
                id="password" 
                name="password" 
                type="password" 
                v-model="password" 
                required 
                class="appearance-none relative block w-full px-3 py-3 border border-slate-300 placeholder-slate-400 text-slate-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent focus:z-10 sm:text-sm transition-all" 
                placeholder="Enter your password" 
            />
          </div>
        </div>

        <div>
          <button 
            type="submit" 
            :disabled="loading" 
            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-black hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition-all disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="loading" class="absolute left-0 inset-y-0 flex items-center pl-3">
              <span class="w-5 h-5 border-2 border-white/20 border-t-white rounded-full animate-spin"></span>
            </span>
            Sign in
          </button>
        </div>

        <div v-if="error" class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm text-center">
            {{ error }}
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)
const router = useRouter()
const authStore = useAuthStore()

const handleLogin = async () => {
  loading.value = true
  error.value = ''
  try {
    await authStore.login({ email: email.value, password: password.value })
    router.push('/admin/dashboard')
  } catch (e) {
      if (e.response && e.response.status === 422) {
          error.value = e.response.data.message || 'Invalid credentials.';
      } else {
        error.value = 'An error occurred during login.'
      }
  } finally {
    loading.value = false
  }
}
</script>
