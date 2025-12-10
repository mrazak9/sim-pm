<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Level Akses</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola data level akses akreditasi</p>
          </div>
          <button
            @click="openCreateModal"
            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Level Akses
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
            placeholder="Cari kode atau nama level akses..."
            class="w-full max-w-md rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          />
        </div>
      </div>

      <!-- Table -->

      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">No</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600" @click="sortBy('kodelevel')">
                Kode Level
                <span v-if="orderBy === 'kodelevel'">{{ orderDir === 'asc' ? '↑' : '↓' }}</span>
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600" @click="sortBy('namalevelakses')">
                Nama Level Akses
                <span v-if="orderBy === 'namalevelakses'">{{ orderDir === 'asc' ? '↑' : '↓' }}</span>
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="filteredData.length === 0">
              <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data
              </td>
            </tr>
            <tr v-else v-for="(item, index) in filteredData" :key="item.kodelevel" class="hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                {{ index + 1 }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ item.kodelevel }}</td>
              <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ item.namalevelakses }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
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
    </div>

    <!-- Modal Create/Edit -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">{{ isEdit ? 'Edit' : 'Tambah' }} Level Akses</h2>
        <form @submit.prevent="submitForm">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kode Level *</label>
            <input
              v-model="form.kodelevel"
              type="text"
              maxlength="5"
              required
              :disabled="isEdit"
              :class="[
                'w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent',
                isEdit ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed border-gray-300 dark:border-gray-600' : 'border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white'
              ]"
              placeholder="Maksimal 5 karakter"
            />
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Maksimal 5 karakter</p>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Level Akses *</label>
            <input
              v-model="form.namalevelakses"
              type="text"
              maxlength="100"
              required
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Maksimal 100 karakter"
            />
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Maksimal 100 karakter</p>
          </div>
          <div class="flex justify-end gap-2">
            <button
              type="button"
              @click="closeModal"
              class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white"
            >
              Batal
            </button>
            <button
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
  name: 'BpLevelaksesList',
  components: {
    MainLayout,
  },
  data() {
    return {
      levelaksesData: [],
      loading: false,
      searchQuery: '',
      orderBy: 'kodelevel',
      orderDir: 'asc',
      showModal: false,
      isEdit: false,
      submitting: false,
      form: {
        kodelevel: '',
        namalevelakses: '',
      },
    };
  },
  computed: {
    filteredData() {
      let data = [...this.levelaksesData];
      
      if (this.searchQuery) {
        const query = this.searchQuery.toLowerCase();
        data = data.filter(item => 
          item.kodelevel.toLowerCase().includes(query) ||
          item.namalevelakses.toLowerCase().includes(query)
        );
      }
      
      return data;
    },
  },
  mounted() {
    this.fetchData();
  },
  methods: {
    async fetchData() {
      this.loading = true;
      try {
        const response = await axios.get('/api/bp-levelakses', {
          params: {
            order_by: this.orderBy,
            order_dir: this.orderDir,
          },
        });

        if (response.data.success) {
          this.levelaksesData = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching data:', error);
        alert('Gagal memuat data');
      } finally {
        this.loading = false;
      }
    },
    handleSearch() {
      // Filtering dilakukan di computed property
    },
    sortBy(column) {
      if (this.orderBy === column) {
        this.orderDir = this.orderDir === 'asc' ? 'desc' : 'asc';
      } else {
        this.orderBy = column;
        this.orderDir = 'asc';
      }
      this.fetchData();
    },
    openCreateModal() {
      this.isEdit = false;
      this.form = {
        kodelevel: '',
        namalevelakses: '',
      };
      this.showModal = true;
    },
    openEditModal(item) {
      this.isEdit = true;
      this.form = { ...item };
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
      this.form = {
        kodelevel: '',
        namalevelakses: '',
      };
    },
    async submitForm() {
      this.submitting = true;
      try {
        let response;
        if (this.isEdit) {
          response = await axios.put(`/api/bp-levelakses/${this.form.kodelevel}`, this.form);
        } else {
          response = await axios.post('/api/bp-levelakses', this.form);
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
      if (confirm(`Apakah Anda yakin ingin menghapus level akses "${item.namalevelakses}"?`)) {
        try {
          const response = await axios.delete(`/api/bp-levelakses/${item.kodelevel}`);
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
