<template>
  <MainLayout>
    <div class="borang-form-with-structure">
      <!-- Header -->
      <BorangHeader
        :periode="periode"
        :edisi="edisi"
        :unit="unit"
        :loading="headerLoading"
        :is-locked="isLocked"
        @copy="showCopyDialog = true"
        @delete-all="showDeleteDialog = true"
        @validate="showValidationDialog = true"
        @unlock="handleUnlock"
      />

      <!-- Validation Dialog -->
      <ValidationDialog
        :show="showValidationDialog"
        :periodebanpt="periodebanpt"
        :kodeunit="kodeunit"
        :kodebanpt="kodebanpt"
        :is-locked="isLocked"
        @close="showValidationDialog = false"
        @locked="handleLocked"
      />

      <!-- Copy Dialog -->
      <CopyBorangDialog
        v-if="showCopyDialog"
        :previous-periodes="previousPeriodes"
        :loading="copyLoading"
        @copy="handleCopyBorang"
        @cancel="showCopyDialog = false"
      />

      <!-- Delete All Dialog -->
      <ConfirmDialog
        v-if="showDeleteDialog"
        title="Hapus Semua Data"
        message="Apakah Anda yakin ingin menghapus SEMUA data borang untuk unit ini? Tindakan ini tidak dapat dibatalkan."
        confirm-text="Hapus Semua"
        cancel-text="Batal"
        :is-danger="true"
        :loading="deleteLoading"
        @confirm="handleDeleteAll"
        @cancel="showDeleteDialog = false"
      />

      <!-- Pull Data Dialog -->
      <div v-if="showPullDialog" class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/40" @click="closePullDialog"></div>
        <div class="relative w-full max-w-lg rounded-lg bg-white p-6 shadow-lg dark:bg-gray-800">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tarik Data</h3>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Pilih cara tarik data untuk butir ini.
          </p>

          <div class="mt-4 space-y-3 text-sm text-gray-700 dark:text-gray-200">
            <label class="flex items-start gap-2">
              <input type="radio" value="global" v-model="pullOption" class="mt-1">
              <span>Gunakan query global (tanpa filter unit).</span>
            </label>
            <label class="flex items-start gap-2">
              <input type="radio" value="unit" v-model="pullOption" class="mt-1">
              <span>Tambahkan filter unit pada query.</span>
            </label>
          </div>

          <div v-if="pullOption === 'unit'" class="mt-4 space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Jenis field unit
              </label>
              <select
                v-model="pullUnitField"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
              >
                <option value="kodeunit">kodeunit</option>
                <option value="namaunit">namaunit</option>
                <option value="idunit">idunit</option>
              </select>
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Nilai default diambil dari data unit, tetap bisa diubah manual.
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Nama kolom unit di query
              </label>
              <input
                v-model="unitFilterColumn"
                type="text"
                placeholder="contoh: kodeunit / namaunit / u.kodeunit"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Filter akan ditambahkan sebagai <code>WHERE kolom = :{{ pullUnitField }}</code>.
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Nilai filter unit
              </label>
              <input
                v-model="unitFilterValue"
                type="text"
                placeholder="contoh: 4767716 / Akuntansi"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
              />
            </div>
          </div>

          <p v-if="pullDialogError" class="mt-3 text-sm text-red-600">{{ pullDialogError }}</p>

          <div v-if="pullPreviewQuery" class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
              Preview Query (debug)
            </label>
            <textarea
              :value="pullPreviewQuery"
              rows="6"
              readonly
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-xs font-mono text-gray-700 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100"
            ></textarea>
            <p v-if="pullPreviewBindings" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
              Bindings: {{ pullPreviewBindings }}
            </p>
          </div>

          <div class="mt-6 flex justify-end gap-2">
            <button
              type="button"
              @click="closePullDialog"
              class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300"
            >
              Batal
            </button>
            <button
              type="button"
              @click="confirmPullData"
              :disabled="pullLoading"
              class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
            >
              {{ pullLoading ? 'Menarik...' : 'Tarik Data' }}
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex items-center justify-center py-12">
        <div class="flex flex-col items-center gap-4">
          <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
          <p class="text-sm text-gray-600 dark:text-gray-400">Memuat struktur borang...</p>
        </div>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900 dark:text-red-200">
        <div class="flex items-start gap-3">
          <svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
          </svg>
          <div>
            <p class="font-medium">{{ error }}</p>
            <button @click="fetchStructure" class="mt-2 text-sm underline hover:no-underline">
              Coba lagi
            </button>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div v-else class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Sidebar: Accordion -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-800 sticky top-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
              Struktur Butir
            </h2>
            
            <!-- Structure Info -->
            <div v-if="structure" class="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
              <p class="text-xs text-gray-600 dark:text-gray-400">
                Total: {{ totalButir }} butir
              </p>
              <div v-if="countByLevel" class="mt-2 space-y-1">
                <p v-for="(count, level) in countByLevel" :key="level" class="text-xs text-gray-600 dark:text-gray-400">
                  Level {{ level }}: {{ count }} butir
                </p>
              </div>
            </div>

            <!-- Accordion Component -->
            <BorangAccordion
              v-if="structure && structure.length > 0"
              :structure="structure"
              :status="statusMap"
              :selected-butir="selectedButirNobutir"
              :expanded-items="expandedItems"
              @select="selectButir"
              @toggle-expand="toggleExpand"
            />
          </div>
        </div>

        <!-- Main: Form Detail -->
        <div class="lg:col-span-3">
          <div class="space-y-6">
            <!-- Form Content -->
            <div class="bg-white rounded-lg shadow p-6 dark:bg-gray-800">
              <div v-if="!selectedButir" class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                  Pilih butir dari sidebar untuk mulai mengisi
                </p>
              </div>

              <div v-else>
                <div class="flex items-start justify-between gap-4 mb-6">
                  <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                      {{ selectedButir.nobutir }} - {{ selectedButir.butirbanpt }}
                    </h3>
                  </div>
                  <BorangStatusBadge
                    v-if="selectedButirStatus"
                    :status="selectedButirStatus"
                  />
                </div>
                
                <div v-if="selectedButir.uraian" class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                  <div class="text-sm text-blue-900 dark:text-blue-100" v-html="sanitizeHtml(selectedButir.uraian)"></div>
                </div>

                <!-- Form Detail Component -->
                <BorangFormDetail
                  :butir="selectedButir"
                  :mapping="currentMapping"
                  :data="currentData"
                  :pulled-data="currentPulledData"
                  :columns="currentColumns"
                  :can-pull="Boolean(currentMapping?.source_query)"
                  :pull-loading="pullLoading"
                  :loading="formLoading"
                  :error="formError"
                  :mapping-create-url="mappingCreateUrl"
                  @save="handleSave"
                  @delete="handleDelete"
                  @pull="handlePullData"
                />
              </div>
            </div>

            <!-- Navigation Component -->
            <BorangNavigation
              v-if="selectedButir && allButir.length > 0"
              :current-butir="selectedButirNobutir"
              :total-butir="allButir.length"
              :current-index="getCurrentIndex()"
              :can-prev="canNavigatePrev"
              :can-next="canNavigateNext"
              @prev="navigatePrev"
              @next="navigateNext"
            />
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed, watch } from 'vue';
import { useRoute } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import BorangHeader from '@/components/borang/BorangHeader.vue';
import BorangAccordion from '@/components/borang/BorangAccordion.vue';
import BorangStatusBadge from '@/components/borang/BorangStatusBadge.vue';
import BorangNavigation from '@/components/borang/BorangNavigation.vue';
import BorangFormDetail from '@/components/borang/BorangFormDetail.vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import CopyBorangDialog from '@/components/borang/CopyBorangDialog.vue';
import ValidationDialog from '@/components/borang/ValidationDialog.vue';
import { useApi } from '@/composables/useApi';

