<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div class="w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-lg bg-white dark:bg-gray-800 shadow-xl">
            <!-- Header -->
            <div
                class="sticky top-0 z-10 border-b border-gray-200 bg-white px-6 py-4 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Detail Penugasan Audit
                    </h3>
                    <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="space-y-6">
                    <!-- Informasi Periode & SK -->
                    <div class="rounded-lg bg-blue-50 dark:bg-blue-900/20 p-4">
                        <h4 class="text-sm font-semibold text-blue-900 dark:text-blue-300 mb-3">Informasi Periode & SK
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Periode Audit
                                </label>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ penugasan.periodeaudit }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    No SK
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ penugasan.nosk || '-' }}
                                </p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Perihal
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ penugasan.perihal || '-' }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Tanggal SK
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ formatDate(penugasan.tglsktgs) }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    File SK
                                </label>
                                <div v-if="penugasan.filesk" class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <a :href="penugasan.filesk_url" target="_blank"
                                        class="text-sm text-blue-600 hover:underline dark:text-blue-400">
                                        Lihat File
                                    </a>
                                </div>
                                <p v-else class="text-sm text-gray-500 dark:text-gray-400">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pemberi Tugas -->
                    <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-4">
                        <h4 class="text-sm font-semibold text-green-900 dark:text-green-300 mb-3">Pemberi Tugas</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    ID Pemberi Tugas
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ penugasan.pemberitugas }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Nama Pemberi Tugas
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ penugasan.namapemberitugas || '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Audit -->
                    <div class="rounded-lg bg-purple-50 dark:bg-purple-900/20 p-4">
                        <h4 class="text-sm font-semibold text-purple-900 dark:text-purple-300 mb-3">Informasi Audit</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Tema Audit
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ penugasan.temaaudit || '-' }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Lingkup
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ penugasan.lingkup || '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Jadwal Rapat -->
                    <div class="rounded-lg bg-orange-50 dark:bg-orange-900/20 p-4">
                        <h4 class="text-sm font-semibold text-orange-900 dark:text-orange-300 mb-3">Jadwal Rapat</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Tanggal Awal Rapat
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ formatDate(penugasan.tglawalrapat) }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Tanggal Akhir Rapat
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ formatDate(penugasan.tglakhirrapat) }}
                                </p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Durasi Rapat
                                </label>
                                <p class="text-sm text-gray-900 dark:text-white">
                                    {{ calculateDuration(penugasan.tglawalrapat, penugasan.tglakhirrapat) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Jadwal Audit -->
                    <div class="rounded-lg bg-gray-50 dark:bg-gray-700 p-4">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Jadwal Audit</h4>
                        <div class="prose prose-sm dark:prose-invert max-w-none">
                            <p class="text-sm text-gray-900 dark:text-white whitespace-pre-wrap">
                                {{ penugasan.jadwalaudit || 'Belum ada jadwal' }}
                            </p>
                        </div>
                    </div>

                    <!-- Informasi Tracking -->
                    <div class="rounded-lg border border-gray-200 dark:border-gray-600 p-4">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Informasi Sistem</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Dibuat/Diubah Oleh
                                </label>
                                <p class="text-gray-900 dark:text-white">
                                    {{ penugasan.t_username || '-' }}
                                </p>
                            </div>
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    Waktu Update
                                </label>
                                <p class="text-gray-900 dark:text-white">
                                    {{ penugasan.t_updatetime || '-' }}
                                </p>
                            </div>
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">
                                    IP Address
                                </label>
                                <p class="text-gray-900 dark:text-white font-mono">
                                    {{ penugasan.t_ipaddress || '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                    <button @click="$emit('close')"
                        class="rounded-lg bg-gray-600 px-6 py-2 text-white hover:bg-gray-700">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    penugasan: {
        type: Object,
        required: true,
    },
});

defineEmits(['close']);

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    });
};

const calculateDuration = (startDate, endDate) => {
    if (!startDate || !endDate) return '-';

    const start = new Date(startDate);
    const end = new Date(endDate);
    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays === 0) return '1 hari';
    return `${diffDays + 1} hari`;
};
</script>
