<template>
    <form @submit.prevent="handleSubmit" class="bg-gray-50 p-6 rounded-lg mb-6">
        <h4 class="font-semibold mb-4">{{ parentId ? 'Reply to comment' : 'Leave a comment' }}</h4>
        
        <!-- Guest fields (if not authenticated) -->
        <div v-if="!authStore.authenticated" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input 
                    v-model="form.author_name" 
                    type="text" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input 
                    v-model="form.author_email" 
                    type="email" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                >
            </div>
        </div>

        <!-- Comment body -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Comment *</label>
            <textarea 
                v-model="form.body" 
                rows="4" 
                required
                maxlength="1000"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Share your thoughts..."
            ></textarea>
            <p class="text-xs text-gray-500 mt-1">{{ form.body.length }}/1000 characters</p>
        </div>

        <div class="flex justify-between items-center">
            <p v-if="!authStore.authenticated" class="text-sm text-gray-500">
                Your comment will be reviewed before publishing.
            </p>
            <div class="flex gap-2">
                <button 
                    v-if="parentId" 
                    @click="$emit('cancel')" 
                    type="button"
                    class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Cancel
                </button>
                <button 
                    type="submit" 
                    :disabled="loading"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50"
                >
                    {{ loading ? 'Submitting...' : 'Submit Comment' }}
                </button>
            </div>
        </div>

        <p v-if="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
    </form>
</template>

<script setup>
import { ref } from 'vue';
import { useCommentStore } from '../stores/comments';
import { useAuthStore } from '../stores/auth';

const props = defineProps({
    postId: {
        type: Number,
        required: true
    },
    parentId: {
        type: Number,
        default: null
    }
});

const emit = defineEmits(['submitted', 'cancel']);

const commentStore = useCommentStore();
const authStore = useAuthStore();

const form = ref({
    body: '',
    author_name: '',
    author_email: ''
});

const loading = ref(false);
const error = ref(null);

const handleSubmit = async () => {
    loading.value = true;
    error.value = null;

    try {
        const commentData = {
            post_id: props.postId,
            parent_id: props.parentId,
            body: form.value.body
        };

        // Only include author fields for guests (when they have values)
        if (!authStore.authenticated) {
            commentData.author_name = form.value.author_name;
            commentData.author_email = form.value.author_email;
        }

        await commentStore.submitComment(commentData);

        // Reset form
        form.value = {
            body: '',
            author_name: '',
            author_email: ''
        };

        emit('submitted');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to submit comment';
    } finally {
        loading.value = false;
    }
};
</script>
