<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Indikator Kinerja</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Daftar indikator kinerja utama</p>
                    </div>
                    <div class="flex gap-2">
                        <button @click="downloadTemplate"
                            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Template
                        </button>
                        <button @click="showImportModal = true"
                            class="inline-flex items-center gap-2 rounded-lg border border-green-600 px-4 py-2 text-sm font-medium text-green-600 hover:bg-green-50">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            Import
                        </button>
                        <button @click="openCreateModal"
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex flex-wrap gap-4">
                    <input v-model="search" type="text" placeholder="Cari no IK atau nama..."
                        class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
                    <select v-model="filterRenstra"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="">Semua Renstra</option>
                        <option v-for="r in renstraOptions" :key="r.id" :value="r.id">{{ r.kode }} - {{ r.namarenstra }}
                        </option>
                    </select>
                    <select v-model="filterProgram"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="">Semua Program</option>
                        <option v-for="p in programOptions" :key="p.kodeprogram" :value="p.kodeprogram">{{ p.kodeprogram
                        }}</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-3 py-3 w-16">No</th>
                            <th class="px-3 py-3 w-24">No IK</th>
                            <th class="px-3 py-3">Nama Indikator</th>
                            <th class="px-3 py-3 w-24">Kategori</th>
                            <th class="px-3 py-3 w-20">Ukuran</th>
                            <th class="px-3 py-3 w-16 text-center">Univ</th>
                            <th class="px-3 py-3 w-16 text-center">Fak</th>
                            <th class="px-3 py-3 w-16 text-center">Prodi</th>
                            <th class="px-3 py-3 w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="9" class="px-6 py-8 text-center"><svg
                                    class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg></td>
                        </tr>
                        <tr v-else-if="items.length === 0">
                            <td colspan="9" class="px-6 py-8 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                        <tr v-else v-for="item in items" :key="item.id"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-3 py-2 text-gray-900 dark:text-white">{{ item.nourut }}</td>
                            <td class="px-3 py-2 font-medium text-gray-900 dark:text-white">{{ item.noik }}</td>
                            <td class="px-3 py-2 text-gray-900 dark:text-white">{{ item.namaik }}</td>
                            <td class="px-3 py-2 text-gray-600 dark:text-gray-400">{{ item.kategori || '-' }}</td>
                            <td class="px-3 py-2 text-gray-600 dark:text-gray-400">{{ item.ukuran || '-' }}</td>
                            <td class="px-3 py-2 text-center"><span
                                    :class="item.univ ? 'text-green-600' : 'text-gray-300'">{{ item.univ ? '✓' : '-'
                                    }}</span></td>
                            <td class="px-3 py-2 text-center"><span
                                    :class="item.fakultas ? 'text-green-600' : 'text-gray-300'">{{ item.fakultas ? '✓' :
                                        '-' }}</span></td>
                            <td class="px-3 py-2 text-center"><span
                                    :class="item.prodi ? 'text-green-600' : 'text-gray-300'">{{ item.prodi ? '✓' : '-'
                                    }}</span></td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <button @click="openEditModal(item)" class="text-yellow-600 hover:text-yellow-700"
                                        title="Edit"><svg class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg></button>
                                    <button @click="confirmDelete(item)" class="text-red-600 hover:text-red-700"
                                        title="Hapus"><svg class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="pagination.last_page > 1" class="border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600 dark:text-gray-400">Menampilkan {{ pagination.from }} - {{
                        pagination.to }} dari {{ pagination.total }} data</div>
                    <div class="flex gap-2">
                        <button @click="changePage(pagination.current_page - 1)"
                            :disabled="pagination.current_page === 1"
                            class="rounded-md border border-gray-300 px-3 py-1 text-sm disabled:opacity-50 dark:border-gray-600 dark:text-white">Previous</button>
                        <button v-for="page in visiblePages" :key="page" @click="changePage(page)"
                            :class="page === pagination.current_page ? 'bg-blue-600 text-white' : 'border border-gray-300 dark:border-gray-600 dark:text-white'"
                            class="rounded-md px-3 py-1 text-sm">{{ page }}</button>
                        <button @click="changePage(pagination.current_page + 1)"
                            :disabled="pagination.current_page === pagination.last_page"
                            class="rounded-md border border-gray-300 px-3 py-1 text-sm disabled:opacity-50 dark:border-gray-600 dark:text-white">Next</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Modal -->
        <div v-if="showFormModal" class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-6">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeFormModal"></div>
                <div class="relative w-full max-w-2xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ isEditing ? 'Edit' : 'Tambah'
                        }} Indikator</h3>
                        <button @click="closeFormModal" class="text-gray-400 hover:text-gray-600"><svg class="h-6 w-6"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg></button>
                    </div>
                    <form @submit.prevent="saveData" class="px-6 py-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No
                                    Urut</label><input v-model="form.nourut" type="number"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No IK
                                    <span class="text-red-500">*</span></label><input v-model="form.noik" type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div class="col-span-2"><label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama
                                    Indikator <span class="text-red-500">*</span></label><textarea v-model="form.namaik"
                                    required rows="2"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                            </div>
                            <div><label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label><input
                                    v-model="form.kategori" type="text"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div><label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ukuran</label><input
                                    v-model="form.ukuran" type="text"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div class="col-span-2"><label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Program</label><select
                                    v-model="form.kodeprogram"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Program</option>
                                    <option v-for="p in programOptions" :key="p.kodeprogram" :value="p.kodeprogram">{{
                                        p.kodeprogram }} - {{ p.namaprogram }}</option>
                                </select></div>
                            <div class="col-span-2"><label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit
                                    Terkait</label>
                                <div class="flex flex-wrap gap-4">
                                    <label class="flex items-center gap-2"><input type="checkbox" v-model="form.univ"
                                            class="rounded" /><span class="text-sm">Universitas</span></label>
                                    <label class="flex items-center gap-2"><input type="checkbox"
                                            v-model="form.fakultas" class="rounded" /><span
                                            class="text-sm">Fakultas</span></label>
                                    <label class="flex items-center gap-2"><input type="checkbox" v-model="form.prodi"
                                            class="rounded" /><span class="text-sm">Prodi</span></label>
                                    <label class="flex items-center gap-2"><input type="checkbox" v-model="form.btik"
                                            class="rounded" /><span class="text-sm">BTIK</span></label>
                                    <label class="flex items-center gap-2"><input type="checkbox" v-model="form.bap"
                                            class="rounded" /><span class="text-sm">BAP</span></label>
                                    <label class="flex items-center gap-2"><input type="checkbox" v-model="form.sdm"
                                            class="rounded" /><span class="text-sm">SDM</span></label>
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" @click="closeFormModal"
                                class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300">Batal</button>
                            <button type="submit" :disabled="saving"
                                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">{{
                                    saving ? 'Menyimpan...' : (isEditing ? 'Update' : 'Simpan') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Import Modal -->
        <div v-if="showImportModal" class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-6">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="showImportModal = false"></div>
                <div class="relative w-full max-w-md rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Import Excel</h3>
                        <button @click="showImportModal = false" class="text-gray-400 hover:text-gray-600"><svg
                                class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg></button>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Upload file Excel (.xlsx) dengan format
                            sesuai template.</p>
                        <input type="file" ref="importFile" accept=".xlsx,.xls"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    </div>
                    <div
                        class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        <button @click="showImportModal = false"
                            class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300">Batal</button>
                        <button @click="importData" :disabled="importing"
                            class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50">{{
                                importing ? 'Mengimport...' : 'Import' }}</button>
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
    name: 'RkIndikatorList',
    components: { MainLayout },
    data() {
        return {
            items: [], renstraOptions: [], programOptions: [], loading: false, search: '', filterRenstra: '', filterProgram: '', sortBy: 'nourut', sortDir: 'asc', searchTimeout: null,
            showFormModal: false, showImportModal: false, isEditing: false, editingId: null, saving: false, importing: false,
            form: { nourut: '', noik: '', namaik: '', kategori: '', ukuran: '', kodeprogram: '', univ: false, fakultas: false, prodi: false, btik: false, bap: false, sdm: false },
            pagination: { current_page: 1, last_page: 1, per_page: 10, total: 0, from: 0, to: 0 },
        };
    },
    computed: {
        visiblePages() {
            const pages = [], current = this.pagination.current_page, last = this.pagination.last_page;
            for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++) pages.push(i);
            return pages;
        },
    },
    mounted() { this.fetchData(); this.fetchRenstraOptions(); this.fetchProgramOptions(); },
    methods: {
        async fetchData(page = 1) {
            this.loading = true;
            try {
                const params = { page, per_page: this.pagination.per_page, search: this.search, sort_by: this.sortBy, sort_dir: this.sortDir, koderenstra: this.filterRenstra, kodeprogram: this.filterProgram };
                const response = await axios.get('/api/rk-indikator', { params });
                this.items = response.data.data;
                this.pagination = { current_page: response.data.current_page, last_page: response.data.last_page, per_page: response.data.per_page, total: response.data.total, from: response.data.from, to: response.data.to };
            } catch (error) { Swal.fire('Error', 'Gagal mengambil data', 'error'); } finally { this.loading = false; }
        },
        async fetchRenstraOptions() { try { const r = await axios.get('/api/rk-program-renstra/all'); this.renstraOptions = r.data; } catch (e) { console.error(e); } },
        async fetchProgramOptions() { try { const r = await axios.get('/api/rk-program/all'); this.programOptions = r.data; } catch (e) { console.error(e); } },
        debouncedSearch() { clearTimeout(this.searchTimeout); this.searchTimeout = setTimeout(() => this.fetchData(), 500); },
        changePage(page) { if (page >= 1 && page <= this.pagination.last_page) this.fetchData(page); },
        openCreateModal() { this.isEditing = false; this.editingId = null; this.form = { nourut: '', noik: '', namaik: '', kategori: '', ukuran: '', kodeprogram: '', univ: false, fakultas: false, prodi: false, btik: false, bap: false, sdm: false }; this.showFormModal = true; },
        openEditModal(item) { this.isEditing = true; this.editingId = item.id; this.form = { nourut: item.nourut || '', noik: item.noik || '', namaik: item.namaik || '', kategori: item.kategori || '', ukuran: item.ukuran || '', kodeprogram: item.kodeprogram || '', univ: !!item.univ, fakultas: !!item.fakultas, prodi: !!item.prodi, btik: !!item.btik, bap: !!item.bap, sdm: !!item.sdm }; this.showFormModal = true; },
        closeFormModal() { this.showFormModal = false; this.isEditing = false; this.editingId = null; },
        async saveData() {
            this.saving = true;
            try {
                const payload = { ...this.form, nourut: this.form.nourut || null };
                if (this.isEditing) { await axios.put(`/api/rk-indikator/${this.editingId}`, payload); Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Indikator berhasil diperbarui', timer: 1500, showConfirmButton: false }); }
                else { await axios.post('/api/rk-indikator', payload); Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Indikator berhasil ditambahkan', timer: 1500, showConfirmButton: false }); }
                this.closeFormModal(); this.fetchData();
            } catch (error) { Swal.fire('Error', error.response?.data?.message || 'Gagal menyimpan data', 'error'); } finally { this.saving = false; }
        },
        confirmDelete(item) { Swal.fire({ title: 'Konfirmasi Hapus', text: `Hapus indikator "${item.noik}"?`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal' }).then((r) => { if (r.isConfirmed) this.deleteData(item.id); }); },
        async deleteData(id) { try { await axios.delete(`/api/rk-indikator/${id}`); Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Indikator berhasil dihapus', timer: 1500, showConfirmButton: false }); this.fetchData(); } catch (e) { Swal.fire('Error', e.response?.data?.message || 'Gagal menghapus', 'error'); } },
        downloadTemplate() { window.location.href = '/api/rk-indikator/download-template'; },
        async importData() {
            const file = this.$refs.importFile?.files[0];
            if (!file) { Swal.fire('Error', 'Pilih file terlebih dahulu', 'error'); return; }
            this.importing = true;
            try {
                const formData = new FormData(); formData.append('file', file);
                const r = await axios.post('/api/rk-indikator/import', formData, { headers: { 'Content-Type': 'multipart/form-data' } });
                Swal.fire({ icon: 'success', title: 'Berhasil', text: r.data.message }); this.showImportModal = false; this.fetchData();
            } catch (e) { Swal.fire('Error', e.response?.data?.message || 'Gagal import', 'error'); } finally { this.importing = false; }
        },
    },
};
</script>
