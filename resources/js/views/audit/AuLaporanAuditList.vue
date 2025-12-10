<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Laporan Audit Internal</h3>
                    <router-link :to="{ name: 'au-laporan-audit-create' }"
                        class="inline-flex items-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Laporan
                    </router-link>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                    <select v-model="filters.periodeaudit"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchLaporan">
                        <option value="">Semua Periode</option>
                        <option v-for="periode in periodeList" :key="periode.periodeaudit"
                            :value="periode.periodeaudit">
                            {{ periode.keterangan }}
                        </option>
                    </select>
                    <select v-model="filters.kodeunit"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchLaporan">
                        <option value="">Semua Unit</option>
                        <option v-for="unit in unitList" :key="unit.kodeunit" :value="unit.kodeunit">
                            {{ unit.namaunit }}
                        </option>
                    </select>
                    <select v-model="filters.isselesai"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchLaporan">
                        <option value="">Semua Status</option>
                        <option value="T">Belum Selesai</option>
                        <option value="Y">Selesai</option>
                    </select>
                    <input v-model="filters.search" type="text" placeholder="Cari kode laporan..."
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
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
                            <th class="px-4 py-3 w-40">Kode Laporan</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Unit Kerja</th>
                            <th class="px-4 py-3 w-32">Tanggal</th>
                            <th class="px-4 py-3 w-24">Status</th>
                            <th class="px-4 py-3 w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="6" class="px-6 py-8 text-center">
                                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </td>
                        </tr>
                        <tr v-else-if="laporan.length === 0">
                            <td colspan="6" class="px-6 py-8 text-center text-gray-900 dark:text-white">Tidak ada data
                            </td>
                        </tr>
                        <tr v-else v-for="item in laporan" :key="item.kodelap"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ item.kodelap }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">
                                {{ item.periode_audit?.keterangan || item.periodeaudit || '-' }}
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">
                                {{ item.unit?.namaunit || item.kodeunit || '-' }}
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">{{ formatDate(item.tglaudit) }}</td>
                            <td class="px-4 py-3">
                                <span :class="getStatusBadge(item.isselesai)">
                                    {{ item.isselesai === 'Y' ? 'Selesai' : 'Belum Selesai' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <router-link
                                        :to="{ name: 'au-laporan-audit-detail', params: { kodelap: item.kodelap } }"
                                        class="text-blue-600 hover:text-blue-700" title="Detail">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </router-link>
                                    <router-link
                                        :to="{ name: 'au-laporan-audit-edit', params: { kodelap: item.kodelap } }"
                                        class="text-yellow-600 hover:text-yellow-700" title="Edit">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </router-link>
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
    </MainLayout>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
    name: 'AuLaporanAuditList',
    components: {
        MainLayout,
    },
    data() {
        return {
            laporan: [],
            periodeList: [],
            unitList: [],
            loading: false,
            filters: {
                periodeaudit: '',
                kodeunit: '',
                isselesai: '',
                search: '',
            },
            pagination: {
                current_page: 1,
                last_page: 1,
                per_page: 10,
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
        this.fetchPeriode();
        this.fetchUnit();
        this.fetchLaporan();
    },
    methods: {
        async fetchPeriode() {
            try {
                const response = await axios.get('/api/periode-audit/active');
                this.periodeList = response.data.data || response.data;
            } catch (error) {
                console.error('Error fetching periode:', error);
            }
        },
        async fetchUnit() {
            try {
                const response = await axios.get('/api/ms-unit');
                this.unitList = response.data.data || response.data;
            } catch (error) {
                console.error('Error fetching unit:', error);
            }
        },
        async fetchLaporan(page = 1) {
            this.loading = true;
            try {
                const params = {
                    page,
                    per_page: this.pagination.per_page,
                    ...this.filters,
                };

                const response = await axios.get('/api/au-laporan-audit', { params });

                this.laporan = response.data.data;
                this.pagination = {
                    current_page: response.data.current_page,
                    last_page: response.data.last_page,
                    per_page: response.data.per_page,
                    total: response.data.total,
                    from: response.data.from,
                    to: response.data.to,
                };
            } catch (error) {
                console.error('Error fetching laporan:', error);
                Swal.fire('Error', 'Gagal mengambil data laporan', 'error');
            } finally {
                this.loading = false;
            }
        },
        debouncedSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.fetchLaporan();
            }, 500);
        },
        changePage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.fetchLaporan(page);
            }
        },
        formatDate(date) {
            if (!date) return '-';
            return new Date(date).toLocaleDateString('id-ID');
        },
        getStatusBadge(isselesai) {
            const badges = {
                T: 'inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                Y: 'inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-300',
            };
            return badges[isselesai] || badges.T;
        },
        confirmDelete(item) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus laporan ${item.kodelap}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteLaporan(item.kodelap);
                }
            });
        },
        async deleteLaporan(kodelap) {
            try {
                await axios.delete(`/api/au-laporan-audit/${kodelap}`);
                Swal.fire('Berhasil', 'Laporan berhasil dihapus', 'success');
                this.fetchLaporan();
            } catch (error) {
                console.error('Error deleting laporan:', error);
                Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus laporan', 'error');
            }
        },
    },
};
</script>
