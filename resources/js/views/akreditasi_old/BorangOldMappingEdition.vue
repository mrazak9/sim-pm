<template>
    <MainLayout>
        <div class="borang-old-mapping-edition">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Mapping Per Butir</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Kelola mapping untuk edisi {{ editionLabel }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <router-link :to="`/mutu/akreditasi-old/mapping/${kodebanpt}/detail`"
                        class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </router-link>
                    <router-link :to="`/mutu/akreditasi-old/mapping/create?kodebanpt=${kodebanpt}`"
                        class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Mapping Baru
                    </router-link>
                </div>
            </div>

            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <div v-else class="rounded-lg bg-white shadow dark:bg-gray-800">
                <div v-if="mappings.length === 0" class="text-center py-12 text-gray-500">
                    Belum ada mapping untuk edisi ini.
                </div>
                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-gray-200 bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Kode Butir</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Keterangan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Jumlah Kolom</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Active</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="mapping in mappings" :key="`${mapping.kodebanpt}-${mapping.nobutir}`"
                                class="border-b border-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-4 py-3">{{ mapping.nobutir }}</td>
                                <td class="px-4 py-3">{{ mapping.butirbanpt || '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs text-gray-600">
                                        {{ Number(mapping.column_count || 0) }} kolom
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
                                        <router-link
                                            :to="`/mutu/akreditasi-old/mapping/${mapping.kodebanpt}/${mapping.nobutir}/edit`"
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
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const route = useRoute();
const { get, delete: deleteApi } = useApi();

const loading = ref(true);
const mappings = ref([]);
const edition = ref(null);

const kodebanpt = computed(() => String(route.params.kodebanpt || ''));
const editionLabel = computed(() => {
    if (!edition.value) {
        return kodebanpt.value;
    }
    return `${edition.value.kodebanpt} - ${edition.value.namabanpt || '-'}`;
});

const loadMappings = async () => {
    try {
        loading.value = true;
        const [mappingRes, detailRes] = await Promise.all([
            get(`/api/borang-mapping/edition/${kodebanpt.value}`),
            get(`/api/borang-mapping/edition/${kodebanpt.value}/detail`).catch(() => null),
        ]);

        if (mappingRes?.success && Array.isArray(mappingRes.data)) {
            mappings.value = mappingRes.data;
        } else {
            mappings.value = [];
        }

        if (detailRes?.success && detailRes.data?.edition) {
            edition.value = detailRes.data.edition;
        } else {
            edition.value = null;
        }
    } catch (error) {
        console.error('Error loading mappings:', error);
        mappings.value = [];
        edition.value = null;
    } finally {
        loading.value = false;
    }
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
    loadMappings();
});
</script>

<style scoped>
/* Component styles */
</style>
