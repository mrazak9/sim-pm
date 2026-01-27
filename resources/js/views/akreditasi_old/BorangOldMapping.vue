<template>
    <MainLayout>
        <div class="borang-old-mapping">
            <!-- Page Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edisi Borang</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Pilih edisi borang aktif untuk mengelola mapping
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

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <div v-else>
                <div class="mb-4 flex flex-wrap items-end gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-500">Edisi (Tahun) Dari</label>
                        <input v-model.trim="edisiFrom" type="number" min="1900" max="2100"
                            class="mt-1 w-32 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
                            placeholder="2020" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-500">Sampai</label>
                        <input v-model.trim="edisiTo" type="number" min="1900" max="2100"
                            class="mt-1 w-32 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
                            placeholder="2025" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-500">Kode Level</label>
                        <select v-model="kodeLevel"
                            class="mt-1 w-44 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                            <option value="">Semua</option>
                            <option value="1">Perguruan Tinggi</option>
                            <option value="2">Fakultas</option>
                            <option value="3">Program Studi</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button @click="applyFilters"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                            Terapkan
                        </button>
                        <button @click="resetFilters"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800">
                            Reset
                        </button>
                    </div>
                </div>

                <div v-if="editions.length === 0"
                    class="rounded-lg bg-white p-8 text-center text-gray-500 shadow dark:bg-gray-800">
                    Tidak ada edisi aktif.
                </div>

                <div v-else class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <div v-for="edition in editions" :key="edition.kodebanpt"
                        class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition hover:border-blue-200 dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Kode Edisi</p>
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    {{ edition.kodebanpt }}
                                </h2>
                            </div>
                            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                {{ formatUnitCount(edition.unit_count) }} Unit
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                            {{ edition.namabanpt || '-' }}
                        </p>

                        <div class="mt-4 space-y-2 text-xs text-gray-600 dark:text-gray-400">
                            <div class="flex items-center justify-between">
                                <span>Edisi</span>
                                <span class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ formatDate(edition.edisi) }}
                                </span>
                            </div>
                            <div v-if="edition.program" class="flex items-center justify-between">
                                <span>Program</span>
                                <span class="font-medium text-gray-800 dark:text-gray-200">{{ edition.program }}</span>
                            </div>
                            <div v-if="edition.kodelevel" class="flex items-center justify-between">
                                <span>Kode Level</span>
                                <span class="font-medium text-gray-800 dark:text-gray-200">{{ edition.kodelevel }}</span>
                            </div>
                            <div v-if="edition.kodejenisbuku" class="flex items-center justify-between">
                                <span>Jenis Buku</span>
                                <span class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ edition.kodejenisbuku }}
                                </span>
                            </div>
                            <div v-if="edition.jenisedisi" class="flex items-center justify-between">
                                <span>Jenis Edisi</span>
                                <span class="font-medium text-gray-800 dark:text-gray-200">{{ edition.jenisedisi }}</span>
                            </div>
                        </div>

                        <div v-if="edition.keterangan"
                            class="mt-4 rounded-md bg-gray-50 p-3 text-xs text-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            {{ edition.keterangan }}
                        </div>

                        <div class="mt-4 flex gap-2">
                            <router-link
                                :to="`/mutu/akreditasi-old/mapping/${edition.kodebanpt}/detail`"
                                class="flex-1 rounded-lg border border-blue-600 px-3 py-2 text-center text-xs font-semibold text-blue-700 hover:bg-blue-50">
                                Detail Mapping
                            </router-link>
                            <router-link
                                :to="`/mutu/akreditasi-old/mapping/create?kodebanpt=${edition.kodebanpt}`"
                                class="flex-1 rounded-lg bg-blue-600 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-blue-700">
                                Buat Mapping
                            </router-link>
                        </div>
                    </div>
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
const editions = ref([]);
const edisiFrom = ref('');
const edisiTo = ref('');
const kodeLevel = ref('');
const { get } = useApi();

const formatDate = (value) => {
    if (!value) return '-';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return value;
    }
    return date.toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
    });
};

const formatUnitCount = (value) => {
    const count = Number(value);
    return Number.isFinite(count) ? count : 0;
};

const loadEditions = async () => {
    try {
        loading.value = true;
        const params = {};
        if (edisiFrom.value) params.edisi_from = edisiFrom.value;
        if (edisiTo.value) params.edisi_to = edisiTo.value;
        if (kodeLevel.value) params.kodelevel = kodeLevel.value;
        const response = await get('/api/borang-mapping/editions/list', { params });
        if (response.success && Array.isArray(response.data)) {
            editions.value = response.data;
        } else {
            editions.value = [];
        }
    } catch (error) {
        console.error('Error loading editions:', error);
        editions.value = [];
    } finally {
        loading.value = false;
    }
};

const applyFilters = () => {
    loadEditions();
};

const resetFilters = () => {
    edisiFrom.value = '';
    edisiTo.value = '';
    kodeLevel.value = '';
    loadEditions();
};

onMounted(() => {
    loadEditions();
});
</script>

<style scoped>
/* Component styles */
</style>
