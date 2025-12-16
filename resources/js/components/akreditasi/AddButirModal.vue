<template>
    <Teleport to="body">
        <div v-if="isOpen"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black bg-opacity-50 p-4"
            @click.self="handleClose">
            <div class="relative w-full max-w-2xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
                <!-- Header -->
                <div class="flex items-center justify-between border-b border-gray-200 p-6 dark:border-gray-700">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Tambah Butir Akreditasi
                    </h3>
                    <button @click="handleClose"
                        class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-gray-700 dark:hover:text-white">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <!-- Tab Selection -->
                    <div class="mb-6">
                        <div class="flex space-x-2 rounded-lg bg-gray-100 p-1 dark:bg-gray-700">
                            <button @click="activeTab = 'template'" :class="[
                                'flex-1 rounded-md px-4 py-2 text-sm font-medium transition-all',
                                activeTab === 'template'
                                    ? 'bg-white text-gray-900 shadow dark:bg-gray-600 dark:text-white'
                                    : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'
                            ]">
                                Copy dari Template
                            </button>
                            <button @click="activeTab = 'manual'" :class="[
                                'flex-1 rounded-md px-4 py-2 text-sm font-medium transition-all',
                                activeTab === 'manual'
                                    ? 'bg-white text-gray-900 shadow dark:bg-gray-600 dark:text-white'
                                    : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'
                            ]">
                                Input Manual
                            </button>
                        </div>
                    </div>

                    <!-- Template Tab -->
                    <div v-if="activeTab === 'template'" class="space-y-4">
                        <!-- Instrumen Selection -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                Pilih Instrumen
                            </label>
                            <select v-model="selectedInstrumen" @change="fetchTemplateButir"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option :value="null">-- Pilih Instrumen --</option>
                                <option v-for="instrumen in availableInstrumens" :key="instrumen" :value="instrumen">
                                    {{ instrumen }}
                                </option>
                            </select>
                        </div>

                        <!-- Template Butir List -->
                        <div v-if="selectedInstrumen" class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-900 dark:text-white">
                                    Pilih Butir ({{ selectedTemplateButirs.length }} dipilih)
                                </label>
                                <button @click="toggleSelectAll" type="button"
                                    class="text-xs text-blue-600 hover:underline dark:text-blue-400">
                                    {{ isAllSelected ? 'Batal Pilih Semua' : 'Pilih Semua' }}
                                </button>
                            </div>

                            <div v-if="loadingTemplates" class="flex items-center justify-center py-8">
                                <div
                                    class="h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent">
                                </div>
                            </div>

                            <div v-else
                                class="max-h-64 overflow-y-auto rounded-lg border border-gray-200 dark:border-gray-700">
                                <div v-for="butir in templateButirList" :key="butir.id"
                                    class="flex items-center border-b border-gray-100 p-3 last:border-0 dark:border-gray-700">
                                    <input type="checkbox" :id="'butir-' + butir.id" :value="butir.id"
                                        v-model="selectedTemplateButirs"
                                        :disabled="existingButirKodes.includes(butir.kode)"
                                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 disabled:opacity-50" />
                                    <label :for="'butir-' + butir.id" class="ml-3 flex-1" :class="{
                                        'opacity-50': existingButirKodes.includes(butir.kode)
                                    }">
                                        <span class="block text-sm font-medium text-gray-900 dark:text-white">
                                            {{ butir.kode }} - {{ butir.nama }}
                                        </span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ butir.kategori || 'Tanpa Kategori' }}
                                            <span v-if="existingButirKodes.includes(butir.kode)"
                                                class="ml-2 text-yellow-600">
                                                (Sudah ada)
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <div v-if="templateButirList.length === 0"
                                    class="p-4 text-center text-sm text-gray-500">
                                    Tidak ada template butir untuk instrumen ini
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Manual Tab -->
                    <div v-if="activeTab === 'manual'" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                    Kode Butir <span class="text-red-500">*</span>
                                </label>
                                <input v-model="manualForm.kode" type="text" placeholder="Contoh: C.1"
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                    Kategori
                                </label>
                                <input v-model="manualForm.kategori" type="text"
                                    placeholder="Contoh: Sumber Daya Manusia"
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                Nama Butir <span class="text-red-500">*</span>
                            </label>
                            <input v-model="manualForm.nama" type="text" placeholder="Nama butir akreditasi"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                Deskripsi
                            </label>
                            <textarea v-model="manualForm.deskripsi" rows="3" placeholder="Deskripsi butir (opsional)"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                    Bobot
                                </label>
                                <input v-model.number="manualForm.bobot" type="number" min="0" max="100" placeholder="0"
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div class="flex items-end">
                                <label class="flex items-center">
                                    <input v-model="manualForm.is_mandatory" type="checkbox"
                                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                                    <span class="ml-2 text-sm text-gray-900 dark:text-white">Wajib (Mandatory)</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Error Message -->
                    <div v-if="errorMessage"
                        class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20">
                        <p class="text-sm text-red-800 dark:text-red-200">{{ errorMessage }}</p>
                    </div>

                    <!-- Success Message -->
                    <div v-if="successMessage"
                        class="mt-4 rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-900/20">
                        <p class="text-sm text-green-800 dark:text-green-200">{{ successMessage }}</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end space-x-3 border-t border-gray-200 p-6 dark:border-gray-700">
                    <button @click="handleClose" :disabled="submitting"
                        class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">
                        Batal
                    </button>
                    <button @click="handleSubmit" :disabled="submitting || !canSubmit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                        <span v-if="submitting" class="flex items-center">
                            <svg class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Menyimpan...
                        </span>
                        <span v-else>Tambah Butir</span>
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import axios from 'axios'
import { useAkreditasiApi } from '@/composables/useAkreditasiApi'

