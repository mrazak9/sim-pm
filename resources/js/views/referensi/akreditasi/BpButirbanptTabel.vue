<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <button @click="$router.back()" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 mb-2 flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              Kembali
            </button>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Struktur Tabel: {{ butirNama }}</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">No. Butir: {{ nobutir }} | Kode: {{ kodebanpt }}</p>
          </div>
          <button
            @click="openCreateModal"
            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kolom
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-700 dark:bg-gray-900">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">No</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">Urutan</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">Nama Kolom</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-white">Sub-Kolom</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-white">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Memuat data...</td>
            </tr>
            <tr v-else-if="tabelData.length === 0">
              <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Belum ada kolom</td>
            </tr>
            <template v-else v-for="(item, index) in tabelData" :key="item.nobutirtbl">
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ index + 1 }}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ item.kodeurutan }}</td>
                <td class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ item.namakolom }}</td>
                <td class="px-4 py-3 whitespace-nowrap text-center text-sm">
                  <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                    {{ item.details ? item.details.length : 0 }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-center">
                  <button @click="openDetailModal(item)" class="inline-flex items-center justify-center w-8 h-8 rounded bg-cyan-500 hover:bg-cyan-600 text-white mr-2" title="Kelola Sub-Kolom">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                  </button>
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
            </template>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal Create/Edit Kolom -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
          {{ isEdit ? 'Edit' : 'Tambah' }} Kolom
        </h2>
        <form @submit.prevent="submitForm">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Urutan *</label>
            <input v-model="form.kodeurutan" type="number" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg" />
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Kolom *</label>
            <input v-model="form.namakolom" type="text" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg" />
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" @click="closeModal" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white">Batal</button>
            <button type="submit" :disabled="submitting" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
              {{ submitting ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Detail Sub-Kolom -->
    <div v-if="showDetailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
          Sub-Kolom: {{ selectedKolom?.namakolom }}
        </h2>
        <button @click="openAddDetailModal" class="mb-4 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">+ Tambah Sub-Kolom</button>
        
        <table class="w-full mb-4">
          <thead class="bg-gray-100 dark:bg-gray-700">
            <tr>
              <th class="px-4 py-2 text-left text-sm">Urutan</th>
              <th class="px-4 py-2 text-left text-sm">Nama Sub-Kolom</th>
              <th class="px-4 py-2 text-center text-sm">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="!selectedKolom?.details || selectedKolom.details.length === 0">
              <td colspan="3" class="px-4 py-3 text-center text-gray-500">Belum ada sub-kolom</td>
            </tr>
            <tr v-else v-for="detail in selectedKolom.details" :key="detail.nobutirtbldet" class="border-b dark:border-gray-700">
              <td class="px-4 py-2">{{ detail.kodeurutan }}</td>
              <td class="px-4 py-2">{{ detail.namakolomdet }}</td>
              <td class="px-4 py-2 text-center">
                <button @click="editDetail(detail)" class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                <button @click="deleteDetail(detail)" class="text-red-600 hover:text-red-800">Hapus</button>
              </td>
            </tr>
          </tbody>
        </table>
        
        <button @click="closeDetailModal" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white">Tutup</button>
      </div>
    </div>

    <!-- Modal Add/Edit Detail -->
    <div v-if="showDetailFormModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[60] p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">{{ isEditDetail ? 'Edit' : 'Tambah' }} Sub-Kolom</h2>
        <form @submit.prevent="submitDetailForm">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Urutan *</label>
            <input v-model="detailForm.kodeurutan" type="number" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg" />
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Sub-Kolom *</label>
            <input v-model="detailForm.namakolomdet" type="text" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg" />
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" @click="closeDetailFormModal" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white">Batal</button>
            <button type="submit" :disabled="submittingDetail" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
              {{ submittingDetail ? 'Menyimpan...' : 'Simpan' }}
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
  name: 'BpButirbanptTabel',
  components: { MainLayout },
  data() {
    return {
      nobutir: this.$route.params.nobutir,
      kodebanpt: this.$route.params.kodebanpt,
      butirNama: this.$route.query.nama || '',
      tabelData: [],
      loading: false,
      showModal: false,
      showDetailModal: false,
      showDetailFormModal: false,
      isEdit: false,
      isEditDetail: false,
      submitting: false,
      submittingDetail: false,
      selectedKolom: null,
      form: { nobutirtbl: '', kodeurutan: '', namakolom: '' },
      detailForm: { nobutirtbldet: '', kodeurutan: '', namakolomdet: '' },
    };
  },
  mounted() {
    this.fetchData();
  },
  methods: {
    async fetchData() {
      this.loading = true;
      try {
        const response = await axios.get(`/api/bp-butirbanpt-tabel/${this.nobutir}/${this.kodebanpt}`);
        if (response.data.success) {
          this.tabelData = response.data.data;
        }
      } catch (error) {
        console.error('Error:', error);
        alert('Gagal memuat data');
      } finally {
        this.loading = false;
      }
    },
    openCreateModal() {
      this.isEdit = false;
      this.form = { nobutirtbl: '', kodeurutan: '', namakolom: '' };
      this.showModal = true;
    },
    openEditModal(item) {
      this.isEdit = true;
      this.form = { ...item };
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
      this.form = { nobutirtbl: '', kodeurutan: '', namakolom: '' };
    },
    async submitForm() {
      this.submitting = true;
      try {
        const data = { ...this.form, nobutir: this.nobutir, kodebanpt: this.kodebanpt };
        const response = this.isEdit
          ? await axios.put(`/api/bp-butirbanpt-tabel/${this.form.nobutirtbl}`, data)
          : await axios.post('/api/bp-butirbanpt-tabel', data);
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
      if (confirm(`Hapus kolom "${item.namakolom}"?`)) {
        try {
          const response = await axios.delete(`/api/bp-butirbanpt-tabel/${item.nobutirtbl}`);
          if (response.data.success) {
            alert(response.data.message);
            this.fetchData();
          }
        } catch (error) {
          alert('Gagal menghapus');
        }
      }
    },
    openDetailModal(item) {
      this.selectedKolom = item;
      this.showDetailModal = true;
    },
    closeDetailModal() {
      this.showDetailModal = false;
      this.selectedKolom = null;
    },
    openAddDetailModal() {
      this.isEditDetail = false;
      this.detailForm = { nobutirtbldet: '', kodeurutan: '', namakolomdet: '' };
      this.showDetailFormModal = true;
    },
    editDetail(detail) {
      this.isEditDetail = true;
      this.detailForm = { ...detail };
      this.showDetailFormModal = true;
    },
    closeDetailFormModal() {
      this.showDetailFormModal = false;
      this.detailForm = { nobutirtbldet: '', kodeurutan: '', namakolomdet: '' };
    },
    async submitDetailForm() {
      this.submittingDetail = true;
      try {
        const data = { ...this.detailForm, nobutirtbl: this.selectedKolom.nobutirtbl };
        const response = this.isEditDetail
          ? await axios.put(`/api/bp-butirbanpt-tabel-detail/${this.detailForm.nobutirtbldet}`, data)
          : await axios.post('/api/bp-butirbanpt-tabel-detail', data);
        if (response.data.success) {
          alert(response.data.message);
          this.closeDetailFormModal();
          this.fetchData();
          // Refresh selected kolom
          const updated = this.tabelData.find(k => k.nobutirtbl === this.selectedKolom.nobutirtbl);
          if (updated) this.selectedKolom = updated;
        }
      } catch (error) {
        alert(error.response?.data?.message || 'Gagal menyimpan');
      } finally {
        this.submittingDetail = false;
      }
    },
    async deleteDetail(detail) {
      if (confirm(`Hapus sub-kolom "${detail.namakolomdet}"?`)) {
        try {
          const response = await axios.delete(`/api/bp-butirbanpt-tabel-detail/${detail.nobutirtbldet}`);
          if (response.data.success) {
            alert(response.data.message);
            this.fetchData();
            const updated = this.tabelData.find(k => k.nobutirtbl === this.selectedKolom.nobutirtbl);
            if (updated) this.selectedKolom = updated;
          }
        } catch (error) {
          alert('Gagal menghapus');
        }
      }
    },
  },
};
</script>
