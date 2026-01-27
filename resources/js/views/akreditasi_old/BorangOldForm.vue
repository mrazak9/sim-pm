<template>
  <MainLayout>
    <div class="borang-old-form">
      <!-- Page Header -->
      <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
              Pengisian Butir Akreditasi
            </h1>
            <p v-if="form.periodebanpt && form.kodeunit && form.kodebanpt && form.nobutir"
              class="mt-1 text-sm text-gray-600 dark:text-gray-400">
              Periode: {{ form.periodebanpt }} | Unit: {{ form.kodeunit }} | Edisi: {{ form.kodebanpt }} | Butir: {{
                form.nobutir }}
            </p>
          </div>
          <router-link to="/mutu/akreditasi-old/list"
            class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to List
          </router-link>
        </div>

        <!-- Navigation Buttons -->
        <div v-if="form.periodebanpt && form.kodeunit && form.kodebanpt && form.nobutir" class="flex gap-2">
          <button @click="goToPrevButir" :disabled="!prevButir"
            class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Previous Butir
          </button>
          <button @click="goToNextButir" :disabled="!nextButir"
            class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
            Next Butir
            <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex items-center justify-center py-12">
        <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900 dark:text-red-200">
        <p class="font-medium">{{ error }}</p>
      </div>

      <!-- Form -->
      <div v-else class="rounded-lg bg-white shadow dark:bg-gray-800 overflow-hidden">
        <form @submit.prevent="submitForm" class="space-y-6 p-6">
          <!-- Basic Info -->
          <div>
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Periode *</label>
                <input v-model="form.periodebanpt" type="text" required
                  class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Unit *</label>
                <input v-model="form.kodeunit" type="text" required
                  class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Edition *</label>
                <input v-model="form.kodebanpt" type="text" required
                  class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Butir *</label>
                <input v-model="form.nobutir" type="text" required
                  class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
              </div>
            </div>
          </div>

          <!-- Mapping Info -->
          <div v-if="mapping" class="border-t border-gray-200 pt-6">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Mapping Information</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Answer Type</label>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ getAnswerTypeLabel(mapping.tipejwbn) }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Database Connection</label>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ mapping.db_connection || 'simmutu' }}</p>
              </div>
              <div v-if="mapping.description" class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ mapping.description }}</p>
              </div>
            </div>
          </div>

          <!-- Data Columns -->
          <div class="border-t border-gray-200 pt-6">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Data Columns</h2>
            <div v-if="columnLabels.length === 0"
              class="rounded-lg bg-yellow-50 p-4 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
              <p class="text-sm">No columns configured in mapping. Please configure mapping first.</p>
            </div>
            <div v-else class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
              <div v-for="(label, columnKey) in columnLabels" :key="columnKey">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                  {{ label }}
                </label>
                <input v-model="form.data[columnKey]" type="text" :placeholder="`Enter ${label}`"
                  class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
              </div>
            </div>
          </div>

          <!-- Pulled Status -->
          <div class="border-t border-gray-200 pt-6">
            <label class="flex items-center gap-2">
              <input v-model="form.is_pulled" type="checkbox" class="rounded border-gray-300 text-blue-600" />
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Mark as Pulled</span>
            </label>
          </div>

          <!-- Actions -->
          <div class="flex gap-2 border-t border-gray-200 pt-6">
            <button type="submit" :disabled="submitting || columnLabels.length === 0"
              class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
              {{ submitting ? 'Saving...' : 'Save' }}
            </button>
            <router-link to="/mutu/akreditasi-old/list"
              class="rounded-lg bg-gray-300 px-6 py-2 text-sm font-medium text-gray-700 hover:bg-gray-400">
              Cancel
            </router-link>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const route = useRoute();
const router = useRouter();
const loading = ref(true);
const submitting = ref(false);
const error = ref(null);
const mapping = ref(null);
const columnLabels = ref({});
const prevButir = ref(null);
const nextButir = ref(null);
const { get, post, put } = useApi();

const isEdit = computed(() => {
  // Check if we have route params (from list) or if it's a direct edit
  return !!(route.params.periodebanpt && route.params.kodeunit && route.params.kodebanpt && route.params.nobutir);
});

const form = ref({
  periodebanpt: '',
  kodeunit: '',
  kodebanpt: '',
  nobutir: '',
  is_pulled: false,
  data: {},
});

const answerTypes = {
  'TB': 'Text Box / Text Area',
  'RB': 'Radio Button',
  'IT': 'Input Table',
  'NA': 'No Answer',
};

const getAnswerTypeLabel = (type) => {
  return answerTypes[type] || type;
};

