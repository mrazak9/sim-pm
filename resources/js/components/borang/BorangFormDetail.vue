<template>
  <div class="borang-form-detail">
    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900 dark:text-red-200">
      <p class="font-medium">{{ error }}</p>
      <div v-if="mappingCreateUrl" class="mt-3">
        <router-link
          :to="mappingCreateUrl"
          class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700"
        >
          Buat Mapping
        </router-link>
      </div>
    </div>

    <!-- Form Content -->
    <div v-else class="space-y-6">
      <!-- Form Type: TB/TA (Text Box / Text Area) -->
      <div v-if="mapping?.tipejwbn === 'TB' || mapping?.tipejwbn === 'TA'" class="space-y-4">
        <div v-for="col in activeColumns" :key="col.key" class="form-group">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            {{ col.label }}
            <span v-if="col.required" class="text-red-500">*</span>
          </label>
          <textarea
            v-if="col.type === 'TA'"
            v-model="formData[col.key]"
            placeholder=""
            :class="[
              'w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white',
              validationErrors[col.key] ? 'border-red-500' : 'border-gray-300'
            ]"
            rows="4"
          />
          <input
            v-else
            v-model="formData[col.key]"
            type="text"
            placeholder=""
            :class="[
              'w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white',
              validationErrors[col.key] ? 'border-red-500' : 'border-gray-300'
            ]"
          />
          <p v-if="validationErrors[col.key]" class="mt-1 text-sm text-red-600 dark:text-red-400">
            {{ validationErrors[col.key] }}
          </p>
        </div>
      </div>

      <!-- Form Type: RB (Radio Button) -->
      <div v-else-if="mapping?.tipejwbn === 'RB'" class="space-y-4">
        <div class="form-group">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
            {{ mapping.c1_label || 'Pilih Opsi' }}
            <span class="text-red-500">*</span>
          </label>
          
          <div v-if="pulledData && pulledData.length > 0" class="space-y-2">
            <div
              v-for="(item, idx) in pulledData"
              :key="idx"
              class="flex items-center p-3 border rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 dark:border-gray-600 cursor-pointer"
              @click="formData.c1 = getItemValue(item)"
            >
              <input
                type="radio"
                :value="getItemValue(item)"
                v-model="formData.c1"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"
              />
              <label class="ml-3 text-sm text-gray-700 dark:text-gray-300 cursor-pointer flex-1">
                {{ getItemLabel(item) }}
              </label>
            </div>
          </div>
          
          <div v-else class="text-sm text-gray-500 dark:text-gray-400 italic">
            Tidak ada opsi tersedia
          </div>
          
          <p v-if="validationErrors.c1" class="mt-2 text-sm text-red-600 dark:text-red-400">
            {{ validationErrors.c1 }}
          </p>
        </div>
      </div>

      <!-- Form Type: IT (Input Table) -->
      <div v-else-if="mapping?.tipejwbn === 'IT'" class="space-y-4">
        <div class="overflow-x-auto">
          <table class="w-full border-collapse border border-gray-300 dark:border-gray-600">
            <thead class="bg-gray-50 dark:bg-gray-700">
              <tr>
                <th class="border border-gray-300 dark:border-gray-600 px-3 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">
                  #
                </th>
                <th
                  v-for="col in activeColumns"
                  :key="col.key"
                  class="border border-gray-300 dark:border-gray-600 px-3 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300"
                >
                  {{ col.label }}
                  <span v-if="col.required" class="text-red-500">*</span>
                </th>
                <th class="border border-gray-300 dark:border-gray-600 px-3 py-2 text-center text-xs font-medium text-gray-700 dark:text-gray-300">
                  Aksi
                </th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(row, idx) in tableRows"
                :key="idx"
                class="hover:bg-gray-50 dark:hover:bg-gray-700"
              >
                <td class="border border-gray-300 dark:border-gray-600 px-3 py-2 text-sm text-gray-700 dark:text-gray-300">
                  {{ idx + 1 }}
                </td>
                <td
                  v-for="col in activeColumns"
                  :key="col.key"
                  class="border border-gray-300 dark:border-gray-600 px-2 py-1"
                >
                  <input
                    v-model="row[col.key]"
                    type="text"
                    placeholder=""
                    :disabled="!isRowEditable(idx)"
                    :class="[
                      'w-full px-2 py-1 text-sm border-0 focus:ring-1 focus:ring-blue-500 dark:bg-gray-800 dark:text-white',
                      !isRowEditable(idx) ? 'bg-gray-100 dark:bg-gray-700 text-gray-500 cursor-not-allowed' : ''
                    ]"
                  />
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center">
                  <button
                    @click="toggleRowEdit(idx)"
                    class="mr-2 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                    :title="isRowEditable(idx) ? 'Selesai' : 'Edit baris'"
                  >
                    <svg v-if="isRowEditable(idx)" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m2 0h2m-6 0H9m7 0a2 2 0 012 2v2m0 2v2m0 2v2a2 2 0 01-2 2h-2m-2 0h-2m-2 0H9a2 2 0 01-2-2v-2m0-2v-2m0-2V7a2 2 0 012-2h2" />
                    </svg>
                  </button>
                  <button
                    @click="removeRow(idx)"
                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                    title="Hapus baris"
                  >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </td>
              </tr>
              <tr v-if="tableRows.length === 0">
                <td :colspan="activeColumns.length + 2" class="border border-gray-300 dark:border-gray-600 px-3 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                  Belum ada data. Klik tombol "Tambah Baris" untuk menambahkan data.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <button
          @click="addRow"
          class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700"
        >
          <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Baris
        </button>
      </div>

      <!-- Form Type: NA (No Answer) -->
      <div v-else-if="mapping?.tipejwbn === 'NA'" class="space-y-4">
        <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
          <p class="text-sm text-blue-800 dark:text-blue-200">
            <svg class="inline h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
            Data ini bersifat read-only (tidak dapat diubah)
          </p>
        </div>
        
        <div v-for="col in activeColumns" :key="col.key" class="form-group">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            {{ col.label }}
          </label>
          <div class="px-3 py-2 bg-gray-100 dark:bg-gray-700 rounded-lg text-gray-700 dark:text-gray-300">
            {{ formData[col.key] || '-' }}
          </div>
        </div>
      </div>

      <!-- Unknown Type or Missing tipejwbn -->
      <div v-else class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20">
        <div class="flex items-start gap-3">
          <svg class="h-5 w-5 text-yellow-600 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          <div class="flex-1">
            <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
              {{ mapping?.tipejwbn ? `Tipe form tidak dikenali: ${mapping.tipejwbn}` : 'Mapping belum lengkap' }}
            </p>
            <p class="mt-1 text-xs text-yellow-700 dark:text-yellow-300">
              {{ mapping?.tipejwbn 
                ? 'Tipe form yang valid: TB (Text Box), TA (Text Area), RB (Radio Button), IT (Input Table), NA (No Answer)' 
                : 'Field tipejwbn belum diisi. Silakan lengkapi mapping di halaman Mapping Borang terlebih dahulu.' 
              }}
            </p>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div v-if="mapping?.tipejwbn !== 'NA'" class="flex items-center gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
        <button
          v-if="canPull"
          @click="$emit('pull')"
          :disabled="saving || pullLoading"
          class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg v-if="pullLoading" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Tarik Data
        </button>
        <button
          @click="handleSave"
          :disabled="saving"
          class="inline-flex items-center rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg v-if="saving" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          {{ saving ? 'Menyimpan...' : 'Simpan' }}
        </button>
        
        <button
          @click="handleDelete"
          :disabled="saving || !hasData"
          class="inline-flex items-center rounded-lg bg-red-600 px-6 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
          Hapus
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  butir: {
    type: Object,
    default: null,
  },
  mapping: {
    type: Object,
    default: null,
  },
  data: {
    type: Object,
    default: () => ({}),
  },
  pulledData: {
    type: Array,
    default: () => [],
  },
  columns: {
    type: Array,
    default: () => [],
  },
  canPull: {
    type: Boolean,
    default: false,
  },
  pullLoading: {
    type: Boolean,
    default: false,
  },
  loading: {
    type: Boolean,
    default: false,
  },
  error: {
    type: String,
    default: null,
  },
  mappingCreateUrl: {
    type: String,
    default: null,
  },
});

