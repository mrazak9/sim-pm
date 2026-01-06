<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="w-full max-w-2xl rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
      <!-- Header -->
      <div class="mb-4 flex items-center justify-between">
        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
          Validasi Borang
        </h3>
        <button
          @click="$emit('close')"
          class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
        >
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex items-center justify-center py-8">
        <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
      </div>

      <!-- Validation Result -->
      <div v-else-if="validationResult">
        <!-- Summary -->
        <div class="mb-6 rounded-lg p-4" :class="validationResult.valid ? 'bg-green-50 dark:bg-green-900/20' : 'bg-yellow-50 dark:bg-yellow-900/20'">
          <div class="flex items-center gap-3">
            <svg v-if="validationResult.valid" class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
              <h4 class="font-semibold" :class="validationResult.valid ? 'text-green-900 dark:text-green-100' : 'text-yellow-900 dark:text-yellow-100'">
                {{ validationResult.valid ? 'Borang Lengkap' : 'Borang Belum Lengkap' }}
              </h4>
              <p class="text-sm" :class="validationResult.valid ? 'text-green-700 dark:text-green-300' : 'text-yellow-700 dark:text-yellow-300'">
                {{ validationResult.filled_butir }} dari {{ validationResult.total_butir }} butir terisi ({{ validationResult.completion_percentage }}%)
              </p>
            </div>
          </div>
        </div>

        <!-- Missing Butir -->
        <div v-if="validationResult.missing_butir && validationResult.missing_butir.length > 0" class="mb-4">
          <h5 class="mb-2 font-medium text-gray-900 dark:text-white">
            Butir yang Belum Diisi ({{ validationResult.missing_butir.length }})
          </h5>
          <div class="max-h-48 overflow-y-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
              <li v-for="butir in validationResult.missing_butir" :key="butir.nobutir" class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">
                <span class="font-medium">{{ butir.nobutir }}</span> - {{ butir.butirbanpt }}
              </li>
            </ul>
          </div>
        </div>

        <!-- Incomplete Butir -->
        <div v-if="validationResult.incomplete_butir && validationResult.incomplete_butir.length > 0" class="mb-4">
          <h5 class="mb-2 font-medium text-gray-900 dark:text-white">
            Butir yang Belum Lengkap ({{ validationResult.incomplete_butir.length }})
          </h5>
          <div class="max-h-48 overflow-y-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
              <li v-for="(butir, index) in validationResult.incomplete_butir" :key="index" class="px-4 py-2 text-sm">
                <div class="font-medium text-gray-900 dark:text-gray-100">
                  {{ butir.nobutir }} - {{ butir.butirbanpt }}
                </div>
                <div class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                  Kolom yang belum diisi: 
                  <span class="font-medium text-red-600 dark:text-red-400">
                    {{ butir.missing_columns.join(', ') }}
                  </span>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3">
          <button
            @click="$emit('close')"
            class="rounded-lg bg-gray-300 px-6 py-2 text-sm font-medium text-gray-700 hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500"
          >
            Tutup
          </button>
          <button
            v-if="validationResult.valid && !isLocked"
            @click="handleLock"
            :disabled="lockLoading"
            class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:bg-gray-400"
          >
            {{ lockLoading ? 'Memproses...' : 'Lock Borang' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useApi } from '@/composables/useApi'

const props = defineProps({
  show: Boolean,
  periodebanpt: String,
  kodeunit: String,
  kodebanpt: String,
  isLocked: Boolean,
})

const emit = defineEmits(['close', 'locked'])

const { post } = useApi()

const loading = ref(false)
const lockLoading = ref(false)
const validationResult = ref(null)

const validate = async () => {
  try {
    loading.value = true
    const response = await post('/api/borang/validate', {
      periodebanpt: props.periodebanpt,
      kodeunit: props.kodeunit,
      kodebanpt: props.kodebanpt,
    })
    validationResult.value = response.data
  } catch (error) {
    console.error('Validation error:', error)
    alert('Gagal memvalidasi borang')
  } finally {
    loading.value = false
  }
}

const handleLock = async () => {
  if (!confirm('Yakin ingin lock borang? Setelah di-lock, data tidak bisa diubah.')) {
    return
  }

  try {
    lockLoading.value = true
    await post('/api/borang/lock', {
      periodebanpt: props.periodebanpt,
      kodeunit: props.kodeunit,
      kodebanpt: props.kodebanpt,
    })
    alert('Borang berhasil di-lock')
    emit('locked')
    emit('close')
  } catch (error) {
    console.error('Lock error:', error)
    alert('Gagal lock borang')
  } finally {
    lockLoading.value = false
  }
}

watch(() => props.show, (newVal) => {
  if (newVal) {
    validationResult.value = null
    validate()
  }
})
</script>
