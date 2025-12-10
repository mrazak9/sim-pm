<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Periode Kuesioner Akademik</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola periode kuesioner dari sistem akademik</p>
          </div>
          <div class="flex gap-2">
            <button
              @click="tarikData"
              :disabled="pulling"
              class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
            >
              <svg class="h-5 w-5" :class="{ 'animate-spin': pulling }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              {{ pulling ? 'Menarik Data...' : 'Tarik Data' }}
            </button>
            <button
              @click="openCreateModal"
              class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              Tambah Periode
            </button>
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
            Klik tombol <strong>"Tarik Data"</strong> untuk mengambil data periode dari sistem akademik secara otomatis
          </p>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">No</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">ID Periode</th>
              <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Nama Periode</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="3" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="periodeData.length === 0">
              <td colspan="3" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data. Klik "Tarik Data" untuk mengambil data dari sistem akademik.
              </td>
            </tr>
            <tr v-else v-for="(item, index) in periodeData" :key="item.idperiode" class="hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                {{ index + 1 }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                {{ item.idperiode }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                {{ item.namaperiode }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer Info -->
      <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="text-sm text-gray-700 dark:text-gray-300">
          Total {{ periodeData.length }} periode
        </div>
      </div>
    </div>

    <!-- Modal Create -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
          Tambah Periode Kuesioner
        </h2>
        <form @submit.prevent="submitForm">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ID Periode *</label>
            <input
              v-model="form.idperiode"
              type="text"
              required
              maxlength="10"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Contoh: 20241"
            />
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Format: YYYYS (Tahun + Semester)</p>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Periode *</label>
            <input
              v-model="form.namaperiode"
              type="text"
              required
              maxlength="100"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Contoh: Ganjil 2024/2025"
            />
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
  name: 'QuPeriodeakadList',
  components: {
    MainLayout,
  },
  data() {
    return {
      periodeData: [],
      loading: false,
      pulling: false,
      showModal: false,
      submitting: false,
      form: {
        idperiode: '',
        namaperiode: '',
      },
    };
  },
  mounted() {
    this.fetchData();
  },
  methods: {
    async fetchData() {
      this.loading = true;
      try {
        const response = await axios.get('/api/qu-periodeakad');

        if (response.data.success) {
          this.periodeData = response.data.data;
        }
      } catch (error) {
        console.error('Error fetching data:', error);
        alert('Gagal memuat data');
      } finally {
        this.loading = false;
      }
    },
    async tarikData() {
      if (confirm('Apakah Anda yakin ingin menarik data periode dari sistem akademik?')) {
        this.pulling = true;
        try {
          const response = await axios.post('/api/qu-periodeakad/tarik-data');

          if (response.data.success) {
            alert(response.data.message);
            await this.fetchData();
          }
        } catch (error) {
          console.error('Error pulling data:', error);
          alert(error.response?.data?.message || 'Gagal menarik data dari sistem akademik');
        } finally {
          this.pulling = false;
        }
      }
    },
    openCreateModal() {
      this.form = {
        idperiode: '',
        namaperiode: '',
      };
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
      this.form = {
        idperiode: '',
        namaperiode: '',
      };
    },
    async submitForm() {
      this.submitting = true;
      try {
        const response = await axios.post('/api/qu-periodeakad', this.form);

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
  },
};
</script>
