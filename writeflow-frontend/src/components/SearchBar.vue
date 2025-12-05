<template>
    <div class="search-bar">
        <div class="relative">
            <input 
                type="text" 
                v-model="searchQuery" 
                @input="handleSearch"
                placeholder="Search posts..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
            >
            <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        
        <!-- Filters -->
        <div v-if="showFilters" class="mt-4 flex flex-wrap gap-3">
            <select v-model="selectedCategory" @change="handleFilterChange" class="px-3 py-2 border border-gray-300 rounded-lg">
                <option value="">All Categories</option>
                <option v-for="category in categories" :key="category.id" :value="category.slug">
                    {{ category.name }}
                </option>
            </select>
            
            <select v-model="selectedTag" @change="handleFilterChange" class="px-3 py-2 border border-gray-300 rounded-lg">
                <option value="">All Tags</option>
                <option v-for="tag in tags" :key="tag.id" :value="tag.slug">
                    {{ tag.name }}
                </option>
            </select>
            
            <button v-if="hasActiveFilters" @click="clearFilters" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">
                Clear Filters
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    categories: {
        type: Array,
        default: () => []
    },
    tags: {
        type: Array,
        default: () => []
    },
    showFilters: {
        type: Boolean,
        default: true
    }
});

const emit = defineEmits(['search', 'filter']);

const searchQuery = ref('');
const selectedCategory = ref('');
const selectedTag = ref('');

let debounceTimeout = null;

const hasActiveFilters = computed(() => {
    return searchQuery.value || selectedCategory.value || selectedTag.value;
});

const handleSearch = () => {
    clearTimeout(debounceTimeout);
    debounceTimeout = setTimeout(() => {
        emitFilters();
    }, 300);
};

const handleFilterChange = () => {
    emitFilters();
};

const emitFilters = () => {
    const filters = {
        search: searchQuery.value,
        category_slug: selectedCategory.value,
        tag_slug: selectedTag.value
    };
    emit('search', filters);
    emit('filter', filters);
};

const clearFilters = () => {
    searchQuery.value = '';
    selectedCategory.value = '';
    selectedTag.value = '';
    emitFilters();
};
</script>
