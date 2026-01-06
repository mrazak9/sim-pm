<template>
  <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
    <!-- Header -->
    <div class="mb-3 flex items-start justify-between">
      <div class="flex-1">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white">
          Sinkronisasi Data Otomatis
        </h4>
        <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
          {{ dataSource?.description || 'Sync data dari database eksternal' }}
        </p>
      </div>
      <button
        v-if="lastSync"
        @click="showHistory = !showHistory"
        class="ml-2 rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-900 dark:hover:bg-gray-700 dark:hover:text-white"
        title="Lihat riwayat sync">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </button>
    </div>

    <!-- Last Sync Info -->
    <div v-if="lastSync" class="mb-3 flex items-center text-xs text-gray-600 dark:text-gray-400">
      <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span>Terakhir sync: {{ formatDate(lastSync) }}</span>
    </div>

    <!-- Sync Button -->
    <button
      @click="handleSync"
      :disabled="syncing"
      class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
      <span v-if="syncing" class="flex items-center justify-center">
        <svg class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
          </path>
        </svg>
        Syncing...
      </span>
      <span v-else class="flex items-center justify-center">
        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
        </svg>
        Sync Data Sekarang
      </span>
    </button>

    <!-- Sync Result -->
    <div v-if="syncResult && showResult"
      class="mt-3 rounded-lg border border-green-200 bg-green-50 p-3 dark:border-green-800 dark:bg-green-900/20">
      <div class="flex items-start justify-between">
        <div class="flex-1">
          <p class="text-sm font-medium text-green-800 dark:text-green-200">
            Sync berhasil!
          </p>
          <div class="mt-2 space-y-1 text-xs text-green-700 dark:text-green-300">
            <div class="flex items-center">
              <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-green-200 text-green-800 dark:bg-green-800 dark:text-green-200">
                +
              </span>
              <span class="ml-2">{{ syncResult.inserted }} data baru ditambahkan</span>
            </div>
            <div class="flex items-center">
              <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-200 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                ↻
              </span>
              <span class="ml-2">{{ syncResult.updated }} data diperbarui</span>
            </div>
            <div class="flex items-center">
              <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                =
              </span>
              <span class="ml-2">{{ syncResult.unchanged }} data tidak berubah</span>
            </div>
          </div>
        </div>
        <button
          @click="showResult = false"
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
      class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
      <div class="flex items-start justify-between">
        <div class="flex-1">
          <p class="text-sm font-medium text-red-800 dark:text-red-200">
            Sync gagal
          </p>
          <p class="mt-1 text-xs text-red-700 dark:text-red-300">
            {{ errorMessage }}
          </p>
        </div>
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

    <!-- History Panel -->
    <div v-if="showHistory" class="mt-3 rounded-lg border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-900/50">
      <div class="mb-2 flex items-center justify-between">
        <h5 class="text-xs font-semibold text-gray-900 dark:text-white">
          Riwayat Sinkronisasi
        </h5>
        <button
          @click="showHistory = false"
          class="rounded p-1 text-gray-400 hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-gray-700 dark:hover:text-white">
          <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
              d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
              clip-rule="evenodd" />
          </svg>
        </button>
      </div>
      <div v-if="loadingHistory" class="flex justify-center py-4">
        <svg class="h-5 w-5 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
          </path>
        </svg>
      </div>
      <div v-else-if="syncLogs.length === 0" class="py-4 text-center text-xs text-gray-600 dark:text-gray-400">
        Belum ada riwayat sync
      </div>
      <div v-else class="max-h-48 space-y-2 overflow-y-auto">
        <div v-for="log in syncLogs" :key="log.id"
          class="rounded border border-gray-200 bg-white p-2 dark:border-gray-700 dark:bg-gray-800">
          <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-gray-900 dark:text-white">
              {{ formatDate(log.sync_at) }}
            </span>
            <span :class="[
              'rounded-full px-2 py-0.5 text-xs font-medium',
              log.status === 'success'
                ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'
                : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300'
            ]">
              {{ log.status }}
            </span>
          </div>
          <div class="mt-1 text-xs text-gray-600 dark:text-gray-400">
            <span>{{ log.records_fetched }} fetched</span>
            <span class="mx-1">•</span>
            <span class="text-green-600 dark:text-green-400">+{{ log.records_inserted }}</span>
            <span class="mx-1">•</span>
            <span class="text-blue-600 dark:text-blue-400">↻{{ log.records_updated }}</span>
          </div>
          <div v-if="log.synced_by" class="mt-1 text-xs text-gray-500 dark:text-gray-500">
            oleh {{ log.synced_by.name }}
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import axios from 'axios'

const props = defineProps({
  pengisianButirId: {
    type: [Number, String],
    required: true
  },
  dataSource: {
    type: Object,
    default: null
  },
  lastSync: {
    type: String,
    default: null
  }
})

const emit = defineEmits(['synced'])

// State
const syncing = ref(false)
const syncResult = ref(null)
const showResult = ref(false)
const errorMessage = ref('')
const showHistory = ref(false)
const syncLogs = ref([])
const loadingHistory = ref(false)

// Methods
const handleSync = async () => {
  syncing.value = true
  errorMessage.value = ''
  syncResult.value = null
  showResult.value = false

  try {
    const response = await axios.post(`/api/pengisian-butir/${props.pengisianButirId}/sync-data`)

    if (response.data.success) {
      syncResult.value = response.data.data
      showResult.value = true

      // Auto-hide result after 5 seconds
      setTimeout(() => {
        showResult.value = false
      }, 5000)

      // Emit synced event
      emit('synced', syncResult.value)
    } else {
      errorMessage.value = response.data.message || 'Sync gagal'
    }
  } catch (error) {
    console.error('Sync error:', error)
    errorMessage.value = error.response?.data?.message || 'Terjadi kesalahan saat sync data'
  } finally {
    syncing.value = false
  }
}

const fetchSyncLogs = async () => {
  loadingHistory.value = true

  try {
    const response = await axios.get(`/api/pengisian-butir/${props.pengisianButirId}/sync-logs`)

    if (response.data.success) {
      syncLogs.value = response.data.data || []
    }
  } catch (error) {
    console.error('Failed to fetch sync logs:', error)
  } finally {
    loadingHistory.value = false
  }
}

const formatDate = (dateString) => {
  if (!dateString) return '-'

  const date = new Date(dateString)
  const now = new Date()
  const diffMs = now - date
  const diffMins = Math.floor(diffMs / 60000)
  const diffHours = Math.floor(diffMs / 3600000)
  const diffDays = Math.floor(diffMs / 86400000)

  if (diffMins < 1) return 'Baru saja'
  if (diffMins < 60) return `${diffMins} menit yang lalu`
  if (diffHours < 24) return `${diffHours} jam yang lalu`
  if (diffDays < 7) return `${diffDays} hari yang lalu`

  return date.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Watchers
watch(showHistory, (newVal) => {
  if (newVal && syncLogs.value.length === 0) {
    fetchSyncLogs()
  }
})
</script>
