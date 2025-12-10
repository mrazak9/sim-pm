<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-3 dark:border-gray-700 bg-gray-100 dark:bg-gray-900">
        <div class="flex items-center justify-between">
          <h3 class="text-base font-semibold text-gray-900 dark:text-white">Daftar Rekap Kuesioner E-Learning</h3>
          <button
            @click="openTarikDataModal"
            class="inline-flex items-center gap-2 rounded bg-green-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-green-700"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Tarik Data
          </button>
        </div>
      </div>

      <!-- Filters -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
        <div class="flex items-end gap-4">
          <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit Kerja</label>
            <select
              v-model="filters.kodeunit"
              @change="applyFilters"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Pilih Unit</option>
              <option v-for="unit in unitList" :key="unit.kodeunit" :value="unit.kodeunit">
                {{ '—'.repeat(unit.level || 0) }} {{ unit.namaunit }}
              </option>
            </select>
          </div>

          <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Periode Kuesioner</label>
            <select
              v-model="filters.idperiode"
              @change="applyFilters"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Pilih Periode</option>
              <option v-for="periode in periodeList" :key="periode.idperiode" :value="periode.idperiode">
                {{ periode.namaperiode }}
              </option>
            </select>
          </div>

          <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cari</label>
            <input
              v-model="filters.search"
              @input="debounceSearch"
              type="text"
              placeholder="Nama Dosen"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            />
          </div>

          <div>
            <button
              @click="applyFilters"
              class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
            >
              Filter
            </button>
          </div>

          <div>
            <button
              @click="resetFilters"
              class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700"
            >
              Refresh
            </button>
          </div>
        </div>
        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
          Menampilkan 0 data (0.0063 detik)
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
          <thead>
            <tr class="bg-gray-700 text-white">
              <th class="border border-gray-600 px-3 py-2 text-center">Nama Dosen</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Unit Kerja</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Mata Kuliah</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Seksi</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Jumlah Pengisi</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Jumlah Mahasiswa</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Prosentase</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Indeks E-Learning</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Saran</th>
              <th class="border border-gray-600 px-3 py-2 text-center">Detail</th>
            </tr>
          </thead>
          <tbody class="bg-white dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="10" class="border border-gray-300 px-3 py-8 text-center text-gray-500">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="hasilData.length === 0">
              <td colspan="10" class="border border-gray-300 px-3 py-8 text-center text-gray-500">
                Data kosong
              </td>
            </tr>
            <tr v-else v-for="(item, index) in hasilData" :key="index" class="hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="border border-gray-300 px-3 py-2 text-gray-900 dark:text-gray-100">
                {{ item.namadosen }}
              </td>
              <td class="border border-gray-300 px-3 py-2 text-gray-900 dark:text-gray-100">
                {{ item.namaunit }}
              </td>
              <td class="border border-gray-300 px-3 py-2 text-gray-900 dark:text-gray-100">
                {{ item.namamk }}
              </td>
              <td class="border border-gray-300 px-3 py-2 text-center text-gray-900 dark:text-gray-100">
                {{ item.kelasmk }}
              </td>
              <td class="border border-gray-300 px-3 py-2 text-center text-gray-900 dark:text-gray-100">
                {{ item.jumlahpengisi }}
              </td>
              <td class="border border-gray-300 px-3 py-2 text-center text-gray-900 dark:text-gray-100">
                {{ item.jumlahmahasiswa }}
              </td>
              <td class="border border-gray-300 px-3 py-2 text-center text-gray-900 dark:text-gray-100">
                {{ item.procpengisian }}%
              </td>
              <td class="border border-gray-300 px-3 py-2 text-center text-gray-900 dark:text-gray-100">
                {{ item.rata }}
              </td>
              <td class="border border-gray-300 px-3 py-2 text-gray-900 dark:text-gray-100">
                <div v-if="item.saran" v-html="item.saran" class="text-xs max-h-20 overflow-y-auto"></div>
                <span v-else class="text-gray-400">-</span>
              </td>
              <td class="border border-gray-300 px-3 py-2 text-center">
                <button
                  @click="viewDetail(item)"
                  class="text-blue-600 hover:text-blue-800 dark:text-blue-400"
                  title="Lihat Detail"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-700 dark:text-gray-300">
            <span class="font-medium">Record :</span> {{ pagination.total }}
          </div>
          <div class="flex items-center gap-2">
            <span class="text-sm text-gray-700 dark:text-gray-300">Halaman {{ pagination.current_page }} / {{ pagination.last_page }}</span>
            <div class="flex gap-1">
              <button
                @click="changePage(1)"
                :disabled="pagination.current_page === 1"
                class="px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed text-xs"
                title="First"
              >
                &lt;&lt;
              </button>
              <button
                @click="changePage(pagination.current_page - 1)"
                :disabled="pagination.current_page === 1"
                class="px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed text-xs"
                title="Previous"
              >
                &lt;
              </button>
              <button
                @click="changePage(pagination.current_page + 1)"
                :disabled="pagination.current_page === pagination.last_page"
                class="px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed text-xs"
                title="Next"
              >
                &gt;
              </button>
              <button
                @click="changePage(pagination.last_page)"
                :disabled="pagination.current_page === pagination.last_page"
                class="px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed text-xs"
                title="Last"
              >
                &gt;&gt;
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Tarik Data -->
    <div v-if="showTarikModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-lg">
        <h2 class="text-lg font-bold mb-4 text-gray-900 dark:text-white border-b pb-2">
          Tarik Data Kuesioner E-Learning
        </h2>
        <form @submit.prevent="submitTarikData">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit Kerja *</label>
            <select
              v-model="tarikForm.kodeunit"
              required
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Pilih Unit</option>
              <option v-for="unit in unitList" :key="unit.kodeunit" :value="unit.kodeunit">
                {{ '—'.repeat(unit.level || 0) }} {{ unit.namaunit }}
              </option>
            </select>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Periode Kuesioner *</label>
            <select
              v-model="tarikForm.idperiode"
              required
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Pilih Periode</option>
              <option v-for="periode in periodeList" :key="periode.idperiode" :value="periode.idperiode">
                {{ periode.namaperiode }}
              </option>
            </select>
          </div>

          <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-300 dark:border-yellow-700 rounded p-3 mb-4">
            <p class="text-sm text-yellow-800 dark:text-yellow-300">
              <strong>Perhatian:</strong> Proses ini akan menghapus data lama untuk periode dan unit yang dipilih, kemudian menarik data baru dari SIAKAD. Proses mungkin memakan waktu beberapa menit.
            </p>
          </div>

          <div class="flex justify-end gap-2 border-t pt-4">
            <button
              type="button"
              @click="closeTarikModal"
              :disabled="pulling"
              class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white disabled:opacity-50"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="pulling"
              class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50 flex items-center gap-2"
            >
              <svg v-if="pulling" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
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
  name: 'QuRekaphasilquesionerelearningList',
  components: {
    MainLayout,
  },
  data() {
    return {
      hasilData: [],
      periodeList: [],
      unitList: [],
      loading: false,
      pulling: false,
      showTarikModal: false,
      filters: {
        idperiode: localStorage.getItem('PERIODEELEARNING') || '',
        kodeunit: localStorage.getItem('UNITELEARNING') || '',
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
        kodeunit: '',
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
    this.fetchUnitList();
    if (this.filters.idperiode && this.filters.kodeunit) {
      this.fetchData();
    }
  },
  methods: {
    async fetchData() {
      if (!this.filters.idperiode || !this.filters.kodeunit) {
        return;
      }

      this.loading = true;
      try {
        const params = {
          page: this.pagination.current_page,
          per_page: this.pagination.per_page,
          ...this.filters,
        };

        const response = await axios.get('/api/qu-rekaphasilquesionerelearning', { params });

        if (response.data.success) {
          this.hasilData = response.data.data;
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
        const response = await axios.get('/api/qu-rekaphasilquesionerelearning/periode-list');
        if (response.data.success) {
          this.periodeList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching periode list:', error);
      }
    },
    async fetchUnitList() {
      try {
        const response = await axios.get('/api/qu-rekaphasilquesionerelearning/unit-list');
        if (response.data.success) {
          this.unitList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching unit list:', error);
      }
    },
    applyFilters() {
      localStorage.setItem('PERIODEELEARNING', this.filters.idperiode);
      localStorage.setItem('UNITELEARNING', this.filters.kodeunit);
      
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
    resetFilters() {
      this.filters = {
        idperiode: '',
        kodeunit: '',
        search: '',
      };
      localStorage.removeItem('PERIODEELEARNING');
      localStorage.removeItem('UNITELEARNING');
      this.hasilData = [];
      this.pagination.current_page = 1;
    },
    viewDetail(item) {
      // TODO: Implement detail view
      alert('Detail untuk: ' + item.namadosen + ' - ' + item.namamk);
    },
    openTarikDataModal() {
      this.tarikForm = {
        idperiode: this.filters.idperiode || '',
        kodeunit: this.filters.kodeunit || '',
      };
      this.showTarikModal = true;
    },
    closeTarikModal() {
      this.showTarikModal = false;
    },
    async submitTarikData() {
      if (!this.tarikForm.idperiode || !this.tarikForm.kodeunit) {
        alert('Periode dan Unit harus dipilih');
        return;
      }

      if (!confirm('Proses ini akan menghapus data lama dan menarik data baru dari SIAKAD. Lanjutkan?')) {
        return;
      }

      this.pulling = true;
      try {
        const response = await axios.post('/api/qu-rekaphasilquesionerelearning/tarik-data', this.tarikForm);

        if (response.data.success) {
          alert(response.data.message);
          this.closeTarikModal();
          
          this.filters.idperiode = this.tarikForm.idperiode;
          this.filters.kodeunit = this.tarikForm.kodeunit;
          localStorage.setItem('PERIODEELEARNING', this.filters.idperiode);
          localStorage.setItem('UNITELEARNING', this.filters.kodeunit);
          
          this.fetchData();
        }
      } catch (error) {
        console.error('Error pulling data:', error);
        alert(error.response?.data?.message || 'Gagal menarik data dari SIAKAD');
      } finally {
        this.pulling = false;
      }
    },

  },
};
</script>