const route = useRoute();
const { get, post, del } = useApi();

const loading = ref(false);
const error = ref(null);
const structure = ref(null);
const countByLevel = ref(null);
const totalButir = ref(0);
const selectedButir = ref(null);
const statusMap = ref({});
const expandedItems = ref(new Set());
const allButir = ref([]);

// Header info
const periode = ref(null);
const edisi = ref(null);
const unit = ref(null);
const headerLoading = ref(false);

// Dialogs
const showCopyDialog = ref(false);
const showDeleteDialog = ref(false);
const showValidationDialog = ref(false);
const showPullDialog = ref(false);
const previousPeriodes = ref([]);
const copyLoading = ref(false);
const deleteLoading = ref(false);
const pullOption = ref('global');
const pullUnitField = ref('kodeunit');
const unitFilterColumn = ref('');
const unitFilterValue = ref('');
const pullDialogError = ref('');
const pullPreviewQuery = ref('');
const pullPreviewBindings = ref('');

// Lock status
const isLocked = ref(false);

// Form data
const currentMapping = ref(null);
const currentData = ref(null);
const currentPulledData = ref([]);
const currentColumns = ref([]);
const formLoading = ref(false);
const formError = ref(null);
const pullLoading = ref(false);

const { periodebanpt, kodebanpt, kodeunit } = route.params;