const emit = defineEmits(['save', 'delete', 'pull']);

const formData = ref({});
const tableRows = ref([]);
const editableRows = ref(new Set());
const validationErrors = ref({});
const saving = ref(false);

// Get active columns from mapping
const activeColumns = computed(() => {
  if (props.columns && props.columns.length > 0) {
    return props.columns.map((col) => ({
      key: `c${col.column_number}`,
      label: col.label,
      required: col.is_pulled !== 'Y',
      type: col.column_type || props.mapping?.tipejwbn || 'TB',
    }));
  }

  if (!props.mapping) return [];

  const columns = [];
  for (let i = 1; i <= 20; i++) {
    const key = `c${i}`;
    const label = props.mapping[`${key}_label`];
    if (label) {
      columns.push({
        key,
        label,
        required: props.mapping[`${key}_required`] || false,
        type: props.mapping[`${key}_type`] || props.mapping?.tipejwbn || 'TB',
      });
    }
  }
  return columns;
});

// Check if form has data
const hasData = computed(() => {
  if (props.mapping?.tipejwbn === 'IT') {
    return tableRows.value.length > 0;
  }
  return Object.values(formData.value).some(v => v !== null && v !== undefined && v !== '');
});

// Get item value from pulled data
const getItemValue = (item) => {
  // Try common value fields
  return item.value || item.id || item.kode || item.code || Object.values(item)[0];
};

