<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Penugasan Audit</h3>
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
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <input v-model="filters.search" type="text" placeholder="Cari no SK, perihal, tema audit..."
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
                    <select v-model="filters.periodeaudit"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="">Semua Periode</option>
                        <option v-for="periode in periodeList" :key="periode.periodeaudit"
                            :value="periode.periodeaudit">
                            {{ periode.periodeaudit }} - {{ periode.keterangan }}
                        </option>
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
                            <th class="px-4 py-3 w-32">Periode</th>
                            <th class="px-4 py-3 w-40">No SK</th>
                            <th class="px-4 py-3">Perihal</th>
                            <th class="px-4 py-3 w-40">Tema Audit</th>
                            <th class="px-4 py-3 w-32">Tgl SK</th>
                            <th class="px-4 py-3 w-40">Pemberi Tugas</th>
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
                        <tr v-else v-for="item in dataList" :key="item.periodeaudit"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ item.periodeaudit }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.nosk || '-' }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">
                                <div class="max-w-md">{{ item.perihal || '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.temaaudit || '-' }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">
                                {{ item.tglsktgs ? formatDate(item.tglsktgs) : '-' }}
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.namapemberitugas || '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <button @click="viewDetail(item)" class="text-blue-600 hover:text-blue-700"
                                        title="Detail">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button @click="openForm(item)" class="text-yellow-600 hover:text-yellow-700"
                                        title="Edit">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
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
            <div class="border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700 dark:text-gray-400">
                        Menampilkan {{ pagination.from }} - {{ pagination.to }} dari {{ pagination.total }}
                    </div>
                    <div class="flex gap-2">
                        <button @click="changePage(pagination.current_page - 1)" :disabled="!pagination.prev_page_url"
                            class="rounded-lg border px-4 py-2 disabled:opacity-50 dark:border-gray-600">
                            Previous
                        </button>
                        <button @click="changePage(pagination.current_page + 1)" :disabled="!pagination.next_page_url"
                            class="rounded-lg border px-4 py-2 disabled:opacity-50 dark:border-gray-600">
                            Next
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Modal -->
        <AuPenugasanForm v-if="showForm" :penugasan="selectedItem" @close="closeForm" @saved="handleSaved" />

        <!-- Detail Modal -->
        <AuPenugasanDetail v-if="showDetail" :penugasan="selectedItem" @close="closeDetail" />
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import MainLayout from '@/layouts/MainLayout.vue';
import AuPenugasanForm from './AuPenugasanForm.vue';
import AuPenugasanDetail from './AuPenugasanDetail.vue';

const loading = ref(false);
const dataList = ref([]);
const periodeList = ref([]);
const showForm = ref(false);
const showDetail = ref(false);
const selectedItem = ref(null);

const filters = ref({
    search: '',
    periodeaudit: '',
});

const pagination = ref({
    current_page: 1,
    per_page: 10,
    total: 0,
    from: 0,
    to: 0,
    prev_page_url: null,
    next_page_url: null,
});

let searchTimeout = null;

const debouncedSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetchData();
    }, 500);
};

const fetchData = async (page = 1) => {
    loading.value = true;
    try {
        const response = await axios.get('/api/au-penugasan', {
            params: {
                page,
                per_page: pagination.value.per_page,
                search: filters.value.search,
                periodeaudit: filters.value.periodeaudit,
            },
        });

        dataList.value = response.data.data;
        pagination.value = {
            current_page: response.data.meta.current_page,
            per_page: response.data.meta.per_page,
            total: response.data.meta.total,
            from: response.data.meta.from,
            to: response.data.meta.to,
            prev_page_url: response.data.links.prev,
            next_page_url: response.data.links.next,
        };
    } catch (error) {
        console.error('Error fetching data:', error);
        alert('Gagal memuat data');
    } finally {
        loading.value = false;
    }
};

const fetchPeriodeList = async () => {
    try {
        const response = await axios.get('/api/periode-audit/active');
        periodeList.value = response.data.data || [];
    } catch (error) {
        console.error('Error fetching periode:', error);
    }
};

const changePage = (page) => {
    if (page >= 1 && page <= pagination.value.last_page) {
        fetchData(page);
    }
};

const openForm = (item = null) => {
    selectedItem.value = item;
    showForm.value = true;
};

const closeForm = () => {
    showForm.value = false;
    selectedItem.value = null;
};

const viewDetail = (item) => {
    selectedItem.value = item;
    showDetail.value = true;
};

const closeDetail = () => {
    showDetail.value = false;
    selectedItem.value = null;
};

const handleSaved = () => {
    closeForm();
    fetchData(pagination.value.current_page);
};

const confirmDelete = async (item) => {
    if (!confirm(`Apakah Anda yakin ingin menghapus penugasan periode ${item.periodeaudit}?`)) {
        return;
    }

    try {
        await axios.delete(`/api/au-penugasan/${item.periodeaudit}`);
        alert('Penugasan berhasil dihapus');
        fetchData(pagination.value.current_page);
    } catch (error) {
        console.error('Error deleting:', error);
        alert('Gagal menghapus penugasan');
    }
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};

onMounted(() => {
    fetchData();
    fetchPeriodeList();
});
</script>
