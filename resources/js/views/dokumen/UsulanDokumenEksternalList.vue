<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Dokumen Eksternal
          </h3>
          <button
            @click="$router.push('/dokumen/usulan-eksternal/create')"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300"
          >
            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Dokumen
          </button>
        </div>
      </div>

      <!-- Filters -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
          <div>
            <input
              v-model="filters.search"
              type="text"
              placeholder="Cari no dokumen, nama..."
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
              @input="debouncedSearch"
            />
          </div>
          <div>
            <select
              v-model="filters.kodejnsdoc"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              @change="fetchUsulan()"
            >
              <option value="">Semua Jenis Dokumen</option>
              <option v-for="jenis in jenisDokumen" :key="jenis.kode" :value="jenis.kode">
                {{ jenis.nama }}
              </option>
            </select>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
          <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
            <tr>
              <th scope="col" class="px-6 py-3">ID</th>
              <th scope="col" class="px-6 py-3">Unit</th>
              <th scope="col" class="px-6 py-3">Jenis</th>
              <th scope="col" class="px-6 py-3">No. Dokumen</th>
              <th scope="col" class="px-6 py-3">Nama Dokumen</th>
              <th scope="col" class="px-6 py-3">Sumber Data</th>
              <th scope="col" class="px-6 py-3">Tgl Berlaku</th>
              <th scope="col" class="px-6 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="8" class="px-6 py-8 text-center">
                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
              </td>
            </tr>
            <tr v-else-if="usulanList.length === 0">
              <td colspan="8" class="px-6 py-8 text-center text-gray-900 dark:text-white">
                Tidak ada data dokumen eksternal
              </td>
            </tr>
            <tr v-else v-for="item in usulanList" :key="item.id" class="border-b border-gray-200 bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.id }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.unit_kerja?.namaunit || '-' }}</td>
              <td class="px-6 py-4">
                <span class="inline-flex rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-800 dark:bg-purple-900 dark:text-purple-300">
                  {{ item.jenis_dokumen?.nama || '-' }}
                </span>
              </td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.nodoc || '-' }}</td>
              <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ item.namadoc }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.uraian || '-' }}</td>
              <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.tanggal_usulan || '-' }}</td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <button @click="editItem(item)" class="text-yellow-600 hover:text-yellow-700" title="Edit">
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
      <div v-if="pagination.total > 0" class="flex items-center justify-between border-t border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="text-sm text-gray-700 dark:text-gray-400">
          Menampilkan {{ pagination.from }} - {{ pagination.to }} dari {{ pagination.total }}
        </div>
        <div class="flex gap-2">
          <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page === 1" class="rounded border px-3 py-1 text-sm disabled:opacity-50">Prev</button>
          <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page" class="rounded border px-3 py-1 text-sm disabled:opacity-50">Next</button>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useUsulanDokumenApi } from '@/composables/useUsulanDokumenApi';

const router = useRouter();
const { loading, getUsulanDokumen, getJenisDokumen, deleteUsulan } = useUsulanDokumenApi();

const usulanList = ref([]);
const jenisDokumen = ref([]);
const filters = ref({ search: '', kodejnsdoc: '', tipe: 'E' });
const pagination = ref({ current_page: 1, last_page: 1, per_page: 15, total: 0, from: 0, to: 0 });

let searchTimeout = null;
const debouncedSearch = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => fetchUsulan(), 500);
};

const fetchUsulan = async (page = 1) => {
  try {
    const params = { page, per_page: pagination.value.per_page, ...filters.value };
    Object.keys(params).forEach(key => { if (params[key] === '') delete params[key]; });
    const response = await getUsulanDokumen(params);
    if (response.success) {
      usulanList.value = response.data || [];
      if (response.meta) pagination.value = response.meta;
    }
  } catch (error) { console.error('Failed to fetch usulan:', error); }
};

const fetchJenisDokumen = async () => {
  try {
    const response = await getJenisDokumen('E');
    if (response.success) jenisDokumen.value = response.data || [];
  } catch (error) { console.error('Failed to fetch jenis dokumen:', error); }
};

const changePage = (page) => { if (page >= 1 && page <= pagination.value.last_page) fetchUsulan(page); };

const editItem = (item) => router.push(`/dokumen/usulan-eksternal/${item.id}/edit`);

const confirmDelete = async (item) => {
  if (confirm(`Hapus dokumen "${item.namadoc}"?`)) {
    try {
      await deleteUsulan(item.id);
      fetchUsulan(pagination.value.current_page);
    } catch (error) { alert('Gagal menghapus'); }
  }
};

onMounted(() => { fetchJenisDokumen(); fetchUsulan(); });
</script>
