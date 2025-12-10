<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Program</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Daftar program kerja</p>
                    </div>
                    <button @click="openCreateModal"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex flex-wrap gap-4">
                    <input v-model="search" type="text" placeholder="Cari kode atau nama program..."
                        class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
                    <select v-model="filterRenstra"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="">Semua Renstra</option>
                        <option v-for="renstra in renstraOptions" :key="renstra.id" :value="renstra.id">
                            {{ renstra.kode }} - {{ renstra.namarenstra }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3 w-32 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600"
                                @click="toggleSort('kodeprogram')">
                                <div class="flex items-center gap-1">
                                    Kode
                                    <svg v-if="sortBy === 'kodeprogram'" class="h-4 w-4"
                                        :class="{ 'rotate-180': sortDir === 'desc' }" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 15l7-7 7 7" />
                                    </svg>
                                </div>
                            </th>
                            <th class="px-4 py-3 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600"
                                @click="toggleSort('namaprogram')">
                                <div class="flex items-center gap-1">
                                    Nama Program
                                    <svg v-if="sortBy === 'namaprogram'" class="h-4 w-4"
                                        :class="{ 'rotate-180': sortDir === 'desc' }" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 15l7-7 7 7" />
                                    </svg>
                                </div>
                            </th>
                            <th class="px-4 py-3 w-48">Sasaran</th>
                            <th class="px-4 py-3 w-48">Renstra</th>
                            <th class="px-4 py-3 w-32">Aksi</th>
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
                        <tr v-else v-for="item in items" :key="item.kodeprogram"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ item.kodeprogram }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.namaprogram }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ item.namasasaran || '-' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ item.namarenstra || '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <button @click="openEditModal(item)" class="text-yellow-600 hover:text-yellow-700"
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

        <!-- Form Modal (Create/Edit) -->
        <div v-if="showFormModal" class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-6">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeFormModal"></div>
                <div class="relative w-full max-w-lg rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ isEditing ? 'Edit' : 'Tambah'
                            }} Program</h3>
                        <button @click="closeFormModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <form @submit.prevent="saveData" class="px-6 py-4">
                        <div class="space-y-4">
                            <!-- Kode Program -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode
                                    Program <span class="text-red-500">*</span></label>
                                <input v-model="form.kodeprogram" type="text" required maxlength="50"
                                    :disabled="isEditing"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white disabled:bg-gray-100 disabled:cursor-not-allowed"
                                    placeholder="Contoh: PRG-01" />
                            </div>
                            <!-- Nama Program -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama
                                    Program <span class="text-red-500">*</span></label>
                                <textarea v-model="form.namaprogram" required rows="3"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Masukkan nama program"></textarea>
                            </div>
                            <!-- Rencana Strategis -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rencana
                                    Strategis</label>
                                <select v-model="form.koderenstra"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Rencana Strategis</option>
                                    <option v-for="renstra in renstraOptions" :key="renstra.id" :value="renstra.id">
                                        {{ renstra.kode }} - {{ renstra.namarenstra }}
                                    </option>
                                </select>
                            </div>
                            <!-- Sasaran Kerja -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sasaran
                                    Kerja</label>
                                <select v-model="form.kodesasaran"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Sasaran Kerja</option>
                                    <option v-for="sasaran in sasaranOptions" :key="sasaran.kodesasaran"
                                        :value="sasaran.kodesasaran">
                                        {{ sasaran.kodesasaran }} - {{ sasaran.namasasaran }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" @click="closeFormModal"
                                class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                                Batal
                            </button>
                            <button type="submit" :disabled="saving"
                                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                                <span v-if="saving">Menyimpan...</span>
                                <span v-else>{{ isEditing ? 'Update' : 'Simpan' }}</span>
                            </button>
                        </div>
                    </form>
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
    name: 'RkProgramList',
    components: { MainLayout },
    data() {
        return {
            items: [],
            renstraOptions: [],
            sasaranOptions: [],
            loading: false,
            search: '',
            filterRenstra: '',
            sortBy: 'kodeprogram',
            sortDir: 'asc',
            searchTimeout: null,
            showFormModal: false,
            isEditing: false,
            editingId: null,
            saving: false,
            form: {
                kodeprogram: '',
                namaprogram: '',
                kodesasaran: '',
                koderenstra: '',
            },
            pagination: {
                current_page: 1,
                last_page: 1,
                per_page: 10,
                total: 0,
                from: 0,
                to: 0,
            },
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
        this.fetchRenstraOptions();
        this.fetchSasaranOptions();
    },
    methods: {
        async fetchData(page = 1) {
            this.loading = true;
            try {
                const params = {
                    page,
                    per_page: this.pagination.per_page,
                    search: this.search,
                    sort_by: this.sortBy,
                    sort_dir: this.sortDir,
                    koderenstra: this.filterRenstra,
                };
                const response = await axios.get('/api/rk-program', { params });
                this.items = response.data.data;
                this.pagination = {
                    current_page: response.data.current_page,
                    last_page: response.data.last_page,
                    per_page: response.data.per_page,
                    total: response.data.total,
                    from: response.data.from,
                    to: response.data.to,
                };
            } catch (error) {
                console.error('Error fetching data:', error);
                Swal.fire('Error', 'Gagal mengambil data', 'error');
            } finally {
                this.loading = false;
            }
        },
        async fetchRenstraOptions() {
            try {
                const response = await axios.get('/api/rk-program-renstra/all');
                this.renstraOptions = response.data;
            } catch (error) {
                console.error('Error fetching renstra options:', error);
            }
        },
        async fetchSasaranOptions() {
            try {
                const response = await axios.get('/api/rk-sasaran/all');
                this.sasaranOptions = response.data;
            } catch (error) {
                console.error('Error fetching sasaran options:', error);
            }
        },
        debouncedSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => this.fetchData(), 500);
        },
        toggleSort(column) {
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortBy = column;
                this.sortDir = 'asc';
            }
            this.fetchData();
        },
        changePage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.fetchData(page);
            }
        },
        openCreateModal() {
            this.isEditing = false;
            this.editingId = null;
            this.form = { kodeprogram: '', namaprogram: '', kodesasaran: '', koderenstra: '' };
            this.showFormModal = true;
        },
        openEditModal(item) {
            this.isEditing = true;
            this.editingId = item.kodeprogram;
            this.form = {
                kodeprogram: item.kodeprogram,
                namaprogram: item.namaprogram || '',
                kodesasaran: item.kodesasaran || '',
                koderenstra: item.koderenstra || '',
            };
            this.showFormModal = true;
        },
        closeFormModal() {
            this.showFormModal = false;
            this.isEditing = false;
            this.editingId = null;
            this.form = { kodeprogram: '', namaprogram: '', kodesasaran: '', koderenstra: '' };
        },
        async saveData() {
            this.saving = true;
            try {
                const payload = {
                    kodeprogram: this.form.kodeprogram,
                    namaprogram: this.form.namaprogram,
                    kodesasaran: this.form.kodesasaran || null,
                    koderenstra: this.form.koderenstra || null,
                };

                if (this.isEditing) {
                    await axios.put(`/api/rk-program/${this.editingId}`, payload);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Program berhasil diperbarui', timer: 1500, showConfirmButton: false });
                } else {
                    await axios.post('/api/rk-program', payload);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Program berhasil ditambahkan', timer: 1500, showConfirmButton: false });
                }
                this.closeFormModal();
                this.fetchData();
            } catch (error) {
                console.error('Error saving data:', error);
                const message = error.response?.data?.message || 'Gagal menyimpan data';
                Swal.fire('Error', message, 'error');
            } finally {
                this.saving = false;
            }
        },
        confirmDelete(item) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus "${item.namaprogram}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) this.deleteData(item.kodeprogram);
            });
        },
        async deleteData(kodeprogram) {
            try {
                await axios.delete(`/api/rk-program/${kodeprogram}`);
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Program berhasil dihapus', timer: 1500, showConfirmButton: false });
                this.fetchData();
            } catch (error) {
                Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
            }
        },
    },
};
</script>