// Computed properties
const selectedButirNobutir = computed(() => {
  return selectedButir.value?.nobutir || null;
});

const mappingCreateUrl = computed(() => {
  if (!formError.value || !selectedButir.value) return null;
  if (!formError.value.toLowerCase().includes('mapping tidak ditemukan')) return null;
  const nobutir = encodeURIComponent(selectedButir.value.nobutir);
  return `/mutu/akreditasi-old/mapping/create?kodebanpt=${encodeURIComponent(kodebanpt)}&nobutir=${nobutir}`;
});

const selectedButirStatus = computed(() => {
  return selectedButir.value ? statusMap.value[selectedButir.value.nobutir] : null;
});

const getCurrentIndex = () => {
  if (!selectedButir.value) return -1;
  return allButir.value.findIndex((b) => b.nobutir === selectedButir.value.nobutir);
};

const canNavigatePrev = computed(() => {
  return getCurrentIndex() > 0;
});

const canNavigateNext = computed(() => {
  return getCurrentIndex() < allButir.value.length - 1;
});

// Fetch structure from API
const fetchStructure = async () => {
  try {
    loading.value = true;
    error.value = null;

    const response = await get(`/api/borang/${kodebanpt}/structure`);
    
    if (response.success && response.data) {
      structure.value = response.data.structure;
      countByLevel.value = response.data.count_by_level;
      totalButir.value = response.data.total_butir;
      
      // Build flat list for navigation
      allButir.value = flattenStructure(structure.value);
      
      // Auto select first butir
      if (allButir.value.length > 0) {
        selectButir(allButir.value[0].nobutir);
      }
    } else {
      throw new Error('Invalid response format');
    }
  } catch (err) {
    console.error('Error fetching structure:', err);
    error.value = err.response?.data?.message || 'Gagal memuat struktur borang';
  } finally {
    loading.value = false;
  }
};

// Fetch status pengisian
const fetchStatus = async () => {
  try {
    const response = await get(`/api/borang/status/${periodebanpt}/${kodeunit}/${kodebanpt}`);
    
    if (response.success && response.data) {
      statusMap.value = response.data;
    }
  } catch (err) {
    console.error('Error fetching status:', err);
    // Don't show error, just use empty status
    statusMap.value = {};
  }
};

// Fetch lock status
const fetchLockStatus = async () => {
  try {
    const response = await get(`/api/borang/lock-status/${periodebanpt}/${kodeunit}/${kodebanpt}`);
    
    if (response.success && response.data) {
      isLocked.value = response.data.is_locked || false;
    }
  } catch (err) {
    console.error('Error fetching lock status:', err);
    isLocked.value = false;
  }
};

// Handle locked event from ValidationDialog
const handleLocked = async () => {
  await fetchLockStatus();
  showNotification('Borang berhasil di-lock', 'success');
};

