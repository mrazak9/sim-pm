<template>
    <MainLayout>
        <div class="borang-old-list">
            <!-- Page Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Daftar Pengisian Butir Akreditasi</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Kelola pengisian data borang akreditasi per unit
                    </p>
                </div>
            </div>

            <!-- Filters -->
            <div class="mb-6 rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Periode</label>
                        <select v-model="filters.periodebanpt" @change="onPeriodeChange"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Pilih Periode</option>
                            <option v-for="periode in periodeList" :key="periode.periodebanpt"
                                :value="periode.periodebanpt">
                                {{ periode.periodebanpt }} - {{ periode.namaperiodebanpt }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Borang</label>
                        <select v-model="filters.kodebanpt" @change="onEditionChange"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                            :disabled="!filters.periodebanpt">
                            <option value="">Pilih Jenis Borang</option>
                            <option v-for="edition in editionList" :key="edition.kodebanpt" :value="edition.kodebanpt">
                                {{ edition.kodebanpt }} - {{ edition.namabanpt }}
                            </option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button @click="fetchData" :disabled="!filters.periodebanpt || !filters.kodebanpt || loading"
                            class="flex-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed">
                            <span v-if="loading">Memuat...</span>
                            <span v-else>Refresh</span>
                        </button>
                    </div>
                </div>
            </div>


            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <!-- Empty State -->
            <div v-else-if="!filters.periodebanpt || !filters.kodebanpt"
                class="rounded-lg bg-white shadow dark:bg-gray-800">
                <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                    Silakan pilih periode dan jenis borang untuk melihat data
                </div>
            </div>

            <div v-else-if="units.length === 0" class="rounded-lg bg-white shadow dark:bg-gray-800">
                <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                    Tidak ada data unit untuk periode dan jenis borang yang dipilih
                </div>
            </div>

            <!-- Units Table -->
            <div v-else class="rounded-lg bg-white shadow dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-gray-200 bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">No</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Kode Unit
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Nama Unit
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Jenjang
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Progress
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(unit, index) in units" :key="unit.kodeunit"
                                class="border-b border-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ index + 1 }}</td>
                                <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ unit.kodeunit }}</td>
                                <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ unit.namaunit }}</td>
                                <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ unit.program }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <span :class="getStatusBadgeClass(unit.status)"
                                            class="px-2 py-1 rounded text-xs font-medium">
                                            {{ unit.filled_count }} / {{ unit.total_count }}
                                        </span>
                                        <span class="text-gray-600 dark:text-gray-400 text-xs">{{ unit.percentage
                                        }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <button @click="goToForm(unit)"
                                        class="inline-flex items-center rounded-lg bg-green-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-green-700">
                                        <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Isi Borang
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </MainLayout>
</template>


<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import MainLayout from '@/layouts/MainLayout.vue'
import { useApi } from '@/composables/useApi'

const router = useRouter()
const { get } = useApi()

const loading = ref(false)
const periodeList = ref([])
const editionList = ref([])
const units = ref([])

const filters = ref({
    periodebanpt: '',
    kodebanpt: ''
})

const fetchPeriodeList = async () => {
    try {
        const response = await get('/api/borang/periode/list')
        periodeList.value = response.data || []
    } catch (error) {
        console.error('Error fetching periode list:', error)
    }
}

const onPeriodeChange = async () => {
    filters.value.kodebanpt = ''
    editionList.value = []
    units.value = []

    if (!filters.value.periodebanpt) return

    try {
        const response = await get(`/api/borang/periode/${filters.value.periodebanpt}/editions`)
        editionList.value = response.data || []
    } catch (error) {
        console.error('Error fetching editions:', error)
    }
}

const onEditionChange = () => {
    units.value = []
    if (filters.value.periodebanpt && filters.value.kodebanpt) {
        fetchData()
    }
}

const fetchData = async () => {
    if (!filters.value.periodebanpt || !filters.value.kodebanpt) return

    try {
        loading.value = true
        const response = await get('/api/borang/list-pengisian', {
            params: filters.value
        })
        units.value = response.data || []
    } catch (error) {
        console.error('Error fetching units:', error)
        units.value = []
    } finally {
        loading.value = false
    }
}

const getStatusBadgeClass = (status) => {
    switch (status) {
        case 'filled':
            return 'bg-green-100 text-green-800'
        case 'partial':
            return 'bg-yellow-100 text-yellow-800'
        case 'empty':
            return 'bg-gray-100 text-gray-800'
        default:
            return 'bg-gray-100 text-gray-800'
    }
}

const goToForm = (unit) => {
    router.push({
        name: 'BorangFormWithStructure',
        params: {
            periodebanpt: filters.value.periodebanpt,
            kodeunit: unit.kodeunit,
            kodebanpt: filters.value.kodebanpt
        }
    })
}

onMounted(() => {
    fetchPeriodeList()
})
</script>

<style scoped>
/* Component styles */
</style>
