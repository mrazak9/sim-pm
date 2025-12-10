<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div class="w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-lg bg-white dark:bg-gray-800 shadow-xl">
            <!-- Header -->
            <div
                class="sticky top-0 z-10 border-b border-gray-200 bg-white px-6 py-4 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ isEdit ? 'Edit Penugasan Audit' : 'Tambah Penugasan Audit' }}
                    </h3>
                    <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="handleSubmit" class="p-6">
                <div class="space-y-6">
                    <!-- Periode Audit & No SK -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Periode Audit <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.periodeaudit" :disabled="isEdit" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white disabled:opacity-50">
                                <option value="">Pilih Periode</option>
                                <option v-for="periode in periodeList" :key="periode.periodeaudit"
                                    :value="periode.periodeaudit">
                                    {{ periode.periodeaudit }} - {{ periode.keterangan }}
                                </option>
                            </select>
                            <p v-if="errors.periodeaudit" class="mt-1 text-sm text-red-500">{{ errors.periodeaudit }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                No SK
                            </label>
                            <input v-model="form.nosk" type="text" maxlength="30"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Nomor Surat Keputusan" />
                            <p v-if="errors.nosk" class="mt-1 text-sm text-red-500">{{ errors.nosk }}</p>
                        </div>
                    </div>

                    <!-- Perihal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Perihal
                        </label>
                        <input v-model="form.perihal" type="text" maxlength="255"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Perihal surat keputusan" />
                        <p v-if="errors.perihal" class="mt-1 text-sm text-red-500">{{ errors.perihal }}</p>
                    </div>

                    <!-- Tanggal SK & Pemberi Tugas -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal SK
                            </label>
                            <input v-model="form.tglsktgs" type="date"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            <p v-if="errors.tglsktgs" class="mt-1 text-sm text-red-500">{{ errors.tglsktgs }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Pemberi Tugas <span class="text-red-500">*</span>
                            </label>
                            <input v-model.number="form.pemberitugas" type="number" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="ID Pemberi Tugas" />
                            <p v-if="errors.pemberitugas" class="mt-1 text-sm text-red-500">{{ errors.pemberitugas }}
                            </p>
                        </div>
                    </div>

                    <!-- Nama Pemberi Tugas -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nama Pemberi Tugas
                        </label>
                        <input v-model="form.namapemberitugas" type="text" maxlength="100"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Nama lengkap pemberi tugas" />
                        <p v-if="errors.namapemberitugas" class="mt-1 text-sm text-red-500">{{ errors.namapemberitugas
                        }}</p>
                    </div>

                    <!-- Tema Audit & Lingkup -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tema Audit
                            </label>
                            <input v-model="form.temaaudit" type="text" maxlength="100"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Tema audit" />
                            <p v-if="errors.temaaudit" class="mt-1 text-sm text-red-500">{{ errors.temaaudit }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Lingkup
                            </label>
                            <input v-model="form.lingkup" type="text" maxlength="100"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Lingkup audit" />
                            <p v-if="errors.lingkup" class="mt-1 text-sm text-red-500">{{ errors.lingkup }}</p>
                        </div>
                    </div>

                    <!-- Tanggal Rapat -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal Awal Rapat
                            </label>
                            <input v-model="form.tglawalrapat" type="date"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            <p v-if="errors.tglawalrapat" class="mt-1 text-sm text-red-500">{{ errors.tglawalrapat }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal Akhir Rapat
                            </label>
                            <input v-model="form.tglakhirrapat" type="date"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            <p v-if="errors.tglakhirrapat" class="mt-1 text-sm text-red-500">{{ errors.tglakhirrapat }}
                            </p>
                        </div>
                    </div>

                    <!-- Jadwal Audit -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Jadwal Audit
                        </label>
                        <textarea v-model="form.jadwalaudit" rows="3" maxlength="500"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Jadwal pelaksanaan audit"></textarea>
                        <p v-if="errors.jadwalaudit" class="mt-1 text-sm text-red-500">{{ errors.jadwalaudit }}</p>
                    </div>

                    <!-- File SK -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            File SK (PDF, DOC, DOCX - Max 5MB)
                        </label>
                        <div class="space-y-2">
                            <input ref="fileInput" type="file" accept=".pdf,.doc,.docx" @change="handleFileChange"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />

                            <div v-if="currentFile"
                                class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>File saat ini: {{ getFileName(currentFile) }}</span>
                                <a v-if="currentFileUrl" :href="currentFileUrl" target="_blank"
                                    class="text-blue-600 hover:underline">
                                    Lihat
                                </a>
                            </div>

                            <p v-if="errors.filesk" class="text-sm text-red-500">{{ errors.filesk }}</p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                    <button type="button" @click="$emit('close')"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                        Batal
                    </button>
                    <button type="submit" :disabled="saving"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50">
                        {{ saving ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const props = defineProps({
    penugasan: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close', 'saved']);

const isEdit = computed(() => !!props.penugasan);
const saving = ref(false);
const periodeList = ref([]);
const fileInput = ref(null);
const currentFile = ref(null);
const currentFileUrl = ref(null);

const form = ref({
    periodeaudit: '',
    nosk: '',
    perihal: '',
    tglsktgs: '',
    pemberitugas: '',
    namapemberitugas: '',
    temaaudit: '',
    lingkup: '',
    tglawalrapat: '',
    tglakhirrapat: '',
    jadwalaudit: '',
    filesk: null,
});

const errors = ref({});

const fetchPeriodeList = async () => {
    try {
        const response = await axios.get('/api/periode-audit/active');
        periodeList.value = response.data.data || [];
    } catch (error) {
        console.error('Error fetching periode:', error);
    }
};

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        // Validate file size (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file maksimal 5MB');
            event.target.value = '';
            return;
        }
        form.value.filesk = file;
    }
};

const getFileName = (path) => {
    if (!path) return '';
    return path.split('/').pop();
};

const handleSubmit = async () => {
    saving.value = true;
    errors.value = {};

    try {
        const formData = new FormData();

        // Append all form fields
        Object.keys(form.value).forEach(key => {
            if (form.value[key] !== null && form.value[key] !== '') {
                if (key === 'filesk' && form.value[key] instanceof File) {
                    formData.append(key, form.value[key]);
                } else if (key !== 'filesk') {
                    formData.append(key, form.value[key]);
                }
            }
        });

        let response;
        if (isEdit.value) {
            formData.append('_method', 'PUT');
            response = await axios.post(`/api/au-penugasan/${props.penugasan.periodeaudit}`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        } else {
            response = await axios.post('/api/au-penugasan', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        }

        if (response.data.success) {
            alert(response.data.message);
            emit('saved');
        }
    } catch (error) {
        console.error('Error saving:', error);
        if (error.response?.data?.errors) {
            errors.value = error.response.data.errors;
        } else {
            alert(error.response?.data?.message || 'Gagal menyimpan data');
        }
    } finally {
        saving.value = false;
    }
};

onMounted(() => {
    fetchPeriodeList();

    if (props.penugasan) {
        form.value = {
            periodeaudit: props.penugasan.periodeaudit,
            nosk: props.penugasan.nosk || '',
            perihal: props.penugasan.perihal || '',
            tglsktgs: props.penugasan.tglsktgs || '',
            pemberitugas: props.penugasan.pemberitugas || '',
            namapemberitugas: props.penugasan.namapemberitugas || '',
            temaaudit: props.penugasan.temaaudit || '',
            lingkup: props.penugasan.lingkup || '',
            tglawalrapat: props.penugasan.tglawalrapat || '',
            tglakhirrapat: props.penugasan.tglakhirrapat || '',
            jadwalaudit: props.penugasan.jadwalaudit || '',
            filesk: null,
        };
        currentFile.value = props.penugasan.filesk;
        currentFileUrl.value = props.penugasan.filesk_url;
    }
});
</script>