// Handle unlock
const handleUnlock = async () => {
  if (!confirm('Yakin ingin unlock borang? Data akan bisa diubah kembali.')) {
    return;
  }

  try {
    const response = await post('/api/borang/unlock', {
      periodebanpt,
      kodeunit,
      kodebanpt,
    });

    if (response.success) {
      await fetchLockStatus();
      showNotification('Borang berhasil di-unlock', 'success');
    }
  } catch (err) {
    console.error('Error unlocking borang:', err);
    showNotification(err.response?.data?.message || 'Gagal unlock borang', 'error');
  }
};

// Fetch form data for selected butir
const fetchFormData = async (nobutir) => {
  try {
    formLoading.value = true;
    formError.value = null;
    currentMapping.value = null;
    currentData.value = null;
    currentPulledData.value = [];
    currentColumns.value = [];

    const response = await get(`/api/borang/${periodebanpt}/${kodebanpt}/${kodeunit}/${nobutir}`);
    
    if (response.success && response.data) {
      currentMapping.value = response.data.mapping;
      currentData.value = response.data.data;
      currentPulledData.value = response.data.pulled_data || [];
      currentColumns.value = response.data.columns || [];
    }
  } catch (err) {
    console.error('Error fetching form data:', err);
    formError.value = err.response?.data?.message || 'Gagal memuat data form';
  } finally {
    formLoading.value = false;
  }
};

// Handle save
const handleSave = async (data) => {
  try {
    formLoading.value = true;
    formError.value = null;

    const payload = {
      periodebanpt,
      kodeunit,
      kodebanpt,
      nobutir: selectedButir.value.nobutir,
      data,
    };

    const response = await post('/api/borang/store', payload);

    if (response.success) {
      // Update status
      await fetchStatus();
      
      // Reload form data
      await fetchFormData(selectedButir.value.nobutir);
      
      // Show success message
      showNotification('Data berhasil disimpan', 'success');
    }
  } catch (err) {
    console.error('Error saving form:', err);
    formError.value = err.response?.data?.message || 'Gagal menyimpan data';
    showNotification('Gagal menyimpan data', 'error');
  } finally {
    formLoading.value = false;
  }
};

// Handle delete
const handleDelete = async () => {
  try {
    formLoading.value = true;
    formError.value = null;

    const response = await del(`/api/borang/${periodebanpt}/${kodebanpt}/${kodeunit}/${selectedButir.value.nobutir}`);

    if (response.success) {
      // Update status
      await fetchStatus();
      
      // Reload form data
      await fetchFormData(selectedButir.value.nobutir);
      
      // Show success message
      showNotification('Data berhasil dihapus', 'success');
    }
  } catch (err) {
    console.error('Error deleting form:', err);
    formError.value = err.response?.data?.message || 'Gagal menghapus data';
    showNotification('Gagal menghapus data', 'error');
  } finally {
    formLoading.value = false;
  }
};

// Show notification (simple alert for now, can be replaced with toast)
const showNotification = (message, type = 'info') => {
  // TODO: Replace with proper toast notification
  if (type === 'success') {
    alert('✓ ' + message);
  } else if (type === 'error') {
    alert('✗ ' + message);
  } else {
    alert(message);
  }
};

// Fetch borang info (periode, edisi, unit)
const fetchBorangInfo = async () => {
  try {
    headerLoading.value = true;

    // Default placeholders
    periode.value = {
      periodebanpt,
      namaperiodebanpt: `Periode ${periodebanpt}`,
      tglawal: '2025-01-01',
      tglakhir: '2025-12-31',
    };

    edisi.value = {
      kodebanpt,
      namabanpt: `Edisi ${kodebanpt}`,
    };

    unit.value = {
      kodeunit,
      namaunit: `Unit ${kodeunit}`,
      program: 'Program Studi',
    };

    // Fetch unit name from ms_unit via API
    const unitsResponse = await get(`/api/borang/periode/${periodebanpt}/edisi/${kodebanpt}/units`);
    if (unitsResponse?.success && Array.isArray(unitsResponse.data)) {
      const foundUnit = unitsResponse.data.find((item) => item.kodeunit === kodeunit);
      if (foundUnit) {
        unit.value = {
          kodeunit,
          namaunit: foundUnit.namaunit || `Unit ${kodeunit}`,
          program: foundUnit.program || 'Program Studi',
        };
      }
    }
  } catch (err) {
    console.error('Error fetching borang info:', err);
  } finally {
    headerLoading.value = false;
  }
};

