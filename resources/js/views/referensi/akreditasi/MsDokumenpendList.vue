<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Dokumen Pendukung</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola dokumen pendukung butir akreditasi</p>
          </div>
          <button @click="openCreateModal" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Dokumen
          </button>
        </div>
      </div>

      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Edisi BAN-PT</label>
            <select v-model="selectedKodebanpt" @change="handleEdisiChange" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option value="">-- Pilih Edisi --</option>
              <option v-for="edisi in edisiList" :key="edisi.kodebanpt" :value="edisi.kodebanpt">
                {{ edisi.namabanpt }} ({{ formatDate(edisi.edisi) }})
              </option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pencarian</label>
            <input v-model="searchQuery" @input="handleSearch" type="text" placeholder="Cari kode, butir, atau keterangan..." class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-700 dark:bg-gray-900">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">No</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">Kode Dokumen</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">No. Butir</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">Nama Butir</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">Keterangan</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-white">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Memuat data...</td>
            </tr>
            <tr v-else-if="dokumenData.length === 0">
              <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Tidak ada data</td>
            </tr>
            <tr v-else v-for="(item, index) in dokumenData" :key="`${item.kodedokumenpend}-${item.kodebanpt}-${item.nobutir}`" class="hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ item.kodedokumenpend }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ item.nobutir }}</td>
              <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ item.butirbanpt || '-' }}</td>
              <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ item.keterangan }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-center">
                <button @click="openEditModal(item)" class="inline-flex items-center justify-center w-8 h-8 rounded bg-yellow-500 hover:bg-yellow-600 text-white mr-2" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button @click="confirmDelete(item)" class="inline-flex items-center justify-center w-8 h-8 rounded bg-red-600 hover:bg-red-700 text-white" title="Hapus">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <div class="text-sm text-gray-700 dark:text-gray-300">
          Menampilkan {{ ((pagination.current_page - 1) * pagination.per_page) + 1 }} sampai {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} dari {{ pagination.total }} data
        </div>
        <div class="flex gap-2">
          <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page === 1" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white">Sebelumnya</button>
          <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white">Selanjutnya</button>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-2xl">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">{{ isEdit ? 'Edit' : 'Tambah' }} Dokumen Pendukung</h2>
        <form @submit.prevent="submitForm">
          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kode Dokumen *</label>
              <input v-model="form.kodedokumenpend" type="text" required :disabled="isEdit" :class="['w-full px-3 py-2 border rounded-lg', isEdit ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed' : 'border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white']" />
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">No. Butir *</label>
              <select v-model="form.nobutir" required :disabled="isEdit" :class="['w-full px-3 py-2 border rounded-lg', isEdit ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed' : 'border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white']">
                <option value="">-- Pilih Butir --</option>
                <option v-for="butir in butirList" :key="butir.nobutir" :value="butir.nobutir">{{ butir.nobutir }} - {{ butir.butirbanpt }}</option>
              </select>
            </div>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keterangan *</label>
            <textarea v-model="form.keterangan" rows="4" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg"></textarea>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" @click="closeModal" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white">Batal</button>
            <button type="submit" :disabled="submitting" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">{{ submitting ? 'Menyimpan...' : 'Simpan' }}</button>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import axios from 'axios';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
  name: 'MsDokumenpendList',
  components: { MainLayout },
  data() {
    return {
      dokumenData: [],
      edisiList: [],
      butirList: [],
      loading: false,
      searchQuery: '',
      searchTimeout: null,
      selectedKodebanpt: '',
      pagination: { current_page: 1, per_page: 10, total: 0, last_page: 1 },
      showModal: false,
      isEdit: false,
      submitting: false,
      form: { kodedokumenpend: '', kodebanpt: '', nobutir: '', keterangan: '' },
    };
  },
  mounted() {
    this.fetchEdisiList();
  },
  methods: {
    async fetchEdisiList() {
      try {
        const response = await axios.get('/api/bp-butirbanpt/edisi-list');
        if (response.data.success) {
          this.edisiList = response.data.data;
          if (this.edisiList.length > 0) {
            this.selectedKodebanpt = this.edisiList[0].kodebanpt;
            this.fetchData();
            this.fetchButirList();
          }
        }
      } catch (error) {
        console.error('Error:', error);
      }
    },
    async fetchButirList() {
      if (!this.selectedKodebanpt) return;
      try {
        const response = await axios.get(`/api/ms-dokumenpend/butir-list/${this.selectedKodebanpt}`);
        if (response.data.success) {
          this.butirList = response.data.data;
        }
      } catch (error) {
        console.error('Error:', error);
      }
    },
    async fetchData() {
      this.loading = true;
      try {
        const response = await axios.get('/api/ms-dokumenpend', {
          params: { page: this.pagination.current_page, per_page: this.pagination.per_page, search: this.searchQuery, kodebanpt: this.selectedKodebanpt },
        });
        if (response.data.success) {
          this.dokumenData = response.data.data;
          this.pagination = response.data.pagination;
        }
      } catch (error) {
        console.error('Error:', error);
        alert('Gagal memuat data');
      } finally {
        this.loading = false;
      }
    },
    handleEdisiChange() {
      this.pagination.current_page = 1;
      this.fetchData();
      this.fetchButirList();
    },
    handleSearch() {
      clearTimeout(this.searchTimeout);
      this.searchTimeout = setTimeout(() => {
        this.pagination.current_page = 1;
        this.fetchData();
      }, 500);
    },
    changePage(page) {
      if (page >= 1 && page <= this.pagination.last_page) {
        this.pagination.current_page = page;
        this.fetchData();
      }
    },
    formatDate(date) {
      if (!date) return '-';
      const d = new Date(date);
      return `${String(d.getDate()).padStart(2, '0')}-${String(d.getMonth() + 1).padStart(2, '0')}-${d.getFullYear()}`;
    },
    openCreateModal() {
      this.isEdit = false;
      this.form = { kodedokumenpend: '', kodebanpt: this.selectedKodebanpt, nobutir: '', keterangan: '' };
      this.showModal = true;
    },
    openEditModal(item) {
      this.isEdit = true;
      this.form = { ...item };
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
      this.form = { kodedokumenpend: '', kodebanpt: '', nobutir: '', keterangan: '' };
    },
    async submitForm() {
      this.submitting = true;
      try {
        const response = this.isEdit
          ? await axios.put('/api/ms-dokumenpend', this.form)
          : await axios.post('/api/ms-dokumenpend', this.form);
        if (response.data.success) {
          alert(response.data.message);
          this.closeModal();
          this.fetchData();
        }
      } catch (error) {
        alert(error.response?.data?.message || 'Gagal menyimpan');
      } finally {
        this.submitting = false;
      }
    },
    async confirmDelete(item) {
      if (confirm(`Hapus dokumen "${item.kodedokumenpend}"?`)) {
        try {
          const response = await axios.delete('/api/ms-dokumenpend', { data: item });
          if (response.data.success) {
            alert(response.data.message);
            this.fetchData();
          }
        } catch (error) {
          alert('Gagal menghapus');
        }
      }
    },
  },
};
</script>
