<template>
    <MainLayout>
        <div class="periode-list">
            <!-- Page Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Periode BANPT</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Kelola periode pengisian akreditasi BAN-PT
                    </p>
                </div>
                <router-link to="/mutu/akreditasi-old/periode/form"
                    class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Periode
                </router-link>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900/20 dark:text-red-400">
                {{ error }}
            </div>

            <!-- Empty State -->
            <div v-else-if="periodes.length === 0" class="rounded-lg bg-white p-12 text-center dark:bg-gray-800">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-white">Tidak ada periode</h3>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Mulai dengan membuat periode baru</p>
            </div>

            <!-- Table -->
            <div v-else class="overflow-x-auto rounded-lg bg-white shadow dark:bg-gray-800">
                <table class="w-full">
                    <thead class="border-b border-gray-200 bg-gray-700 dark:border-gray-700 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-white">Periode</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-white">Nama Periode</th>
                            <th colspan="2" class="px-6 py-3 text-center text-sm font-semibold text-white">Periode
                                Pengisian</th>
                            <th colspan="2" class="px-6 py-3 text-center text-sm font-semibold text-white">Periode
                                Penilaian</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-white">Isaktif</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-white">Aksi</th>
                        </tr>
                        <tr class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
                            <th></th>
                            <th></th>
                            <th class="px-6 py-2 text-center text-xs font-medium text-gray-600 dark:text-gray-400">Tgl.
                                Awal</th>
                            <th class="px-6 py-2 text-center text-xs font-medium text-gray-600 dark:text-gray-400">Tgl.
                                Akhir</th>
                            <th class="px-6 py-2 text-center text-xs font-medium text-gray-600 dark:text-gray-400">Tgl.
                                Awal</th>
                            <th class="px-6 py-2 text-center text-xs font-medium text-gray-600 dark:text-gray-400">Tgl.
                                Akhir</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="periode in periodes" :key="periode.periodebanpt"
                            class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                {{ periode.periodebanpt }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                {{ periode.namaperiodebanpt }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600 dark:text-gray-400">
                                {{ formatDate(periode.tglawal) }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600 dark:text-gray-400">
                                {{ formatDate(periode.tglakhir) }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600 dark:text-gray-400">
                                {{ formatDate(periode.tglawalnilai) }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600 dark:text-gray-400">
                                {{ formatDate(periode.tglakhirnilai) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button v-if="periode.isaktif" class="text-yellow-500 hover:text-yellow-600"
                                    title="Periode Aktif">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                </button>
                                <button v-else class="text-gray-300 hover:text-gray-400" title="Periode Tidak Aktif">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                </button>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <router-link :to="`/mutu/akreditasi-old/periode/form/${periode.periodebanpt}`"
                                        class="inline-flex items-center rounded bg-blue-100 px-3 py-1 text-sm text-blue-700 hover:bg-blue-200 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                                        title="Edit">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </router-link>
                                    <button @click="deletePeriode(periode.periodebanpt)"
                                        class="inline-flex items-center rounded bg-red-100 px-3 py-1 text-sm text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400 dark:hover:bg-red-900/50"
                                        title="Hapus">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const loading = ref(true);
const error = ref(null);
const periodes = ref([]);
const { getPeriodes, deletePeriode: deleteApi } = useApi();

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    }).split('/').reverse().join('-');
};

const loadPeriodes = async () => {
    try {
        loading.value = true;
        error.value = null;
        const response = await getPeriodes();
        periodes.value = response.data || [];
    } catch (err) {
        error.value = 'Gagal memuat data periode';
        console.error(err);
    } finally {
        loading.value = false;
    }
};

const deletePeriode = async (periodebanpt) => {
    if (!confirm('Apakah Anda yakin ingin menghapus periode ini?')) {
        return;
    }

    try {
        await deleteApi(periodebanpt);
        periodes.value = periodes.value.filter(p => p.periodebanpt !== periodebanpt);
    } catch (err) {
        error.value = 'Gagal menghapus periode';
        console.error(err);
    }
};

onMounted(() => {
    loadPeriodes();
});
</script>
