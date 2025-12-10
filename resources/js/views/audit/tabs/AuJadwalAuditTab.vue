<template>
  <div>
    <div class="mb-4 flex items-center justify-between">
      <h6 class="text-base font-semibold text-gray-900 dark:text-white">Perencanaan Audit</h6>
      <div class="flex gap-2">
        <button @click="openModal()"
          class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
          <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Data
        </button>
        <button @click="confirmDeleteSelected" :disabled="selectedItems.length === 0"
          class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">
          <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
          Hapus ({{ selectedItems.length }})
        </button>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <svg class="h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor"
          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
        </path>
      </svg>
      <span class="ml-2 text-gray-600 dark:text-gray-400">Memuat data...</span>
    </div>

    <!-- Empty State -->
    <div v-else-if="jadwalList.length === 0"
      class="rounded-lg border-2 border-dashed border-gray-300 p-12 text-center dark:border-gray-600">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Belum ada jadwal audit</h3>
      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Klik "Tambah Data" untuk menambahkan jadwal baru.</p>
    </div>

    <!-- Table -->
    <div v-else class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
          <thead class="bg-gray-50 dark:bg-gray-800">
            <tr>
              <th class="w-10 px-3 py-3 text-center">
                <input type="checkbox" @change="toggleSelectAll"
                  :checked="selectedItems.length === jadwalList.length && jadwalList.length > 0"
                  class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
              </th>
              <th
                class="w-12 px-3 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                No</th>
              <th
                class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Tanggal</th>
              <th
                class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Waktu</th>
              <th
                class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Kegiatan</th>
              <th
                class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Tipe Audit</th>
              <th
                class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                PJ</th>
              <th
                class="w-24 px-3 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-900">
            <tr v-for="(item, index) in jadwalList" :key="item.kodejadwalaudit"
              class="hover:bg-gray-50 dark:hover:bg-gray-800">
              <td class="px-3 py-3 text-center">
                <input type="checkbox" :value="item.kodejadwalaudit" v-model="selectedItems"
                  class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
              </td>
              <td class="px-3 py-3 text-center">
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ index + 1 }}</span>
              </td>
              <td class="px-3 py-3">
                <div class="text-sm text-gray-900 dark:text-white">{{ formatDate(item.tanggalmulai) }}</div>
                <div v-if="item.tanggalselesai && item.tanggalselesai !== item.tanggalmulai"
                  class="text-xs text-gray-500">
                  s/d {{ formatDate(item.tanggalselesai) }}
                </div>
              </td>
              <td class="px-3 py-3">
                <span class="text-sm text-gray-600 dark:text-gray-400">{{ item.waktuaudit || '-' }}</span>
              </td>
              <td class="px-3 py-3">
                <p class="text-sm text-gray-900 dark:text-white">{{ item.kegiatan }}</p>
                <p v-if="item.lingkupaudit" class="text-xs text-gray-500 dark:text-gray-400">{{ item.lingkupaudit }}</p>
              </td>
              <td class="px-3 py-3">
                <span v-if="item.tipeaudit"
                  class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-800 dark:bg-blue-800 dark:text-blue-100">
                  {{ item.tipeaudit }}
                </span>
                <span v-else class="text-gray-400">-</span>
              </td>
              <td class="px-3 py-3">
                <span class="text-sm text-gray-600 dark:text-gray-400">{{ item.pj || '-' }}</span>
              </td>
              <td class="px-3 py-3 text-center">
                <div class="flex items-center justify-center gap-1">
                  <button @click="openModal(item)"
                    class="rounded p-1.5 text-amber-600 hover:bg-amber-100 dark:hover:bg-amber-900/30" title="Edit">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex min-h-screen items-center justify-center px-4 py-6">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal"></div>

        <!-- Modal Content -->
        <div class="relative w-full max-w-2xl transform rounded-lg bg-white shadow-xl transition-all dark:bg-gray-800">
          <!-- Header -->
          <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
              {{ isEdit ? 'Edit' : 'Tambah' }} Jadwal Audit
            </h3>
            <button @click="closeModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Body -->
          <div class="max-h-[70vh] overflow-y-auto px-6 py-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
              <!-- Tanggal Mulai -->
              <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Tanggal Mulai <span class="text-red-500">*</span>
                </label>
                <input v-model="form.tanggalmulai" type="date"
                  :class="['w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2', errors.tanggalmulai ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white']" />
                <p v-if="errors.tanggalmulai" class="mt-1 text-xs text-red-600">{{ errors.tanggalmulai }}</p>
              </div>

              <!-- Tanggal Selesai -->
              <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Tanggal Selesai
                </label>
                <input v-model="form.tanggalselesai" type="date"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
              </div>

              <!-- Waktu Audit -->
              <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Waktu Audit
                </label>
                <input v-model="form.waktuaudit" type="text" placeholder="Contoh: 08:00 - 12:00"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
              </div>

              <!-- Tipe Audit -->
              <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Tipe Audit
                </label>
                <select v-model="form.tipeaudit"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                  <option value="">Pilih Tipe</option>
                  <option value="Internal">Internal</option>
                  <option value="Eksternal">Eksternal</option>
                  <option value="Surveillance">Surveillance</option>
                  <option value="Sertifikasi">Sertifikasi</option>
                </select>
              </div>

              <!-- Kegiatan -->
              <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Kegiatan <span class="text-red-500">*</span>
                </label>
                <textarea v-model="form.kegiatan" rows="2" placeholder="Deskripsi kegiatan audit"
                  :class="['w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2', errors.kegiatan ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white']"></textarea>
                <p v-if="errors.kegiatan" class="mt-1 text-xs text-red-600">{{ errors.kegiatan }}</p>
              </div>

              <!-- Standar Audit -->
              <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Standar Audit
                </label>
                <input v-model="form.standaraudit" type="text" placeholder="Contoh: ISO 9001:2015"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
              </div>

              <!-- Lingkup Audit -->
              <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Lingkup Audit
                </label>
                <input v-model="form.lingkupaudit" type="text" placeholder="Lingkup audit"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
              </div>

              <!-- Audit -->
              <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Auditor
                </label>
                <input v-model="form.audit" type="text" placeholder="Nama auditor"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
              </div>

              <!-- PJ -->
              <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Penanggung Jawab
                </label>
                <input v-model="form.pj" type="text" placeholder="Nama penanggung jawab"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
              </div>
            </div>
          </div>

          <!-- Footer -->
          <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
            <button @click="closeModal"
              class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
              Batal
            </button>
            <button @click="saveData" :disabled="saving"
              class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
              <svg v-if="saving" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
              </svg>
              {{ saving ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
  name: 'AuJadwalAuditTab',
  props: {
    kodelap: {
      type: String,
      required: true,
    },
  },
  data() {
    return {
      jadwalList: [],
      selectedItems: [],
      showModal: false,
      isEdit: false,
      editId: null,
      form: {
        tanggalmulai: '',
        tanggalselesai: '',
        waktuaudit: '',
        kegiatan: '',
        pj: '',
        audit: '',
        tipeaudit: '',
        standaraudit: '',
        lingkupaudit: '',
      },
      errors: {},
      loading: false,
      saving: false,
    };
  },
  mounted() {
    if (this.kodelap) {
      this.fetchJadwal();
    }
  },
  watch: {
    kodelap: {
      handler(newVal) {
        if (newVal) {
          this.fetchJadwal();
        }
      },
      immediate: true,
    },
  },
  methods: {
    async fetchJadwal() {
      if (!this.kodelap) return;

      this.loading = true;
      try {
        const response = await axios.get(`/api/au-laporan-audit/${this.kodelap}/jadwal-audit`);
        this.jadwalList = response.data.data || response.data;
      } catch (error) {
        console.error('Error fetching jadwal:', error);
        if (error.response?.status !== 404) {
          Swal.fire('Error', 'Gagal mengambil data jadwal audit', 'error');
        }
      } finally {
        this.loading = false;
      }
    },
    openModal(item = null) {
      this.errors = {};
      if (item) {
        this.isEdit = true;
        this.editId = item.kodejadwalaudit;
        this.form = {
          tanggalmulai: item.tanggalmulai || '',
          tanggalselesai: item.tanggalselesai || '',
          waktuaudit: item.waktuaudit || '',
          kegiatan: item.kegiatan || '',
          pj: item.pj || '',
          audit: item.audit || '',
          tipeaudit: item.tipeaudit || '',
          standaraudit: item.standaraudit || '',
          lingkupaudit: item.lingkupaudit || '',
        };
      } else {
        this.isEdit = false;
        this.editId = null;
        this.form = {
          tanggalmulai: '',
          tanggalselesai: '',
          waktuaudit: '',
          kegiatan: '',
          pj: '',
          audit: '',
          tipeaudit: '',
          standaraudit: '',
          lingkupaudit: '',
        };
      }
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
      this.isEdit = false;
      this.editId = null;
      this.errors = {};
    },
    async saveData() {
      this.errors = {};

      if (!this.form.tanggalmulai) {
        this.errors.tanggalmulai = 'Tanggal mulai harus diisi';
        return;
      }
      if (!this.form.kegiatan || this.form.kegiatan.trim() === '') {
        this.errors.kegiatan = 'Kegiatan harus diisi';
        return;
      }

      this.saving = true;
      try {
        if (this.isEdit) {
          await axios.put(`/api/au-jadwal-audit/${this.editId}`, this.form);
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Jadwal audit berhasil diupdate',
            timer: 1500,
            showConfirmButton: false,
          });
        } else {
          await axios.post(`/api/au-laporan-audit/${this.kodelap}/jadwal-audit`, this.form);
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Jadwal audit berhasil ditambahkan',
            timer: 1500,
            showConfirmButton: false,
          });
        }

        this.closeModal();
        this.fetchJadwal();
      } catch (error) {
        console.error('Error saving jadwal:', error);
        if (error.response?.status === 422) {
          this.errors = error.response.data.errors || {};
        } else {
          Swal.fire('Error', error.response?.data?.message || 'Gagal menyimpan data', 'error');
        }
      } finally {
        this.saving = false;
      }
    },
    toggleSelectAll(event) {
      if (event.target.checked) {
        this.selectedItems = this.jadwalList.map(item => item.kodejadwalaudit);
      } else {
        this.selectedItems = [];
      }
    },
    confirmDeleteSelected() {
      if (this.selectedItems.length === 0) {
        Swal.fire('Peringatan', 'Pilih data yang akan dihapus', 'warning');
        return;
      }

      Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus ${this.selectedItems.length} jadwal?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
      }).then((result) => {
        if (result.isConfirmed) {
          this.deleteSelected();
        }
      });
    },
    async deleteSelected() {
      try {
        const deletePromises = this.selectedItems.map(id =>
          axios.delete(`/api/au-jadwal-audit/${id}`)
        );

        await Promise.all(deletePromises);

        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: 'Jadwal audit berhasil dihapus',
          timer: 1500,
          showConfirmButton: false,
        });

        this.selectedItems = [];
        this.fetchJadwal();
      } catch (error) {
        console.error('Error deleting jadwal:', error);
        Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
      }
    },
    formatDate(date) {
      if (!date) return '-';
      return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      });
    },
  },
};
</script>
