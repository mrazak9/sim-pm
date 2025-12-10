<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Pertanyaan</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola daftar pertanyaan kuesioner</p>
                    </div>
                    <button @click="openModal()"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Pertanyaan
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex flex-wrap gap-4">
                    <input v-model="search" type="text" placeholder="Cari pertanyaan..."
                        class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @input="debouncedSearch" />
                    <select v-model="filterKodeat"
                        class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        @change="fetchData()">
                        <option value="">Semua Jenis Jawaban</option>
                        <option v-for="at in answerTypes" :key="at.kodeat" :value="at.kodeat">
                            {{ at.answertype }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3 w-32">Kode</th>
                            <th class="px-4 py-3">Pertanyaan</th>
                            <th class="px-4 py-3 w-40">Jenis Jawaban</th>
                            <th class="px-4 py-3 w-24 text-center">Urutan</th>
                            <th class="px-4 py-3 w-32 text-center">Aksi</th>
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
                        <tr v-else v-for="item in items" :key="item.noquestion"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                {{ item.kodequestion }}
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">
                                <div class="flex items-start">
                                    <span v-if="item.depth > 0" class="text-gray-400 mr-2"
                                        :style="{ paddingLeft: (item.depth * 20) + 'px' }">
                                        └─
                                    </span>
                                    <span>{{ item.question }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span v-if="item.answer_type"
                                    class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">
                                    {{ item.answer_type.answertype }}
                                </span>
                                <span v-else class="text-gray-400">-</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button @click="moveUp(item.noquestion)"
                                        class="p-1 text-gray-500 hover:text-blue-600" title="Pindah Atas">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 15l7-7 7 7" />
                                        </svg>
                                    </button>
                                    <button @click="moveDown(item.noquestion)"
                                        class="p-1 text-gray-500 hover:text-blue-600" title="Pindah Bawah">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="openModal(null, item.noquestion)"
                                        class="text-green-600 hover:text-green-700" title="Tambah Sub">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </button>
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
            <div class="flex min-h-screen items-center justify-center px-4 py-6 pt-20">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>
                <div class="relative w-full max-w-xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ isEdit ? 'Edit' : 'Tambah' }} Pertanyaan
                        </h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                        <!-- Parent Question (only for new) -->
                        <div v-if="!isEdit && form.parentquestion" class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Parent Pertanyaan
                            </label>
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg text-sm">
                                {{ getParentLabel(form.parentquestion) }}
                            </div>
                        </div>

                        <!-- Kode Pertanyaan -->
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Kode Pertanyaan <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.kodequestion" type="text" placeholder="Masukkan kode pertanyaan"
                                :class="['w-full rounded-md border px-4 py-2 dark:bg-gray-700 dark:text-white', errors.kodequestion ? 'border-red-500' : 'border-gray-300 dark:border-gray-600']" />
                            <p v-if="errors.kodequestion" class="mt-1 text-sm text-red-600">{{ errors.kodequestion[0] }}
                            </p>
                        </div>

                        <!-- Pertanyaan -->
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Pertanyaan <span class="text-red-500">*</span>
                            </label>
                            <textarea v-model="form.question" rows="3" placeholder="Masukkan isi pertanyaan"
                                :class="['w-full rounded-md border px-4 py-2 dark:bg-gray-700 dark:text-white', errors.question ? 'border-red-500' : 'border-gray-300 dark:border-gray-600']"></textarea>
                            <p v-if="errors.question" class="mt-1 text-sm text-red-600">{{ errors.question[0] }}</p>
                        </div>

                        <!-- Jenis Jawaban -->
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Jenis Jawaban
                            </label>
                            <select v-model="form.kodeat"
                                class="w-full rounded-md border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option :value="null">-- Pilih Jenis Jawaban --</option>
                                <option v-for="at in answerTypes" :key="at.kodeat" :value="at.kodeat">
                                    {{ at.answertype }}
                                    <span v-if="at.answer_choice">({{ at.answer_choice.answerchoice }})</span>
                                </option>
                            </select>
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
    name: 'QuQuestionList',
    components: { MainLayout },
    data() {
        return {
            items: [],
            answerTypes: [],
            parentOptions: [],
            loading: false,
            saving: false,
            search: '',
            filterKodeat: '',
            searchTimeout: null,
            showModal: false,
            isEdit: false,
            editId: null,
            form: {
                kodequestion: '',
                question: '',
                kodeat: null,
                parentquestion: null,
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
        this.fetchAnswerTypes();
        this.fetchParentOptions();
    },
    methods: {
        async fetchData(page = 1) {
            this.loading = true;
            try {
                const params = {
                    page,
                    per_page: this.pagination.per_page,
                    search: this.search,
                    kodeat: this.filterKodeat,
                };
                const response = await axios.get('/api/qu-question', { params });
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
        async fetchAnswerTypes() {
            try {
                const response = await axios.get('/api/qu-question/answer-types');
                this.answerTypes = response.data.data || [];
            } catch (error) {
                console.error('Error fetching answer types:', error);
            }
        },
        async fetchParentOptions() {
            try {
                const response = await axios.get('/api/qu-question/parent-options');
                this.parentOptions = response.data.data || [];
            } catch (error) {
                console.error('Error fetching parent options:', error);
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
        openModal(item = null, parentId = null) {
            this.errors = {};
            if (item) {
                this.isEdit = true;
                this.editId = item.noquestion;
                this.form = {
                    kodequestion: item.kodequestion,
                    question: item.question,
                    kodeat: item.kodeat,
                    parentquestion: item.parentquestion,
                };
            } else {
                this.isEdit = false;
                this.editId = null;
                this.form = {
                    kodequestion: '',
                    question: '',
                    kodeat: null,
                    parentquestion: parentId,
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
        getParentLabel(parentId) {
            const parent = this.parentOptions.find(p => p.noquestion === parentId);
            return parent ? `${parent.kodequestion} - ${parent.question}` : '-';
        },
        async saveData() {
            this.errors = {};
            this.saving = true;
            try {
                if (this.isEdit) {
                    await axios.put(`/api/qu-question/${this.editId}`, this.form);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pertanyaan berhasil diupdate', timer: 1500, showConfirmButton: false });
                } else {
                    await axios.post('/api/qu-question', this.form);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pertanyaan berhasil ditambahkan', timer: 1500, showConfirmButton: false });
                }
                this.closeModal();
                this.fetchData();
                this.fetchParentOptions();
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
            const hasChildren = !item.is_leaf;
            Swal.fire({
                title: 'Konfirmasi Hapus',
                html: hasChildren
                    ? `Pertanyaan "<b>${item.kodequestion}</b>" memiliki sub-pertanyaan.<br>Semua sub-pertanyaan juga akan dihapus. Lanjutkan?`
                    : `Apakah Anda yakin ingin menghapus "${item.kodequestion}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) this.deleteData(item.noquestion);
            });
        },
        async deleteData(id) {
            try {
                await axios.delete(`/api/qu-question/${id}`);
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pertanyaan berhasil dihapus', timer: 1500, showConfirmButton: false });
                this.fetchData();
                this.fetchParentOptions();
            } catch (error) {
                Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
            }
        },
        async moveUp(id) {
            try {
                await axios.post(`/api/qu-question/${id}/move-up`);
                this.fetchData(this.pagination.current_page);
            } catch (error) {
                if (error.response?.status !== 400) {
                    Swal.fire('Error', error.response?.data?.message || 'Gagal memindahkan', 'error');
                }
            }
        },
        async moveDown(id) {
            try {
                await axios.post(`/api/qu-question/${id}/move-down`);
                this.fetchData(this.pagination.current_page);
            } catch (error) {
                if (error.response?.status !== 400) {
                    Swal.fire('Error', error.response?.data?.message || 'Gagal memindahkan', 'error');
                }
            }
        },
    },
};
</script>