// Fetch previous periodes for copy dialog
const fetchPreviousPeriodes = async () => {
  try {
    // TODO: Fetch from API when endpoint is ready
    // For now, use dummy data
    previousPeriodes.value = [
      { periodebanpt: '2024', namaperiodebanpt: 'Periode 2024' },
      { periodebanpt: '2023', namaperiodebanpt: 'Periode 2023' },
    ];
  } catch (err) {
    console.error('Error fetching previous periodes:', err);
  }
};

// Handle copy borang
const handleCopyBorang = async (fromPeriode) => {
  try {
    copyLoading.value = true;

    const response = await post('/api/borang/copy-from-previous-periode', {
      from_periode: fromPeriode,
      to_periode: periodebanpt,
      kodeunit,
      kodebanpt,
    });

    if (response.success) {
      // Refresh status
      await fetchStatus();
      
      // Reload current form if butir is selected
      if (selectedButir.value) {
        await fetchFormData(selectedButir.value.nobutir);
      }
      
      showCopyDialog.value = false;
      showNotification(`Data berhasil dicopy dari periode ${fromPeriode}`, 'success');
    }
  } catch (err) {
    console.error('Error copying borang:', err);
    showNotification(err.response?.data?.message || 'Gagal mengcopy data', 'error');
  } finally {
    copyLoading.value = false;
  }
};

// Handle delete all
const handleDeleteAll = async () => {
  try {
    deleteLoading.value = true;

    const response = await post('/api/borang/delete-all', {
      periodebanpt,
      kodeunit,
      kodebanpt,
    });

    if (response.success) {
      // Clear current form
      currentData.value = null;
      
      // Refresh status
      await fetchStatus();
      
      // Reload current form if butir is selected
      if (selectedButir.value) {
        await fetchFormData(selectedButir.value.nobutir);
      }
      
      showDeleteDialog.value = false;
      showNotification('Semua data berhasil dihapus', 'success');
    }
  } catch (err) {
    console.error('Error deleting all:', err);
    showNotification(err.response?.data?.message || 'Gagal menghapus data', 'error');
  } finally {
    deleteLoading.value = false;
  }
};

// Flatten structure to array for navigation
const flattenStructure = (items) => {
  let result = [];
  
  const flatten = (items) => {
    for (const item of items) {
      result.push(item);
      if (item.children && item.children.length > 0) {
        flatten(item.children);
      }
    }
  };
  
  flatten(items);
  return result;
};

// Find parent of a butir
const findParent = (items, nobutir, parent = null) => {
  for (const item of items) {
    if (item.nobutir === nobutir) {
      return parent;
    }
    if (item.children && item.children.length > 0) {
      const found = findParent(item.children, nobutir, item);
      if (found !== null) {
        return found;
      }
    }
  }
  return null;
};

// Expand all parents of a butir
const expandParents = (nobutir) => {
  const parent = findParent(structure.value, nobutir);
  if (parent) {
    expandedItems.value.add(parent.nobutir);
    expandParents(parent.nobutir);
  }
};

// Select butir
const selectButir = async (nobutir) => {
  // Find butir object
  const butir = allButir.value.find((b) => b.nobutir === nobutir);
  if (butir) {
    selectedButir.value = butir;
    expandParents(nobutir);
    
    // Fetch form data
    await fetchFormData(nobutir);
  }
};

// Toggle expand/collapse
const toggleExpand = (nobutir) => {
  if (expandedItems.value.has(nobutir)) {
    expandedItems.value.delete(nobutir);
  } else {
    expandedItems.value.add(nobutir);
  }
  // Force reactivity
  expandedItems.value = new Set(expandedItems.value);
};

// Navigation
const navigatePrev = () => {
  const currentIndex = getCurrentIndex();
  if (currentIndex > 0) {
    selectButir(allButir.value[currentIndex - 1].nobutir);
  }
};