// Get item label from pulled data
const getItemLabel = (item) => {
  // Try common label fields
  return item.label || item.name || item.nama || item.text || item.description || JSON.stringify(item);
};

// Add row for table
const addRow = () => {
  const newRow = {};
  activeColumns.value.forEach(col => {
    newRow[col.key] = '';
  });
  tableRows.value.push(newRow);
  editableRows.value.add(tableRows.value.length - 1);
};

// Remove row from table
const removeRow = (index) => {
  tableRows.value.splice(index, 1);
  const nextEditable = new Set();
  editableRows.value.forEach((idx) => {
    if (idx === index) return;
    nextEditable.add(idx > index ? idx - 1 : idx);
  });
  editableRows.value = nextEditable;
};

const isRowEditable = (index) => {
  return editableRows.value.has(index);
};

const toggleRowEdit = (index) => {
  if (editableRows.value.has(index)) {
    editableRows.value.delete(index);
  } else {
    editableRows.value.add(index);
  }
  editableRows.value = new Set(editableRows.value);
};

// Validate form
const validateForm = () => {
  const errors = {};
  
  if (props.mapping?.tipejwbn === 'TB' || props.mapping?.tipejwbn === 'TA' || props.mapping?.tipejwbn === 'RB') {
    activeColumns.value.forEach(col => {
      if (col.required && !formData.value[col.key]) {
        errors[col.key] = `${col.label} harus diisi`;
      }
    });
  }
  
  return errors;
};

// Handle save
const handleSave = () => {
  validationErrors.value = {};
  
  // Validate
  const errors = validateForm();
  if (Object.keys(errors).length > 0) {
    validationErrors.value = errors;
    return;
  }
  
  // Prepare data
  let dataToSave = {};
  
  if (props.mapping?.tipejwbn === 'IT') {
    // For table, save as JSON string in c1
    dataToSave.c1 = JSON.stringify(tableRows.value);
  } else {
    dataToSave = { ...formData.value };
  }
  
  emit('save', dataToSave);
};

// Handle delete
const handleDelete = () => {
  if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
    return;
  }
  
  emit('delete');
};

// Watch for data changes
watch(() => props.data, (newData) => {
  if (newData) {
    if (props.mapping?.tipejwbn === 'IT') {
      // Parse JSON for table
      try {
        const parsed = JSON.parse(newData.c1 || '[]');
        tableRows.value = Array.isArray(parsed) ? parsed : [];
        editableRows.value = new Set();
      } catch (e) {
        tableRows.value = [];
        editableRows.value = new Set();
      }
    } else {
      formData.value = { ...newData };
    }
  } else {
    formData.value = {};
    tableRows.value = [];
    editableRows.value = new Set();
  }
}, { immediate: true });

// Watch for mapping changes
watch(() => props.mapping, () => {
  validationErrors.value = {};
}, { immediate: true });
</script>
