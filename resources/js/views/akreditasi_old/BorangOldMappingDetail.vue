<template>
    <MainLayout>
        <div class="borang-old-mapping-detail">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Detail Mapping Edisi</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Informasi unit dan status mapping untuk edisi terpilih
                    </p>
                </div>
                <router-link to="/mutu/akreditasi-old/mapping"
                    class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </router-link>
            </div>

            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <div v-else>
                <div v-if="!edition"
                    class="rounded-lg bg-white p-8 text-center text-gray-500 shadow dark:bg-gray-800">
                    Detail edisi tidak ditemukan.
                </div>

                <div v-else class="space-y-6">
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Kode Edisi</p>
                            <h2 class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white">
                                {{ edition.kodebanpt }}
                            </h2>
                            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                                {{ edition.namabanpt || '-' }}
                            </p>
                            <div class="mt-3 text-xs text-gray-600 dark:text-gray-400">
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
                            </div>
                        </div>

                        <div
                            class="rounded-lg border border-blue-200 bg-blue-50 p-5 text-blue-900 shadow-sm dark:border-blue-700 dark:bg-blue-900/40">
                            <p class="text-xs font-medium uppercase tracking-wide">Jumlah Unit</p>
                            <p class="mt-2 text-3xl font-semibold">{{ units.length }}</p>
                            <p class="mt-1 text-xs text-blue-800">Unit menggunakan edisi ini</p>
                        </div>

                        <div
                            class="rounded-lg border border-emerald-200 bg-emerald-50 p-5 text-emerald-900 shadow-sm dark:border-emerald-700 dark:bg-emerald-900/40">
                            <p class="text-xs font-medium uppercase tracking-wide">Status Mapping Butir</p>
                            <p class="mt-2 text-3xl font-semibold">{{ mappingRatio }}</p>
                            <p class="mt-1 text-xs text-emerald-800">
                                {{ stats.mapped_count }} mapped, {{ stats.unmapped_count }} belum mapped
                            </p>
                        </div>
                    </div>

                    <div v-if="edition.keterangan"
                        class="rounded-lg bg-white p-4 text-sm text-gray-700 shadow dark:bg-gray-800 dark:text-gray-200">
                        {{ edition.keterangan }}
                    </div>

                    <div class="rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Unit</h3>
                            <p class="mt-1 text-xs text-gray-500">Unit yang menggunakan edisi ini</p>
                        </div>
                        <div v-if="units.length === 0" class="p-6 text-center text-sm text-gray-500">
                            Belum ada unit yang menggunakan edisi ini.
                        </div>
                        <div v-else class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Kode
                                        </th>
                                        <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Nama Unit
                                        </th>
                                        <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Program
                                        </th>
                                        <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Mapping
                                        </th>
                                        <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="unit in units" :key="unit.kodeunit"
                                        class="border-b border-gray-100 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3">{{ unit.kodeunit }}</td>
                                        <td class="px-4 py-3">{{ unit.namaunit }}</td>
                                        <td class="px-4 py-3">{{ unit.program || '-' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="text-xs text-gray-600">
                                                {{ mappingRatio }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <router-link
                                                :to="`/mutu/akreditasi-old/mapping/${edition.kodebanpt}/butir`"
                                                class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                                Kelola Mapping
                                            </router-link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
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
const { get } = useApi();

const loading = ref(true);
const edition = ref(null);
const units = ref([]);
const stats = ref({
    mapped_count: 0,
    total_butir: 0,
    unmapped_count: 0,
});

const mappingRatio = computed(() => {
    const mapped = Number(stats.value.mapped_count) || 0;
    const total = Number(stats.value.total_butir) || 0;
    return `${mapped}/${total}`;
});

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

const loadDetail = async () => {
    try {
        loading.value = true;
        const kodebanpt = route.params.kodebanpt;
        const response = await get(`/api/borang-mapping/edition/${kodebanpt}/detail`);
        if (response.success && response.data) {
            edition.value = response.data.edition;
            units.value = response.data.units || [];
            stats.value = response.data.stats || {
                mapped_count: 0,
                total_butir: 0,
                unmapped_count: 0,
            };
        } else {
            edition.value = null;
            units.value = [];
        }
    } catch (error) {
        console.error('Error loading edition detail:', error);
        edition.value = null;
        units.value = [];
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    loadDetail();
});
</script>

<style scoped>
/* Component styles */
</style>
