<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Penugasan Audit ISO</h3>
                    <button @click="$router.push({ name: 'au-penugasan-iso-create' })"
                        class="inline-flex items-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <input v-model="filters.search" @input="debounceSearch" type="text"
                        placeholder="Cari no SK, perihal, tema..."
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    <select v-model="filters.periodeauditiso" @change="loadData"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="">Semua Periode</option>
                        <option v-for="periode in periodeList" :key="periode.periodeauditiso"
                            :value="periode.periodeauditiso">
                            {{ periode.periodeauditiso }} - {{ periode.namaperiode }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Info -->
            <div class="px-6 py-2 text-sm text-gray-600 dark:text-gray-400">
                Menampilkan {{ penugasanList.length }} data
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <div v-if="loading" class="p-8 text-center">
                    <div
                        class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-current border-r-transparent">
                    </div>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Memuat data...</p>
                </div>

                <div v-else-if="penugasanList.length === 0" class="p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Tidak ada data penugasan ISO</p>
                </div>

                <table v-else class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3 w-32">Periode</th>
                            <th class="px-4 py-3 w-40">No SK</th>
                            <th class="px-4 py-3">Perihal</th>
                            <th class="px-4 py-3 w-40">Tema Audit</th>
                            <th class="px-4 py-3 w-32">Tgl SK</th>
                            <th class="px-4 py-3 w-48">Pemberi Tugas</th>
                            <th class="px-4 py-3 w-32 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="item in penugasanList" :key="item.periodeauditiso"
                            class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 font-medium">{{ item.periodeauditiso }}</td>
                            <td class="px-4 py-3">{{ item.nosk || '-' }}</td>
                            <td class="px-4 py-3">{{ item.perihal || '-' }}</td>
                            <td class="px-4 py-3">{{ item.temaaudit || '-' }}</td>
                            <td class="px-4 py-3">{{ formatDate(item.tglsktgs) }}</td>
                            <td class="px-4 py-3">{{ item.namapemberitugas || '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-2">
                                    <button @click="viewDetail(item.periodeauditiso)"
                                        class="text-blue-600 hover:text-blue-800 dark:text-blue-400" title="Detail">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button @click="editItem(item.periodeauditiso)"
                                        class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400" title="Edit">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button @click="confirmDelete(item)"
                                        class="text-red-600 hover:text-red-800 dark:text-red-400" title="Hapus">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal"
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50"
            @click.self="showDeleteModal = false">
            <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Konfirmasi Hapus</h3>
                <p class="mb-6 text-gray-600 dark:text-gray-400">
                    Apakah Anda yakin ingin menghapus penugasan ISO periode <strong>{{ itemToDelete?.periodeauditiso
                    }}</strong>?
                </p>
                <div class="flex justify-end gap-3">
                    <button @click="showDeleteModal = false"
                        class="rounded-lg border border-gray-300 px-4 py-2 hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">
                        Batal
                    </button>
                    <button @click="deleteItem" class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
    name: 'AuPenugasanIsoList',
    components: {
        MainLayout
    },
    setup() {
        const router = useRouter();
        const loading = ref(false);
        const penugasanList = ref([]);
        const periodeList = ref([]);
        const filters = ref({
            periodeauditiso: '',
            search: ''
        });
        const showDeleteModal = ref(false);
        const itemToDelete = ref(null);
        let searchTimeout = null;

        const loadData = async () => {
            loading.value = true;
            try {
                const response = await axios.get('/api/au-penugasan-iso', { params: filters.value });
                if (response.data.success) {
                    penugasanList.value = response.data.data;
                }
            } catch (error) {
                console.error('Error loading data:', error);
                alert('Gagal memuat data penugasan ISO');
            } finally {
                loading.value = false;
            }
        };

        const loadPeriodeList = async () => {
            try {
                const response = await axios.get('/api/periode-audit-iso');
                if (response.data.success) {
                    periodeList.value = response.data.data;
                }
            } catch (error) {
                console.error('Error loading periode:', error);
            }
        };

        const debounceSearch = () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadData();
            }, 500);
        };

        const viewDetail = (id) => {
            router.push({ name: 'au-penugasan-iso-detail', params: { id } });
        };

        const editItem = (id) => {
            router.push({ name: 'au-penugasan-iso-edit', params: { id } });
        };

        const confirmDelete = (item) => {
            itemToDelete.value = item;
            showDeleteModal.value = true;
        };

        const deleteItem = async () => {
            try {
                const response = await axios.delete(`/api/au-penugasan-iso/${itemToDelete.value.periodeauditiso}`);
                if (response.data.success) {
                    alert('Penugasan ISO berhasil dihapus');
                    showDeleteModal.value = false;
                    itemToDelete.value = null;
                    loadData();
                }
            } catch (error) {
                console.error('Error deleting:', error);
                alert('Gagal menghapus penugasan ISO');
            }
        };

        const formatDate = (date) => {
            if (!date) return '-';
            return new Date(date).toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        };

        onMounted(() => {
            loadData();
            loadPeriodeList();
        });

        return {
            loading,
            penugasanList,
            periodeList,
            filters,
            showDeleteModal,
            itemToDelete,
            loadData,
            debounceSearch,
            viewDetail,
            editItem,
            confirmDelete,
            deleteItem,
            formatDate
        };
    }
};
</script>
