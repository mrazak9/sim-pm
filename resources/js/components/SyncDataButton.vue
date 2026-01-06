<template>
    <div class="mb-6 rounded-lg border-2 border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <h3 class="font-semibold text-blue-900 dark:text-blue-300">Sync Data dari SIAKAD</h3>
                </div>

                <div class="space-y-1 text-sm text-blue-800 dark:text-blue-400">
                    <p><span class="font-medium">Data Source:</span> {{ dataSourceLabel }}</p>
                    <p><span class="font-medium">Database:</span> {{ dataSource.connection?.toUpperCase() || 'N/A' }}
                    </p>
                    <p v-if="lastSync" class="text-xs">
                        <span class="font-medium">Last Sync:</span> {{ formatLastSync(lastSync) }}
                    </p>
                    <p v-else class="text-xs text-gray-600 dark:text-gray-400">
                        Belum pernah di-sync
                    </p>
                </div>
            </div>

            <div class="flex flex-col gap-2 ml-4">
                <button @click="handlePreview" :disabled="loading"
                    class="inline-flex items-center justify-center rounded-lg border border-blue-600 bg-white px-4 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50 dark:border-blue-500 dark:bg-gray-800 dark:text-blue-400 dark:hover:bg-gray-700">
                    <svg v-if="!loading" class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Preview
                </button>

                <button @click="handleSync" :disabled="loading"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600">
                    <svg v-if="!loading" class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <svg v-else class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    {{ loading ? 'Syncing...' : 'Sync Data' }}
                </button>
            </div>
        </div>

        <!-- Success Message -->
        <div v-if="successMessage" class="mt-4 rounded-lg bg-green-50 p-3 dark:bg-green-900/20">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <p class="ml-3 text-sm font-medium text-green-800 dark:text-green-400">
                    {{ successMessage }}
                </p>
            </div>
        </div>

        <!-- Error Message -->
        <div v-if="errorMessage" class="mt-4 rounded-lg bg-red-50 p-3 dark:bg-red-900/20">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-400">Error</h3>
                    <p class="mt-1 text-sm text-red-700 dark:text-red-400">{{ errorMessage }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <Teleport to="body">
        <div v-if="showPreviewModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4"
            @click.self="showPreviewModal = false">
            <div class="max-h-[90vh] w-full max-w-4xl overflow-hidden rounded-lg bg-white shadow-xl dark:bg-gray-800">
                <!-- Modal Header -->
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Preview Data</h3>
                    <button @click="showPreviewModal = false"
                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="max-h-[calc(90vh-140px)] overflow-y-auto p-6">
                    <div v-if="previewData">
                        <!-- Stats -->
                        <div class="mb-4 grid grid-cols-2 gap-4">
                            <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Total Data</p>
                                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ previewData.total }}
                                </p>
                            </div>
                            <div class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Preview</p>
                                <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ previewData.count }}
                                </p>
                            </div>
                        </div>

                        <!-- Data Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead
                                    class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th v-for="(value, key) in previewData.data[0]" :key="key" class="px-4 py-3">
                                            {{ key }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, index) in previewData.data" :key="index"
                                        class="border-b border-gray-200 dark:border-gray-700">
                                        <td v-for="(value, key) in row" :key="key" class="px-4 py-3">
                                            {{ value }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Info -->
                        <div
                            class="mt-4 rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                            <p class="text-sm text-blue-800 dark:text-blue-300">
                                <span class="font-medium">Note:</span> Menampilkan {{ previewData.count }} dari {{
                                previewData.total
                                }} data.
                                Klik "Sync Data" untuk menyimpan semua data ke database lokal.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                    <button @click="showPreviewModal = false"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Tutup
                    </button>
                    <button @click="confirmSync"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600">
                        Sync {{ previewData?.total || 0 }} Data
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, computed } from 'vue'
import axios from 'axios'

const props = defineProps({
    pengisianButirId: {
        type: Number,
        required: true,
    },
    dataSource: {
        type: Object,
        required: true,
    },
    lastSync: {
        type: String,
        default: null,
    },
})

const emit = defineEmits(['synced'])

const loading = ref(false)
const successMessage = ref(null)
const errorMessage = ref(null)
const showPreviewModal = ref(false)
const previewData = ref(null)

const dataSourceLabel = computed(() => {
    const types = {
        mahasiswa: 'Mahasiswa',
        dosen: 'Dosen',
        penelitian: 'Penelitian',
        pengabdian: 'Pengabdian',
        publikasi: 'Publikasi',
        lulusan: 'Lulusan',
        custom: 'Custom Query',
    }
    return types[props.dataSource.type] || props.dataSource.type
})

const formatLastSync = (dateString) => {
    if (!dateString) return 'Belum pernah'
    const date = new Date(dateString)
    const now = new Date()
    const diff = Math.floor((now - date) / 1000) // seconds

    if (diff < 60) return 'Baru saja'
    if (diff < 3600) return `${Math.floor(diff / 60)} menit yang lalu`
    if (diff < 86400) return `${Math.floor(diff / 3600)} jam yang lalu`
    if (diff < 604800) return `${Math.floor(diff / 86400)} hari yang lalu`

    return date.toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}

const handlePreview = async () => {
    loading.value = true
    errorMessage.value = null
    successMessage.value = null

    try {
        const response = await axios.get(`/api/pengisian-butir/${props.pengisianButirId}/preview-sync`)

        if (response.data.success) {
            previewData.value = response.data.data
            showPreviewModal.value = true
        } else {
            errorMessage.value = response.data.error || 'Gagal preview data'
        }
    } catch (error) {
        console.error('Preview error:', error)
        errorMessage.value = error.response?.data?.message || error.response?.data?.error || 'Gagal preview data'
    } finally {
        loading.value = false
    }
}

const handleSync = async () => {
    if (!confirm('Apakah Anda yakin ingin sync data? Data yang ada akan diganti dengan data terbaru dari SIAKAD.')) {
        return
    }

    await performSync()
}

const confirmSync = async () => {
    showPreviewModal.value = false
    await performSync()
}

const performSync = async () => {
    loading.value = true
    errorMessage.value = null
    successMessage.value = null

    try {
        const response = await axios.post(`/api/pengisian-butir/${props.pengisianButirId}/sync-data`)

        if (response.data.success) {
            successMessage.value = response.data.message
            emit('synced', response.data.data)

            // Clear success message after 5 seconds
            setTimeout(() => {
                successMessage.value = null
            }, 5000)
        } else {
            errorMessage.value = response.data.error || 'Gagal sync data'
        }
    } catch (error) {
        console.error('Sync error:', error)
        errorMessage.value = error.response?.data?.message || error.response?.data?.error || 'Gagal sync data'
    } finally {
        loading.value = false
    }
}
</script>
