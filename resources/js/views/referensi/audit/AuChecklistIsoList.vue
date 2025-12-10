<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Checklist Audit ISO</h3>
                    <button @click="openForm()"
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
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <input v-model="filters.search" type="text" placeholder="Cari no, pertanyaan, klausul..."
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
                    <input v-model="filters.klausul" type="text" placeholder="Filter klausul ISO..."
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
                    <select v-model="filters.is_aktif"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="">Semua Status</option>
                        <option value="Y">Aktif</option>
                        <option value="N">Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <!-- Info -->
            <div class="px-6 py-2 text-sm text-gray-600 dark:text-gray-400">
                Menampilkan {{ pagination.total }} data
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3 w-20">No</th>
                            <th class="px-4 py-3">Pertanyaan</th>
                            <th class="px-4 py-3 w-36">Bukti</th>
                            <th class="px-4 py-3 w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="7" class="px-6 py-8 text-center">
                                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </td>
                        </tr>
                        <tr v-else-if="dataList.length === 0">
                            <td colspan="7" class="px-6 py-8 text-center text-gray-900 dark:text-white">Tidak ada data
                            </td>
                        </tr>
                        <tr v-else v-for="item in dataList" :key="item.id"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ item.kode ||
                                item.nochecklistiso }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">
                                <div class="max-w-xl">{{ item.pertanyaan || item.standar || '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.bukti || item.dokumen || '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <button @click="openForm(item)" class="text-yellow-600 hover:text-yellow-700"
                                        title="Edit">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button @click="handleToggleActive(item)"
                                        :class="item.is_aktif ? 'text-orange-600' : 'text-green-600'"
                                        :title="item.is_aktif ? 'Nonaktifkan' : 'Aktifkan'">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path v-if="item.is_aktif" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>
                                    <button @click="confirmDelete(item)" class="text-red-600 hover:text-red-700"
                                        title="Hapus">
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

            <!-- Pagination -->
            <div v-if="pagination.total > 0"
                class="flex items-center justify-between border-t px-6 py-4 dark:border-gray-700">
                <span class="text-sm text-gray-700 dark:text-gray-400">{{ pagination.from }} - {{ pagination.to }} dari
                    {{ pagination.total }}</span>
                <div class="flex gap-2">
                    <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page === 1"
                        class="rounded border px-3 py-1 text-sm disabled:opacity-50">Prev</button>
                    <button @click="changePage(pagination.current_page + 1)"
                        :disabled="pagination.current_page === pagination.last_page"
                        class="rounded border px-3 py-1 text-sm disabled:opacity-50">Next</button>
                </div>
            </div>
        </div>

        <!-- Modal Form -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="mx-4 w-full max-w-2xl rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ editingItem ? 'Edit' : 'Tambah'
                        }} Checklist Audit ISO</h3>
                    <button @click="closeForm" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form @submit.prevent="handleSubmit" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">No Checklist
                                *</label>
                            <input v-model="form.kode" type="text" required maxlength="20" :disabled="!!editingItem"
                                :class="editingItem ? 'bg-gray-100 dark:bg-gray-600' : ''"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Contoh: 1, 2, 3..." />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Klausul
                                ISO</label>
                            <input v-model="form.klausul" type="text"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Contoh: 4.1, 5.2, 7.1.1" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Pertanyaan/Standar
                            *</label>
                        <textarea v-model="form.pertanyaan" rows="4" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Isi pertanyaan atau standar audit ISO"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Referensi</label>
                        <input v-model="form.referensi" type="text"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Contoh: ISO 9001:2015, dll" />
                    </div>
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Bukti/Dokumen</label>
                        <input v-model="form.bukti" type="text"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Contoh: Manual Mutu, SOP, dll" />
                    </div>
                    <div>
                        <label class="flex items-center">
                            <input v-model="form.is_aktif" type="checkbox"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600" />
                            <span class="ml-2 text-sm text-gray-900 dark:text-white">Aktif</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="closeForm"
                            class="rounded-lg border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-400">Batal</button>
                        <button type="submit" :disabled="loading"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700 disabled:opacity-50">
                            {{ loading ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import MainLayout from '@/layouts/MainLayout.vue';
import { useAuChecklistIsoApi } from '@/composables/useAuChecklistIsoApi';

const { loading, getList, create, update, remove, toggleActive } = useAuChecklistIsoApi();

const dataList = ref([]);
const filters = ref({ search: '', klausul: '', is_aktif: '' });
const pagination = ref({ current_page: 1, last_page: 1, per_page: 15, total: 0, from: 0, to: 0 });

const showModal = ref(false);
const editingItem = ref(null);
const form = ref({ kode: '', pertanyaan: '', klausul: '', referensi: '', bukti: '', is_aktif: true });

let searchTimeout = null;
const debouncedSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => fetchData(), 500);
};

const fetchData = async (page = 1) => {
    try {
        const params = { page, per_page: pagination.value.per_page, ...filters.value };
        Object.keys(params).forEach((k) => { if (params[k] === '') delete params[k]; });
        const response = await getList(params);
        if (response.success) {
            // Map response data untuk menangani field yang berbeda
            dataList.value = (response.data || []).map(item => ({
                ...item,
                is_aktif: item.is_aktif !== undefined ? item.is_aktif : (item.isaktif === 'Y')
            }));
            if (response.meta) pagination.value = response.meta;
        }
    } catch (error) {
        console.error(error);
    }
};

const changePage = (page) => {
    if (page >= 1 && page <= pagination.value.last_page) fetchData(page);
};

const openForm = (item = null) => {
    editingItem.value = item;
    if (item) {
        form.value = {
            kode: item.kode || item.nochecklistiso,
            pertanyaan: item.pertanyaan || item.standar || '',
            klausul: item.klausul || '',
            referensi: item.referensi || '',
            bukti: item.bukti || item.dokumen || '',
            is_aktif: item.is_aktif
        };
    } else {
        form.value = { kode: '', pertanyaan: '', klausul: '', referensi: '', bukti: '', is_aktif: true };
    }
    showModal.value = true;
};

const closeForm = () => {
    showModal.value = false;
    editingItem.value = null;
};

const handleSubmit = async () => {
    try {
        const response = editingItem.value ? await update(editingItem.value.id, form.value) : await create(form.value);
        if (response.success) {
            alert(editingItem.value ? 'Berhasil diupdate' : 'Berhasil ditambahkan');
            closeForm();
            fetchData(pagination.value.current_page);
        }
    } catch (error) {
        alert('Gagal menyimpan: ' + (error.response?.data?.message || error.message));
    }
};

const handleToggleActive = async (item) => {
    const action = item.is_aktif ? 'menonaktifkan' : 'mengaktifkan';
    if (confirm(`Yakin ingin ${action} checklist ini?`)) {
        try {
            await toggleActive(item.id);
            fetchData(pagination.value.current_page);
        } catch (error) {
            alert('Gagal mengubah status');
        }
    }
};

const confirmDelete = async (item) => {
    if (confirm(`Yakin ingin menghapus checklist ini?`)) {
        try {
            await remove(item.id);
            fetchData(pagination.value.current_page);
        } catch (error) {
            alert('Gagal menghapus');
        }
    }
};

onMounted(() => fetchData());
</script>
