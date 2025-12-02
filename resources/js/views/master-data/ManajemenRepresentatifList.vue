<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Manajemen Representatif (MR)
          </h3>
          <button
            @click="openForm()"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
          >
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah MR
          </button>
        </div>
      </div>

      <!-- Filters -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
          <input
            v-model="filters.search"
            type="text"
            placeholder="Cari nama, NIP, No SK..."
            class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            @input="debouncedSearch"
          />
          <select
            v-model="filters.isaktif"
            class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            @change="fetchData()"
          >
            <option value="">Semua Status</option>
            <option value="Y">Aktif</option>
            <option value="N">Tidak Aktif</option>
          </select>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
          <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
            <tr>
              <th class="px-6 py-3">Nama Lengkap</th>
              <th class="px-6 py-3">No. SK</th>
              <th class="px-6 py-3">Periode</th>
              <th class="px-6 py-3">File SK</th>
              <th class="px-6 py-3">Status</th>
              <th class="px-6 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="6" class="px-6 py-8 text-center">
                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
              </td>
            </tr>
            <tr v-else-if="mrList.length === 0">
              <td colspan="6" class="px-6 py-8 text-center text-gray-900 dark:text-white">Tidak ada data</td>
            </tr>
            <tr v-else v-for="mr in mrList" :key="mr.id" class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
              <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ mr.namalengkap }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ mr.nosk || '-' }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">
                <span v-if="mr.tglawal || mr.tglakhir">
                  {{ formatDate(mr.tglawal) }} - {{ formatDate(mr.tglakhir) }}
                </span>
                <span v-else>-</span>
              </td>
              <td class="px-6 py-4">
                <a v-if="mr.fileskmr" :href="mr.file_url" target="_blank" class="inline-flex items-center gap-1 text-blue-600 hover:underline">
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                  <span class="text-xs">Download</span>
                </a>
                <span v-else class="text-gray-400">-</span>
              </td>
              <td class="px-6 py-4">
                <span :class="mr.is_aktif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="rounded-full px-3 py-1 text-xs font-medium">
                  {{ mr.is_aktif ? 'Aktif' : 'Tidak Aktif' }}
                </span>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <button @click="openForm(mr)" class="text-yellow-600 hover:text-yellow-700" title="Edit">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                  <button @click="handleToggleActive(mr)" :class="mr.is_aktif ? 'text-orange-600' : 'text-green-600'" :title="mr.is_aktif ? 'Nonaktifkan' : 'Aktifkan'">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path v-if="mr.is_aktif" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                      <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </button>
                  <button @click="confirmDelete(mr)" class="text-red-600 hover:text-red-700" title="Hapus">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="pagination.total > 0" class="flex items-center justify-between border-t px-6 py-4 dark:border-gray-700">
        <span class="text-sm text-gray-700 dark:text-gray-400">{{ pagination.from }} - {{ pagination.to }} dari {{ pagination.total }}</span>
        <div class="flex gap-2">
          <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page === 1" class="rounded border px-3 py-1 text-sm disabled:opacity-50">Prev</button>
          <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page" class="rounded border px-3 py-1 text-sm disabled:opacity-50">Next</button>
        </div>
      </div>
    </div>

    <!-- Modal Form -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="mx-4 w-full max-w-lg rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <div class="mb-4 flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ editingMr ? 'Edit' : 'Tambah' }} MR</h3>
          <button @click="closeForm" class="text-gray-400 hover:text-gray-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Nama Lengkap *</label>
            <input v-model="form.namalengkap" type="text" required class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="NIP - Nama Lengkap" />
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">No. SK</label>
              <input v-model="form.nosk" type="text" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Tanggal SK</label>
              <input v-model="form.tglsk" type="date" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Tanggal Mulai</label>
              <input v-model="form.tglawal" type="date" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Tanggal Selesai</label>
              <input v-model="form.tglakhir" type="date" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>
          </div>
          <!-- File SK Upload -->
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">File SK (PDF/DOC, max 5MB)</label>
            <input
              ref="fileInput"
              type="file"
              accept=".pdf,.doc,.docx"
              @change="handleFileChange"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            <!-- Show existing file -->
            <div v-if="editingMr?.fileskmr && !form.fileskmr" class="mt-2 flex items-center gap-2">
              <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <a :href="editingMr.file_url" target="_blank" class="text-sm text-blue-600 hover:underline">{{ editingMr.fileskmr }}</a>
              <button type="button" @click="handleDeleteSk" class="text-red-600 hover:text-red-700" title="Hapus file">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            <!-- Show selected new file -->
            <div v-if="form.fileskmr" class="mt-2 flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
              <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span>{{ form.fileskmr.name }}</span>
              <button type="button" @click="clearFile" class="text-red-600 hover:text-red-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
          <div>
            <label class="flex items-center">
              <input v-model="form.isaktif" type="checkbox" true-value="Y" false-value="N" class="h-4 w-4 rounded border-gray-300 text-blue-600" />
              <span class="ml-2 text-sm text-gray-900 dark:text-white">Aktif</span>
            </label>
          </div>
          <div class="flex justify-end gap-3 pt-4">
            <button type="button" @click="closeForm" class="rounded-lg border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-400">Batal</button>
            <button type="submit" :disabled="loading" class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700 disabled:opacity-50">
              {{ loading ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import MainLayout from '@/layouts/MainLayout.vue';
import { useManajemenRepresentatifApi } from '@/composables/useManajemenRepresentatifApi';

const { loading, getMrList, createMr, updateMr, deleteMr, toggleActive, deleteSk } = useManajemenRepresentatifApi();

const mrList = ref([]);
const filters = ref({ search: '', isaktif: '' });
const pagination = ref({ current_page: 1, last_page: 1, per_page: 15, total: 0, from: 0, to: 0 });

const showModal = ref(false);
const editingMr = ref(null);
const fileInput = ref(null);
const form = ref({ namalengkap: '', nosk: '', tglsk: '', tglawal: '', tglakhir: '', isaktif: 'Y', fileskmr: null });

let searchTimeout = null;
const debouncedSearch = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => fetchData(), 500);
};

