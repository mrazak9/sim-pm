<template>
    <div v-if="isOpen" class="fixed inset-0 z-[9999] overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="flex min-h-screen items-end justify-center px-4 pb-20 pt-4 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="$emit('close')"></div>

            <!-- Modal panel -->
            <div
                class="inline-block transform overflow-hidden rounded-lg bg-white text-left align-bottom shadow-xl transition-all dark:bg-gray-800 sm:my-8 sm:w-full sm:max-w-4xl sm:align-middle">
                <form @submit.prevent="handleSubmit">
                    <!-- Header -->
                    <div class="border-b border-gray-200 bg-white px-6 py-4 dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                                {{ isEdit ? 'Edit Mapping' : 'Tambah Mapping Baru' }}
                            </h3>
                            <button type="button" @click="$emit('close')"
                                class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-900 dark:hover:bg-gray-700 dark:hover:text-white">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="max-h-[70vh] overflow-y-auto px-6 py-4">
                        <div class="space-y-6">
                            <!-- Name & Description -->
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                        Nama Mapping <span class="text-red-500">*</span>
                                    </label>
                                    <input v-model="form.name" type="text" required
                                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="Contoh: SIAKAD - Data Mahasiswa" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                        Deskripsi
                                    </label>
                                    <textarea v-model="form.description" rows="2"
                                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="Deskripsi mapping..."></textarea>
                                </div>
                            </div>

                            <!-- Type, Connection, Table -->
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                        Tipe Data <span class="text-red-500">*</span>
                                    </label>
                                    <select v-model="form.type" required
                                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        <option value="">Pilih Tipe</option>
                                        <option v-for="(label, value) in availableTypes" :key="value" :value="value">{{
                                            label }}</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                        Connection <span class="text-red-500">*</span>
                                    </label>
                                    <select v-model="form.connection" required
                                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        <option value="">Pilih Connection</option>
                                        <option v-for="(label, value) in availableConnections" :key="value"
                                            :value="value">{{ label }}
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                        Nama Tabel <span class="text-red-500">*</span>
                                    </label>
                                    <input v-model="form.table_name" type="text" required
                                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 font-mono text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="mahasiswa" />
                                </div>
                            </div>

                            <!-- Column Mappings -->
                            <div>
                                <div class="mb-3 flex items-center justify-between">
                                    <label class="text-sm font-medium text-gray-900 dark:text-white">
                                        Column Mappings <span class="text-red-500">*</span>
                                    </label>
                                    <button type="button" @click="addColumnMapping"
                                        class="inline-flex items-center rounded-lg bg-green-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-700">
                                        <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                        Tambah Kolom
                                    </button>
                                </div>

                                <div class="space-y-2">
                                    <div v-for="(mapping, index) in columnMappings" :key="index"
                                        class="grid grid-cols-12 gap-3 rounded-lg border border-gray-300 bg-gray-50 p-3 dark:border-gray-600 dark:bg-gray-700">
                                        <div class="col-span-5">
                                            <input v-model="mapping.local" type="text"
                                                placeholder="Local column (c1, c2, ...)"
                                                class="block w-full rounded-lg border border-gray-300 bg-white p-2 font-mono text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white" />
                                        </div>
                                        <div class="col-span-1 flex items-center justify-center">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                        </div>
                                        <div class="col-span-5">
                                            <input v-model="mapping.external" type="text" placeholder="External column"
                                                class="block w-full rounded-lg border border-gray-300 bg-white p-2 font-mono text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white" />
                                        </div>
                                        <div class="col-span-1 flex items-center">
                                            <button type="button" @click="removeColumnMapping(index)"
                                                class="rounded p-1 text-red-600 hover:bg-red-100 dark:text-red-400 dark:hover:bg-red-900/20">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Priority & Status -->
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                        Priority
                                    </label>
                                    <input v-model.number="form.priority" type="number" min="0"
                                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="0" />
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        Semakin tinggi priority, semakin diprioritaskan
                                    </p>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                        Status
                                    </label>
                                    <label class="flex items-center">
                                        <input v-model="form.is_active" type="checkbox"
                                            class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700" />
                                        <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">Aktif</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Error Message -->
                            <div v-if="errorMessage" class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
                                <p class="text-sm text-red-800 dark:text-red-400">{{ errorMessage }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-900">
                        <div class="flex items-center justify-end gap-3">
                            <button type="button" @click="$emit('close')"
                                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">
                                Batal
                            </button>
                            <button type="submit" :disabled="saving"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                                {{ saving ? 'Menyimpan...' : (isEdit ? 'Update' : 'Simpan') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, computed } from 'vue'
import axios from 'axios'

const props = defineProps({
    isOpen: Boolean,
    mapping: Object,
    availableTypes: Object,
    availableConnections: Object,
})

const emit = defineEmits(['close', 'saved'])

const isEdit = computed(() => !!props.mapping)
const saving = ref(false)
const errorMessage = ref(null)

const form = ref({
    name: '',
    type: '',
    connection: '',
    table_name: '',
    description: '',
    priority: 0,
    is_active: true,
})

const columnMappings = ref([])

const addColumnMapping = () => {
    columnMappings.value.push({ local: '', external: '' })
}

const removeColumnMapping = (index) => {
    columnMappings.value.splice(index, 1)
}

const resetForm = () => {
    form.value = {
        name: '',
        type: '',
        connection: '',
        table_name: '',
        description: '',
        priority: 0,
        is_active: true,
    }
    columnMappings.value = []
    errorMessage.value = null
}

const loadMapping = () => {
    if (props.mapping) {
        form.value = {
            name: props.mapping.name,
            type: props.mapping.type,
            connection: props.mapping.connection,
            table_name: props.mapping.table_name,
            description: props.mapping.description || '',
            priority: props.mapping.priority || 0,
            is_active: props.mapping.is_active,
        }

        // Convert column_mappings object to array
        const mappings = props.mapping.column_mappings || {}
        columnMappings.value = Object.entries(mappings).map(([local, external]) => ({
            local,
            external,
        }))
    } else {
        resetForm()
    }
}

const handleSubmit = async () => {
    errorMessage.value = null

    // Validate column mappings
    if (columnMappings.value.length === 0) {
        errorMessage.value = 'Minimal harus ada 1 column mapping'
        return
    }

    // Convert column mappings array to object
    const mappingsObject = {}
    columnMappings.value.forEach(mapping => {
        if (mapping.local && mapping.external) {
            mappingsObject[mapping.local] = mapping.external
        }
    })

    if (Object.keys(mappingsObject).length === 0) {
        errorMessage.value = 'Column mapping tidak boleh kosong'
        return
    }

    const data = {
        ...form.value,
        column_mappings: mappingsObject,
    }

    saving.value = true

    try {
        let response
        if (isEdit.value) {
            response = await axios.put(`/api/data-source-mappings/${props.mapping.id}`, data)
        } else {
            response = await axios.post('/api/data-source-mappings', data)
        }

        if (response.data.success) {
            emit('saved')
        }
    } catch (err) {
        console.error('Failed to save mapping:', err)
        errorMessage.value = err.response?.data?.message || 'Gagal menyimpan mapping'
    } finally {
        saving.value = false
    }
}

watch(() => props.isOpen, (newVal) => {
    if (newVal) {
        loadMapping()
    }
})
</script>