const loadMapping = async () => {
  if (!form.value.kodebanpt || !form.value.nobutir) {
    mapping.value = null;
    columnLabels.value = {};
    return;
  }

  try {
    const response = await get(`/api/borang-mapping/${form.value.kodebanpt}/${form.value.nobutir}`);

    if (response.success && response.data) {
      mapping.value = response.data;

      // Extract column labels from mapping
      const labels = {};
      for (let i = 1; i <= 20; i++) {
        const labelKey = `c${i}_label`;
        if (response.data[labelKey]) {
          labels[`c${i}`] = response.data[labelKey];
        }
      }
      columnLabels.value = labels;

      // Initialize data columns based on mapping
      for (let i = 1; i <= 20; i++) {
        const columnKey = `c${i}`;
        if (!form.value.data[columnKey]) {
          form.value.data[columnKey] = '';
        }
      }

      error.value = null;
    }
  } catch (err) {
    console.error('Error loading mapping:', err);
    mapping.value = null;
    columnLabels.value = {};
    error.value = 'Mapping tidak ditemukan. Silakan buat mapping terlebih dahulu.';
  }
};

const loadData = async () => {
  if (!isEdit.value) {
    loading.value = false;
    return;
  }

  try {
    loading.value = true;

    // Initialize form from route params
    form.value = {
      periodebanpt: route.params.periodebanpt || '',
      kodeunit: route.params.kodeunit || '',
      kodebanpt: route.params.kodebanpt || '',
      nobutir: route.params.nobutir || '',
      is_pulled: false,
      data: {},
    };

    // Load existing data if available
    if (form.value.periodebanpt && form.value.kodeunit && form.value.kodebanpt && form.value.nobutir) {
      try {
        const response = await get(
          `/api/borang/${form.value.periodebanpt}/${form.value.kodebanpt}/${form.value.kodeunit}/${form.value.nobutir}`
        );

        if (response.success && response.data) {
          form.value.is_pulled = response.data.is_pulled || false;
          form.value.data = response.data.data || {};
        }
      } catch (err) {
        // Data might not exist yet, which is fine
        console.log('No existing data found');
      }

      // Load mapping
      await loadMapping();

      // Load navigation butir
      await loadNavigationButir();
    }
  } catch (err) {
    console.error('Error loading data:', err);
    error.value = 'Gagal memuat data borang';
  } finally {
    loading.value = false;
  }
};

const loadNavigationButir = async () => {
  if (!form.value.kodebanpt || !form.value.nobutir) return;

  try {
    const [prevResponse, nextResponse] = await Promise.all([
      get(`/api/borang/prev-butir/${form.value.kodebanpt}/${form.value.nobutir}`),
      get(`/api/borang/next-butir/${form.value.kodebanpt}/${form.value.nobutir}`),
    ]);

    prevButir.value = prevResponse.success ? prevResponse.data : null;
    nextButir.value = nextResponse.success ? nextResponse.data : null;
  } catch (err) {
    console.error('Error loading navigation butir:', err);
  }
};

const goToPrevButir = () => {
  if (prevButir.value) {
    router.push({
      name: 'BorangOldForm',
      params: {
        periodebanpt: form.value.periodebanpt,
        kodeunit: form.value.kodeunit,
        kodebanpt: form.value.kodebanpt,
        nobutir: prevButir.value.nobutir,
      },
    });
  }
};

const goToNextButir = () => {
  if (nextButir.value) {
    router.push({
      name: 'BorangOldForm',
      params: {
        periodebanpt: form.value.periodebanpt,
        kodeunit: form.value.kodeunit,
        kodebanpt: form.value.kodebanpt,
        nobutir: nextButir.value.nobutir,
      },
    });
  }
};

const submitForm = async () => {
  try {
    submitting.value = true;
    error.value = null;

    const payload = {
      periodebanpt: form.value.periodebanpt,
      kodeunit: form.value.kodeunit,
      kodebanpt: form.value.kodebanpt,
      nobutir: form.value.nobutir,
      is_pulled: form.value.is_pulled,
      data: form.value.data,
    };

    await post('/api/borang/store', payload);
    alert('Data borang berhasil disimpan');

    // Stay on the same form after save
    // User can navigate to next/prev or back to list
  } catch (err) {
    console.error('Error saving:', err);
    error.value = err.response?.data?.message || 'Gagal menyimpan data borang';
  } finally {
    submitting.value = false;
  }
};

// Watch for changes in kodebanpt and nobutir to load mapping
watch([() => form.value.kodebanpt, () => form.value.nobutir], () => {
  if (form.value.kodebanpt && form.value.nobutir) {
    loadMapping();
    loadNavigationButir();
  }
});

// Watch for route changes to reload data
watch(() => route.params, () => {
  loadData();
}, { deep: true });

onMounted(() => {
  loadData();
});
</script>

