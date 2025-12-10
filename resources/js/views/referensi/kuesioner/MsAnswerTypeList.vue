<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tipe Jawaban</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola data tipe jawaban kuesioner</p>
                    </div>
                    <button @click="openModal()"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Tipe Jawaban
                    </button>
                </div>
            </div>

            <!-- Search -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <input v-model="search" type="text" placeholder="Cari tipe jawaban..."
                    class="w-full max-w-md rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    @input="debouncedSearch" />
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3 w-20">ID</th>
                            <th class="px-6 py-3">Tipe Jawaban</th>
                            <th class="px-6 py-3">Jenis Input</th>
                            <th class="px-6 py-3">Pilihan Jawaban</th>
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
                        <tr v-else v-for="item in items" :key="item.kodeat"
                            class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ item.kodeat }}</td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.answertype }}</td>
                            <td class="px-6 py-4">
                                <span :class="getChoiceBadge(item.kodeac)">
                                    {{ item.answer_choice?.answerchoice || item.kodeac }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                <span v-if="item.answer_items && item.answer_items.length > 0">
                                    {{item.answer_items.map(i => i.valstring).join(', ')}}
                                </span>
                                <span v-else class="text-gray-400">-</span>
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
            <div class="flex min-h-screen items-center justify-center px-4 py-6 pt-20">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>
                <div class="relative w-full max-w-2xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ isEdit ? 'Edit' : 'Tambah' }} Tipe Jawaban
                        </h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                        <!-- Tipe Jawaban -->
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Tipe Jawaban <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.answertype" type="text" placeholder="Masukkan nama tipe jawaban"
                                :class="['w-full rounded-md border px-4 py-2 dark:bg-gray-700 dark:text-white', errors.answertype ? 'border-red-500' : 'border-gray-300 dark:border-gray-600']" />
                            <p v-if="errors.answertype" class="mt-1 text-sm text-red-600">{{ errors.answertype[0] }}</p>
                        </div>

                        <!-- Jenis Input (Radio Buttons) -->
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Jenis Input <span class="text-red-500">*</span>
                            </label>
                            <div class="flex flex-wrap gap-4 mt-2">
                                <label v-for="choice in answerChoices" :key="choice.kodeac"
                                    class="inline-flex items-center cursor-pointer">
                                    <input type="radio" v-model="form.kodeac" :value="choice.kodeac"
                                        class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500" />
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ choice.answerchoice
                                    }}</span>
                                </label>
                            </div>
                            <p v-if="errors.kodeac" class="mt-1 text-sm text-red-600">{{ errors.kodeac[0] }}</p>
                        </div>

                        <!-- Jenis Jawaban (Dynamic based on kodeac) -->
                        <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <label class="mb-3 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Jenis Jawaban
                            </label>

                            <!-- Preview based on type -->
                            <div v-if="form.kodeac" class="mb-4">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Contoh Tampilan:</p>
                                <div
                                    class="p-3 bg-white dark:bg-gray-800 rounded border border-gray-200 dark:border-gray-600">
                                    <!-- Text Box Preview -->
                                    <input v-if="form.kodeac === 'TB'" type="text" disabled placeholder="Text Box"
                                        class="w-full rounded border border-gray-300 px-3 py-2 text-sm bg-gray-100" />
                                    <!-- Text Area Preview -->
                                    <textarea v-else-if="form.kodeac === 'TA'" disabled placeholder="Text Area"
                                        class="w-full rounded border border-gray-300 px-3 py-2 text-sm bg-gray-100"
                                        rows="2"></textarea>
                                    <!-- Radio Button Preview -->
                                    <div v-else-if="form.kodeac === 'RB'" class="space-y-2">
                                        <label v-for="(item, idx) in form.answer_items" :key="idx"
                                            class="flex items-center">
                                            <input type="radio" disabled class="h-4 w-4" />
                                            <span class="ml-2 text-sm">{{ item.valstring || 'Pilihan ' + (idx + 1)
                                            }}</span>
                                        </label>
                                    </div>
                                    <!-- Select Option Preview -->
                                    <select v-else-if="form.kodeac === 'OP'" disabled
                                        class="w-full rounded border border-gray-300 px-3 py-2 text-sm bg-gray-100">
                                        <option>-- Pilih --</option>
                                        <option v-for="(item, idx) in form.answer_items" :key="idx">{{ item.valstring
                                        }}</option>
                                    </select>
                                    <!-- Check Box Preview -->
                                    <div v-else-if="form.kodeac === 'CB'" class="space-y-2">
                                        <label v-for="(item, idx) in form.answer_items" :key="idx"
                                            class="flex items-center">
                                            <input type="checkbox" disabled class="h-4 w-4" />
                                            <span class="ml-2 text-sm">{{ item.valstring || 'Pilihan ' + (idx + 1)
                                            }}</span>
                                        </label>
                                    </div>
                                    <!-- None Answer -->
                                    <p v-else-if="form.kodeac === 'NA'" class="text-sm text-gray-500">Tidak ada input
                                        jawaban</p>
                                    <p v-else class="text-sm text-gray-500">Pilih jenis input terlebih dahulu</p>
                                </div>
                            </div>

                            <!-- Answer Items (for RB, OP, CB) -->
                            <div v-if="needsAnswerItems">
                                <div class="flex items-center justify-between mb-2">
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Pilihan Jawaban</p>
                                    <button @click="addAnswerItem" type="button"
                                        class="text-sm text-blue-600 hover:text-blue-800">+ Tambah Pilihan</button>
                                </div>
                                <div v-for="(item, idx) in form.answer_items" :key="idx" class="flex gap-2 mb-2">
                                    <input v-model="form.answer_items[idx].valstring" type="text"
                                        :placeholder="'Pilihan ' + (idx + 1)"
                                        class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-white" />
                                    <button @click="removeAnswerItem(idx)" type="button"
                                        class="text-red-500 hover:text-red-700 px-2">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                <p v-if="form.answer_items.length === 0" class="text-sm text-gray-500">
                                    Klik "Tambah Pilihan" untuk menambahkan pilihan jawaban
                                </p>
                            </div>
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
    name: 'MsAnswerTypeList',
    components: { MainLayout },
    data() {
        return {
            items: [],
            answerChoices: [],
            loading: false,
            saving: false,
            search: '',
            searchTimeout: null,
            showModal: false,
            isEdit: false,
            editId: null,
            form: {
                answertype: '',
                kodeac: '',
                answer_items: [],
            },
            errors: {},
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
        needsAnswerItems() {
            return ['RB', 'OP', 'CB'].includes(this.form.kodeac);
        },
    },
    watch: {
        'form.kodeac'(newVal, oldVal) {
            // Reset answer items when changing type
            if (!this.needsAnswerItems) {
                this.form.answer_items = [];
            } else if (this.form.answer_items.length === 0) {
                this.form.answer_items = [{ valstring: '' }];
            }
        },
    },
    mounted() {
        this.fetchData();
        this.fetchAnswerChoices();
    },
    methods: {
        async fetchData(page = 1) {
            this.loading = true;
            try {
                const params = { page, per_page: this.pagination.per_page, search: this.search };
                const response = await axios.get('/api/ms-answer-type', { params });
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
        async fetchAnswerChoices() {
            try {
                const response = await axios.get('/api/ms-answer-type/answer-choices');
                this.answerChoices = response.data.data || [];
            } catch (error) {
                console.error('Error fetching answer choices:', error);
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
        openModal(item = null) {
            this.errors = {};
            if (item) {
                this.isEdit = true;
                this.editId = item.kodeat;
                this.form = {
                    answertype: item.answertype,
                    kodeac: item.kodeac,
                    answer_items: item.answer_items?.map(i => ({ valstring: i.valstring })) || [],
                };
            } else {
                this.isEdit = false;
                this.editId = null;
                this.form = {
                    answertype: '',
                    kodeac: '',
                    answer_items: [],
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
        addAnswerItem() {
            this.form.answer_items.push({ valstring: '' });
        },
        removeAnswerItem(index) {
            this.form.answer_items.splice(index, 1);
        },
        async saveData() {
            this.errors = {};
            this.saving = true;
            try {
                const payload = {
                    answertype: this.form.answertype,
                    kodeac: this.form.kodeac,
                    answer_items: this.form.answer_items.filter(i => i.valstring?.trim()),
                };

                if (this.isEdit) {
                    await axios.put(`/api/ms-answer-type/${this.editId}`, payload);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Tipe jawaban berhasil diupdate', timer: 1500, showConfirmButton: false });
                } else {
                    await axios.post('/api/ms-answer-type', payload);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Tipe jawaban berhasil ditambahkan', timer: 1500, showConfirmButton: false });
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
                text: `Apakah Anda yakin ingin menghapus "${item.answertype}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) this.deleteData(item.kodeat);
            });
        },
        async deleteData(id) {
            try {
                await axios.delete(`/api/ms-answer-type/${id}`);
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Tipe jawaban berhasil dihapus', timer: 1500, showConfirmButton: false });
                this.fetchData();
            } catch (error) {
                Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
            }
        },
        getChoiceBadge(kodeac) {
            const badges = {
                'TB': 'inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800',
                'TA': 'inline-flex rounded-full bg-purple-100 px-2 py-1 text-xs font-semibold text-purple-800',
                'RB': 'inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800',
                'OP': 'inline-flex rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800',
                'CB': 'inline-flex rounded-full bg-orange-100 px-2 py-1 text-xs font-semibold text-orange-800',
                'NA': 'inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800',
            };
            return badges[kodeac] || 'inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800';
        },
    },
};
</script>
