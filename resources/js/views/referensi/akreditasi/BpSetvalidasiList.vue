<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Setting Validasi Borang</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Atur workflow validasi bertahap untuk borang akreditasi</p>
          </div>
        </div>
      </div>

      <!-- Triple Filter -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Periode Akreditasi *</label>
            <select
              v-model="filters.periodebanpt"
              @change="handleFilterChange"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">-- Pilih Periode --</option>
              <option v-for="periode in periodeList" :key="periode.periodebanpt" :value="periode.periodebanpt">
                {{ periode.namaperiodebanpt }}
              </option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Borang *</label>
            <select
              v-model="filters.kodejenisbuku"
              @change="handleFilterChange"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">-- Pilih Jenis Buku --</option>
              <option v-for="buku in jenisBukuList" :key="buku.kodejenisbuku" :value="buku.kodejenisbuku">
                {{ buku.namajenisbuku }}
              </option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hak Akses *</label>
            <select
              v-model="filters.kodeakses"
              @change="handleFilterChange"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">-- Pilih Hak Akses --</option>
              <option value="P">P - Pengisi Borang</option>
              <option value="F">F - Finalisasi Borang</option>
              <option value="V">V - Validasi Borang</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div v-if="!filtersComplete" class="px-6 py-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Pilih Filter</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih periode, jenis borang, dan hak akses untuk melihat data</p>
      </div>

      <div v-else>
        <!-- Table Setting Validasi -->
        <div class="overflow-x-auto p-6">
          <table class="w-full border-collapse border border-gray-300 dark:border-gray-600">
            <thead class="bg-gray-700 dark:bg-gray-900">
              <tr>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-left text-sm font-semibold text-white">No</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-left text-sm font-semibold text-white">Role</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-left text-sm font-semibold text-white">Jenis Validasi</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center text-sm font-semibold text-white">Warna</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center text-sm font-semibold text-white">Urutan</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center text-sm font-semibold text-white">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="loading">
                <td colspan="6" class="border border-gray-300 dark:border-gray-600 px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                  Memuat data...
                </td>
              </tr>
              <tr v-else-if="validasiData.length === 0">
                <td colspan="6" class="border border-gray-300 dark:border-gray-600 px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                  Belum ada setting validasi
                </td>
              </tr>
              <tr v-else v-for="(item, index) in validasiData" :key="`${item.koderole}-${item.kodevalidasi}`" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                  {{ index + 1 }}
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                  {{ item.namarole }}
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                  {{ item.namavalidasi }}
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <div 
                      class="w-6 h-6 rounded border border-gray-300"
                      :style="{ backgroundColor: '#' + (item.color || 'CCCCCC') }"
                    ></div>
                  </div>
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center text-sm text-gray-900 dark:text-gray-100">
                  {{ item.urutan }}
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center">
                  <button
                    @click="confirmDelete(item)"
                    class="inline-flex items-center justify-center w-8 h-8 rounded bg-red-600 text-white hover:bg-red-700"
                    title="Hapus"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </td>
              </tr>
              <!-- Inline Form Row -->
              <tr class="bg-yellow-50 dark:bg-yellow-900/20">
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center text-sm font-medium text-gray-700 dark:text-gray-300">
                  +
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3">
                  <select
                    v-model="inlineForm.koderole"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded focus:ring-2 focus:ring-blue-500 text-sm"
                  >
                    <option value="">-- Pilih Role --</option>
                    <option v-for="role in roleList" :key="role.koderole" :value="role.koderole">
                      {{ role.namarole }}
                    </option>
                  </select>
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3">
                  <select
                    v-model="inlineForm.kodevalidasi"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded focus:ring-2 focus:ring-blue-500 text-sm"
                  >
                    <option value="">-- Pilih Validasi --</option>
                    <option v-for="validasi in validasiList" :key="validasi.kodevalidasi" :value="validasi.kodevalidasi">
                      {{ validasi.namavalidasi }}
                    </option>
                  </select>
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center">
                  <div 
                    v-if="selectedValidasiColor"
                    class="w-6 h-6 rounded border border-gray-300 mx-auto"
                    :style="{ backgroundColor: '#' + selectedValidasiColor }"
                  ></div>
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center">
                  <input
                    v-model.number="inlineForm.urutan"
                    type="number"
                    min="1"
                    class="w-16 px-2 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded text-center focus:ring-2 focus:ring-blue-500 text-sm"
                  />
                </td>
                <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center">
                  <button
                    @click="submitInlineForm"
                    :disabled="!inlineForm.koderole || !inlineForm.kodevalidasi || submitting"
                    class="inline-flex items-center justify-center w-8 h-8 rounded bg-green-600 text-white hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
                    title="Simpan"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Tabel Urutan (untuk F & V) -->
        <div v-if="showUrutanTable" class="px-6 pb-6">
          <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
            <div class="mb-4">
              <p class="text-sm text-orange-600 dark:text-orange-400 font-medium text-center">
                .:: Silahkan diisi urutan validasinya
              </p>
            </div>
            <div class="flex items-center justify-between mb-4">
              <h4 class="text-md font-semibold text-gray-900 dark:text-white">Urutan Validasi</h4>
              <button
                @click="saveUrutan"
                :disabled="savingUrutan"
                class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ savingUrutan ? 'Menyimpan...' : 'Simpan Urutan' }}
              </button>
            </div>
            <table class="w-full border-collapse border border-gray-300 dark:border-gray-600">
              <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                  <th class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">Role</th>
                  <th class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-300">Urutan</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in urutanData" :key="item.koderole" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                  <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                    {{ item.namarole }}
                  </td>
                  <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-center">
                    <input
                      v-model.number="item.urutan"
                      type="number"
                      min="1"
                      class="w-20 px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded text-center focus:ring-2 focus:ring-blue-500"
                    />
                  </td>
                </tr>
              </tbody>
            </table>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
              * Urutan menentukan tahapan workflow. Urutan 1 = tahap pertama, 2 = tahap kedua, dst.
            </p>
          </div>
        </div>
      </div>
    </div>


  </MainLayout>
