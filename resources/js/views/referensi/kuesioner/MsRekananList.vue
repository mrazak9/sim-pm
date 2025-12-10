<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Rekanan</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Data rekanan kuesioner (Wali Mahasiswa
                            / Perusahaan)</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex flex-wrap gap-4">
                    <input v-model="search" type="text" placeholder="Cari nama, email, telepon, atau NIM..."
                        class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
                    <select v-model="filterJenis"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="W">Wali Mahasiswa</option>
                        <option value="P">Perusahaan</option>
                        <option value="">Semua Jenis</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3 w-16">ID</th>
                            <th class="px-4 py-3">Nama Rekanan</th>
                            <th class="px-4 py-3 w-32">Telepon</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3" v-if="filterJenis === 'W'">NIM Mahasiswa</th>
                            <th class="px-4 py-3 w-32">Jenis</th>
                            <th class="px-4 py-3 w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td :colspan="filterJenis === 'W' ? 7 : 6" class="px-6 py-8 text-center">
                                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </td>
                        </tr>
                        <tr v-else-if="items.length === 0">
                            <td :colspan="filterJenis === 'W' ? 7 : 6" class="px-6 py-8 text-center text-gray-500">Tidak
                                ada data</td>
                        </tr>
                        <tr v-else v-for="item in items" :key="item.idrekanan"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ item.idrekanan }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">
                                <div>
                                    <p class="font-medium">{{ item.namarekanan }}</p>
                                    <p v-if="item.alamatrekanan" class="text-xs text-gray-500 truncate max-w-xs">{{
                                        item.alamatrekanan }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ item.telepon || '-' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ item.email || '-' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400" v-if="filterJenis === 'W'">
                                {{ item.walimahasiswa || '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span :class="getJenisBadge(item.jenisrekanan)">
                                    {{ item.jenis_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <button @click="showDetail(item)" class="text-blue-600 hover:text-blue-700"
                                        title="Detail">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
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

        <!-- Detail Modal -->
        <div v-if="showModal" class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-6">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>
                <div class="relative w-full max-w-lg rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Rekanan</h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="px-6 py-4" v-if="selectedItem">
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">ID Rekanan</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ selectedItem.idrekanan
                                    }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Nama Rekanan</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ selectedItem.namarekanan
                                    }}</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Telepon</p>
                                    <p class="text-sm text-gray-900 dark:text-white">{{ selectedItem.telepon || '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Email</p>
                                    <p class="text-sm text-gray-900 dark:text-white">{{ selectedItem.email || '-' }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Alamat</p>
                                <p class="text-sm text-gray-900 dark:text-white">{{ selectedItem.alamatrekanan || '-' }}
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Jenis Rekanan</p>
                                    <span :class="getJenisBadge(selectedItem.jenisrekanan)">
                                        {{ selectedItem.jenis_label }}
                                    </span>
                                </div>
                                <div v-if="selectedItem.jenisrekanan === 'W'">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">NIM Mahasiswa</p>
                                    <p class="text-sm text-gray-900 dark:text-white">{{ selectedItem.walimahasiswa ||
                                        '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                        <button @click="closeModal"
                            class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                            Tutup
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
    name: 'MsRekananList',
    components: { MainLayout },
    data() {
        return {
            items: [],
            loading: false,
            search: '',
            filterJenis: 'W',
            searchTimeout: null,
            showModal: false,
            selectedItem: null,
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
    },
    methods: {
        async fetchData(page = 1) {
            this.loading = true;
            try {
                const params = {
                    page,
                    per_page: this.pagination.per_page,
                    search: this.search,
                    jenisrekanan: this.filterJenis,
                };
                const response = await axios.get('/api/ms-rekanan', { params });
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
        debouncedSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => this.fetchData(), 500);
        },
        changePage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.fetchData(page);
            }
        },
        getJenisBadge(jenis) {
            const badges = {
                'W': 'inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800',
                'P': 'inline-flex rounded-full bg-purple-100 px-2 py-1 text-xs font-semibold text-purple-800',
            };
            return badges[jenis] || 'inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800';
        },
        showDetail(item) {
            this.selectedItem = item;
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.selectedItem = null;
        },
        confirmDelete(item) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus "${item.namarekanan}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) this.deleteData(item.idrekanan);
            });
        },
        async deleteData(id) {
            try {
                await axios.delete(`/api/ms-rekanan/${id}`);
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Rekanan berhasil dihapus', timer: 1500, showConfirmButton: false });
                this.fetchData();
            } catch (error) {
                Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
            }
        },
    },
};
</script>
