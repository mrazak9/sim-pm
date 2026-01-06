<template>
  <Teleport to="body">
    <div v-if="isOpen"
      class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black bg-opacity-50 p-4"
      @click.self="handleClose">
      <div class="relative w-full max-w-4xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-200 p-6 dark:border-gray-700">
          <div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
              Import Butir Akreditasi
            </h3>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
              Pilih butir yang akan di-import ke periode ini
            </p>
          </div>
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
          <!-- Search and Filter -->
          <div class="mb-4 flex gap-4">
            <div class="flex-1">
              <input v-model="searchQuery" type="text" placeholder="Cari kode atau nama butir..."
                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400">
            </div>
            <div class="w-64">
              <select v-model="selectedInstrumen"
                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                <option :value="null">Semua Instrumen</option>
                <option v-for="instrumen in instrumenList" :key="instrumen" :value="instrumen">
                  {{ instrumen }}
                </option>
              </select>
            </div>
            <div class="w-64">
              <select v-model="selectedKategori"
                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                <option :value="null">Semua Kategori</option>
                <option v-for="kategori in kategoriList" :key="kategori" :value="kategori">
                  {{ kategori }}
                </option>
              </select>
            </div>
          </div>

          <!-- Selected Count -->
          <div class="mb-4 flex items-center justify-between rounded-lg bg-blue-50 p-3 dark:bg-blue-900/20">
            <span class="text-sm text-blue-800 dark:text-blue-300">
              {{ selectedButirIds.length }} butir dipilih dari {{ filteredButirs.length }} butir
            </span>
            <label class="flex items-center">
              <input v-model="allSelected" type="checkbox"
                class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-blue-600">
              <span class="ml-2 text-sm text-blue-800 dark:text-blue-300">Pilih Semua</span>
            </label>
          </div>

          <!-- Butir List -->
          <div v-if="loading" class="flex items-center justify-center py-12">
            <svg class="h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
              </path>
            </svg>
          </div>

          <div v-else-if="filteredButirs.length === 0" class="py-12 text-center">
            <p class="text-gray-600 dark:text-gray-400">Tidak ada butir yang ditemukan</p>
          </div>

          <div v-else class="max-h-96 space-y-2 overflow-y-auto">
            <label v-for="butir in filteredButirs" :key="butir.id"
              class="flex cursor-pointer items-start rounded-lg border border-gray-200 p-4 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700/50">
              <input type="checkbox" :checked="selectedButirIds.includes(butir.id)" @change="toggleButir(butir.id)"
                class="mt-1 h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
              <div class="ml-3 flex-1">
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <div class="flex items-center gap-2">
                      <span class="font-medium text-gray-900 dark:text-white">{{ butir.kode }}</span>
                      <span class="text-sm text-gray-600 dark:text-gray-400">{{ butir.nama }}</span>
                    </div>
                    <div class="mt-1 flex items-center gap-2">
                      <span v-if="butir.instrumen"
                        class="inline-flex items-center rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-800 dark:bg-purple-900 dark:text-purple-300">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        {{ butir.instrumen }}
                      </span>
                      <span v-if="butir.kategori"
                        class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                        {{ butir.kategori }}
                      </span>
                    </div>
                  </div>
                </div>
                <p v-if="butir.deskripsi" class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                  {{ butir.deskripsi }}
                </p>
              </div>
            </label>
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
          <button @click="handleClose" :disabled="importing"
            class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700 dark:focus:ring-gray-700">
            Batal
          </button>
          <button @click="handleImport" :disabled="importing || selectedButirIds.length === 0"
            class="rounded-lg bg-blue-600 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            <span v-if="importing" class="flex items-center">
              <svg class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
              </svg>
              Importing...
            </span>
            <span v-else>Import {{ selectedButirIds.length }} Butir</span>
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  },
  periodeId: {
    type: [Number, String],
    required: true
  },
  instrumenId: {
    type: [Number, String],
    default: null
  }
})

const emit = defineEmits(['update:show', 'imported'])

// State
const butirList = ref([])
const selectedButirIds = ref([])
const searchQuery = ref('')
const selectedInstrumen = ref(null)
const selectedKategori = ref(null)
const instrumenList = ref([])
const kategoriList = ref([])
const loading = ref(false)
const importing = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

