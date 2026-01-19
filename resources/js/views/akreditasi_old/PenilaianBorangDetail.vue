<template>
    <MainLayout>
        <div class="penilaian-borang-detail">
            <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Penilaian Dokumen Perorangan</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Penilaian per butir untuk auditor terpilih
                    </p>
                </div>
                <button
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                    @click="goBack">
                    Kembali
                </button>
            </div>

            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-10 w-10 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <div v-else-if="errorMessage" class="rounded-lg bg-white p-6 text-sm text-red-600 shadow dark:bg-gray-800">
                {{ errorMessage }}
            </div>

            <div v-else-if="detail" class="space-y-6">
                <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Periode Penilaian</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ detail.periode?.namaperiodebanpt || '-' }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ formatDate(detail.periode?.tglawalnilai) }} - {{ formatDate(detail.periode?.tglakhirnilai) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Satuan Kerja</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ detail.unit?.namaunit || '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Auditor</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ detail.pegawai?.namalengkap || '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Edisi Penilaian</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ detail.banpt?.namabanpt || '-' }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ detail.banpt?.program || '-' }} · {{ detail.banpt?.kodejenisbuku || '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">SPMI</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ detail.spmi?.namaspmi || '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-4 py-3 dark:border-gray-700">
                        <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Daftar Butir Penilaian</h2>
                    </div>
                    <div v-if="detail.butir.length === 0" class="p-6 text-center text-sm text-gray-500">
                        Belum ada butir penilaian untuk edisi ini.
                    </div>
                    <div v-else class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b border-gray-200 bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">No. Butir</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Elemen Penilaian</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Aspek Penilaian</th>
                                    <th class="px-4 py-3 text-right font-medium text-gray-700 dark:text-gray-300">Bobot</th>
                                    <th class="px-4 py-3 text-right font-medium text-gray-700 dark:text-gray-300">Nilai</th>
                                    <th class="px-4 py-3 text-right font-medium text-gray-700 dark:text-gray-300">Nilai x Bobot</th>
                                    <th class="px-4 py-3 text-center font-medium text-gray-700 dark:text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="row in detail.butir" :key="`${row.kodespmi}-${row.nobutirspmi}`"
                                    class="border-b border-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                        {{ row.nobutirspmi }}
                                    </td>
                                    <td v-if="row.level === 1" class="px-4 py-3" colspan="2">
                                        <span class="font-semibold text-gray-900 dark:text-white" v-html="row.butirspmi"></span>
                                    </td>
                                    <template v-else>
                                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                            <span v-html="row.butirspmi"></span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                            <span v-html="row.aspeknilai"></span>
                                        </td>
                                    </template>
                                    <td class="px-4 py-3 text-right">{{ formatNumber(row.bobot) }}</td>
                                    <td class="px-4 py-3 text-right">{{ formatNumber(row.nilaiskor) }}</td>
                                    <td class="px-4 py-3 text-right">{{ formatNumber(row.nilai) }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <button
                                            class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                                            @click="openModal(row)">
                                            Nilai
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-2xl rounded-lg bg-white p-6 shadow-lg dark:bg-gray-800">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Penilaian Butir {{ selectedButir?.nobutirspmi }}
                            </h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Bobot: {{ formatNumber(selectedButir?.bobot) }}
                            </p>
                        </div>
                        <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" @click="closeModal">
                            ✕
                        </button>
                    </div>
                    <div class="mt-4">
                        <div v-if="modalLoading" class="flex items-center justify-center py-6">
                            <div class="h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
                        </div>
                        <div v-else-if="modalError" class="text-sm text-red-600">
                            {{ modalError }}
                        </div>
                        <div v-else class="space-y-3 text-sm text-gray-600 dark:text-gray-300">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Elemen Penilaian</p>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white" v-html="modalDetail?.butir?.butirspmi || '-'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Aspek Penilaian</p>
                                <p v-html="modalDetail?.butir?.aspeknilai || '-'"></p>
                            </div>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Nilai</p>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ formatNumber(modalDetail?.nilai?.nilaiskor) }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Nilai x Bobot</p>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ formatNumber(modalDetail?.nilai?.nilai) }}
                                    </p>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400">
                                Form penilaian detail akan ditambahkan sesuai tipe penilaian.
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-2">
                        <button
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                            @click="closeModal">
                            Tutup
                        </button>
                        <button
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white opacity-50"
                            disabled>
                            Simpan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const route = useRoute();
const router = useRouter();
const { get } = useApi();

const loading = ref(false);
const errorMessage = ref('');
const detail = ref(null);
const showModal = ref(false);
const selectedButir = ref(null);
const modalLoading = ref(false);
const modalError = ref('');
const modalDetail = ref(null);

const formatDate = (value) => {
    if (!value) {
        return '-';
    }
    try {
        return new Date(value).toLocaleDateString('id-ID');
    } catch (error) {
        return value;
    }
};

const formatNumber = (value) => {
    if (value === null || value === undefined || value === '') {
        return '-';
    }
    const number = Number(value);
    if (Number.isNaN(number)) {
        return value;
    }
    return number.toLocaleString('id-ID');
};

const fetchDetail = async () => {
    loading.value = true;
    errorMessage.value = '';
    try {
        const response = await get('/api/penilaian-borang/detail', {
            params: {
                periodebanpt: route.params.periodebanpt,
                kodeunit: route.params.kodeunit,
                idpegawai: route.params.idpegawai,
                kodebanpt: route.params.kodebanpt,
            },
        });
        detail.value = response.data || null;
    } catch (error) {
        errorMessage.value = error.response?.data?.message || 'Gagal memuat detail penilaian.';
    } finally {
        loading.value = false;
    }
};

const fetchButirDetail = async (row) => {
    modalLoading.value = true;
    modalError.value = '';
    modalDetail.value = null;
    try {
        const response = await get('/api/penilaian-borang/butir/detail', {
            params: {
                periodebanpt: route.params.periodebanpt,
                kodeunit: route.params.kodeunit,
                idpegawai: route.params.idpegawai,
                kodespmi: row.kodespmi,
                nobutirspmi: row.nobutirspmi,
            },
        });
        modalDetail.value = response.data || null;
    } catch (error) {
        modalError.value = error.response?.data?.message || 'Gagal memuat detail butir.';
    } finally {
        modalLoading.value = false;
    }
};

const openModal = async (row) => {
    selectedButir.value = row;
    showModal.value = true;
    await fetchButirDetail(row);
};

const closeModal = () => {
    showModal.value = false;
    selectedButir.value = null;
    modalDetail.value = null;
    modalError.value = '';
};

const goBack = () => {
    router.push({ path: '/mutu/akreditasi-old/penilaian' });
};

onMounted(fetchDetail);
</script>

<style scoped>
/* Detail page styles */
</style>
