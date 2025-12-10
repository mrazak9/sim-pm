<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div>
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Setting Hak Akses Borang Akreditasi</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Atur hak akses pengisian, finalisasi, dan validasi per jenis buku berdasarkan periode akreditasi</p>
        </div>
      </div>

      <!-- Filter Periode -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
        <div class="flex items-center gap-4">
          <label class="text-sm font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">
            Periode Akreditasi :
          </label>
          <select
            v-model="selectedPeriode"
            @change="handlePeriodeChange"
            class="px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded focus:ring-2 focus:ring-blue-500"
            style="min-width: 250px;"
          >
            <option value="">-- Pilih Periode --</option>
            <option v-for="periode in periodeList" :key="periode.periodebanpt" :value="periode.periodebanpt">
              {{ periode.namaperiodebanpt }}
            </option>
          </select>
          <button
            @click="saveHakAkses"
            :disabled="saving || !selectedPeriode"
            class="inline-flex items-center gap-2 rounded bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ saving ? 'Menyimpan...' : 'Simpan' }}
          </button>
        </div>
      </div>

      <!-- Matrix Table -->
      <div class="overflow-x-auto p-6" v-if="selectedPeriode">
        <div class="mb-4 text-center">
          <p class="text-sm text-orange-600 dark:text-orange-400 font-medium">
            Silahkan isi juga yang Validasi dan Setelah Selesai Klik Tombol Simpan
          </p>
        </div>

        <table class="w-full border-collapse border border-gray-400 dark:border-gray-600 bg-white dark:bg-gray-800">
          <thead>
            <tr class="bg-gray-700 dark:bg-gray-900">
              <th class="border border-gray-400 dark:border-gray-600 px-4 py-3 text-center text-sm font-semibold text-white" style="width: 150px;">
                Jenis Buku
              </th>
              <th class="border border-gray-400 dark:border-gray-600 px-4 py-3 text-center text-sm font-semibold text-white">
                Hak Akses Pengisi
              </th>
              <th class="border border-gray-400 dark:border-gray-600 px-4 py-3 text-center text-sm font-semibold text-white">
                Hak Akses Finalisasi
              </th>
              <th class="border border-gray-400 dark:border-gray-600 px-4 py-3 text-center text-sm font-semibold text-white">
                Hak Akses Validasi
              </th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="4" class="border border-gray-400 dark:border-gray-600 px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="jenisBukuList.length === 0">
              <td colspan="4" class="border border-gray-400 dark:border-gray-600 px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data jenis buku
              </td>
            </tr>
            <tr v-else v-for="buku in jenisBukuList" :key="buku.kodejenisbuku" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
              <td class="border border-gray-400 dark:border-gray-600 px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-800">
                {{ buku.namajenisbuku }}
              </td>
              <!-- Pengisi -->
              <td class="border border-gray-400 dark:border-gray-600 px-4 py-3">
                <div class="grid grid-cols-2 gap-2">
                  <label v-for="role in roleList" :key="`P-${buku.kodejenisbuku}-${role.koderole}`" class="flex items-center gap-2 cursor-pointer">
                    <input
                      type="checkbox"
                      :value="`${buku.kodejenisbuku}|${role.koderole}`"
                      v-model="hakAkses.pengisi"
                      @change="cekPengisian(buku.kodejenisbuku, role.koderole)"
                      class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                    />
                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ role.namarole }}</span>
                  </label>
                </div>
              </td>
              <!-- Finalisasi -->
              <td class="border border-gray-400 dark:border-gray-600 px-4 py-3">
                <div class="grid grid-cols-2 gap-2">
                  <label v-for="role in roleList" :key="`F-${buku.kodejenisbuku}-${role.koderole}`" class="flex items-center gap-2 cursor-pointer">
                    <input
                      type="checkbox"
                      :value="`${buku.kodejenisbuku}|${role.koderole}`"
                      v-model="hakAkses.finalisasi"
                      @change="cekFinalisasi(buku.kodejenisbuku, role.koderole)"
                      class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500"
                    />
                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ role.namarole }}</span>
                  </label>
                </div>
              </td>
              <!-- Validasi -->
              <td class="border border-gray-400 dark:border-gray-600 px-4 py-3">
                <div class="grid grid-cols-2 gap-2">
                  <label v-for="role in roleList" :key="`V-${buku.kodejenisbuku}-${role.koderole}`" class="flex items-center gap-2 cursor-pointer">
                    <input
                      type="checkbox"
                      :value="`${buku.kodejenisbuku}|${role.koderole}`"
                      v-model="hakAkses.validasi"
                      class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
                    />
                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ role.namarole }}</span>
                  </label>
                </div>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Info -->
        <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
          <div class="flex gap-2">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-blue-800 dark:text-blue-300">
              <p class="font-semibold mb-1">Catatan Penting:</p>
              <ul class="list-disc list-inside space-y-1">
                <li>Jika checkbox <strong>Finalisasi</strong> dicentang, maka checkbox <strong>Pengisi</strong> untuk role yang sama akan otomatis dicentang</li>
                <li>Jika checkbox <strong>Pengisi</strong> dihapus, maka checkbox <strong>Finalisasi</strong> untuk role yang sama akan otomatis dihapus</li>
                <li>User yang bisa finalisasi harus bisa mengisi terlebih dahulu</li>
                <li>Setting ini berlaku untuk periode akreditasi yang dipilih</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="px-6 py-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Pilih Periode Akreditasi</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih periode akreditasi untuk mengatur hak akses</p>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import axios from 'axios';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
  name: 'BpSethakaksesList',
  components: {
    MainLayout,
  },
  data() {
    return {
      periodeList: [],
      jenisBukuList: [],
      roleList: [],
      selectedPeriode: '',
      loading: false,
      saving: false,
      hakAkses: {
        pengisi: [],
        finalisasi: [],
        validasi: [],
      },
    };
  },
  mounted() {
    this.fetchPeriodeList();
    this.fetchJenisBukuList();
    this.fetchRoleList();
  },
  methods: {
    async fetchPeriodeList() {
      try {
        const response = await axios.get('/api/bp-sethakakses/periode-list');
        if (response.data.success) {
          this.periodeList = response.data.data;
          if (this.periodeList.length > 0) {
            this.selectedPeriode = this.periodeList[0].periodebanpt;
            this.fetchHakAkses();
          }
        }
      } catch (error) {
        console.error('Error fetching periode list:', error);
      }
    },
    async fetchJenisBukuList() {
      try {
        const response = await axios.get('/api/bp-sethakakses/jenisbuku-list');
        if (response.data.success) {
          this.jenisBukuList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching jenis buku list:', error);
      }
    },
    async fetchRoleList() {
      try {
        const response = await axios.get('/api/bp-sethakakses/role-list');
        if (response.data.success) {
          this.roleList = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching role list:', error);
      }
    },
    async fetchHakAkses() {
      if (!this.selectedPeriode) return;

      this.loading = true;
      try {
        const response = await axios.get('/api/bp-sethakakses', {
          params: {
            periodebanpt: this.selectedPeriode,
          },
        });

        if (response.data.success) {
          const data = response.data.data;
          
          // Reset arrays
          this.hakAkses = {
            pengisi: [],
            finalisasi: [],
            validasi: [],
          };

          // Populate arrays from database
          data.forEach(item => {
            const key = `${item.kodejenisbuku}|${item.koderole}`;
            if (item.kodeakses === 'P') {
              this.hakAkses.pengisi.push(key);
            } else if (item.kodeakses === 'F') {
              this.hakAkses.finalisasi.push(key);
            } else if (item.kodeakses === 'V') {
              this.hakAkses.validasi.push(key);
            }
          });
        }
      } catch (error) {
        console.error('Error fetching hak akses:', error);
        alert('Gagal memuat data hak akses');
      } finally {
        this.loading = false;
      }
    },
    handlePeriodeChange() {
      if (this.selectedPeriode) {
        this.fetchHakAkses();
      }
    },
    cekFinalisasi(kodejenisbuku, koderole) {
      const key = `${kodejenisbuku}|${koderole}`;
      
      // Jika finalisasi dicentang, otomatis centang pengisi
      if (this.hakAkses.finalisasi.includes(key)) {
        if (!this.hakAkses.pengisi.includes(key)) {
          this.hakAkses.pengisi.push(key);
        }
      }
    },
    cekPengisian(kodejenisbuku, koderole) {
      const key = `${kodejenisbuku}|${koderole}`;
      
      // Jika pengisi dihapus, otomatis hapus finalisasi
      if (!this.hakAkses.pengisi.includes(key)) {
        const finalisasiIndex = this.hakAkses.finalisasi.indexOf(key);
        if (finalisasiIndex > -1) {
          this.hakAkses.finalisasi.splice(finalisasiIndex, 1);
        }
      }
    },
    async saveHakAkses() {
      if (!this.selectedPeriode) {
        alert('Pilih periode terlebih dahulu');
        return;
      }

      if (confirm('Apakah Anda yakin ingin menyimpan setting hak akses ini?')) {
        this.saving = true;
        try {
          const response = await axios.post('/api/bp-sethakakses/save', {
            periodebanpt: this.selectedPeriode,
            pengisi: this.hakAkses.pengisi,
            finalisasi: this.hakAkses.finalisasi,
            validasi: this.hakAkses.validasi,
          });

          if (response.data.success) {
            alert(response.data.message);
            this.fetchHakAkses();
          }
        } catch (error) {
          console.error('Error saving hak akses:', error);
          alert(error.response?.data?.message || 'Gagal menyimpan data');
        } finally {
          this.saving = false;
        }
      }
    },
  },
};
</script>