// Computed
const filteredButirs = computed(() => {
  let filtered = butirList.value

  // Filter by search query
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(butir =>
      butir.kode.toLowerCase().includes(query) ||
      butir.nama.toLowerCase().includes(query)
    )
  }

  // Filter by instrumen (using instrumen name, not ID)
  if (selectedInstrumen.value) {
    filtered = filtered.filter(butir => butir.instrumen === selectedInstrumen.value)
  }

  // Filter by kategori
  if (selectedKategori.value) {
    filtered = filtered.filter(butir => butir.kategori === selectedKategori.value)
  }

  return filtered
})

const allSelected = computed({
  get: () => {
    return filteredButirs.value.length > 0 &&
      filteredButirs.value.every(butir => selectedButirIds.value.includes(butir.id))
  },
  set: (value) => {
    if (value) {
      // Select all filtered butirs
      const ids = filteredButirs.value.map(butir => butir.id)
      selectedButirIds.value = [...new Set([...selectedButirIds.value, ...ids])]
    } else {
      // Deselect all filtered butirs
      const ids = filteredButirs.value.map(butir => butir.id)
      selectedButirIds.value = selectedButirIds.value.filter(id => !ids.includes(id))
    }
  }
})

// Methods
const fetchInstrumenList = async () => {
  try {
    // Use the same endpoint as AddButirModal to get instrumen names (strings)
    const response = await axios.get('/api/butir-akreditasi/instrumen')
    instrumenList.value = response.data.data || []

    // Set default instrumen if provided (as string name, not ID)
    if (props.instrumenId) {
      selectedInstrumen.value = props.instrumenId
    }
  } catch (error) {
    console.error('Failed to fetch instrumen list:', error)
  }
}

const fetchButirList = async () => {
  loading.value = true
  errorMessage.value = ''

  try {
    // Fetch butir templates (template_only=true to get only templates)
    const params = {
      template_only: true,
      per_page: 1000
    }

    // If instrumen is selected in filter, use it (as string name, not ID)
    if (selectedInstrumen.value) {
      params.instrumen = selectedInstrumen.value
    }

    const response = await axios.get('/api/butir-akreditasi', { params })

    butirList.value = response.data.data || []

    // Extract unique categories
    const categories = [...new Set(butirList.value.map(b => b.kategori).filter(Boolean))]
    kategoriList.value = categories.sort()
  } catch (error) {
    console.error('Failed to fetch butir list:', error)
    errorMessage.value = 'Gagal memuat daftar butir'
  } finally {
    loading.value = false
  }
}

const handleImport = async () => {
  if (selectedButirIds.value.length === 0) {
    errorMessage.value = 'Pilih minimal 1 butir untuk di-import'
    return
  }

  importing.value = true
  errorMessage.value = ''
  successMessage.value = ''

  try {
    const response = await axios.post(`/api/periode-akreditasi/${props.periodeId}/butirs`, {
      butir_ids: selectedButirIds.value
    })

    if (response.data.success) {
      const result = response.data.data
      successMessage.value = result.message || `Berhasil import ${result.imported} butir!`

      setTimeout(() => {
        emit('imported', result)
        handleClose()
      }, 1500)
    } else {
      errorMessage.value = response.data.message || 'Import gagal'
    }
  } catch (error) {
    console.error('Import error:', error)
    errorMessage.value = error.response?.data?.message || 'Terjadi kesalahan saat import'
  } finally {
    importing.value = false
  }
}

const handleClose = () => {
  if (!importing.value) {
    selectedButirIds.value = []
    searchQuery.value = ''
    selectedInstrumen.value = props.instrumenId ? parseInt(props.instrumenId) : null
    selectedKategori.value = null
    errorMessage.value = ''
    successMessage.value = ''
    emit('update:show', false)
  }
}

const toggleButir = (butirId) => {
  const index = selectedButirIds.value.indexOf(butirId)
  if (index > -1) {
    selectedButirIds.value.splice(index, 1)
  } else {
    selectedButirIds.value.push(butirId)
  }
}

// Watchers
watch(() => props.isOpen, (newVal) => {
  if (newVal) {
    fetchInstrumenList()
    fetchButirList()
  }
})

// Watch selectedInstrumen to refetch butir list when filter changes
watch(selectedInstrumen, () => {
  if (props.isOpen) {
    fetchButirList()
  }
})

onMounted(() => {
  fetchInstrumenList()
  if (props.isOpen) {
    fetchButirList()
  }
})
</script>
