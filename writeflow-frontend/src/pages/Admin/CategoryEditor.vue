<template>
    <div class="max-w-2xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 mb-8">{{ isEditing ? 'Edit Category' : 'New Category' }}</h1>

        <form @submit.prevent="handleSubmit" class="space-y-6 bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Name</label>
                <input type="text" id="name" v-model="form.name" required placeholder="e.g. Technology" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-black focus:ring-black sm:text-sm py-2.5">
            </div>

            <!-- Slug (readonly when editing) -->
            <div v-if="isEditing">
                <label for="slug" class="block text-sm font-medium text-slate-700 mb-2">Slug</label>
                <input type="text" id="slug" v-model="form.slug" disabled class="block w-full rounded-lg border-slate-200 bg-slate-50 text-slate-500 shadow-sm sm:text-sm py-2.5 font-mono">
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-slate-100">
                <router-link to="/admin/categories" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-black hover:bg-slate-50 transition-colors">Cancel</router-link>
                <button type="submit" :disabled="loading" class="flex items-center gap-2 bg-black text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 transition-all active:scale-95 disabled:opacity-50">
                    <span v-if="loading" class="w-4 h-4 border-2 border-white/20 border-t-white rounded-full animate-spin"></span>
                    {{ loading ? 'Saving...' : (isEditing ? 'Save Changes' : 'Create Category') }}
                </button>
            </div>
            <div v-if="error" class="p-3 bg-red-50 border border-red-100 rounded-lg text-sm text-red-600">{{ error }}</div>
        </form>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useCategoryStore } from '../../stores/categories';

const route = useRoute();
const router = useRouter();
const categoryStore = useCategoryStore();

const isEditing = computed(() => !!route.params.id);
const loading = ref(false);
const error = ref(null);

const form = ref({
    name: '',
    slug: ''
});

const loadCategory = async () => {
    if (!isEditing.value) return;
    loading.value = true;
    try {
        const category = await categoryStore.fetchCategoryById(route.params.id);
        form.value = {
            name: category.name,
            slug: category.slug
        };
    } catch (e) {
        error.value = 'Failed to load category';
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    loadCategory();
});

const handleSubmit = async () => {
    loading.value = true;
    error.value = null;
    try {
        if (isEditing.value) {
            await categoryStore.updateCategory(route.params.id, form.value);
        } else {
            await categoryStore.createCategory(form.value);
        }
        router.push('/admin/categories');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to save category';
    } finally {
        loading.value = false;
    }
};
</script>
