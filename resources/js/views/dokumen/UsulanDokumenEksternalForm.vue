<template>
  <MainLayout>
    <div class="mx-auto max-w-3xl">
      <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
        <!-- Header -->
        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-700">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            {{ isEdit ? 'Edit' : 'Tambah' }} Dokumen Eksternal
          </h3>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleSubmit" class="p-6">
          <div class="space-y-5">
            <!-- ID Usulan (Otomatis) -->
            <div class="flex items-center">
              <label class="w-44 text-sm font-medium text-gray-700 dark:text-gray-300">ID. Usulan</label>
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ isEdit ? route.params.id : 'Otomatis' }}</span>
            </div>

            <!-- Unit -->
            <div class="flex items-center">
              <label class="w-44 text-sm font-medium text-gray-700 dark:text-gray-300">Unit *</label>
              <select
                v-model="form.kodeunit"
                required
                class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              >
                <option value="">Pilih Unit</option>
                <option v-for="unit in unitKerjas" :key="unit.kodeunit" :value="unit.kodeunit">
                  {{ unit.namaunit }}
                </option>
              </select>
            </div>

            <!-- Jenis Dokumen (Radio) -->
            <div class="flex items-start">
              <label class="w-44 pt-1 text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Dokumen</label>
              <div class="flex flex-col gap-2">
                <label v-for="jenis in jenisDokumen" :key="jenis.kode" class="flex items-center">
                  <input
                    type="radio"
                    :value="jenis.kode"
                    v-model="form.kodejnsdoc"
                    class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                  />
                  <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ jenis.nama }}</span>
                </label>
              </div>
            </div>

            <!-- No. Dokumen -->
            <div class="flex items-center">
              <label class="w-44 text-sm font-medium text-gray-700 dark:text-gray-300">No. Dokumen</label>
              <input
                v-model="form.nodoc"
                type="text"
                placeholder="Masukkan nomor dokumen"
                class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
            </div>

            <!-- Nama Dokumen -->
            <div class="flex items-center">
              <label class="w-44 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Dokumen</label>
              <input
                v-model="form.namadoc"
                type="text"
                required
                placeholder="Masukkan nama dokumen"
                class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
            </div>

            <!-- Sumber Data Eksternal -->
            <div class="flex items-center">
              <label class="w-44 text-sm font-medium text-gray-700 dark:text-gray-300">Sumber Data Eksternal</label>
              <input
                v-model="form.sumberdata"
                type="text"
                placeholder="Masukkan sumber data eksternal"
                class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
            </div>

            <!-- Tanggal Berlaku -->
            <div class="flex items-center">
              <label class="w-44 text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Berlaku</label>
              <input
                v-model="form.tglberlaku"
                type="date"
                class="w-48 rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
            </div>

            <!-- Upload Draft -->
            <div class="flex items-center">
              <label class="w-44 text-sm font-medium text-gray-700 dark:text-gray-300">Upload Draft</label>
              <div class="flex-1">
                <input
                  ref="fileInput"
                  type="file"
                  @change="handleFileChange"
                  accept=".pdf,.doc,.docx"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm file:mr-4 file:rounded file:border-0 file:bg-blue-50 file:px-4 file:py-1 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
                <!-- Show existing file -->
                <div v-if="existingFile && !form.file_draft" class="mt-2 flex items-center gap-2 text-sm text-gray-600">
                  <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                  <span>File tersimpan: {{ existingFile }}</span>
                </div>
              </div>
            </div>

            <!-- Error -->
            <div v-if="errorMessage" class="rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-red-900/20 dark:text-red-400">
              {{ errorMessage }}
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-700">
              <button
                type="button"
                @click="$router.push('/dokumen/usulan-eksternal')"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-400"
              >
                Batal
              </button>
              <button
                type="submit"
                :disabled="loading"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
              >
                {{ loading ? 'Menyimpan...' : 'Simpan' }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useUsulanDokumenApi } from '@/composables/useUsulanDokumenApi';

const route = useRoute();
const router = useRouter();
const { loading, getUsulan, createUsulan, updateUsulan, getJenisDokumen, getUnitKerjaUsulan } = useUsulanDokumenApi();

const isEdit = computed(() => !!route.params.id);
const unitKerjas = ref([]);
const jenisDokumen = ref([]);
const errorMessage = ref('');
const existingFile = ref(null);
const fileInput = ref(null);

const form = ref({
  kodeunit: '',
  kodejnsdoc: '',
  nodoc: '',
  namadoc: '',
  sumberdata: '',
  tglberlaku: '',
  file_draft: null,
});

const handleFileChange = (e) => {
  const file = e.target.files[0];
  if (file) {
    if (file.size > 5 * 1024 * 1024) {
      alert('File terlalu besar (max 5MB)');
      e.target.value = '';
      return;
    }
    form.value.file_draft = file;
  }
};

const fetchData = async () => {
  try {
    const [unitRes, jenisRes] = await Promise.all([getUnitKerjaUsulan(), getJenisDokumen('E')]);
    if (unitRes.success) unitKerjas.value = unitRes.data || [];
    if (jenisRes.success) {
      jenisDokumen.value = jenisRes.data || [];
      // Set default jenis dokumen
      if (jenisDokumen.value.length > 0 && !form.value.kodejnsdoc) {
        form.value.kodejnsdoc = jenisDokumen.value[0].kode;
      }
    }
  } catch (error) {
    console.error(error);
  }
};

const loadUsulan = async () => {
  if (!isEdit.value) return;
  try {
    const response = await getUsulan(route.params.id);
    if (response.success) {
      const d = response.data;
      form.value = {
        kodeunit: d.kodeunit || '',
        kodejnsdoc: d.kodejnsdoc || '',
        nodoc: d.nodoc || '',
        namadoc: d.namadoc || '',
        sumberdata: d.sumberdata || d.uraian || '',
        tglberlaku: d.tglberlaku || d.tglusulan || '',
        file_draft: null,
      };
      existingFile.value = d.fileusulandok || null;
    }
  } catch (error) {
    errorMessage.value = 'Gagal memuat data';
  }
};

const handleSubmit = async () => {
  errorMessage.value = '';

  // Prepare data for API
  const submitData = {
    ...form.value,
    // Map fields to match API expectations
    kodeunittujuan: form.value.kodeunit, // Same as unit for eksternal
    namapemohon: 'System', // Auto-filled
    tglusulan: form.value.tglberlaku || new Date().toISOString().split('T')[0],
    jnsperubahan: 'B',
    uraian: form.value.sumberdata, // Store sumberdata in uraian field
  };

  try {
    const response = isEdit.value
      ? await updateUsulan(route.params.id, submitData)
      : await createUsulan(submitData);
    if (response.success) {
      alert(isEdit.value ? 'Berhasil diperbarui' : 'Berhasil disimpan');
      router.push('/dokumen/usulan-eksternal');
    }
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Gagal menyimpan';
  }
};

onMounted(() => {
  fetchData();
  loadUsulan();
});
</script>