</template>

<script>
import axios from 'axios';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
  name: 'BpSetvalidasiList',
  components: {
    MainLayout,
  },
  data() {
    return {
      periodeList: [],
      jenisBukuList: [],
      roleList: [],
      validasiList: [],
      validasiData: [],
      urutanData: [],
      loading: false,
      savingUrutan: false,
      filters: {
        periodebanpt: '',
        kodejenisbuku: '',
        kodeakses: '',
      },
      submitting: false,
      inlineForm: {
        koderole: '',
        kodevalidasi: '',
        urutan: 1,
      },
    };
  },
  computed: {
    filtersComplete() {
      return this.filters.periodebanpt && this.filters.kodejenisbuku && this.filters.kodeakses;
    },
    showUrutanTable() {
      return this.filtersComplete && (this.filters.kodeakses === 'F' || this.filters.kodeakses === 'V') && this.urutanData.length > 0;
    },
    selectedValidasiColor() {
      if (!this.inlineForm.kodevalidasi) return null;
      const validasi = this.validasiList.find(v => v.kodevalidasi === this.inlineForm.kodevalidasi);
      return validasi ? validasi.color : null;
    },
  },
  mounted() {
    this.fetchPeriodeList();
    this.fetchJenisBukuList();
  },
  methods: {
    async fetchPeriodeList() {
      try {
        const response = await axios.get('/api/bp-setvalidasi/periode-list');
        if (response.data.success) {
          this.periodeList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching periode list:', error);
      }
    },
    async fetchJenisBukuList() {
      try {
        const response = await axios.get('/api/bp-setvalidasi/jenisbuku-list');
        if (response.data.success) {
          this.jenisBukuList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching jenis buku list:', error);
      }
    },
    async handleFilterChange() {
      if (this.filtersComplete) {
        this.resetInlineForm();
        await this.fetchData();
        await this.fetchRoleList();
        await this.fetchValidasiList();
        await this.fetchUrutanData();
      }
    },
    resetInlineForm() {
      this.inlineForm = {
        koderole: '',
        kodevalidasi: '',
        urutan: 1,
      };
    },
    async fetchData() {
      this.loading = true;
      try {
        const response = await axios.get('/api/bp-setvalidasi', {
          params: this.filters,
        });

        if (response.data.success) {
          this.validasiData = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching data:', error);
        alert('Gagal memuat data');
      } finally {
        this.loading = false;
      }
    },
    async fetchRoleList() {
      try {
        const response = await axios.get('/api/bp-setvalidasi/role-borang', {
          params: this.filters,
        });
        if (response.data.success) {
          this.roleList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching role list:', error);
      }
    },
    async fetchValidasiList() {
      try {
        const response = await axios.get('/api/bp-setvalidasi/validasi-by-akses', {
          params: { kodeakses: this.filters.kodeakses },
        });
        if (response.data.success) {
          this.validasiList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching validasi list:', error);
      }
    },
    async fetchUrutanData() {
      if (this.filters.kodeakses === 'F' || this.filters.kodeakses === 'V') {
        try {
          const response = await axios.get('/api/bp-setvalidasi/urutan-data', {
            params: this.filters,
          });
          if (response.data.success) {
            this.urutanData = response.data.data;
          }
        } catch (error) {
          console.error('Error fetching urutan data:', error);
        }
      } else {
        this.urutanData = [];
      }
    },

    async confirmDelete(item) {
      if (confirm(`Apakah Anda yakin ingin menghapus setting validasi "${item.namarole} - ${item.namavalidasi}"?`)) {
        try {
          const response = await axios.delete('/api/bp-setvalidasi', {
            params: {
              periodebanpt: item.periodebanpt,
              kodejenisbuku: item.kodejenisbuku,
              kodeakses: item.kodeakses,
              koderole: item.koderole,
              kodevalidasi: item.kodevalidasi,
            },
          });
          if (response.data.success) {
            alert(response.data.message);
            await this.fetchData();
            await this.fetchUrutanData();
          }
        } catch (error) {
          console.error('Error deleting data:', error);
          alert(error.response?.data?.message || 'Gagal menghapus data');
        }
      }
    },
    async submitInlineForm() {
      if (!this.inlineForm.koderole || !this.inlineForm.kodevalidasi) {
        alert('Role dan Jenis Validasi harus dipilih');
        return;
      }

      this.submitting = true;
      try {
        const response = await axios.post('/api/bp-setvalidasi', {
          periodebanpt: this.filters.periodebanpt,
          kodejenisbuku: this.filters.kodejenisbuku,
          kodeakses: this.filters.kodeakses,
          koderole: this.inlineForm.koderole,
          kodevalidasi: this.inlineForm.kodevalidasi,
          urutan: this.inlineForm.urutan,
        });

        if (response.data.success) {
          alert(response.data.message);
          this.resetInlineForm();
          await this.fetchData();
          await this.fetchUrutanData();
        }
      } catch (error) {
        console.error('Error submitting inline form:', error);
        alert(error.response?.data?.message || 'Gagal menyimpan data');
      } finally {
        this.submitting = false;
      }
    },
    async saveUrutan() {
      if (confirm('Apakah Anda yakin ingin menyimpan urutan workflow ini?')) {
        this.savingUrutan = true;
        try {
          const urutanData = {};
          this.urutanData.forEach(item => {
            urutanData[item.koderole] = item.urutan;
          });

          const response = await axios.post('/api/bp-setvalidasi/save-urutan', {
            periodebanpt: this.filters.periodebanpt,
            kodejenisbuku: this.filters.kodejenisbuku,
            kodeakses: this.filters.kodeakses,
            urutan_data: urutanData,
          });

          if (response.data.success) {
            alert(response.data.message);
            await this.fetchData();
          }
        } catch (error) {
          console.error('Error saving urutan:', error);
          alert(error.response?.data?.message || 'Gagal menyimpan urutan');
        } finally {
          this.savingUrutan = false;
        }
      }
    },
  },
};
</script>
