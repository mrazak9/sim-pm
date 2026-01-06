<template>
    <MainLayout>
        <div class="borang-old-mapping">
            <!-- Page Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Borang Mapping</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Kelola mapping kolom borang akreditasi
                    </p>
                </div>
                <router-link to="/mutu/akreditasi-old/mapping/create"
                    class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Mapping Baru
                </router-link>
            </div>

            <!-- Filters -->
            <div class="mb-6 rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Edition</label>
                        <select v-model="filters.kodebanpt"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600">
                            <option value="">All</option>
                            <option v-for="edition in editions" :key="edition.kodebanpt" :value="edition.kodebanpt">
                                {{ edition.kodebanpt }} - {{ edition.namabanpt }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type</label>
                        <select v-model="filters.tipejwbn"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600">
                            <option value="">All</option>
                            <option value="TB">Text Box</option>
                            <option value="RB">Radio Button</option>
                            <option value="IT">Input Table</option>
                            <option value="NA">No Answer</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button @click="loadMappings"
                            class="flex-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            Search
                        </button>
                        <button @click="resetFilters"
                            class="flex-1 rounded-lg bg-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-400">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <!-- Mappings Table -->
            <div v-else class="rounded-lg bg-white shadow dark:bg-gray-800">
                <div v-if="mappings.length === 0" class="text-center py-12 text-gray-500">
                    No mappings found
                </div>
                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-gray-200 bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Edition
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Butir</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Type</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Columns
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Active</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="mapping in mappings" :key="`${mapping.kodebanpt}-${mapping.nobutir}`"
                                class="border-b border-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-4 py-3">{{ mapping.kodebanpt }}</td>
                                <td class="px-4 py-3">{{ mapping.nobutir }}</td>
                                <td class="px-4 py-3">{{ getAnswerTypeLabel(mapping.tipejwbn) }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs text-gray-600">
                                        {{ countColumns(mapping) }} columns
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        :class="mapping.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
                                        class="px-2 py-1 rounded text-xs font-medium">
                                        {{ mapping.is_active ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <router-link :to="`/mutu/akreditasi-old/mapping/${mapping.kodebanpt}/${mapping.nobutir}/edit`"
                                            class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Edit
                                        </router-link>
                                        <button @click="deleteMapping(mapping)"
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const loading = ref(true);
const mappings = ref([]);
const editions = ref([]);
const filters = ref({
    kodebanpt: '',
    tipejwbn: '',
});
const { get, delete: deleteApi } = useApi();

const answerTypes = {
    'TB': 'Text Box',
    'RB': 'Radio Button',
    'IT': 'Input Table',
    'NA': 'No Answer',
};

const getAnswerTypeLabel = (type) => {
    return answerTypes[type] || type;
};

const countColumns = (mapping) => {
    let count = 0;
    for (let i = 1; i <= 20; i++) {
        if (mapping[`c${i}_label`]) count++;
    }
    return count;
};

const loadEditions = async () => {
    try {
        const response = await get('/api/borang-mapping/editions/list');
        if (response.success && Array.isArray(response.data)) {
            editions.value = response.data;
        }
    } catch (error) {
        console.error('Error loading editions:', error);
        editions.value = [];
    }
};

const loadMappings = async () => {
    try {
        loading.value = true;
        const response = await get('/api/borang-mapping');
        let data = response.data || [];

        // Apply filters
        if (filters.value.kodebanpt) {
            data = data.filter(m => m.kodebanpt === filters.value.kodebanpt);
        }
        if (filters.value.tipejwbn) {
            data = data.filter(m => m.tipejwbn === filters.value.tipejwbn);
        }

        mappings.value = data;
    } catch (error) {
        console.error('Error loading mappings:', error);
        mappings.value = [];
    } finally {
        loading.value = false;
    }
};

const resetFilters = () => {
    filters.value = {
        kodebanpt: '',
        tipejwbn: '',
    };
    loadMappings();
};

const deleteMapping = async (mapping) => {
    if (!confirm(`Delete mapping ${mapping.kodebanpt} - ${mapping.nobutir}?`)) return;

    try {
        await deleteApi(`/api/borang-mapping/${mapping.kodebanpt}/${mapping.nobutir}`);
        loadMappings();
    } catch (error) {
        console.error('Error deleting:', error);
        alert('Error deleting mapping: ' + (error.response?.data?.message || error.message));
    }
};

onMounted(() => {
    loadEditions();
    loadMappings();
});
</script>

<style scoped>
/* Component styles */
</style>