const props = defineProps({
    isOpen: { type: Boolean, default: false },
    periodeId: { type: [String, Number], required: true },
    existingButirKodes: { type: Array, default: () => [] }
})

const emit = defineEmits(['close', 'success'])

const { getInstrumenList, getButirList } = useAkreditasiApi()

const activeTab = ref('template')
const selectedInstrumen = ref(null)
const availableInstrumens = ref([])
const templateButirList = ref([])
const selectedTemplateButirs = ref([])
const loadingTemplates = ref(false)
const submitting = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

const manualForm = ref({
    kode: '',
    nama: '',
    deskripsi: '',
    kategori: '',
    bobot: 0,
    is_mandatory: true
})

const isAllSelected = computed(() => {
    const selectableButirs = templateButirList.value.filter(b => !props.existingButirKodes.includes(b.kode))
    return selectableButirs.length > 0 && selectedTemplateButirs.value.length === selectableButirs.length
})

const canSubmit = computed(() => {
    if (activeTab.value === 'template') {
        return selectedTemplateButirs.value.length > 0
    }
    return manualForm.value.kode.trim() && manualForm.value.nama.trim()
})

const fetchInstrumens = async () => {
    try {
        const response = await getInstrumenList()
        availableInstrumens.value = response.data || []
    } catch (error) {
        console.error('Failed to fetch instrumens:', error)
    }
}

const fetchTemplateButir = async () => {
    if (!selectedInstrumen.value) {
        templateButirList.value = []
        return
    }

    loadingTemplates.value = true
    selectedTemplateButirs.value = []

    try {
        const response = await getButirList({
            instrumen: selectedInstrumen.value,
            template_only: true,
            per_page: 'all'
        })

        let data = response.data?.data || response.data || []
        templateButirList.value = Array.isArray(data) ? data : []
    } catch (error) {
        console.error('Failed to fetch template butir:', error)
        templateButirList.value = []
    } finally {
        loadingTemplates.value = false
    }
}

const toggleSelectAll = () => {
    const selectableButirs = templateButirList.value.filter(b => !props.existingButirKodes.includes(b.kode))
    if (isAllSelected.value) {
        selectedTemplateButirs.value = []
    } else {
        selectedTemplateButirs.value = selectableButirs.map(b => b.id)
    }
}

const handleSubmit = async () => {
    submitting.value = true
    errorMessage.value = ''
    successMessage.value = ''

    try {
        if (activeTab.value === 'template') {
            // Copy selected butir from template
            const selectedButirs = templateButirList.value.filter(b => selectedTemplateButirs.value.includes(b.id))
            const butirsData = selectedButirs.map(b => ({
                kode: b.kode,
                nama: b.nama,
                deskripsi: b.deskripsi,
                instrumen: b.instrumen,
                kategori: b.kategori,
                bobot: b.bobot,
                is_mandatory: b.is_mandatory,
                template_id: b.id
            }))

            const response = await axios.post(`/api/periode-akreditasi/${props.periodeId}/add-multiple-butir`, {
                butirs: butirsData
            })

            if (response.data.success) {
                successMessage.value = `Berhasil menambahkan ${response.data.data.created_count} butir!`
                setTimeout(() => {
                    emit('success')
                    handleClose()
                }, 1500)
            } else {
                errorMessage.value = response.data.message || 'Gagal menambahkan butir'
            }
        } else {
            // Add single manual butir
            const response = await axios.post(`/api/periode-akreditasi/${props.periodeId}/add-butir`, manualForm.value)

            if (response.data.success) {
                successMessage.value = 'Berhasil menambahkan butir!'
                setTimeout(() => {
                    emit('success')
                    handleClose()
                }, 1500)
            } else {
                errorMessage.value = response.data.message || 'Gagal menambahkan butir'
            }
        }
    } catch (error) {
        console.error('Submit error:', error)
        errorMessage.value = error.response?.data?.message || error.response?.data?.error || 'Terjadi kesalahan'
    } finally {
        submitting.value = false
    }
}

const handleClose = () => {
    if (!submitting.value) {
        activeTab.value = 'template'
        selectedInstrumen.value = null
        templateButirList.value = []
        selectedTemplateButirs.value = []
        manualForm.value = { kode: '', nama: '', deskripsi: '', kategori: '', bobot: 0, is_mandatory: true }
        errorMessage.value = ''
        successMessage.value = ''
        emit('close')
    }
}

watch(() => props.isOpen, (newVal) => {
    if (newVal) {
        fetchInstrumens()
    }
})
</script>
