<template>
    <div class="periode-info">
        <!-- Section Header -->
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Informasi Periode
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Data periode akreditasi
                </p>
            </div>
            <button v-if="!isEditing" @click="toggleEdit"
                class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit
            </button>
            <div v-else class="flex gap-2">
                <button @click="saveEdit"
                    class="inline-flex items-center rounded-lg bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan
                </button>
                <button @click="cancelEdit"
                    class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                    Batal
                </button>
            </div>
        </div>

        <!-- Info Display / Edit Form -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Periode ID -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Periode ID
                    </label>
                    <div v-if="!isEditing" class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ periode.periodebanpt }}
                    </div>
                    <input v-else v-model="editForm.periodebanpt" type="text" disabled
                        class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-gray-600 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400" />
                </div>

                <!-- Nama Periode -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nama Periode
                    </label>
                    <div v-if="!isEditing" class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ periode.namaperiodebanpt }}
                    </div>
                    <input v-else v-model="editForm.namaperiodebanpt" type="text"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>

                <!-- Tanggal Awal Pengisian -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tanggal Awal Pengisian
                    </label>
                    <div v-if="!isEditing" class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ formatDate(periode.tglawal) }}
                    </div>
                    <input v-else v-model="editForm.tglawal" type="date"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>

                <!-- Tanggal Akhir Pengisian -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tanggal Akhir Pengisian
                    </label>
                    <div v-if="!isEditing" class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ formatDate(periode.tglakhir) }}
                    </div>
                    <input v-else v-model="editForm.tglakhir" type="date"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>

                <!-- Tanggal Awal Penilaian -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tanggal Awal Penilaian
                    </label>
                    <div v-if="!isEditing" class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ formatDate(periode.tglawalnilai) }}
                    </div>
                    <input v-else v-model="editForm.tglawalnilai" type="date"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>

                <!-- Tanggal Akhir Penilaian -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tanggal Akhir Penilaian
                    </label>
                    <div v-if="!isEditing" class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ formatDate(periode.tglakhirnilai) }}
                    </div>
                    <input v-else v-model="editForm.tglakhirnilai" type="date"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>

                <!-- Status Aktif -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Status
                    </label>
                    <div v-if="!isEditing" class="mt-1">
                        <span v-if="periode.isaktif" class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800 dark:bg-green-900/30 dark:text-green-400">
                            ✓ Aktif
                        </span>
                        <span v-else class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-800 dark:bg-gray-900/30 dark:text-gray-400">
                            Tidak Aktif
                        </span>
                    </div>
                    <div v-else class="mt-1 flex items-center">
                        <input v-model="editForm.isaktif" type="checkbox" id="isaktif"
                            class="h-4 w-4 rounded border-gray-300 text-blue-600" />
                        <label for="isaktif" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                            Periode Aktif
                        </label>
                    </div>
                </div>
            </div>

            <!-- Error Message -->
            <div v-if="error" class="mt-4 rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900/20 dark:text-red-400">
                {{ error }}
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useApi } from '@/composables/useApi';

const props = defineProps({
    periode: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['update']);

const isEditing = ref(false);
const error = ref(null);
const { updatePeriode } = useApi();

const editForm = reactive({
    namaperiodebanpt: '',
    tglawal: '',
    tglakhir: '',
    tglawalnilai: '',
    tglakhirnilai: '',
    isaktif: false,
    periodebanpt: '',
});

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const toggleEdit = () => {
    if (!isEditing.value) {
        Object.assign(editForm, props.periode);
    }
    isEditing.value = !isEditing.value;
    error.value = null;
};

const cancelEdit = () => {
    isEditing.value = false;
    error.value = null;
};

const saveEdit = async () => {
    try {
        error.value = null;

        // Validate dates
        if (editForm.tglawal && editForm.tglakhir && editForm.tglawal > editForm.tglakhir) {
            error.value = 'Tanggal awal pengisian harus lebih kecil dari tanggal akhir';
            return;
        }

        if (editForm.tglawalnilai && editForm.tglakhirnilai && editForm.tglawalnilai > editForm.tglakhirnilai) {
            error.value = 'Tanggal awal penilaian harus lebih kecil dari tanggal akhir';
            return;
        }

        const data = {
            namaperiodebanpt: editForm.namaperiodebanpt,
            tglawal: editForm.tglawal,
            tglakhir: editForm.tglakhir,
            tglawalnilai: editForm.tglawalnilai,
            tglakhirnilai: editForm.tglakhirnilai,
            isaktif: editForm.isaktif,
        };

        await updatePeriode(props.periode.periodebanpt, data);
        isEditing.value = false;
        emit('update');
    } catch (err) {
        error.value = err.response?.data?.message || 'Gagal menyimpan perubahan';
        console.error(err);
    }
};
</script>