const fetchData = async (page = 1) => {
  try {
    const params = { page, per_page: pagination.value.per_page, ...filters.value };
    Object.keys(params).forEach(k => { if (params[k] === '') delete params[k]; });
    const response = await getMrList(params);
    if (response.success) {
      mrList.value = response.data || [];
      if (response.meta) pagination.value = response.meta;
    }
  } catch (error) { console.error(error); }
};

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) fetchData(page);
};

const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('id-ID');
};

const openForm = (mr = null) => {
  editingMr.value = mr;
  if (mr) {
    form.value = { namalengkap: mr.namalengkap, nosk: mr.nosk || '', tglsk: mr.tglsk || '', tglawal: mr.tglawal || '', tglakhir: mr.tglakhir || '', isaktif: mr.isaktif || 'Y', fileskmr: null };
  } else {
    form.value = { namalengkap: '', nosk: '', tglsk: '', tglawal: '', tglakhir: '', isaktif: 'Y', fileskmr: null };
  }
  showModal.value = true;
};

const closeForm = () => {
  showModal.value = false;
  editingMr.value = null;
  if (fileInput.value) fileInput.value.value = '';
};

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    if (file.size > 5 * 1024 * 1024) {
      alert('Ukuran file maksimal 5MB');
      event.target.value = '';
      return;
    }
    form.value.fileskmr = file;
  }
};

const clearFile = () => {
  form.value.fileskmr = null;
  if (fileInput.value) fileInput.value.value = '';
};

const handleDeleteSk = async () => {
  if (!editingMr.value || !confirm('Yakin ingin menghapus file SK?')) return;
  try {
    await deleteSk(editingMr.value.id);
    editingMr.value.fileskmr = null;
    editingMr.value.file_url = null;
    fetchData(pagination.value.current_page);
  } catch (error) {
    alert('Gagal menghapus file');
  }
};

const handleSubmit = async () => {
  try {
    const response = editingMr.value
      ? await updateMr(editingMr.value.id, form.value)
      : await createMr(form.value);
    if (response.success) {
      alert(editingMr.value ? 'Berhasil diupdate' : 'Berhasil ditambahkan');
      closeForm();
      fetchData(pagination.value.current_page);
    }
  } catch (error) {
    alert('Gagal menyimpan: ' + (error.response?.data?.message || error.message));
  }
};

const handleToggleActive = async (mr) => {
  const action = mr.is_aktif ? 'menonaktifkan' : 'mengaktifkan';
  if (confirm(`Yakin ingin ${action} "${mr.namalengkap}"?`)) {
    try {
      await toggleActive(mr.id);
      fetchData(pagination.value.current_page);
    } catch (error) { alert('Gagal mengubah status'); }
  }
};

const confirmDelete = async (mr) => {
  if (confirm(`Yakin ingin menghapus "${mr.namalengkap}"?`)) {
    try {
      await deleteMr(mr.id);
      fetchData(pagination.value.current_page);
    } catch (error) { alert('Gagal menghapus'); }
  }
};

onMounted(() => fetchData());
</script>