const navigateNext = () => {
  const currentIndex = getCurrentIndex();
  if (currentIndex < allButir.value.length - 1) {
    selectButir(allButir.value[currentIndex + 1].nobutir);
  }
};

// Keyboard shortcuts
const handleKeydown = (e) => {
  // Only handle if not in input/textarea
  if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
    return;
  }
  
  if (e.key === 'ArrowLeft') {
    e.preventDefault();
    navigatePrev();
  } else if (e.key === 'ArrowRight') {
    e.preventDefault();
    navigateNext();
  }
};

// Handle pull data
const handlePullData = async () => {
  if (!selectedButir.value) return;
  pullDialogError.value = '';
  pullOption.value = 'global';
  pullUnitField.value = 'kodeunit';
  unitFilterColumn.value = getDefaultUnitColumn(pullUnitField.value);
  unitFilterValue.value = getUnitValue(pullUnitField.value);
  updatePullPreview();
  showPullDialog.value = true;
};

const closePullDialog = () => {
  if (pullLoading.value) return;
  showPullDialog.value = false;
  pullDialogError.value = '';
  pullPreviewQuery.value = '';
  pullPreviewBindings.value = '';
};

const confirmPullData = async () => {
  if (!selectedButir.value) return;

  if (pullOption.value === 'unit' && !unitFilterColumn.value.trim()) {
    pullDialogError.value = 'Nama kolom unit harus diisi.';
    return;
  }
  if (pullOption.value === 'unit' && !unitFilterValue.value.trim()) {
    pullDialogError.value = 'Nilai filter unit harus diisi.';
    return;
  }

  if (!confirm('Tarik data akan menimpa data yang ada untuk butir ini. Lanjutkan?')) {
    return;
  }

  try {
    pullLoading.value = true;
    const response = await post('/api/borang/pull-data', {
      periodebanpt,
      kodeunit,
      kodebanpt,
      nobutir: selectedButir.value.nobutir,
      apply_unit_filter: pullOption.value === 'unit',
      unit_filter_column: pullOption.value === 'unit' ? unitFilterColumn.value.trim() : null,
      unit_filter_param: pullOption.value === 'unit' ? pullUnitField.value : null,
      unit_filter_value: pullOption.value === 'unit' ? unitFilterValue.value.trim() : null,
      unit_value_kodeunit: kodeunit,
      unit_value_namaunit: unit.value?.namaunit || null,
      unit_value_idunit: unit.value?.idunit || null,
    });

    if (response.success) {
      await fetchStatus();
      await fetchFormData(selectedButir.value.nobutir);
      showNotification('Data berhasil ditarik', 'success');
      showPullDialog.value = false;
    }
  } catch (err) {
    console.error('Error pulling data:', err);
    pullDialogError.value = err.response?.data?.message || 'Gagal menarik data';
    showNotification(pullDialogError.value, 'error');
  } finally {
    pullLoading.value = false;
  }
};

const getDefaultUnitColumn = (field) => {
  switch (field) {
    case 'namaunit':
      return 'namaunit';
    case 'idunit':
      return 'idunit';
    default:
      return 'kodeunit';
  }
};

const getUnitValue = (field) => {
  if (!unit.value) return '';
  return String(unit.value[field] || '');
};

watch(pullUnitField, (next) => {
  unitFilterColumn.value = getDefaultUnitColumn(next);
  unitFilterValue.value = getUnitValue(next);
  updatePullPreview();
});

watch([pullOption, unitFilterColumn, unitFilterValue], () => {
  updatePullPreview();
});

