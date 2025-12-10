<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Badan Sertifikasi Audit ISO</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola data badan sertifikasi untuk audit ISO</p>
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
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
          <input v-model="filters.search" type="text" placeholder="Cari kode, nama, kota, negara..." class="rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" @input="debouncedSearch" />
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
              <th class="px-6 py-3">Nama Badan</th>
              <th class="px-6 py-3">Alamat</th>
              <th class="px-6 py-3">Kota</th>
              <th class="px-6 py-3">Negara</th>
              <th class="px-6 py-3">Kontak</th>
              <th class="px-6 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="7" class="px-6 py-8 text-center">
                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
              </td>
            </tr>
            <tr v-else-if="dataList.length === 0">
              <td colspan="7" class="px-6 py-8 text-center text-gray-900 dark:text-white">Tidak ada data</td>
            </tr>
            <tr v-else v-for="item in dataList" :key="item.kodebiroiso" class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
              <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ item.kodebiroiso }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.namabiroiso }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.alamat || '-' }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.kota || '-' }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.negara || '-' }}</td>
              <td class="px-6 py-4">
                <div class="text-gray-900 dark:text-white">{{ item.telp || '-' }}</div>
                <div v-if="item.email" class="text-xs text-gray-500">{{ item.email }}</div>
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
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ editingItem ? 'Edit' : 'Tambah' }} Badan Sertifikasi ISO</h3>
          <button @click="closeForm" class="text-gray-400 hover:text-gray-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Kode Badan * (Max 5 karakter)</label>
            <input v-model="form.kodebiroiso" type="text" required maxlength="5" :disabled="!!editingItem" :class="editingItem ? 'bg-gray-100 dark:bg-gray-600' : ''" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Contoh: TUV" />
            <p class="mt-1 text-xs text-gray-500">Maksimal 5 karakter</p>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Nama Badan *</label>
            <input v-model="form.namabiroiso" type="text" required maxlength="100" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Contoh: TÜV Rheinland" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Alamat</label>
            <textarea v-model="form.alamat" rows="2" maxlength="200" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Alamat lengkap (max 200 karakter)"></textarea>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Kota</label>
              <input v-model="form.kota" type="text" maxlength="100" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Contoh: Jakarta" />
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Negara</label>
              <input v-model="form.negara" type="text" maxlength="100" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Contoh: Indonesia" />
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Telepon</label>
              <input v-model="form.telp" type="text" maxlength="15" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Contoh: 021-12345678" />
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Email</label>
              <input v-model="form.email" type="email" maxlength="100" class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Contoh: info@tuv.com" />
            </div>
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
import { useBadanSertifikasiIsoApi } from '@/composables/useBadanSertifikasiIsoApi';

const { loading, getList, create, update, remove } = useBadanSertifikasiIsoApi();

const dataList = ref([]);
const filters = ref({ search: '', per_page: 15 });
const pagination = ref({ current_page: 1, last_page: 1, per_page: 15, total: 0, from: 0, to: 0 });

const showModal = ref(false);
const editingItem = ref(null);
const form = ref({
  kodebiroiso: '',
  namabiroiso: '',
  alamat: '',
  kota: '',
  negara: '',
  telp: '',
  email: '',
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
    
    console.log('Fetching data with params:', params);
    const response = await getList(params);
    console.log('API Response:', response);
    
    if (response.success) {
      dataList.value = response.data || [];
      if (response.meta) pagination.value = response.meta;
    } else {
      console.error('Response not successful:', response);
    }
  } catch (error) {
    console.error('Fetch error:', error);
    console.error('Error response:', error.response);
    alert('Error: ' + (error.response?.data?.message || error.message));
  }
};

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) fetchData(page);
};

const openForm = (item = null) => {
  editingItem.value = item;
  if (item) {
    form.value = {
      kodebiroiso: item.kodebiroiso,
      namabiroiso: item.namabiroiso,
      alamat: item.alamat || '',
      kota: item.kota || '',
      negara: item.negara || '',
      telp: item.telp || '',
      email: item.email || '',
    };
  } else {
    form.value = { kodebiroiso: '', namabiroiso: '', alamat: '', kota: '', negara: '', telp: '', email: '' };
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
      ? await update(editingItem.value.kodebiroiso, form.value) 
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
  if (confirm(`Yakin ingin menghapus "${item.namabiroiso}"?`)) {
    try {
      await remove(item.kodebiroiso);
      fetchData(pagination.value.current_page);
    } catch (error) {
      alert('Gagal menghapus: ' + (error.response?.data?.message || error.message));
    }
  }
};

onMounted(() => fetchData());
</script>
