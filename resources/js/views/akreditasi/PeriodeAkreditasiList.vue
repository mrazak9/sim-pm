<template>
  <MainLayout>
    <div class="space-y-6">
      <!-- Header Section -->
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Periode Akreditasi</h1>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Kelola periode akreditasi institusi dan program studi
          </p>
        </div>
        <router-link to="/mutu/akreditasi/periode/create"
          class="inline-flex items-center justify-center rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-blue-500/50 transition-all hover:from-blue-700 hover:to-blue-800 hover:shadow-xl hover:shadow-blue-500/50">
          <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Periode Baru
        </router-link>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex flex-col items-center justify-center py-20">
        <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
        <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">Memuat data periode...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="periodes.length === 0"
        class="rounded-xl border-2 border-dashed border-gray-300 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800">
        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
          <svg class="h-10 w-10 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <h3 class="mt-6 text-lg font-semibold text-gray-900 dark:text-white">Belum Ada Periode Akreditasi</h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
          Mulai proses akreditasi dengan membuat periode akreditasi baru
        </p>
        <div class="mt-8">
          <router-link to="/mutu/akreditasi/periode/create"
            class="inline-flex items-center rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-3 text-sm font-medium text-white shadow-lg shadow-blue-500/50 transition-all hover:from-blue-700 hover:to-blue-800 hover:shadow-xl">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat Periode Pertama
          </router-link>
        </div>
      </div>

      <!-- Cards Grid -->
      <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div v-for="periode in periodes" :key="periode.id"
          class="group relative overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition-all hover:shadow-xl dark:border-gray-700 dark:bg-gray-800">

          <!-- Status Badge -->
          <div class="absolute right-4 top-4">
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold shadow-sm"
              :class="getStatusClass(periode.status)">
              <span class="mr-1.5 h-2 w-2 rounded-full" :class="getStatusDotClass(periode.status)"></span>
              {{ getStatusLabel(periode.status) }}
            </span>
          </div>

          <!-- Card Content -->
          <div class="relative z-10 p-6">
            <!-- Jenis Badge -->
            <div class="mb-3 flex items-center gap-2">
              <span class="inline-flex items-center rounded-md px-2.5 py-0.5 text-xs font-medium" :class="periode.jenis_akreditasi === 'institusi'
                ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300'
                : 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-300'">
                <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                </svg>
                {{ periode.jenis_akreditasi === 'institusi' ? 'Institusi' : 'Program Studi' }}
              </span>
            </div>

            <!-- Nama Periode -->
            <h3 class="mb-2 text-lg font-bold text-gray-900 dark:text-white">
              {{ periode.nama }}
            </h3>

            <!-- Lembaga -->
            <div class="mb-4 flex items-center text-sm text-gray-600 dark:text-gray-400">
              <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
              {{ periode.lembaga }}
            </div>

            <!-- Deadline -->
            <div class="mb-6 flex items-center rounded-lg bg-gray-50 p-3 dark:bg-gray-700">
              <svg class="mr-2 h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <div>
                <p class="text-xs text-gray-600 dark:text-gray-400">Deadline Pengumpulan</p>
                <p class="font-semibold text-gray-900 dark:text-white">
                  {{ formatDate(periode.deadline_pengumpulan) }}
                </p>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
              <router-link :to="`/mutu/akreditasi/periode/${periode.id}`"
                class="flex-1 rounded-lg border border-blue-600 bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white transition-colors hover:bg-blue-700">
                Lihat Detail
              </router-link>
              <router-link :to="`/mutu/akreditasi/periode/${periode.id}/edit`"
                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </router-link>
            </div>
          </div>

          <!-- Hover Effect Border -->
          <div
            class="pointer-events-none absolute inset-0 rounded-xl border-2 border-transparent transition-colors group-hover:border-blue-500">
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue'
import { ref, onMounted } from 'vue'
import { useAkreditasiApi } from '@/composables/useAkreditasiApi'

const { loading, getPeriodeList } = useAkreditasiApi()
const periodes = ref([])

const fetchPeriodes = async () => {
  try {
    const response = await getPeriodeList()
    console.log('API Response:', response)
    periodes.value = response.data || []
    console.log('Periodes loaded:', periodes.value.length, 'items')
  } catch (error) {
    console.error('Error fetching periodes:', error)
    console.error('Error response:', error.response?.data)
  }
}

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
}

const getStatusLabel = (status) => {
  const labels = {
    persiapan: 'Persiapan',
    pengisian: 'Pengisian',
    review: 'Review',
    submit: 'Submitted',
    visitasi: 'Visitasi',
    selesai: 'Selesai',
  }
  return labels[status] || status
}

const getStatusClass = (status) => {
  const classes = {
    persiapan: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
    pengisian: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
    review: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    submit: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
    visitasi: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300',
    selesai: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
  }
  return classes[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'
}

const getStatusDotClass = (status) => {
  const classes = {
    persiapan: 'bg-gray-500',
    pengisian: 'bg-blue-500 animate-pulse',
    review: 'bg-yellow-500 animate-pulse',
    submit: 'bg-purple-500',
    visitasi: 'bg-orange-500 animate-pulse',
    selesai: 'bg-green-500',
  }
  return classes[status] || 'bg-gray-500'
}

onMounted(() => {
  fetchPeriodes()
})
</script>