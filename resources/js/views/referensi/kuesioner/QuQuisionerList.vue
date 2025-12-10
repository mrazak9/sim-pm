<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Kuesioner Non Akademik
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola data kuesioner non akademik</p>
                    </div>
                    <button @click="openModal()"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Kuesioner
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <input v-model="filters.search" type="text" placeholder="Cari kode atau nama kuesioner..."
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                            @input="debouncedSearch" />
                    </div>
                    <div>
                        <select v-model="filters.isaktif" @change="applyFilters"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Status</option>
                            <option value="Y">Aktif</option>
                            <option value="T">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3 w-16">No</th>
                            <th class="px-6 py-3 w-40">Kode</th>
                            <th class="px-6 py-3">Nama Kuesioner</th>
                            <th class="px-6 py-3 w-32 text-center">Status</th>
                            <th class="px-6 py-3 w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="5" class="px-6 py-8 text-center">
                                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </td>
                        </tr>
                        <tr v-else-if="items.length === 0">
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                        <tr v-else v-for="(item, index) in items" :key="item.kodequisioner"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-gray-900 dark:text-white">
                                {{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ item.kodequisioner }}
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.namaquisioner }}</td>
                            <td class="px-6 py-4 text-center">
                                <span :class="[
                                    'inline-flex rounded-full px-3 py-1 text-xs font-medium',
                                    item.isaktif === 'Y'
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'
                                        : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300'
                                ]">
                                    {{ item.isaktif === 'Y' ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <button @click="openModal(item)" class="text-yellow-600 hover:text-yellow-700"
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
            <div v-if="pagination.last_page > 1" class="border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        Menampilkan {{ pagination.from }} - {{ pagination.to }} dari {{ pagination.total }} data
                    </div>
                    <div class="flex gap-2">
                        <button @click="changePage(pagination.current_page - 1)"
                            :disabled="pagination.current_page === 1"
                            class="rounded-md border border-gray-300 px-3 py-1 text-sm disabled:opacity-50 dark:border-gray-600 dark:text-white">
                            Previous
                        </button>
                        <button v-for="page in visiblePages" :key="page" @click="changePage(page)"
                            :class="page === pagination.current_page ? 'bg-blue-600 text-white' : 'border border-gray-300 dark:border-gray-600 dark:text-white'"
                            class="rounded-md px-3 py-1 text-sm">
                            {{ page }}
                        </button>
                        <button @click="changePage(pagination.current_page + 1)"
                            :disabled="pagination.current_page === pagination.last_page"
                            class="rounded-md border border-gray-300 px-3 py-1 text-sm disabled:opacity-50 dark:border-gray-600 dark:text-white">
                            Next
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-6">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>
                <div class="relative w-full max-w-md rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ isEdit ? 'Edit' : 'Tambah' }} Kuesioner
                        </h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="px-6 py-4">
                        <!-- Kode Kuesioner -->
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Kode Kuesioner <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.kodequisioner" type="text" placeholder="Masukkan kode kuesioner"
                                :disabled="isEdit" :class="[
                                    'w-full rounded-md border px-4 py-2 dark:bg-gray-700 dark:text-white',
                                    errors.kodequisioner ? 'border-red-500' : 'border-gray-300 dark:border-gray-600',
                                    isEdit ? 'bg-gray-100 dark:bg-gray-600 cursor-not-allowed' : ''
                                ]" />
                            <p v-if="errors.kodequisioner" class="mt-1 text-sm text-red-600">{{ errors.kodequisioner[0]
                                }}</p>
                        </div>

                        <!-- Nama Kuesioner -->
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Nama Kuesioner <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.namaquisioner" type="text" placeholder="Masukkan nama kuesioner"
                                :class="[
                                    'w-full rounded-md border px-4 py-2 dark:bg-gray-700 dark:text-white',
                                    errors.namaquisioner ? 'border-red-500' : 'border-gray-300 dark:border-gray-600'
                                ]" />
                            <p v-if="errors.namaquisioner" class="mt-1 text-sm text-red-600">{{ errors.namaquisioner[0]
                                }}</p>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.isaktif" :class="[
                                'w-full rounded-md border px-4 py-2 dark:bg-gray-700 dark:text-white',
                                errors.isaktif ? 'border-red-500' : 'border-gray-300 dark:border-gray-600'
                            ]">
                                <option value="">Pilih Status</option>
                                <option value="Y">Aktif</option>
                                <option value="T">Tidak Aktif</option>
                            </select>
                            <p v-if="errors.isaktif" class="mt-1 text-sm text-red-600">{{ errors.isaktif[0] }}</p>
                        </div>
                    </div>
                    <div
                        class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                        <button @click="closeModal"
                            class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                            Batal
                        </button>
                        <button @click="saveData" :disabled="saving"
                            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                            {{ saving ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
    name: 'QuQuisionerList',
    components: { MainLayout },
    data() {
        return {
            items: [],
            loading: false,
            saving: false,
            showModal: false,
            isEdit: false,
            editId: null,
            filters: {
                search: '',
                isaktif: '',
            },
            form: {
                kodequisioner: '',
                namaquisioner: '',
                isaktif: '',
            },
            errors: {},
            pagination: {
                current_page: 1,
                last_page: 1,
                per_page: 20,
                total: 0,
                from: 0,
                to: 0,
            },
            searchTimeout: null,
        };
    },
    computed: {
        visiblePages() {
            const pages = [];
            const current = this.pagination.current_page;
            const last = this.pagination.last_page;
            for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++) {
                pages.push(i);
            }
            return pages;
        },
    },
    mounted() {
        this.fetchData();
    },
    methods: {
        async fetchData(page = 1) {
            this.loading = true;
            try {
                const params = {
                    page,
                    per_page: this.pagination.per_page,
                    ...this.filters,
                };

                const response = await axios.get('/api/qu-quisioner', { params });

                if (response.data.success) {
                    this.items = response.data.data;
                    this.pagination = response.data.pagination;
                }
            } catch (error) {
                console.error('Error fetching data:', error);
                Swal.fire('Error', 'Gagal mengambil data', 'error');
            } finally {
                this.loading = false;
            }
        },
        debouncedSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.pagination.current_page = 1;
                this.fetchData();
            }, 500);
        },
        applyFilters() {
            this.pagination.current_page = 1;
            this.fetchData();
        },
        changePage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.fetchData(page);
            }
        },
        openModal(item = null) {
            this.errors = {};
            if (item) {
                this.isEdit = true;
                this.editId = item.kodequisioner;
                this.form = {
                    kodequisioner: item.kodequisioner,
                    namaquisioner: item.namaquisioner,
                    isaktif: item.isaktif,
                };
            } else {
                this.isEdit = false;
                this.editId = null;
                this.form = {
                    kodequisioner: '',
                    namaquisioner: '',
                    isaktif: '',
                };
            }
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.isEdit = false;
            this.editId = null;
            this.errors = {};
        },
        async saveData() {
            this.errors = {};
            this.saving = true;
            try {
                if (this.isEdit) {
                    await axios.put(`/api/qu-quisioner/${this.editId}`, this.form);
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Kuesioner berhasil diupdate',
                        timer: 1500,
                        showConfirmButton: false,
                    });
                } else {
                    await axios.post('/api/qu-quisioner', this.form);
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Kuesioner berhasil ditambahkan',
                        timer: 1500,
                        showConfirmButton: false,
                    });
                }
                this.closeModal();
                this.fetchData();
            } catch (error) {
                if (error.response?.status === 422) {
                    this.errors = error.response.data.errors || {};
                } else {
                    Swal.fire('Error', error.response?.data?.message || 'Gagal menyimpan data', 'error');
                }
            } finally {
                this.saving = false;
            }
        },
        confirmDelete(item) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus "${item.namaquisioner}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) this.deleteData(item.kodequisioner);
            });
        },
        async deleteData(id) {
            try {
                await axios.delete(`/api/qu-quisioner/${id}`);
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Kuesioner berhasil dihapus',
                    timer: 1500,
                    showConfirmButton: false,
                });
                this.fetchData();
            } catch (error) {
                Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
            }
        },
    },
};
</script>
