<template>
    <MainLayout>
        <div class="borang-mapping-columns">
            <!-- Page Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Column Labels</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Configure column labels for {{ kodebanpt }} - {{ nobutir }}
                    </p>
                </div>
                <router-link to="/mutu/akreditasi-old/mapping"
                    class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Mapping
                </router-link>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <!-- Form -->
            <div v-else class="rounded-lg bg-white shadow dark:bg-gray-800">
                <form @submit.prevent="saveColumns" class="p-6 space-y-6">
                    <!-- Mapping Info -->
                    <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900">
                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                            <div>
                                <p class="text-xs font-medium text-blue-600 dark:text-blue-300">Edition</p>
                                <p class="text-sm font-semibold text-blue-900 dark:text-blue-100">{{ kodebanpt }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-blue-600 dark:text-blue-300">Butir</p>
                                <p class="text-sm font-semibold text-blue-900 dark:text-blue-100">{{ nobutir }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-blue-600 dark:text-blue-300">Type</p>
                                <p class="text-sm font-semibold text-blue-900 dark:text-blue-100">{{ getTypeLabel(tipejwbn) }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-blue-600 dark:text-blue-300">Status</p>
                                <p class="text-sm font-semibold text-blue-900 dark:text-blue-100">{{ is_active ? 'Active' : 'Inactive' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Column Labels Grid -->
                    <div>
                        <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Column Labels (c1 - c20)</h2>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            <div v-for="i in 20" :key="`c${i}`" class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Column {{ i }}
                                </label>
                                <input v-model="columns[`c${i}_label`]" type="text"
                                    :placeholder="`Label for column ${i}`"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2 border-t border-gray-200 pt-6">
                        <button type="submit" :disabled="submitting"
                            class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                            {{ submitting ? 'Saving...' : 'Save Changes' }}
                        </button>
                        <router-link to="/mutu/akreditasi-old/mapping"
                            class="rounded-lg bg-gray-300 px-6 py-2 text-sm font-medium text-gray-700 hover:bg-gray-400">
                            Cancel
                        </router-link>
                    </div>
                </form>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const route = useRoute();
const router = useRouter();
const { get, put } = useApi();

const loading = ref(true);
const submitting = ref(false);
const kodebanpt = ref('');
const nobutir = ref('');
const tipejwbn = ref('');
const is_active = ref(true);
const columns = ref({});

const answerTypes = {
    'TB': 'Text Box / Text Area',
    'RB': 'Radio Button',
    'IT': 'Input Table',
    'NA': 'No Answer',
};

const getTypeLabel = (type) => {
    return answerTypes[type] || type;
};

const loadMapping = async () => {
    try {
        loading.value = true;
        const { kodebanpt: kb, nobutir: nb } = route.params;
        
        const response = await get(`/api/borang-mapping/${kb}/${nb}`);
        
        if (response.success && response.data) {
            const mapping = response.data;
            kodebanpt.value = mapping.kodebanpt;
            nobutir.value = mapping.nobutir;
            tipejwbn.value = mapping.tipejwbn;
            is_active.value = mapping.is_active;
            
            // Load all column labels
            for (let i = 1; i <= 20; i++) {
                columns.value[`c${i}_label`] = mapping[`c${i}_label`] || '';
            }
        } else {
            alert('Mapping not found');
            router.push('/mutu/akreditasi-old/mapping');
        }
    } catch (error) {
        console.error('Error loading mapping:', error);
        alert('Error loading mapping: ' + (error.response?.data?.message || error.message));
        router.push('/mutu/akreditasi-old/mapping');
    } finally {
        loading.value = false;
    }
};

const saveColumns = async () => {
    try {
        submitting.value = true;
        
        const payload = {};
        for (let i = 1; i <= 20; i++) {
            if (columns.value[`c${i}_label`]) {
                payload[`c${i}_label`] = columns.value[`c${i}_label`];
            }
        }
        
        await put(`/api/borang-mapping/${kodebanpt.value}/${nobutir.value}`, payload);
        
        alert('Column labels saved successfully');
        router.push('/mutu/akreditasi-old/mapping');
    } catch (error) {
        console.error('Error saving columns:', error);
        alert('Error saving columns: ' + (error.response?.data?.message || error.message));
    } finally {
        submitting.value = false;
    }
};

onMounted(() => {
    loadMapping();
});
</script>

<style scoped>
/* Component styles */
</style>
