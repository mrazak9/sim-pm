<template>
  <div class="space-y-6">
    <!-- Enable/Disable Toggle -->
    <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-base font-semibold text-gray-900 dark:text-white">
            Sinkronisasi Data Otomatis
          </h3>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Aktifkan untuk mengambil data otomatis dari database eksternal
          </p>
        </div>
        <label class="relative inline-flex cursor-pointer items-center">
          <input
            v-model="config.enabled"
            type="checkbox"
            class="peer sr-only"
            @change="onEnabledChange">
          <div
            class="peer h-6 w-11 rounded-full bg-gray-200 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-blue-600 peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:border-gray-600 dark:bg-gray-700 dark:peer-focus:ring-blue-800">
          </div>
        </label>
      </div>
    </div>

    <!-- Configuration Panel (shown when enabled) -->
    <div v-if="config.enabled" class="space-y-6">
      <!-- Data Source Type Selector -->
      <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <h4 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">
          Sumber Data
        </h4>
        <div class="space-y-3">
          <div>
            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
              Tipe Data Source
            </label>
            <select
              v-model="config.type"
              @change="onTypeChange"
              class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400">
              <option value="">Pilih tipe data source...</option>
              <option v-for="source in dataSourceTypes" :key="source.type" :value="source.type">
                {{ source.name }}
              </option>
            </select>
            <p v-if="selectedDataSource" class="mt-1 text-xs text-gray-600 dark:text-gray-400">
              {{ selectedDataSource.description }}
            </p>
          </div>

          <div v-if="config.type">
            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
              Deskripsi
            </label>
            <input
              v-model="config.description"
              type="text"
              placeholder="Contoh: Data Dosen Tetap dari SIAKAD"
              class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400">
          </div>
        </div>
      </div>

      <!-- Field Mapping Table -->
      <div v-if="config.type && availableFields.length > 0"
        class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <h4 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">
          Pemetaan Field
        </h4>
        <p class="mb-4 text-xs text-gray-600 dark:text-gray-400">
          Petakan field form dengan field dari database eksternal
        </p>

        <div v-if="formFields.length === 0" class="py-8 text-center">
          <p class="text-sm text-gray-600 dark:text-gray-400">
            Tidak ada field form yang tersedia. Tambahkan field di tab Form Config terlebih dahulu.
          </p>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
            <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-4 py-3">Field Form</th>
                <th scope="col" class="px-4 py-3">Field Database</th>
                <th scope="col" class="px-4 py-3">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="field in formFields" :key="field.name"
                class="border-b dark:border-gray-700">
                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                  {{ field.label }}
                  <span class="ml-1 text-xs text-gray-500">({{ field.name }})</span>
                </td>
                <td class="px-4 py-3">
                  <select
                    v-model="config.field_mapping[field.name]"
                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">-- Manual Input --</option>
                    <option v-for="dbField in availableFields" :key="dbField.name" :value="dbField.name">
                      {{ dbField.label }}
                    </option>
                  </select>
                </td>
                <td class="px-4 py-3">
                  <span v-if="config.field_mapping[field.name]"
                    class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300">
                    Mapped
                  </span>
                  <span v-else
                    class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                    Manual
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Sync Options -->
      <div v-if="config.type"
        class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <h4 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">
          Opsi Sinkronisasi
        </h4>

        <div class="space-y-4">
          <!-- Sync Mode -->
          <div>
            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
              Mode Sync
            </label>
            <div class="space-y-2">
              <label class="flex items-center">
                <input
                  v-model="config.sync_options.mode"
                  type="radio"
                  value="merge"
                  class="h-4 w-4 border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-blue-600">
                <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">
                  Merge - Gabungkan dengan data existing
                </span>
              </label>
              <label class="flex items-center">
                <input
                  v-model="config.sync_options.mode"
                  type="radio"
                  value="replace"
                  class="h-4 w-4 border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-blue-600">
                <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">
                  Replace - Hapus semua data lama dan ganti dengan data baru
                </span>
              </label>
            </div>
          </div>

          <!-- Identifier Field (for merge mode) -->
          <div v-if="config.sync_options.mode === 'merge'">
            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
              Field Identifier
              <span class="text-xs font-normal text-gray-500">(untuk mendeteksi duplikasi)</span>
            </label>
            <select
              v-model="config.sync_options.identifier"
              class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option value="">Pilih field identifier...</option>
              <option v-for="field in formFields" :key="field.name" :value="field.name">
                {{ field.label }}
              </option>
            </select>
            <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
              Field yang digunakan untuk mendeteksi data yang sama (contoh: NIP, NIM, ID)
            </p>
          </div>

          <!-- Additional Options -->
          <div class="space-y-2">
            <label class="flex items-center">
              <input
                v-model="config.sync_options.allow_manual_add"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-blue-600">
              <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">
                Izinkan penambahan data manual
              </span>
            </label>
            <label class="flex items-center">
              <input
                v-model="config.sync_options.allow_edit"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-blue-600">
              <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">
                Izinkan edit data yang sudah di-sync
              </span>
            </label>
            <label class="flex items-center">
              <input
                v-model="config.sync_options.allow_delete"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-blue-600">
              <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">
                Izinkan hapus data yang sudah di-sync
              </span>
            </label>
          </div>
        </div>
      </div>

      <!-- Save Button -->
      <div class="flex items-center justify-end space-x-3">
        <button
          @click="handleSave"
          :disabled="saving || !isValid"
          class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
          <span v-if="saving" class="flex items-center">
            <svg class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
              </path>
            </svg>
            Menyimpan...
          </span>
          <span v-else>Simpan Konfigurasi</span>
        </button>
      </div>

      <!-- Success Message -->
      <div v-if="successMessage"
        class="rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-900/20">
        <div class="flex items-start justify-between">
          <p class="text-sm text-green-800 dark:text-green-200">{{ successMessage }}</p>
          <button
            @click="successMessage = ''"
            class="ml-2 rounded-lg p-1 text-green-600 hover:bg-green-200 dark:text-green-400 dark:hover:bg-green-800">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                clip-rule="evenodd" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Error Message -->
      <div v-if="errorMessage"
        class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20">
        <div class="flex items-start justify-between">
          <p class="text-sm text-red-800 dark:text-red-200">{{ errorMessage }}</p>
          <button
            @click="errorMessage = ''"
            class="ml-2 rounded-lg p-1 text-red-600 hover:bg-red-200 dark:text-red-400 dark:hover:bg-red-800">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                clip-rule="evenodd" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  butirId: {
    type: [Number, String],
    required: true
  },
  formConfig: {
    type: Object,
    default: () => ({})
  },
  initialConfig: {
    type: Object,
    default: () => ({})
  }
})

