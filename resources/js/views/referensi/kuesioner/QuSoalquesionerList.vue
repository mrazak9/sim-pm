<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Soal Kuesioner Akademik</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola soal kuesioner dari sistem akademik</p>
          </div>
          <button
            @click="openTarikDataModal"
            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Tarik Data
          </button>
        </div>
      </div>

      <!-- Filters -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Periode</label>
            <select
              v-model="filters.idperiode"
              @change="applyFilters"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Semua Periode</option>
              <option v-for="periode in periodeList" :key="periode.idperiode" :value="periode.idperiode">
                {{ periode.namaperiode }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Soal</label>
            <select
              v-model="filters.idjenissoal"
              @change="applyFilters"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Semua Jenis Soal</option>
              <option v-for="jenis in jenisSoalList" :key="jenis.idjenissoal" :value="jenis.idjenissoal">
                {{ jenis.namajenissoal }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cari Soal</label>
            <input
              v-model="filters.search"
              @input="debounceSearch"
              type="text"
              placeholder="Cari berdasarkan isi soal..."
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            />
          </div>
        </div>
      </div>

      <!-- Info -->
      <div class="border-b border-gray-200 px-6 py-3 dark:border-gray-700 bg-blue-50 dark:bg-blue-900/20">
        <div class="flex gap-2">
          <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <p class="text-sm text-blue-800 dark:text-blue-300">
            Klik tombol <strong>"Tarik Data"</strong> untuk mengambil soal kuesioner dari sistem akademik. Pilih periode terlebih dahulu (wajib), jenis soal bersifat opsional.
          </p>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">No</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">ID Soal</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Soal</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Periode</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Jenis Soal</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="soalData.length === 0">
              <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data. Klik "Tarik Data" untuk mengambil data dari sistem akademik.
              </td>
            </tr>
            <tr v-else v-for="(item, index) in soalData" :key="item.idsoal" class="hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                {{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                {{ item.idsoal }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                <div class="max-w-md truncate" :title="item.soal">
                  {{ item.soal }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                {{ item.namaperiode || item.idperiode }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                {{ item.namajenissoal || item.idjenissoal }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span
                  :class="{
                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300': item.status === 'aktif',
                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300': item.status === 'nonaktif',
                    'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300': !item.status
                  }"
                  class="px-2 py-1 rounded-full text-xs font-medium"
                >
                  {{ item.status || '-' }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="pagination.last_page > 1" class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-700 dark:text-gray-300">
            Menampilkan {{ (pagination.current_page - 1) * pagination.per_page + 1 }} - 
            {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} 
            dari {{ pagination.total }} data
          </div>
          <div class="flex gap-2">
            <button
              @click="changePage(pagination.current_page - 1)"
              :disabled="pagination.current_page === 1"
              class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded hover:bg-gray-50 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed dark:text-white"
            >
              Sebelumnya
            </button>
            <button
              v-for="page in visiblePages"
              :key="page"
              @click="changePage(page)"
              :class="{
                'bg-blue-600 text-white': page === pagination.current_page,
                'border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white': page !== pagination.current_page
              }"
              class="px-3 py-1 border rounded"
            >
              {{ page }}
            </button>
            <button
              @click="changePage(pagination.current_page + 1)"
              :disabled="pagination.current_page === pagination.last_page"
              class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded hover:bg-gray-50 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed dark:text-white"
            >
              Selanjutnya
            </button>
          </div>
        </div>
      </div>

      <!-- Footer Info -->
      <div v-else class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="text-sm text-gray-700 dark:text-gray-300">
          Total {{ pagination.total }} soal
        </div>
      </div>
    </div>

    <!-- Modal Tarik Data -->
    <div v-if="showTarikModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
          Tarik Data Soal Kuesioner
        </h2>
        <form @submit.prevent="submitTarikData">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Periode *</label>
            <select
              v-model="tarikForm.idperiode"
              required
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Pilih Periode</option>
              <option v-for="periode in periodeList" :key="periode.idperiode" :value="periode.idperiode">
                {{ periode.namaperiode }}
              </option>
            </select>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Wajib dipilih</p>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Soal</label>
            <select
              v-model="tarikForm.idjenissoal"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Semua Jenis Soal</option>
              <option v-for="jenis in jenisSoalList" :key="jenis.idjenissoal" :value="jenis.idjenissoal">
                {{ jenis.namajenissoal }}
              </option>
            </select>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Opsional - kosongkan untuk tarik semua jenis soal</p>
          </div>

          <div class="flex justify-end gap-2">
            <button
              type="button"
              @click="closeTarikModal"
              :disabled="pulling"
              class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white disabled:opacity-50"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="pulling"
              class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50"
            >
              {{ pulling ? 'Menarik Data...' : 'Tarik Data' }}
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
  name: 'QuSoalquesionerList',
  components: {
    MainLayout,
  },
  data() {
    return {
      soalData: [],
      periodeList: [],
      jenisSoalList: [],
      loading: false,
      pulling: false,
      showTarikModal: false,
      filters: {
        idperiode: localStorage.getItem('PERIODEKUESIONERAKAD') || '',
        idjenissoal: localStorage.getItem('JENISSOAL') || '',
        search: '',
      },
      pagination: {
        current_page: 1,
        per_page: 20,
        total: 0,
        last_page: 1,
      },
      tarikForm: {
        idperiode: '',
        idjenissoal: '',
      },
      searchTimeout: null,
    };
  },
  computed: {
    visiblePages() {
      const pages = [];
      const current = this.pagination.current_page;
      const last = this.pagination.last_page;
      
      let start = Math.max(1, current - 2);
      let end = Math.min(last, current + 2);
      
      for (let i = start; i <= end; i++) {
        pages.push(i);
      }
      
      return pages;
    },
  },
  mounted() {
    this.fetchPeriodeList();
    this.fetchJenisSoalList();
    this.fetchData();
  },
  methods: {
    async fetchData() {
      this.loading = true;
      try {
        const params = {
          page: this.pagination.current_page,
          per_page: this.pagination.per_page,
          ...this.filters,
        };

        const response = await axios.get('/api/qu-soalquesioner', { params });

        if (response.data.success) {
          this.soalData = response.data.data;
          this.pagination = response.data.pagination;
        }
      } catch (error) {
        console.error('Error fetching data:', error);
        alert('Gagal memuat data');
      } finally {
        this.loading = false;
      }
    },
    async fetchPeriodeList() {
      try {
        const response = await axios.get('/api/qu-soalquesioner/periode-list');
        if (response.data.success) {
          this.periodeList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching periode list:', error);
      }
    },
    async fetchJenisSoalList() {
      try {
        const response = await axios.get('/api/qu-soalquesioner/jenissoal-list');
        if (response.data.success) {
          this.jenisSoalList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching jenis soal list:', error);
      }
    },
    applyFilters() {
      // Save to localStorage
      localStorage.setItem('PERIODEKUESIONERAKAD', this.filters.idperiode);
      localStorage.setItem('JENISSOAL', this.filters.idjenissoal);
      
      this.pagination.current_page = 1;
      this.fetchData();
    },
    debounceSearch() {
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
    openTarikDataModal() {
      this.tarikForm = {
        idperiode: this.filters.idperiode || '',
        idjenissoal: this.filters.idjenissoal || '',
      };
      this.showTarikModal = true;
    },
    closeTarikModal() {
      this.showTarikModal = false;
      this.tarikForm = {
        idperiode: '',
        idjenissoal: '',
      };
    },
    async submitTarikData() {
      if (!this.tarikForm.idperiode) {
        alert('Periode harus dipilih');
        return;
      }

      this.pulling = true;
      try {
        const response = await axios.post('/api/qu-soalquesioner/tarik-data', this.tarikForm);

        if (response.data.success) {
          alert(response.data.message);
          this.closeTarikModal();
          
          // Update filters and fetch data
          this.filters.idperiode = this.tarikForm.idperiode;
          this.filters.idjenissoal = this.tarikForm.idjenissoal;
          localStorage.setItem('PERIODEKUESIONERAKAD', this.filters.idperiode);
          localStorage.setItem('JENISSOAL', this.filters.idjenissoal);
          
          this.fetchData();
        }
      } catch (error) {
        console.error('Error pulling data:', error);
        alert(error.response?.data?.message || 'Gagal menarik data dari sistem akademik');
      } finally {
        this.pulling = false;
      }
    },
  },
};
</script>
