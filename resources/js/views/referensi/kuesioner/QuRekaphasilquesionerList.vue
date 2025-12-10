<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Rekap Kuesioner Akademik</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Indeks Kepuasan Mahasiswa terhadap Kinerja Dosen (IKMKD)</p>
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
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Periode *</label>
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

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit *</label>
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

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Kelas</label>
            <select
              v-model="filters.kelas"
              @change="applyFilters"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Semua Kelas</option>
              <option value="0">Tatap Muka</option>
              <option value="-1">Online</option>
              <option value="-2">Supporting</option>
              <option value="-3">Hybrid</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cari</label>
            <input
              v-model="filters.search"
              @input="debounceSearch"
              type="text"
              placeholder="Cari dosen/mata kuliah..."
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
          <div class="text-sm text-blue-800 dark:text-blue-300">
            <p><strong>Warna IKMKD:</strong> <span class="text-green-600">Hijau (> 3.00)</span> | <span class="text-yellow-600">Kuning (2.75-2.99)</span> | <span class="text-red-600">Merah (< 2.75)</span></p>
            <p class="mt-1">Pilih <strong>Periode</strong> dan <strong>Unit</strong> terlebih dahulu, lalu klik <strong>"Tarik Data"</strong> untuk mengambil hasil kuesioner dari SIAKAD.</p>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">No</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Dosen</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Mata Kuliah</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Kelas</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Pengisi</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Total Mhs</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">% Pengisian</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">IKMKD</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Tipe</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="9" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="!filters.idperiode || !filters.kodeunit">
              <td colspan="9" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                Pilih Periode dan Unit terlebih dahulu untuk menampilkan data
              </td>
            </tr>
            <tr v-else-if="hasilData.length === 0">
              <td colspan="9" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data. Klik "Tarik Data" untuk mengambil data dari SIAKAD.
              </td>
            </tr>
            <tr v-else v-for="(item, index) in hasilData" :key="index" class="hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="px-4 py-3 whitespace-nowrap text-gray-900 dark:text-gray-100">
                {{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}
              </td>
              <td class="px-4 py-3 text-gray-900 dark:text-gray-100">
                <div class="font-medium">{{ item.namadosen }}</div>
                <div class="text-xs text-gray-500">{{ item.nipdosen }}</div>
              </td>
              <td class="px-4 py-3 text-gray-900 dark:text-gray-100">
                <div>{{ item.namamk }}</div>
                <div class="text-xs text-gray-500">{{ item.kodemk }}</div>
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center text-gray-900 dark:text-gray-100">
                {{ item.kelasmk }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center text-gray-900 dark:text-gray-100">
                {{ item.jumlahpengisi }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center text-gray-900 dark:text-gray-100">
                {{ item.jumlahmahasiswa }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center text-gray-900 dark:text-gray-100">
                {{ item.procpengisian }}%
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center">
                <span
                  :class="getIkmkdColor(item.rata)"
                  class="px-3 py-1 rounded-full text-sm font-bold"
                >
                  {{ item.rata }}
                </span>
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center text-xs text-gray-900 dark:text-gray-100">
                {{ getKelasType(item.kelas) }}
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
          Total {{ pagination.total }} hasil kuesioner
        </div>
      </div>
    </div>

    <!-- Modal Tarik Data -->
    <div v-if="showTarikModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
          Tarik Data Hasil Kuesioner IKMKD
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
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit *</label>
            <select
              v-model="tarikForm.kodeunit"
              required
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Pilih Unit</option>
              <option v-for="unit in unitList" :key="unit.kodeunit" :value="unit.kodeunit">
                {{ '—'.repeat(unit.level || 0) }} {{ unit.namaunit }}
              </option>
            </select>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Data akan ditarik untuk unit ini dan semua sub-unit di bawahnya</p>
          </div>

          <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-3 mb-4">
            <p class="text-sm text-yellow-800 dark:text-yellow-300">
              <strong>Perhatian:</strong> Proses ini akan menghapus data lama untuk periode dan unit yang dipilih, kemudian menarik data baru dari SIAKAD. Proses mungkin memakan waktu beberapa menit.
            </p>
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
              class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50 flex items-center gap-2"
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
  name: 'QuRekaphasilquesionerList',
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
        idperiode: localStorage.getItem('PERIODEKUESIONERAKAD') || '',
        kodeunit: localStorage.getItem('UNIT') || '',
        kelas: localStorage.getItem('KELAS') || '',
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

        const response = await axios.get('/api/qu-rekaphasilquesioner', { params });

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
        const response = await axios.get('/api/qu-rekaphasilquesioner/periode-list');
        if (response.data.success) {
          this.periodeList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching periode list:', error);
      }
    },
    async fetchUnitList() {
      try {
        const response = await axios.get('/api/qu-rekaphasilquesioner/unit-list');
        if (response.data.success) {
          this.unitList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching unit list:', error);
      }
    },
    applyFilters() {
      localStorage.setItem('PERIODEKUESIONERAKAD', this.filters.idperiode);
      localStorage.setItem('UNIT', this.filters.kodeunit);
      localStorage.setItem('KELAS', this.filters.kelas);
      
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
        const response = await axios.post('/api/qu-rekaphasilquesioner/tarik-data', this.tarikForm);

        if (response.data.success) {
          alert(response.data.message);
          this.closeTarikModal();
          
          this.filters.idperiode = this.tarikForm.idperiode;
          this.filters.kodeunit = this.tarikForm.kodeunit;
          localStorage.setItem('PERIODEKUESIONERAKAD', this.filters.idperiode);
          localStorage.setItem('UNIT', this.filters.kodeunit);
          
          this.fetchData();
        }
      } catch (error) {
        console.error('Error pulling data:', error);
        alert(error.response?.data?.message || 'Gagal menarik data dari SIAKAD');
      } finally {
        this.pulling = false;
      }
    },
    getIkmkdColor(rata) {
      const nilai = parseFloat(rata);
      if (nilai > 3.00) {
        return 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300';
      } else if (nilai >= 2.75) {
        return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300';
      } else {
        return 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300';
      }
    },
    getKelasType(kelas) {
      const kelasMap = {
        '0': 'Tatap Muka',
        '-1': 'Online',
        '-2': 'Supporting',
        '-3': 'Hybrid',
      };
      return kelasMap[kelas] || '-';
    },
  },
};
</script>