const emit = defineEmits(['saved'])

// State
const config = ref({
  enabled: false,
  type: '',
  connection: '',
  description: '',
  filters: {},
  field_mapping: {},
  sync_options: {
    mode: 'merge',
    identifier: '',
    allow_manual_add: true,
    allow_edit: true,
    allow_delete: false
  }
})

const dataSourceTypes = ref([])
const availableFields = ref([])
const saving = ref(false)
const successMessage = ref('')
const errorMessage = ref('')

// Computed
const selectedDataSource = computed(() => {
  return dataSourceTypes.value.find(s => s.type === config.value.type)
})

const formFields = computed(() => {
  const columns = props.formConfig?.columns || []
  return columns.map(col => ({
    name: col.name,
    label: col.label,
    type: col.type
  }))
})

const isValid = computed(() => {
  if (!config.value.enabled) return true
  if (!config.value.type) return false
  if (!config.value.description) return false
  if (config.value.sync_options.mode === 'merge' && !config.value.sync_options.identifier) {
    return false
  }
  return true
})

// Methods
const fetchDataSourceTypes = async () => {
  try {
    const response = await axios.get('/api/data-sources')
    if (response.data.success) {
      dataSourceTypes.value = response.data.data || []
    }
  } catch (error) {
    console.error('Failed to fetch data source types:', error)
  }
}

const fetchAvailableFields = async (type) => {
  try {
    const response = await axios.get(`/api/data-sources/${type}/fields`)
    if (response.data.success) {
      availableFields.value = response.data.data || []
    }
  } catch (error) {
    console.error('Failed to fetch available fields:', error)
    availableFields.value = []
  }
}

const onEnabledChange = () => {
  if (!config.value.enabled) {
    // Reset config when disabled
    config.value.type = ''
    config.value.description = ''
    config.value.field_mapping = {}
  }
}

const onTypeChange = () => {
  if (config.value.type) {
    // Fetch available fields for this type
    fetchAvailableFields(config.value.type)

    // Set connection from selected data source
    const source = selectedDataSource.value
    if (source) {
      config.value.connection = source.connection
      config.value.filters = source.filters || {}
    }

    // Reset field mapping
    config.value.field_mapping = {}
  } else {
    availableFields.value = []
    config.value.field_mapping = {}
  }
}

const handleSave = async () => {
  if (!isValid.value) {
    errorMessage.value = 'Mohon lengkapi semua field yang diperlukan'
    return
  }

  saving.value = true
  errorMessage.value = ''
  successMessage.value = ''

  try {
    // Prepare data source config
    const dataSourceConfig = config.value.enabled ? {
      enabled: true,
      type: config.value.type,
      connection: config.value.connection,
      description: config.value.description,
      filters: config.value.filters,
      field_mapping: config.value.field_mapping,
      sync_options: config.value.sync_options
    } : {
      enabled: false
    }

    // Save to butir metadata
    const response = await axios.put(`/api/butir-akreditasi/${props.butirId}`, {
      metadata: {
        ...props.initialConfig,
        data_source: dataSourceConfig
      }
    })

    if (response.data.success) {
      successMessage.value = 'Konfigurasi data source berhasil disimpan'
      emit('saved', dataSourceConfig)

      // Auto-hide success message after 3 seconds
      setTimeout(() => {
        successMessage.value = ''
      }, 3000)
    } else {
      errorMessage.value = response.data.message || 'Gagal menyimpan konfigurasi'
    }
  } catch (error) {
    console.error('Save error:', error)
    errorMessage.value = error.response?.data?.message || 'Terjadi kesalahan saat menyimpan'
  } finally {
    saving.value = false
  }
}

const loadInitialConfig = () => {
  if (props.initialConfig?.data_source) {
    const ds = props.initialConfig.data_source
    config.value = {
      enabled: ds.enabled || false,
      type: ds.type || '',
      connection: ds.connection || '',
      description: ds.description || '',
      filters: ds.filters || {},
      field_mapping: ds.field_mapping || {},
      sync_options: {
        mode: ds.sync_options?.mode || 'merge',
        identifier: ds.sync_options?.identifier || '',
        allow_manual_add: ds.sync_options?.allow_manual_add !== false,
        allow_edit: ds.sync_options?.allow_edit !== false,
        allow_delete: ds.sync_options?.allow_delete || false
      }
    }

    // Load available fields if type is set
    if (config.value.type) {
      fetchAvailableFields(config.value.type)
    }
  }
}

// Lifecycle
onMounted(() => {
  fetchDataSourceTypes()
  loadInitialConfig()
})

// Watchers
watch(() => props.initialConfig, () => {
  loadInitialConfig()
}, { deep: true })
</script>