const updatePullPreview = () => {
  const sourceQuery = currentMapping.value?.source_query || '';
  if (!sourceQuery) {
    pullPreviewQuery.value = '';
    pullPreviewBindings.value = '';
    return;
  }

  const trimmed = sourceQuery.trim();
  const paramName = pullUnitField.value || 'kodeunit';
  const bindings = {};

  if (pullOption.value === 'unit') {
    if (trimmed.includes(`:${paramName}`)) {
      bindings[paramName] = unitFilterValue.value.trim();
      pullPreviewQuery.value = trimmed;
      pullPreviewBindings.value = JSON.stringify(bindings);
      return;
    }

    const column = unitFilterColumn.value.trim();
    if (!column) {
      pullPreviewQuery.value = trimmed;
      pullPreviewBindings.value = '';
      return;
    }

    let preview = trimmed;
    if (preview.endsWith(';')) {
      preview = preview.slice(0, -1);
    }

    const hasWhere = hasTopLevelWhere(preview);
    const clause = `${column} = :${paramName}`;
    const insertPos = findClauseInsertPosition(preview);
    const prefix = hasWhere ? ' AND ' : ' WHERE ';

    if (insertPos !== null) {
      preview = preview.slice(0, insertPos) + prefix + clause + ' ' + preview.slice(insertPos);
    } else {
      preview += prefix + clause;
    }
    bindings[paramName] = unitFilterValue.value.trim();
    pullPreviewQuery.value = preview;
    pullPreviewBindings.value = JSON.stringify(bindings);
    return;
  }

  pullPreviewQuery.value = trimmed;
  pullPreviewBindings.value = '';
};

const findClauseInsertPosition = (query) => {
  const keywords = ['ORDER BY', 'GROUP BY', 'HAVING', 'LIMIT', 'OFFSET'];
  const positions = keywords
    .map((keyword) => findTopLevelKeywordPosition(query, keyword))
    .filter((pos) => pos !== null);

  return positions.length ? Math.min(...positions) : null;
};

const hasTopLevelWhere = (query) => {
  return findTopLevelKeywordPosition(query, 'WHERE') !== null;
};

const findTopLevelKeywordPosition = (query, keyword) => {
  const len = query.length;
  let depth = 0;
  let inSingle = false;
  let inDouble = false;
  const keywordUpper = keyword.toUpperCase();
  const keywordLen = keywordUpper.length;

  for (let i = 0; i < len; i += 1) {
    const ch = query[i];

    if (ch === "'" && !inDouble) {
      inSingle = !inSingle;
      continue;
    }
    if (ch === '"' && !inSingle) {
      inDouble = !inDouble;
      continue;
    }
    if (inSingle || inDouble) {
      continue;
    }

    if (ch === '(') {
      depth += 1;
      continue;
    }
    if (ch === ')') {
      depth = Math.max(depth - 1, 0);
      continue;
    }
    if (depth !== 0) {
      continue;
    }

    if (i + keywordLen <= len) {
      const slice = query.slice(i, i + keywordLen).toUpperCase();
      if (slice === keywordUpper) {
        const before = i > 0 ? query[i - 1] : ' ';
        const after = i + keywordLen < len ? query[i + keywordLen] : ' ';
        const beforeOk = !/[A-Za-z0-9_]/.test(before);
        const afterOk = !/[A-Za-z0-9_]/.test(after);
        if (beforeOk && afterOk) {
          return i;
        }
      }
    }
  }

  return null;
};

const sanitizeHtml = (html) => {
  if (!html) return '';
  const parser = new DOMParser();
  const doc = parser.parseFromString(html, 'text/html');

  doc.querySelectorAll('script, style').forEach((el) => el.remove());
  doc.querySelectorAll('*').forEach((el) => {
    [...el.attributes].forEach((attr) => {
      const name = attr.name.toLowerCase();
      const value = attr.value || '';
      if (name.startsWith('on')) {
        el.removeAttribute(attr.name);
      }
      if ((name === 'href' || name === 'src') && value.trim().toLowerCase().startsWith('javascript:')) {
        el.removeAttribute(attr.name);
      }
    });
  });

  return doc.body.innerHTML;
};

onMounted(async () => {
  // Fetch borang info
  await fetchBorangInfo();
  
  // Fetch previous periodes for copy dialog
  await fetchPreviousPeriodes();

  // Fetch data
  await fetchStructure();
  await fetchStatus();
  await fetchLockStatus();
  
  // Add keyboard listener
  window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  // Remove keyboard listener
  window.removeEventListener('keydown', handleKeydown);
});
</script>

<style scoped>
/* Additional styles if needed */
</style>
