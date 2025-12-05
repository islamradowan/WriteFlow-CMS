<template>
    <div class="max-w-2xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 mb-8">{{ isEditing ? 'Edit User' : 'New User' }}</h1>

        <form @submit.prevent="handleSubmit" class="space-y-6 bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Name</label>
                <input type="text" id="name" v-model="form.name" required placeholder="John Doe" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm py-2.5">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <input type="email" id="email" v-model="form.email" required placeholder="john@example.com" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm py-2.5">
            </div>

            <!-- Role -->
            <div>
                <label for="role" class="block text-sm font-medium text-slate-700 mb-2">Role</label>
                <select id="role" v-model="form.role" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm py-2.5">
                    <option value="">Select a role</option>
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                    <option value="viewer">Viewer</option>
                </select>
            </div>

            <!-- Password (only for creation or password change) -->
            <div v-if="!isEditing || showPasswordFields" class="pt-4 border-t border-slate-100 mt-6">
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                        {{ isEditing ? 'New Password' : 'Password' }}
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        v-model="form.password" 
                        :required="!isEditing"
                        class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm py-2.5"
                    >
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Confirm Password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        v-model="form.password_confirmation" 
                        :required="!isEditing"
                        class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm py-2.5"
                    >
                </div>
            </div>

            <!-- Toggle password change for editing -->
            <div v-if="isEditing && !showPasswordFields">
                <button type="button" @click="showPasswordFields = true" class="text-sm font-medium text-violet-600 hover:text-violet-800 transition-colors">
                    Change Password
                </button>
            </div>

            <div class="flex justify-end space-x-4 pt-6 border-t border-slate-100 mt-6">
                <router-link to="/admin/users" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-black hover:bg-slate-50 transition-colors">
                    Cancel
                </router-link>
                <button type="submit" :disabled="loading" class="flex items-center gap-2 bg-black text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 transition-all active:scale-95 disabled:opacity-50">
                    <span v-if="loading" class="w-4 h-4 border-2 border-white/20 border-t-white rounded-full animate-spin"></span>
                    {{ loading ? 'Saving...' : (isEditing ? 'Save Changes' : 'Create User') }}
                </button>
            </div>
            <div v-if="error" class="p-3 bg-red-50 border border-red-100 rounded-lg text-sm text-red-600 mt-4">{{ error }}</div>
        </form>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useUserStore } from '../../stores/users';

const route = useRoute();
const router = useRouter();
const userStore = useUserStore();

const isEditing = computed(() => !!route.params.id);
const loading = ref(false);
const error = ref(null);
const showPasswordFields = ref(false);

const form = ref({
    name: '',
    email: '',
    role: '',
    password: '',
    password_confirmation: ''
});

const loadUser = async () => {
    if (!isEditing.value) return;
    loading.value = true;
    try {
        const user = await userStore.fetchUserById(route.params.id);
        form.value = {
            name: user.name,
            email: user.email,
            role: user.role,
            password: '',
            password_confirmation: ''
        };
    } catch (e) {
        error.value = 'Failed to load user';
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    loadUser();
});

const handleSubmit = async () => {
    loading.value = true;
    error.value = null;
    
    try {
        if (isEditing.value) {
            // Update user info
            const userData = {
                name: form.value.name,
                email: form.value.email,
                role: form.value.role
            };
            await userStore.updateUser(route.params.id, userData);
            
            // Update password if changed
            if (showPasswordFields.value && form.value.password) {
                await userStore.updatePassword(route.params.id, {
                    password: form.value.password,
                    password_confirmation: form.value.password_confirmation
                });
            }
        } else {
            // Create new user
            await userStore.createUser(form.value);
        }
        router.push('/admin/users');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to save user';
    } finally {
        loading.value = false;
    }
};
</script>
