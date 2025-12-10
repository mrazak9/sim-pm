<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edisi Akreditasi</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Daftar edisi akreditasi BANPT</p>
          </div>
          <button
            @click="openCreateModal"
            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Edisi Akreditasi
          </button>
        </div>
      </div>

      <!-- Search -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <input
            v-model="searchQuery"
            @input="handleSearch"
            type="text"
            placeholder="Cari kode, nama, program, level akses, atau jenis buku..."
            class="w-full max-w-2xl rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          />
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">No</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Kode</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Nama BANPT</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Edisi</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Program</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Level Akses</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Jenis Buku</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="9" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="banptData.length === 0">
              <td colspan="9" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data
              </td>
            </tr>
            <tr v-else v-for="(item, index) in banptData" :key="item.kodebanpt" class="hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                {{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ item.kodebanpt }}</td>
              <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ item.namabanpt }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ formatDate(item.edisi) }}</td>
              <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ item.program || '-' }}</td>
              <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ item.namalevelakses || '-' }}</td>
              <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ item.namajenisbuku || '-' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="[
                  'px-2 py-1 rounded-full text-xs font-medium',
                  item.isaktif === 'Y' 
                    ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' 
                    : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                ]">
                  {{ item.isaktif === 'Y' ? 'Aktif' : 'Tidak Aktif' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button
                  @click="openViewModal(item)"
                  class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 mr-3"
                >
                  Lihat
                </button>
                <button
                  @click="openEditModal(item)"
                  class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3"
                >
                  Edit
                </button>
                <button
                  @click="confirmDelete(item)"
                  class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                >
                  Hapus
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <div class="text-sm text-gray-700 dark:text-gray-300">
          Menampilkan {{ ((pagination.current_page - 1) * pagination.per_page) + 1 }} 
          sampai {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} 
          dari {{ pagination.total }} data
        </div>
        <div class="flex gap-2">
          <button
            @click="changePage(pagination.current_page - 1)"
            :disabled="pagination.current_page === 1"
            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white"
          >
            Sebelumnya
          </button>
          <button
            @click="changePage(pagination.current_page + 1)"
            :disabled="pagination.current_page === pagination.last_page"
            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white"
          >
            Selanjutnya
          </button>
        </div>
      </div>
    </div>

    <!-- Modal Create/Edit -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
          {{ isView ? 'Detail' : isEdit ? 'Edit' : 'Tambah' }} Edisi Akreditasi
        </h2>
        <form @submit.prevent="submitForm">
          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kode BANPT *</label>
              <input
                v-model="form.kodebanpt"
                type="text"
                maxlength="10"
                required
                :disabled="isEdit || isView"
                :class="[
                  'w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent',
                  isEdit || isView ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed border-gray-300 dark:border-gray-600' : 'border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white'
                ]"
              />
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Edisi *</label>
              <input
                v-model="form.edisi"
                type="date"
                required
                :disabled="isView"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
              />
            </div>
          </div>
          
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama BANPT *</label>
            <input
              v-model="form.namabanpt"
              type="text"
              maxlength="100"
              required
              :disabled="isView"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
            />
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Program</label>
              <input
                v-model="form.program"
                type="text"
                maxlength="50"
                :disabled="isView"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
              />
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Edisi</label>
              <input
                v-model="form.jenisedisi"
                type="text"
                maxlength="1"
                :disabled="isView"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
              />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Level Akses</label>
              <select
                v-model="form.kodelevel"
                :disabled="isView"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
              >
                <option value="">-- Pilih Level Akses --</option>
                <option v-for="level in levelAksesList" :key="level.kodelevel" :value="level.kodelevel">
                  {{ level.namalevelakses }}
                </option>
              </select>
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Buku</label>
              <select
                v-model="form.kodejenisbuku"
                :disabled="isView"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
              >
                <option value="">-- Pilih Jenis Buku --</option>
                <option v-for="jenis in jenisBukuList" :key="jenis.kodejenisbuku" :value="jenis.kodejenisbuku">
                  {{ jenis.jenisbuku }}
                </option>
              </select>
            </div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status Aktif *</label>
            <div class="flex gap-4">
              <label class="flex items-center">
                <input
                  type="radio"
                  v-model="form.isaktif"
                  value="Y"
                  :disabled="isView"
                  class="mr-2"
                  required
                />
                <span class="text-sm text-gray-700 dark:text-gray-300">Aktif</span>
              </label>
              <label class="flex items-center">
                <input
                  type="radio"
                  v-model="form.isaktif"
                  value="N"
                  :disabled="isView"
                  class="mr-2"
                  required
                />
                <span class="text-sm text-gray-700 dark:text-gray-300">Tidak Aktif</span>
              </label>
            </div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keterangan</label>
            <textarea
              v-model="form.keterangan"
              rows="3"
              :disabled="isView"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
            ></textarea>
          </div>

          <div class="flex justify-end gap-2">
            <button
              type="button"
              @click="closeModal"
              class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white"
            >
              {{ isView ? 'Tutup' : 'Batal' }}
            </button>
            <button
              v-if="!isView"
              type="submit"
              :disabled="submitting"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
            >
              {{ submitting ? 'Menyimpan...' : 'Simpan' }}
            </button>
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
  name: 'BpBanptList',
  components: {
    MainLayout,
  },
  data() {
    return {
      banptData: [],
      loading: false,
      searchQuery: '',
      searchTimeout: null,
      pagination: {
        current_page: 1,
        per_page: 10,
        total: 0,
        last_page: 1,
      },
      showModal: false,
      isEdit: false,
      isView: false,
      submitting: false,
      levelAksesList: [],
      jenisBukuList: [],
      form: {
        kodebanpt: '',
        namabanpt: '',
        edisi: '',
        program: '',
        kodelevel: '',
        kodejenisbuku: '',
        jenisedisi: '',
        isaktif: 'Y',
        keterangan: '',
      },
    };
  },
  mounted() {
    this.fetchData();
    this.fetchLevelAkses();
    this.fetchJenisBuku();
  },
  methods: {
    async fetchData() {
      this.loading = true;
      try {
        const response = await axios.get('/api/bp-banpt', {
          params: {
            page: this.pagination.current_page,
            per_page: this.pagination.per_page,
            search: this.searchQuery,
          },
        });

        if (response.data.success) {
          this.banptData = response.data.data;
          this.pagination = response.data.pagination;
        }
      } catch (error) {
        console.error('Error fetching data:', error);
        alert('Gagal memuat data');
      } finally {
        this.loading = false;
      }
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
      const year = d.getFullYear();
      const month = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      return `${day}-${month}-${year}`;
    },
    async fetchLevelAkses() {
      try {
        const response = await axios.get('/api/bp-banpt/level-akses');
        if (response.data.success) {
          this.levelAksesList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching level akses:', error);
      }
    },
    async fetchJenisBuku() {
      try {
        const response = await axios.get('/api/bp-banpt/jenis-buku');
        if (response.data.success) {
          this.jenisBukuList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching jenis buku:', error);
      }
    },
    openCreateModal() {
      this.isEdit = false;
      this.isView = false;
      this.form = {
        kodebanpt: '',
        namabanpt: '',
        edisi: '',
        program: '',
        kodelevel: '',
        kodejenisbuku: '',
        jenisedisi: '',
        isaktif: 'Y',
        keterangan: '',
      };
      this.showModal = true;
    },
    openEditModal(item) {
      this.isEdit = true;
      this.isView = false;
      this.form = {
        kodebanpt: item.kodebanpt,
        namabanpt: item.namabanpt,
        edisi: item.edisi,
        program: item.program || '',
        kodelevel: item.kodelevel || '',
        kodejenisbuku: item.kodejenisbuku || '',
        jenisedisi: item.jenisedisi || '',
        isaktif: item.isaktif,
        keterangan: item.keterangan || '',
      };
      this.showModal = true;
    },
    openViewModal(item) {
      this.isEdit = false;
      this.isView = true;
      this.form = {
        kodebanpt: item.kodebanpt,
        namabanpt: item.namabanpt,
        edisi: item.edisi,
        program: item.program || '',
        kodelevel: item.kodelevel || '',
        kodejenisbuku: item.kodejenisbuku || '',
        jenisedisi: item.jenisedisi || '',
        isaktif: item.isaktif,
        keterangan: item.keterangan || '',
      };
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
      this.form = {
        kodebanpt: '',
        namabanpt: '',
        edisi: '',
        program: '',
        kodelevel: '',
        kodejenisbuku: '',
        jenisedisi: '',
        isaktif: 'Y',
        keterangan: '',
      };
    },
    async submitForm() {
      this.submitting = true;
      try {
        let response;
        if (this.isEdit) {
          response = await axios.put(`/api/bp-banpt/${this.form.kodebanpt}`, this.form);
        } else {
          response = await axios.post('/api/bp-banpt', this.form);
        }

        if (response.data.success) {
          alert(response.data.message);
          this.closeModal();
          this.fetchData();
        }
      } catch (error) {
        console.error('Error submitting form:', error);
        alert(error.response?.data?.message || 'Gagal menyimpan data');
      } finally {
        this.submitting = false;
      }
    },
    async confirmDelete(item) {
      if (confirm(`Apakah Anda yakin ingin menghapus edisi akreditasi "${item.namabanpt}"?`)) {
        try {
          const response = await axios.delete(`/api/bp-banpt/${item.kodebanpt}`);
          if (response.data.success) {
            alert(response.data.message);
            this.fetchData();
          }
        } catch (error) {
          console.error('Error deleting data:', error);
          alert(error.response?.data?.message || 'Gagal menghapus data');
        }
      }
    },
  },
};
</script>
