<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pengumuman & Berita</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Daftar pengumuman dan berita</p>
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
                    <input v-model="search" type="text" placeholder="Cari judul atau isi pengumuman..."
                        class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
                    <select v-model="filterJenis"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="">Semua Jenis</option>
                        <option value="P">Pengumuman</option>
                        <option value="B">Berita</option>
                        <option value="I">Info</option>
                    </select>
                    <select v-model="filterStatus"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="expired">Expired</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3 w-16">ID</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3 w-28">Jenis</th>
                            <th class="px-4 py-3 w-28">Tgl Post</th>
                            <th class="px-4 py-3 w-28">Tgl Expired</th>
                            <th class="px-4 py-3 w-24">Status</th>
                            <th class="px-4 py-3 w-32">Aksi</th>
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
                        <tr v-else-if="items.length === 0">
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                        <tr v-else v-for="item in items" :key="item.idpengumuman"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ item.idpengumuman }}</td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ item.judulberita }}</p>
                                    <p v-if="item.isipengumuman" class="text-xs text-gray-500 truncate max-w-md">{{
                                        stripHtml(item.isipengumuman) }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span :class="getJenisBadge(item.jenis)">{{ item.jenis_label }}</span>
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ formatDate(item.tglpost) }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ formatDate(item.tglexpired) }}
                            </td>
                            <td class="px-4 py-3">
                                <span :class="getStatusBadge(item)">{{ item.is_active ? 'Aktif' : 'Expired' }}</span>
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

        <!-- Detail Modal -->
        <div v-if="showModal" class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-6">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>
                <div class="relative w-full max-w-2xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Pengumuman</h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="px-6 py-4" v-if="selectedItem">
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span :class="getJenisBadge(selectedItem.jenis)">{{ selectedItem.jenis_label }}</span>
                                <span :class="getStatusBadge(selectedItem)">{{ selectedItem.is_active ? 'Aktif' :
                                    'Expired' }}</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Judul</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-white">{{
                                    selectedItem.judulberita }}</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Post</p>
                                    <p class="text-sm text-gray-900 dark:text-white">{{ formatDate(selectedItem.tglpost)
                                        }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Expired</p>
                                    <p class="text-sm text-gray-900 dark:text-white">{{
                                        formatDate(selectedItem.tglexpired) }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Isi Pengumuman</p>
                                <div class="text-sm text-gray-900 dark:text-white whitespace-pre-wrap max-h-64 overflow-y-auto border rounded p-3 mt-1"
                                    v-html="selectedItem.isipengumuman || '-'"></div>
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

        <!-- Form Modal (Create/Edit) -->
        <div v-if="showFormModal" class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-6">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeFormModal"></div>
                <div class="relative w-full max-w-2xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ isEditing ? 'Edit' : 'Tambah'
                            }} Pengumuman</h3>
                        <button @click="closeFormModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <form @submit.prevent="saveData" class="px-6 py-4">
                        <div class="space-y-4">
                            <!-- Judul -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul
                                    <span class="text-red-500">*</span></label>
                                <input v-model="form.judulberita" type="text" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Masukkan judul pengumuman" />
                            </div>
                            <!-- Jenis -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis
                                    <span class="text-red-500">*</span></label>
                                <select v-model="form.jenis" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Jenis</option>
                                    <option value="P">Pengumuman</option>
                                    <option value="B">Berita</option>
                                    <option value="I">Info</option>
                                </select>
                            </div>
                            <!-- Tanggal -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal
                                        Post</label>
                                    <input v-model="form.tglpost" type="date"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal
                                        Expired</label>
                                    <input v-model="form.tglexpired" type="date"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                                </div>
                            </div>
                            <!-- Isi Pengumuman -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Isi
                                    Pengumuman</label>
                                <textarea v-model="form.isipengumuman" rows="6"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Masukkan isi pengumuman"></textarea>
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
    name: 'MsPengumumanList',
    components: { MainLayout },
    data() {
        return {
            items: [],
            loading: false,
            search: '',
            filterJenis: '',
            filterStatus: '',
            searchTimeout: null,
            showModal: false,
            showFormModal: false,
            selectedItem: null,
            isEditing: false,
            editingId: null,
            saving: false,
            form: {
                judulberita: '',
                jenis: '',
                tglpost: '',
                tglexpired: '',
                isipengumuman: '',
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
    },
    methods: {
        async fetchData(page = 1) {
            this.loading = true;
            try {
                const params = {
                    page,
                    per_page: this.pagination.per_page,
                    search: this.search,
                    jenis: this.filterJenis,
                    status: this.filterStatus,
                };
                const response = await axios.get('/api/ms-pengumuman', { params });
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
        formatDate(date) {
            if (!date) return '-';
            return new Date(date).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        },
        formatDateForInput(date) {
            if (!date) return '';
            const d = new Date(date);
            return d.toISOString().split('T')[0];
        },
        stripHtml(html) {
            if (!html) return '';
            return html.replace(/<[^>]*>/g, '').substring(0, 100);
        },
        getJenisBadge(jenis) {
            const badges = {
                'P': 'inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800',
                'B': 'inline-flex rounded-full bg-purple-100 px-2 py-1 text-xs font-semibold text-purple-800',
                'I': 'inline-flex rounded-full bg-cyan-100 px-2 py-1 text-xs font-semibold text-cyan-800',
            };
            return badges[jenis] || 'inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800';
        },
        getStatusBadge(item) {
            return item.is_active
                ? 'inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800'
                : 'inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800';
        },
        showDetail(item) {
            this.selectedItem = item;
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.selectedItem = null;
        },
        openCreateModal() {
            this.isEditing = false;
            this.editingId = null;
            this.form = {
                judulberita: '',
                jenis: 'P',
                tglpost: new Date().toISOString().split('T')[0],
                tglexpired: '',
                isipengumuman: '',
            };
            this.showFormModal = true;
        },
        openEditModal(item) {
            this.isEditing = true;
            this.editingId = item.idpengumuman;
            this.form = {
                judulberita: item.judulberita || '',
                jenis: item.jenis || 'P',
                tglpost: this.formatDateForInput(item.tglpost),
                tglexpired: this.formatDateForInput(item.tglexpired),
                isipengumuman: item.isipengumuman || '',
            };
            this.showFormModal = true;
        },
        closeFormModal() {
            this.showFormModal = false;
            this.isEditing = false;
            this.editingId = null;
            this.form = {
                judulberita: '',
                jenis: '',
                tglpost: '',
                tglexpired: '',
                isipengumuman: '',
            };
        },
        async saveData() {
            this.saving = true;
            try {
                const payload = {
                    judulberita: this.form.judulberita,
                    jenis: this.form.jenis,
                    tglpost: this.form.tglpost || null,
                    tglexpired: this.form.tglexpired || null,
                    isipengumuman: this.form.isipengumuman || null,
                };

                if (this.isEditing) {
                    await axios.put(`/api/ms-pengumuman/${this.editingId}`, payload);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pengumuman berhasil diperbarui', timer: 1500, showConfirmButton: false });
                } else {
                    await axios.post('/api/ms-pengumuman', payload);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pengumuman berhasil ditambahkan', timer: 1500, showConfirmButton: false });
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
                text: `Apakah Anda yakin ingin menghapus "${item.judulberita}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) this.deleteData(item.idpengumuman);
            });
        },
        async deleteData(id) {
            try {
                await axios.delete(`/api/ms-pengumuman/${id}`);
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pengumuman berhasil dihapus', timer: 1500, showConfirmButton: false });
                this.fetchData();
            } catch (error) {
                Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
            }
        },
    },
};
</script>
