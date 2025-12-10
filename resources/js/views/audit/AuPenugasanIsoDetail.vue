<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button @click="$router.back()"
                            class="text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </button>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Penugasan Audit ISO</h3>
                    </div>
                    <div class="flex gap-2">
                        <button @click="editItem"
                            class="inline-flex items-center rounded-md bg-yellow-600 px-4 py-2 text-sm font-medium text-white hover:bg-yellow-700">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit
                        </button>
                        <button @click="confirmDelete"
                            class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus
                        </button>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div v-if="loading" class="p-8 text-center">
                <div
                    class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-current border-r-transparent">
                </div>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Memuat data...</p>
            </div>

            <div v-else-if="penugasan" class="p-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Periode Audit ISO -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">Periode Audit
                            ISO</label>
                        <p class="font-medium text-gray-900 dark:text-white">{{ penugasan.periodeauditiso }}</p>
                        <p v-if="penugasan.periode_audit_iso" class="text-sm text-gray-600 dark:text-gray-400">
                            {{ penugasan.periode_audit_iso.namaperiode }}
                        </p>
                    </div>

                    <!-- No SK -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">No SK</label>
                        <p class="text-gray-900 dark:text-white">{{ penugasan.nosk || '-' }}</p>
                    </div>

                    <!-- Perihal -->
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">Perihal</label>
                        <p class="text-gray-900 dark:text-white">{{ penugasan.perihal || '-' }}</p>
                    </div>

                    <!-- Tanggal SK Tugas -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal SK
                            Tugas</label>
                        <p class="text-gray-900 dark:text-white">{{ formatDate(penugasan.tglsktgs) }}</p>
                    </div>

                    <!-- Pemberi Tugas -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">Pemberi
                            Tugas</label>
                        <p class="text-gray-900 dark:text-white">{{ penugasan.namapemberitugas || '-' }}</p>
                    </div>

                    <!-- Tema Audit -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">Tema
                            Audit</label>
                        <p class="text-gray-900 dark:text-white">{{ penugasan.temaaudit || '-' }}</p>
                    </div>

                    <!-- Lingkup -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">Lingkup</label>
                        <p class="text-gray-900 dark:text-white">{{ penugasan.lingkup || '-' }}</p>
                    </div>

                    <!-- Tanggal Awal Rapat -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Awal
                            Rapat</label>
                        <p class="text-gray-900 dark:text-white">{{ formatDate(penugasan.tglawalrapat) }}</p>
                    </div>

                    <!-- Tanggal Akhir Rapat -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Akhir
                            Rapat</label>
                        <p class="text-gray-900 dark:text-white">{{ formatDate(penugasan.tglakhirrapat) }}</p>
                    </div>

                    <!-- File SK ISO -->
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-gray-500 dark:text-gray-400">File SK
                            ISO</label>
                        <p class="text-gray-900 dark:text-white">{{ penugasan.fileskiso || '-' }}</p>
                    </div>

                    <!-- Audit Info -->
                    <div class="md:col-span-2 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <h4 class="mb-3 text-sm font-medium text-gray-500 dark:text-gray-400">Informasi Audit</h4>
                        <div class="grid grid-cols-1 gap-4 text-sm md:grid-cols-3">
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Dibuat oleh:</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ penugasan.t_username || '-' }}
                                </p>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">IP Address:</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ penugasan.t_ipaddress || '-' }}
                                </p>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Terakhir diupdate:</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ penugasan.t_updatetime || '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal"
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50"
            @click.self="showDeleteModal = false">
            <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Konfirmasi Hapus</h3>
                <p class="mb-6 text-gray-600 dark:text-gray-400">
                    Apakah Anda yakin ingin menghapus penugasan ISO periode <strong>{{ penugasan?.periodeauditiso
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
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
    name: 'AuPenugasanIsoDetail',
    components: {
        MainLayout
    },
    setup() {
        const router = useRouter();
        const route = useRoute();
        const loading = ref(false);
        const penugasan = ref(null);
        const showDeleteModal = ref(false);

        const loadData = async () => {
            loading.value = true;
            try {
                const response = await axios.get(`/api/au-penugasan-iso/${route.params.id}`);
                if (response.data.success) {
                    penugasan.value = response.data.data;
                }
            } catch (error) {
                console.error('Error loading data:', error);
                alert('Gagal memuat data penugasan ISO');
                router.back();
            } finally {
                loading.value = false;
            }
        };

        const editItem = () => {
            router.push({ name: 'au-penugasan-iso-edit', params: { id: route.params.id } });
        };

        const confirmDelete = () => {
            showDeleteModal.value = true;
        };

        const deleteItem = async () => {
            try {
                const response = await axios.delete(`/api/au-penugasan-iso/${route.params.id}`);
                if (response.data.success) {
                    alert('Penugasan ISO berhasil dihapus');
                    router.push({ name: 'au-penugasan-iso-list' });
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
                month: 'long',
                year: 'numeric'
            });
        };

        onMounted(() => {
            loadData();
        });

        return {
            loading,
            penugasan,
            showDeleteModal,
            editItem,
            confirmDelete,
            deleteItem,
            formatDate
        };
    }
};
</script>
