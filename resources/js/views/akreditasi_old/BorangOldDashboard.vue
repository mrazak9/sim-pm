<template>
  <MainLayout>
    <div class="borang-old-dashboard">
      <!-- Page Header -->
      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Akreditasi Old - Dashboard</h1>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Sistem akreditasi lama untuk perbandingan dan testing
          </p>
        </div>
        <div class="flex gap-2">
          <router-link to="/mutu/akreditasi-old/mapping"
            class="inline-flex items-center rounded-lg bg-purple-600 px-4 py-2 text-sm font-medium text-white hover:bg-purple-700">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10.5 6H6.5A2.5 2.5 0 004 8.5v11A2.5 2.5 0 006.5 22h11a2.5 2.5 0 002.5-2.5v-4" />
            </svg>
            Mapping
          </router-link>
          <router-link to="/mutu/akreditasi-old/list"
            class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Data Baru
          </router-link>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
          <div class="flex items-center">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
              <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Total Data</p>
              <p class="text-2xl font-bold text-gray-900">{{ stats.totalData || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
          <div class="flex items-center">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900">
              <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Data Pulled</p>
              <p class="text-2xl font-bold text-gray-900">{{ stats.pulledData || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
          <div class="flex items-center">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
              <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Mappings</p>
              <p class="text-2xl font-bold text-gray-900">{{ stats.mappings || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
          <div class="flex items-center">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
              <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Sync Logs</p>
              <p class="text-2xl font-bold text-gray-900">{{ stats.syncLogs || 0 }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Sync Logs -->
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="mb-4 text-lg font-semibold text-gray-900">Recent Sync Logs</h3>
        <div v-if="recentLogs.length === 0" class="text-center py-8 text-gray-500">
          No sync logs yet
        </div>
        <div v-else class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="border-b border-gray-200">
              <tr>
                <th class="px-4 py-2 text-left font-medium text-gray-700">Periode</th>
                <th class="px-4 py-2 text-left font-medium text-gray-700">Unit</th>
                <th class="px-4 py-2 text-left font-medium text-gray-700">Type</th>
                <th class="px-4 py-2 text-left font-medium text-gray-700">Status</th>
                <th class="px-4 py-2 text-left font-medium text-gray-700">Date</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="log in recentLogs" :key="log.id" class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-2">{{ log.periodebanpt }}</td>
                <td class="px-4 py-2">{{ log.kodeunit }}</td>
                <td class="px-4 py-2">{{ log.sync_type }}</td>
                <td class="px-4 py-2">
                  <span :class="getStatusBadgeClass(log.status)" class="px-2 py-1 rounded text-xs font-medium">
                    {{ log.status }}
                  </span>
                </td>
                <td class="px-4 py-2">{{ formatDate(log.created_at) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const stats = ref({
  totalData: 0,
  pulledData: 0,
  mappings: 0,
  syncLogs: 0,
});
const recentLogs = ref([]);
const { get } = useApi();

const getStatusBadgeClass = (status) => {
  const classes = {
    'success': 'bg-green-100 text-green-800',
    'failed': 'bg-red-100 text-red-800',
    'pending': 'bg-yellow-100 text-yellow-800',
    'running': 'bg-blue-100 text-blue-800',
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const loadDashboard = async () => {
  try {
    // Load stats
    const [dataRes, mappingRes, syncRes] = await Promise.all([
      get('/api/borang/data/20241/0220100').catch(() => ({ data: [] })),
      get('/api/borang-mapping').catch(() => ({ data: [] })),
      get('/api/borang-sync').catch(() => ({ data: [] })),
    ]);

    stats.value.totalData = dataRes.data?.length || 0;
    stats.value.pulledData = dataRes.data?.filter(d => d.is_pulled)?.length || 0;
    stats.value.mappings = mappingRes.data?.length || 0;
    stats.value.syncLogs = syncRes.data?.length || 0;

    recentLogs.value = (syncRes.data || []).slice(0, 5);
  } catch (error) {
    console.error('Error loading dashboard:', error);
  }
};

onMounted(() => {
  loadDashboard();
});
</script>
