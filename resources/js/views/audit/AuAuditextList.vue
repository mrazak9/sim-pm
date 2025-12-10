<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Audit External</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola data audit eksternal (BAN-PT, ISO, dll)</p>
                    </div>
                    <button @click="goToCreate" 
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Data
                    </button>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kolom</label>
                        <select v-model="filterColumn"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Kolom</option>
                            <option v-for="col in filterColumns" :key="col.value" :value="col.value">
                                {{ col.label }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kata Kunci</label>
                        <input v-model="filterKeyword" type="text" placeholder="Masukkan kata kunci..."
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                            @keyup.enter="applyFilter" />
                    </div>
                    <div class="flex items-end gap-2">
                        <button @click="applyFilter"
                            class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            Filter
                        </button>
                        <button @click="refreshData"
                            class="inline-flex items-center rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                            Refresh
                        </button>
                    </div>
                </div>

                <!-- Active Filters -->
                <div v-if="activeFilters.length > 0" class="flex flex-wrap gap-2">
                    <span v-for="(filter, index) in activeFilters" :key="index"
                        class="inline-flex items-center gap-2 rounded-full bg-blue-100 dark:bg-blue-900 px-3 py-1 text-sm text-blue-800 dark:text-blue-200">
                        <span>{{ getColumnLabel(filter.column) }}: {{ filter.value }}</span>
                        <button @click="removeFilter(index)" class="hover:text-blue-600 dark:hover:text-blue-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </span>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3 w-16">No</th>
                            <th class="px-6 py-3 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600" @click="sortBy('lembaga')">
                                <div class="flex items-center gap-2">
                                    Lembaga
                                    <svg v-if="sortColumn === 'lembaga'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            :d="sortOrder === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7'" />
                                    </svg>
                                </div>
                            </th>
                            <th class="px-6 py-3 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600" @click="sortBy('tglakhir')">
                                <div class="flex items-center gap-2">
                                    Tanggal Audit
                                    <svg v-if="sortColumn === 'tglakhir'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            :d="sortOrder === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7'" />
                                    </svg>
                                </div>
                            </th>
                            <th class="px-6 py-3">Opini</th>
                            <th class="px-6 py-3">Keterangan</th>
                            <th class="px-6 py-3 w-32 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="6" class="px-6 py-8 text-center">
                                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </td>
                        </tr>
                        <tr v-else-if="items.length === 0">
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                        <template v-else>
                            <tr v-for="(item, index) in items" :key="item.idauditext"
                                class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 text-gray-900 dark:text-white">{{ getRowNumber(index) }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ item.lembaga }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">{{ formatDate(item.tglakhir) }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.opini || '-' }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">
                                    <span class="line-clamp-2">{{ item.keterangan || '-' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <button v-if="item.fileauditext" @click="downloadFile(item.idauditext)" 
                                            class="text-green-600 hover:text-green-700 dark:text-green-400" title="Download">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </button>
                                        <button @click="goToEdit(item.idauditext)" 
                                            class="text-yellow-600 hover:text-yellow-700 dark:text-yellow-400" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button @click="confirmDelete(item.idauditext)" 
                                            class="text-red-600 hover:text-red-700 dark:text-red-400" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-gray-700 dark:text-gray-300">
                            Menampilkan {{ pagination.from }} - {{ pagination.to }} dari {{ pagination.total }} data
                        </span>
                        <select v-model="perPage" @change="changePerPage"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option :value="10">10</option>
                            <option :value="25">25</option>
                            <option :value="50">50</option>
                            <option :value="100">100</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="goToPage(1)" :disabled="pagination.current_page === 1"
                            class="rounded-md px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed dark:text-gray-300 dark:hover:bg-gray-700">
                            First
                        </button>
                        <button @click="goToPage(pagination.current_page - 1)" :disabled="pagination.current_page === 1"
                            class="rounded-md px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed dark:text-gray-300 dark:hover:bg-gray-700">
                            Previous
                        </button>
                        <span class="text-sm text-gray-700 dark:text-gray-300">
                            Page {{ pagination.current_page }} of {{ pagination.last_page }}
                        </span>
                        <button @click="goToPage(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page"
                            class="rounded-md px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed dark:text-gray-300 dark:hover:bg-gray-700">
                            Next
                        </button>
                        <button @click="goToPage(pagination.last_page)" :disabled="pagination.current_page === pagination.last_page"
                            class="rounded-md px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed dark:text-gray-300 dark:hover:bg-gray-700">
                            Last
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
    name: 'AuAuditextList',
    components: { MainLayout },
    data() {
        return {
            items: [],
            loading: false,
            pagination: {
                total: 0,
                per_page: 10,
                current_page: 1,
                last_page: 1,
                from: 0,
                to: 0,
            },
            perPage: 10,
            sortColumn: 'idauditext',
            sortOrder: 'desc',
            filterColumn: '',
            filterKeyword: '',
            activeFilters: [],
            filterColumns: [],
        };
    },
    mounted() {
        this.fetchFilterColumns();
        this.fetchData();
    },
    methods: {
        async fetchFilterColumns() {
            try {
                const response = await axios.get('/api/au-auditext/filter-columns');
                if (response.data.success) {
                    this.filterColumns = response.data.data;
                }
            } catch (error) {
                console.error('Error fetching filter columns:', error);
            }
        },
        async fetchData() {
            this.loading = true;
            try {
                const response = await axios.get('/api/au-auditext', {
                    params: {
                        page: this.pagination.current_page,
                        per_page: this.perPage,
                        sort_by: this.sortColumn,
                        sort_order: this.sortOrder,
                        filters: this.activeFilters,
                    },
                });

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
        sortBy(column) {
            if (this.sortColumn === column) {
                this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortColumn = column;
                this.sortOrder = 'asc';
            }
            this.fetchData();
        },
        applyFilter() {
            if (!this.filterColumn || !this.filterKeyword) {
                Swal.fire('Peringatan', 'Pilih kolom dan masukkan kata kunci', 'warning');
                return;
            }

            this.activeFilters.push({
                column: this.filterColumn,
                value: this.filterKeyword,
                operator: 'ILIKE',
            });

            this.filterColumn = '';
            this.filterKeyword = '';
            this.pagination.current_page = 1;
            this.fetchData();
        },
        removeFilter(index) {
            this.activeFilters.splice(index, 1);
            this.pagination.current_page = 1;
            this.fetchData();
        },
        refreshData() {
            this.activeFilters = [];
            this.filterColumn = '';
            this.filterKeyword = '';
            this.pagination.current_page = 1;
            this.fetchData();
        },
        changePerPage() {
            this.pagination.current_page = 1;
            this.fetchData();
        },
        goToPage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.pagination.current_page = page;
                this.fetchData();
            }
        },
        getRowNumber(index) {
            return (this.pagination.current_page - 1) * this.perPage + index + 1;
        },
        getColumnLabel(value) {
            const column = this.filterColumns.find(col => col.value === value);
            return column ? column.label : value;
        },
        formatDate(date) {
            if (!date) return '-';
            const d = new Date(date);
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();
            return `${day}/${month}/${year}`;
        },
        goToCreate() {
            this.$router.push('/audit/audit-external/create');
        },
        goToEdit(id) {
            this.$router.push(`/audit/audit-external/${id}/edit`);
        },
        async downloadFile(id) {
            try {
                const response = await axios.get(`/api/au-auditext/${id}/download`, {
                    responseType: 'blob',
                });

                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', `audit_${id}.pdf`);
                document.body.appendChild(link);
                link.click();
                link.remove();
            } catch (error) {
                console.error('Error downloading file:', error);
                Swal.fire('Error', 'Gagal mendownload file', 'error');
            }
        },
        confirmDelete(id) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: 'Apakah Anda yakin ingin menghapus data ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteData(id);
                }
            });
        },
        async deleteData(id) {
            try {
                const response = await axios.delete(`/api/au-auditext/${id}`);
                if (response.data.success) {
                    Swal.fire('Berhasil', 'Data berhasil dihapus', 'success');
                    this.fetchData();
                }
            } catch (error) {
                console.error('Error deleting data:', error);
                Swal.fire('Error', 'Gagal menghapus data', 'error');
            }
        },
    },
};
</script>
