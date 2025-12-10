<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ isEdit ? 'Edit' : 'Tambah' }} Audit External
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            {{ isEdit ? 'Ubah data audit eksternal' : 'Tambah data audit eksternal baru' }}
                        </p>
                    </div>
                    <button @click="goBack" 
                        class="inline-flex items-center rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </button>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submitForm" class="p-6">
                <div class="space-y-6 max-w-3xl">
                    <!-- Lembaga -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Lembaga <span class="text-red-500">*</span>
                        </label>
                        <input v-model="form.lembaga" type="text" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Contoh: BAN-PT, ISO 9001, dll" />
                        <p v-if="errors.lembaga" class="mt-1 text-sm text-red-600">{{ errors.lembaga[0] }}</p>
                    </div>

                    <!-- Tanggal Audit -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tanggal Audit <span class="text-red-500">*</span>
                        </label>
                        <input v-model="form.tglakhir" type="date" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        <p v-if="errors.tglakhir" class="mt-1 text-sm text-red-600">{{ errors.tglakhir[0] }}</p>
                    </div>

                    <!-- Opini -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Opini / Hasil Audit
                        </label>
                        <input v-model="form.opini" type="text"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Contoh: Terakreditasi A, Certified, dll" />
                        <p v-if="errors.opini" class="mt-1 text-sm text-red-600">{{ errors.opini[0] }}</p>
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Keterangan
                        </label>
                        <textarea v-model="form.keterangan" rows="4"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Keterangan tambahan..."></textarea>
                        <p v-if="errors.keterangan" class="mt-1 text-sm text-red-600">{{ errors.keterangan[0] }}</p>
                    </div>

                    <!-- File Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Dokumen Audit
                        </label>
                        
                        <!-- Current File Info (Edit Mode) -->
                        <div v-if="isEdit && currentFile" class="mb-3 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="text-sm text-blue-800 dark:text-blue-200">File saat ini: {{ currentFile }}</span>
                                </div>
                                <button type="button" @click="downloadCurrentFile" 
                                    class="text-blue-600 hover:text-blue-700 dark:text-blue-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- File Input -->
                        <div class="flex items-center gap-4">
                            <label class="flex-1 cursor-pointer">
                                <div class="flex items-center justify-center w-full px-4 py-3 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg hover:border-blue-500 dark:hover:border-blue-400 transition-colors">
                                    <div class="text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                            <span class="font-semibold text-blue-600 dark:text-blue-400">Klik untuk upload</span>
                                            atau drag & drop
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            PDF, DOC, DOCX, XLS, XLSX (Max 10MB)
                                        </p>
                                    </div>
                                </div>
                                <input ref="fileInput" type="file" class="hidden" 
                                    accept=".pdf,.doc,.docx,.xls,.xlsx"
                                    @change="handleFileChange" />
                            </label>
                        </div>

                        <!-- Selected File Preview -->
                        <div v-if="selectedFileName" class="mt-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm text-green-800 dark:text-green-200">File dipilih: {{ selectedFileName }}</span>
                                </div>
                                <button type="button" @click="clearFile" class="text-red-600 hover:text-red-700 dark:text-red-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <p v-if="errors.file" class="mt-1 text-sm text-red-600">{{ errors.file[0] }}</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" :disabled="loading"
                            class="inline-flex items-center rounded-md bg-blue-600 px-6 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed">
                            <svg v-if="loading" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            {{ loading ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                        <button type="button" @click="goBack" :disabled="loading"
                            class="inline-flex items-center rounded-md bg-gray-600 px-6 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </MainLayout>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
    name: 'AuAuditextForm',
    components: { MainLayout },
    data() {
        return {
            isEdit: false,
            loading: false,
            form: {
                lembaga: '',
                tglakhir: '',
                opini: '',
                keterangan: '',
            },
            selectedFile: null,
            selectedFileName: '',
            currentFile: '',
            errors: {},
        };
    },
    mounted() {
        const id = this.$route.params.id;
        if (id) {
            this.isEdit = true;
            this.fetchData(id);
        }
    },
    methods: {
        async fetchData(id) {
            this.loading = true;
            try {
                const response = await axios.get(`/api/au-auditext/${id}`);
                if (response.data.success) {
                    const data = response.data.data;
                    this.form = {
                        lembaga: data.lembaga || '',
                        tglakhir: data.tglakhir || '',
                        opini: data.opini || '',
                        keterangan: data.keterangan || '',
                    };
                    this.currentFile = data.fileauditext || '';
                }
            } catch (error) {
                console.error('Error fetching data:', error);
                Swal.fire('Error', 'Gagal mengambil data', 'error');
                this.goBack();
            } finally {
                this.loading = false;
            }
        },
        handleFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                // Validate file size (10MB)
                if (file.size > 10 * 1024 * 1024) {
                    Swal.fire('Error', 'Ukuran file maksimal 10MB', 'error');
                    this.clearFile();
                    return;
                }

                // Validate file type
                const allowedTypes = ['application/pdf', 'application/msword', 
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
                
                if (!allowedTypes.includes(file.type)) {
                    Swal.fire('Error', 'Tipe file tidak didukung. Gunakan PDF, DOC, DOCX, XLS, atau XLSX', 'error');
                    this.clearFile();
                    return;
                }

                this.selectedFile = file;
                this.selectedFileName = file.name;
            }
        },
        clearFile() {
            this.selectedFile = null;
            this.selectedFileName = '';
            if (this.$refs.fileInput) {
                this.$refs.fileInput.value = '';
            }
        },
        async downloadCurrentFile() {
            if (!this.currentFile) return;
            
            try {
                const id = this.$route.params.id;
                const response = await axios.get(`/api/au-auditext/${id}/download`, {
                    responseType: 'blob',
                });

                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', this.currentFile);
                document.body.appendChild(link);
                link.click();
                link.remove();
            } catch (error) {
                console.error('Error downloading file:', error);
                Swal.fire('Error', 'Gagal mendownload file', 'error');
            }
        },
        async submitForm() {
            this.loading = true;
            this.errors = {};

            try {
                const formData = new FormData();
                formData.append('lembaga', this.form.lembaga);
                formData.append('tglakhir', this.form.tglakhir);
                formData.append('opini', this.form.opini || '');
                formData.append('keterangan', this.form.keterangan || '');
                
                if (this.selectedFile) {
                    formData.append('file', this.selectedFile);
                }

                let response;
                if (this.isEdit) {
                    const id = this.$route.params.id;
                    formData.append('_method', 'PUT');
                    response = await axios.post(`/api/au-auditext/${id}`, formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                        },
                    });
                } else {
                    response = await axios.post('/api/au-auditext', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                        },
                    });
                }

                if (response.data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.data.message,
                        timer: 2000,
                        showConfirmButton: false,
                    });
                    this.goBack();
                }
            } catch (error) {
                console.error('Error submitting form:', error);
                
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors || {};
                    Swal.fire('Error', 'Validasi gagal. Periksa input Anda.', 'error');
                } else {
                    Swal.fire('Error', 'Gagal menyimpan data', 'error');
                }
            } finally {
                this.loading = false;
            }
        },
        goBack() {
            this.$router.push('/audit/audit-external');
        },
    },
};
</script>
