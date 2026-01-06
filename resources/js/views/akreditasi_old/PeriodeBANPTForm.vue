<template>
    <MainLayout>
        <div class="periode-form">
            <!-- Page Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ isEdit ? 'Edit Periode' : 'Tambah Periode' }}
                </h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ isEdit ? 'Ubah data periode akreditasi' : 'Buat periode akreditasi baru' }}
                </p>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <!-- Content -->
            <div v-else class="space-y-6">
                <!-- Section 1: Periode Info (Create Mode) -->
                <div v-if="!isEdit" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                    <form @submit.prevent="savePeriode" class="space-y-6" ref="formRef">
                        <!-- Tahun -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tahun</label>
                            <select v-model="form.tahun" required
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Tahun</option>
                                <option v-for="year in yearOptions" :key="year" :value="year">
                                    {{ year }}
                                </option>
                            </select>
                        </div>

                        <!-- Semester -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Semester</label>
                            <select v-model="form.semester" required
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Semester</option>
                                <option value="1">Semester Ganjil</option>
                                <option value="2">Semester Genap</option>
                            </select>
                        </div>

                        <!-- Periode Display -->
                        <div v-if="form.tahun && form.semester" class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
                            <p class="text-sm text-blue-800 dark:text-blue-400">
                                <strong>Periode ID:</strong> {{ form.tahun }}{{ form.semester }}
                            </p>
                        </div>

                        <!-- Nama Periode -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Periode</label>
                            <input v-model="form.namaperiodebanpt" type="text" required placeholder="Contoh: Ganjil 2025"
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <!-- Tanggal Awal Pengisian -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Awal Pengisian</label>
                            <input v-model="form.tglawal" type="date" required
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <!-- Tanggal Akhir Pengisian -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Akhir Pengisian</label>
                            <input v-model="form.tglakhir" type="date" required
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <!-- Tanggal Awal Penilaian -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Awal Penilaian</label>
                            <input v-model="form.tglawalnilai" type="date" required
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <!-- Tanggal Akhir Penilaian -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Akhir Penilaian</label>
                            <input v-model="form.tglakhirnilai" type="date" required
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <!-- Status Aktif -->
                        <div class="flex items-center">
                            <input v-model="form.isaktif" type="checkbox" id="isaktif"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600" />
                            <label for="isaktif" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                Periode Aktif
                            </label>
                        </div>

                        <!-- Error Message -->
                        <div v-if="error"
                            class="rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900/20 dark:text-red-400">
                            {{ error }}
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3">
                            <button type="submit" :disabled="submitting"
                                class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                                <svg v-if="submitting" class="mr-2 h-5 w-5 animate-spin" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                {{ submitting ? 'Menyimpan...' : 'Simpan' }}
                            </button>
                            <router-link to="/mutu/akreditasi-old/periode"
                                class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                                Batal
                            </router-link>
                        </div>
                    </form>
                </div>

                <!-- Section 1: Periode Info (Edit Mode) -->
                <PeriodeBANPTInfo v-if="isEdit" :periode="periode" @update="loadPeriode" />

                <!-- Section 2: Mapping (Edit Mode Only) -->
                <div v-if="isEdit" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                    <PeriodeBANPTMapping :periodebanpt="route.params.periodebanpt" ref="mappingRef" />

                    <!-- Save Mapping Button -->
                    <div class="mt-6 flex gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <button @click="saveMapping" :disabled="savingMapping"
                            class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50">
                            <svg v-if="savingMapping" class="mr-2 h-5 w-5 animate-spin" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            {{ savingMapping ? 'Menyimpan...' : 'Simpan Mapping' }}
                        </button>
                        <router-link to="/mutu/akreditasi-old/periode"
                            class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                            Kembali
                        </router-link>
                    </div>

                    <!-- Mapping Error Message -->
                    <div v-if="mappingError"
                        class="mt-4 rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900/20 dark:text-red-400">
                        {{ mappingError }}
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import PeriodeBANPTInfo from './PeriodeBANPTInfo.vue';
import PeriodeBANPTMapping from './PeriodeBANPTMapping.vue';
import { useApi } from '@/composables/useApi';

const route = useRoute();
const router = useRouter();
const loading = ref(false);
const submitting = ref(false);
const savingMapping = ref(false);
const error = ref(null);
const mappingError = ref(null);
const formRef = ref(null);
const mappingRef = ref(null);
const periode = ref({});
const { getPeriodeById, createPeriode } = useApi();

const isEdit = computed(() => !!route.params.periodebanpt);

const form = ref({
    tahun: '',
    semester: '',
    namaperiodebanpt: '',
    tglawal: '',
    tglakhir: '',
    tglawalnilai: '',
    tglakhirnilai: '',
    isaktif: false,
});

// Generate year options: 2 years ahead + current year + 8 years back
const yearOptions = computed(() => {
    const currentYear = new Date().getFullYear();
    const years = [];

    // Add 2 years ahead
    for (let i = currentYear + 2; i >= currentYear - 8; i--) {
        years.push(i);
    }

    return years;
});

const loadPeriode = async () => {
    if (!isEdit.value) return;

    try {
        loading.value = true;
        const response = await getPeriodeById(route.params.periodebanpt);
        periode.value = response.data;
    } catch (err) {
        error.value = 'Gagal memuat data periode';
        console.error(err);
    } finally {
        loading.value = false;
    }
};

const savePeriode = async () => {
    try {
        submitting.value = true;
        error.value = null;

        // Validate dates
        if (form.value.tglawal && form.value.tglakhir && form.value.tglawal > form.value.tglakhir) {
            error.value = 'Tanggal awal pengisian harus lebih kecil dari tanggal akhir';
            return;
        }

        if (form.value.tglawalnilai && form.value.tglakhirnilai && form.value.tglawalnilai > form.value.tglakhirnilai) {
            error.value = 'Tanggal awal penilaian harus lebih kecil dari tanggal akhir';
            return;
        }

        const data = {
            tahun: parseInt(form.value.tahun),
            semester: form.value.semester,
            namaperiodebanpt: form.value.namaperiodebanpt,
            tglawal: form.value.tglawal,
            tglakhir: form.value.tglakhir,
            tglawalnilai: form.value.tglawalnilai,
            tglakhirnilai: form.value.tglakhirnilai,
            isaktif: form.value.isaktif,
        };

        await createPeriode(data);
        router.push('/mutu/akreditasi-old/periode');
    } catch (err) {
        error.value = err.response?.data?.message || 'Gagal menyimpan periode';
        console.error(err);
    } finally {
        submitting.value = false;
    }
};

const saveMapping = async () => {
    try {
        savingMapping.value = true;
        mappingError.value = null;

        if (mappingRef.value) {
            await mappingRef.value.saveMappings();
        }

        router.push('/mutu/akreditasi-old/periode');
    } catch (err) {
        mappingError.value = err.response?.data?.message || 'Gagal menyimpan mapping';
        console.error(err);
    } finally {
        savingMapping.value = false;
    }
};

onMounted(() => {
    loadPeriode();
});
</script>
