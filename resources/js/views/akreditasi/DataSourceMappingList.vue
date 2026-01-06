<template>
    <MainLayout>
        <div>
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Data Source Mapping</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Kelola mapping tabel dan kolom database eksternal
                    </p>
                </div>
                <router-link to="/mutu/akreditasi/data-source-mappings/create"
                    class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Mapping
                </router-link>
            </div>

            <!-- Filters -->
            <div class="mb-6 rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Tipe Data</label>
                        <select v-model="filters.type" @change="fetchMappings"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Tipe</option>
                            <option v-for="(label, value) in availableTypes" :key="value" :value="value">{{ label }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Connection</label>
                        <select v-model="filters.connection" @change="fetchMappings"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Connection</option>
                            <option v-for="(label, value) in availableConnections" :key="value" :value="value">{{ label
                                }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Status</label>
                        <select v-model="filters.is_active" @change="fetchMappings"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Search</label>
                        <input v-model="filters.search" @input="debouncedSearch" type="text"
                            placeholder="Cari nama/deskripsi..."
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd" />
                    </svg>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800 dark:text-red-400">{{ error }}</h3>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div v-else class="overflow-x-auto rounded-lg bg-white shadow dark:bg-gray-800">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Nama</th>
                            <th scope="col" class="px-6 py-3">Tipe</th>
                            <th scope="col" class="px-6 py-3">Connection</th>
                            <th scope="col" class="px-6 py-3">Table</th>
                            <th scope="col" class="px-6 py-3">Priority</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="mappings.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Belum ada mapping
                                </h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Mulai dengan menambahkan mapping baru
                                </p>
                            </td>
                        </tr>
                        <tr v-for="mapping in mappings" :key="mapping.id"
                            class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 dark:text-white">{{ mapping.name }}</div>
                                <div v-if="mapping.description" class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ mapping.description }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                                    {{ availableTypes[mapping.type] || mapping.type }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-800 dark:bg-purple-900 dark:text-purple-300">
                                    {{ availableConnections[mapping.connection] || mapping.connection }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs">{{ mapping.table_name }}</td>
                            <td class="px-6 py-4">
                                <span class="font-semibold">{{ mapping.priority }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <button @click="toggleActive(mapping)"
                                    class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="mapping.is_active
                                        ? 'bg-green-100 text-green-800 hover:bg-green-200 dark:bg-green-900 dark:text-green-300'
                                        : 'bg-gray-100 text-gray-800 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'">
                                    <span class="h-2 w-2 rounded-full"
                                        :class="mapping.is_active ? 'bg-green-600' : 'bg-gray-600'"></span>
                                    {{ mapping.is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="testMapping(mapping)" title="Test Mapping"
                                        class="rounded p-1 text-green-600 hover:bg-green-100 dark:text-green-400 dark:hover:bg-green-900/20">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                    </button>
                                    <router-link :to="`/mutu/akreditasi/data-source-mappings/${mapping.id}/edit`" title="Edit"
                                        class="rounded p-1 text-blue-600 hover:bg-blue-100 dark:text-blue-400 dark:hover:bg-blue-900/20">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </router-link>
                                    <button @click="confirmDelete(mapping)" title="Hapus"
                                        class="rounded p-1 text-red-600 hover:bg-red-100 dark:text-red-400 dark:hover:bg-red-900/20">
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

                <!-- Pagination -->
                <div v-if="meta && meta.last_page > 1"
                    class="border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700 dark:text-gray-400">
                            Showing {{ (meta.current_page - 1) * meta.per_page + 1 }} to
                            {{ Math.min(meta.current_page * meta.per_page, meta.total) }} of {{ meta.total }} results
                        </div>
                        <div class="flex gap-2">
                            <button @click="changePage(meta.current_page - 1)" :disabled="meta.current_page === 1"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">
                                Previous
                            </button>
                            <button @click="changePage(meta.current_page + 1)"
                                :disabled="meta.current_page === meta.last_page"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Test Modal -->
            <TestMappingModal :is-open="showTestModal" :mapping="selectedMapping" @close="closeTestModal" />
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import MainLayout from '@/layouts/MainLayout.vue'
import TestMappingModal from '@/components/akreditasi/TestMappingModal.vue'

const loading = ref(false)
const error = ref(null)
const mappings = ref([])
const meta = ref(null)
const availableTypes = ref({})
const availableConnections = ref({})

const filters = ref({
    type: '',
    connection: '',
    is_active: '',
    search: '',
    page: 1,
})

const showTestModal = ref(false)
const selectedMapping = ref(null)

let searchTimeout = null

const debouncedSearch = () => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        fetchMappings()
    }, 500)
}

const fetchOptions = async () => {
    try {
        const response = await axios.get('/api/data-source-mappings/options')
        if (response.data.success) {
            availableTypes.value = response.data.data.types
            availableConnections.value = response.data.data.connections
        }
    } catch (err) {
        console.error('Failed to fetch options:', err)
    }
}

const fetchMappings = async () => {
    loading.value = true
    error.value = null

    try {
        const params = {
            page: filters.value.page,
            per_page: 15,
        }

        if (filters.value.type) params.type = filters.value.type
        if (filters.value.connection) params.connection = filters.value.connection
        if (filters.value.is_active !== '') params.is_active = filters.value.is_active
        if (filters.value.search) params.search = filters.value.search

        const response = await axios.get('/api/data-source-mappings', { params })

        if (response.data.success) {
            mappings.value = response.data.data
            meta.value = response.data.meta
        }
    } catch (err) {
        console.error('Failed to fetch mappings:', err)
        error.value = 'Gagal memuat data mapping'
    } finally {
        loading.value = false
    }
}

const changePage = (page) => {
    filters.value.page = page
    fetchMappings()
}

const testMapping = (mapping) => {
    selectedMapping.value = mapping
    showTestModal.value = true
}

const closeTestModal = () => {
    showTestModal.value = false
    selectedMapping.value = null
}

const toggleActive = async (mapping) => {
    try {
        const response = await axios.post(`/api/data-source-mappings/${mapping.id}/toggle-active`)
        if (response.data.success) {
            mapping.is_active = response.data.data.is_active
        }
    } catch (err) {
        console.error('Failed to toggle active:', err)
        alert('Gagal mengubah status')
    }
}

const confirmDelete = (mapping) => {
    if (confirm(`Apakah Anda yakin ingin menghapus mapping "${mapping.name}"?`)) {
        deleteMapping(mapping.id)
    }
}

const deleteMapping = async (id) => {
    try {
        const response = await axios.delete(`/api/data-source-mappings/${id}`)
        if (response.data.success) {
            fetchMappings()
        }
    } catch (err) {
        console.error('Failed to delete mapping:', err)
        alert('Gagal menghapus mapping')
    }
}

onMounted(() => {
    fetchOptions()
    fetchMappings()
})
</script>
