<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Periode Audit ISO ISO</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola Periode Audit ISO ISO</p>
          </div>
          <button @click="openForm()" class="inline-flex items-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah
          </button>
        </div>
      </div>

      <!-- Filters -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
          <input v-model="filters.search" type="text" placeholder="Cari kode atau keterangan..." class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" @input="debouncedSearch" />
          <select v-model="filters.status" class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" @change="fetchData()">
            <option value="">Semua Status</option>
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Tidak Aktif</option>
          </select>
          <select v-model="filters.per_page" class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" @change="fetchData()">
            <option :value="10">10 per halaman</option>
            <option :value="15">15 per halaman</option>
            <option :value="25">25 per halaman</option>
            <option :value="50">50 per halaman</option>
          </select>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
          <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
            <tr>
              <th class="px-6 py-3">Kode</th>
              <th class="px-6 py-3">Keterangan</th>
              <th class="px-6 py-3">Tanggal Awal</th>
              <th class="px-6 py-3">Tanggal Akhir</th>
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
            <tr v-else-if="dataList.length === 0">
              <td colspan="6" class="px-6 py-8 text-center text-gray-900 dark:text-white">Tidak ada data</td>
            </tr>
            <tr v-else v-for="item in dataList" :key="item.periodeauditiso" class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
              <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ item.periodeauditiso }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.keterangan }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ formatDate(item.tglawal) }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ formatDate(item.tglakhir) }}</td>
              <td class="px-6 py-4">
                <button @click="handleToggleStatus(item)" :class="item.isaktif === 'Y' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" class="rounded-full px-3 py-1 text-xs font-medium">
                  {{ item.isaktif === 'Y' ? 'Aktif' : 'Tidak Aktif' }}
                </button>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <button @click="openForm(item)" class="text-yellow-600 hover:text-yellow-700" title="Edit">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                  <button @click="confirmDelete(item)" class="text-red-600 hover:text-red-700" title="Hapus">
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
          <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page === 1" class="rounded border px-3 py-1 text-sm disabled:opacity-50 dark:border-gray-600 dark:text-gray-300">Prev</button>
          <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page" class="rounded border px-3 py-1 text-sm disabled:opacity-50 dark:border-gray-600 dark:text-gray-300">Next</button>
        </div>
      </div>
    </div>

    <!-- Modal Form -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="mx-4 w-full max-w-lg rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <div class="mb-4 flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ editingItem ? 'Edit' : 'Tambah' }} Periode Audit ISO</h3>
          <button @click="closeForm" class="text-gray-400 hover:text-gray-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Kode Periode * (Max 5 karakter)</label>
            <input v-model="form.periodeauditiso" type="text" required maxlength="5" :disabled="!!editingItem" :class="editingItem ? 'bg-gray-100 dark:bg-gray-600' : ''" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Contoh: 20241" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Keterangan *</label>
            <textarea v-model="form.keterangan" required maxlength="255" rows="2" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Keterangan Periode Audit ISO"></textarea>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Tanggal Awal *</label>
              <input v-model="form.tglawal" type="date" required class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Tanggal Akhir *</label>
              <input v-model="form.tglakhir" type="date" required class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Status *</label>
            <select v-model="form.isaktif" required class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option value="Y">Aktif</option>
              <option value="T">Tidak Aktif</option>
            </select>
          </div>
          <div class="flex justify-end gap-3 pt-4">
            <button type="button" @click="closeForm" class="rounded-lg border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700">Batal</button>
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
import { usePeriodeAuditIsoApi } from '@/composables/usePeriodeAuditIsoApi';

const { loading, getList, create, update, remove, toggleStatus } = usePeriodeAuditIsoApi();

const dataList = ref([]);
const filters = ref({ search: '', status: '', per_page: 15 });
const pagination = ref({ current_page: 1, last_page: 1, per_page: 15, total: 0, from: 0, to: 0 });

const showModal = ref(false);
const editingItem = ref(null);
const form = ref({
  periodeauditiso: '',
  keterangan: '',
  isaktif: 'Y',
  tglawal: '',
  tglakhir: '',
});

let searchTimeout = null;
const debouncedSearch = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => fetchData(), 500);
};

const fetchData = async (page = 1) => {
  try {
    const params = { page, per_page: filters.value.per_page };
    if (filters.value.search) params.search = filters.value.search;
    if (filters.value.status) params.status = filters.value.status;
    
    const response = await getList(params);
    if (response.success) {
      dataList.value = response.data || [];
      if (response.meta) pagination.value = response.meta;
    }
  } catch (error) {
    console.error(error);
  }
};

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) fetchData(page);
};

const openForm = (item = null) => {
  editingItem.value = item;
  if (item) {
    form.value = {
      periodeauditiso: item.periodeauditiso,
      keterangan: item.keterangan,
      isaktif: item.isaktif,
      tglawal: item.tglawal,
      tglakhir: item.tglakhir,
    };
  } else {
    form.value = { periodeauditiso: '', keterangan: '', isaktif: 'Y', tglawal: '', tglakhir: '' };
  }
  showModal.value = true;
};

const closeForm = () => {
  showModal.value = false;
  editingItem.value = null;
};

const handleSubmit = async () => {
  try {
    const response = editingItem.value 
      ? await update(editingItem.value.periodeauditiso, form.value) 
      : await create(form.value);
    
    if (response.success) {
      alert(editingItem.value ? 'Berhasil diupdate' : 'Berhasil ditambahkan');
      closeForm();
      fetchData(pagination.value.current_page);
    }
  } catch (error) {
    alert('Gagal menyimpan: ' + (error.response?.data?.message || error.message));
  }
};

const confirmDelete = async (item) => {
  if (confirm(`Yakin ingin menghapus periode "${item.keterangan}"?`)) {
    try {
      await remove(item.periodeauditiso);
      fetchData(pagination.value.current_page);
    } catch (error) {
      alert('Gagal menghapus: ' + (error.response?.data?.message || error.message));
    }
  }
};

const handleToggleStatus = async (item) => {
  try {
    const response = await toggleStatus(item.periodeauditiso);
    if (response.success) {
      fetchData(pagination.value.current_page);
    }
  } catch (error) {
    alert('Gagal mengubah status: ' + (error.response?.data?.message || error.message));
  }
};

const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
};

onMounted(() => fetchData());
</script>
