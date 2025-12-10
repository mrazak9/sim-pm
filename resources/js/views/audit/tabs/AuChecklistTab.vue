<template>
  <div>
    <div class="mb-4 flex items-center justify-between">
      <h6 class="text-base font-semibold text-gray-900 dark:text-white">Checklist Audit</h6>
      <div class="flex gap-2">
        <button @click="addNewRow" :disabled="newRow !== null || editingId !== null"
          class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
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
    <div v-else-if="checklistList.length === 0 && !newRow"
      class="rounded-lg border-2 border-dashed border-gray-300 p-12 text-center dark:border-gray-600">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Belum ada checklist</h3>
      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Klik "Tambah Data" untuk menambahkan checklist baru.</p>
    </div>

    <!-- Table -->
    <div v-else class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
          <thead class="bg-gray-50 dark:bg-gray-800">
            <tr>
              <th class="w-10 px-3 py-3 text-center">
                <input type="checkbox" @change="toggleSelectAll"
                  :checked="selectedItems.length === checklistList.length && checklistList.length > 0"
                  class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
              </th>
              <th
                class="w-12 px-3 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                No</th>
              <th
                class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Standar</th>
              <th
                class="w-40 px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Referensi</th>
              <th
                class="w-40 px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Bukti Dokumen</th>
              <th
                class="w-16 px-3 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Ya</th>
              <th
                class="w-16 px-3 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Tidak</th>
              <th
                class="w-24 px-3 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-900">
            <!-- New Row -->
            <tr v-if="newRow" class="bg-blue-50 dark:bg-blue-900/20">
              <td class="px-3 py-3 text-center">
                <span class="text-blue-600">
                  <svg class="mx-auto h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"
                      clip-rule="evenodd" />
                  </svg>
                </span>
              </td>
              <td class="px-3 py-3 text-center">
                <span
                  class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800 dark:bg-blue-800 dark:text-blue-100">Baru</span>
              </td>
              <td class="px-3 py-3">
                <textarea v-model="newRow.standar" rows="2" placeholder="Masukkan standar audit *"
                  :class="['w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2', newRowErrors.standar ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white']"></textarea>
                <p v-if="newRowErrors.standar" class="mt-1 text-xs text-red-600">{{ newRowErrors.standar }}</p>
              </td>
              <td class="px-3 py-3">
                <textarea v-model="newRow.referensi" rows="2" placeholder="Referensi"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"></textarea>
              </td>
              <td class="px-3 py-3">
                <textarea v-model="newRow.dokumen" rows="2" placeholder="Bukti dokumen"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"></textarea>
              </td>
              <td class="px-3 py-3 text-center align-middle">
                <input type="radio" :value="1" v-model="newRow.nilai"
                  class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500" />
              </td>
              <td class="px-3 py-3 text-center align-middle">
                <input type="radio" :value="0" v-model="newRow.nilai"
                  class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500" />
              </td>
              <td class="px-3 py-3 text-center">
                <div class="flex items-center justify-center gap-1">
                  <button @click="saveNewRow" :disabled="saving"
                    class="rounded p-1.5 text-green-600 hover:bg-green-100 disabled:opacity-50 dark:hover:bg-green-900/30"
                    title="Simpan">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                  </button>
                  <button @click="cancelNewRow"
                    class="rounded p-1.5 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700" title="Batal">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>

            <!-- Existing Rows -->
            <tr v-for="(item, index) in checklistList" :key="item.nochecklist"
              class="hover:bg-gray-50 dark:hover:bg-gray-800">
              <td class="px-3 py-3 text-center">
                <input type="checkbox" :value="item.nochecklist" v-model="selectedItems"
                  :disabled="editingId === item.nochecklist"
                  class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
              </td>
              <td class="px-3 py-3 text-center">
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ index + 1 }}</span>
              </td>

              <!-- Edit Mode -->
              <template v-if="editingId === item.nochecklist">
                <td class="px-3 py-3">
                  <textarea v-model="editForm.standar" rows="2"
                    :class="['w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2', editErrors.standar ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white']"></textarea>
                  <p v-if="editErrors.standar" class="mt-1 text-xs text-red-600">{{ editErrors.standar }}</p>
                </td>
                <td class="px-3 py-3">
                  <textarea v-model="editForm.referensi" rows="2"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"></textarea>
                </td>
                <td class="px-3 py-3">
                  <textarea v-model="editForm.dokumen" rows="2"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"></textarea>
                </td>
                <td class="px-3 py-3 text-center align-middle">
                  <input type="radio" :value="1" v-model="editForm.nilai"
                    class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500" />
                </td>
                <td class="px-3 py-3 text-center align-middle">
                  <input type="radio" :value="0" v-model="editForm.nilai"
                    class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500" />
                </td>
                <td class="px-3 py-3 text-center">
                  <div class="flex items-center justify-center gap-1">
                    <button @click="saveEdit" :disabled="saving"
                      class="rounded p-1.5 text-green-600 hover:bg-green-100 disabled:opacity-50 dark:hover:bg-green-900/30"
                      title="Simpan">
                      <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                      </svg>
                    </button>
                    <button @click="cancelEdit"
                      class="rounded p-1.5 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700" title="Batal">
                      <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12" />
                      </svg>
                    </button>
                  </div>
                </td>
              </template>

              <!-- View Mode -->
              <template v-else>
                <td class="px-3 py-3">
                  <p class="whitespace-pre-wrap text-sm text-gray-900 dark:text-white">{{ item.standar }}</p>
                </td>
                <td class="px-3 py-3">
                  <p class="text-sm text-gray-600 dark:text-gray-400">{{ item.referensi || '-' }}</p>
                </td>
                <td class="px-3 py-3">
                  <p class="text-sm text-gray-600 dark:text-gray-400">{{ item.dokumen || '-' }}</p>
                </td>
                <td class="px-3 py-3 text-center align-middle">
                  <svg v-if="item.nilai === 1" class="mx-auto h-5 w-5 text-green-600" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span v-else class="text-gray-400">-</span>
                </td>
                <td class="px-3 py-3 text-center align-middle">
                  <svg v-if="item.nilai === 0 || item.nilai === null" class="mx-auto h-5 w-5 text-green-600" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span v-else class="text-gray-400">-</span>
                </td>
                <td class="px-3 py-3 text-center">
                  <button @click="startEdit(item)"
                    :disabled="newRow !== null || (editingId !== null && editingId !== item.nochecklist)"
                    class="rounded p-1.5 text-amber-600 hover:bg-amber-100 disabled:cursor-not-allowed disabled:opacity-50 dark:hover:bg-amber-900/30"
                    title="Edit">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                </td>
              </template>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
  name: 'AuChecklistTab',
  props: {
    kodelap: {
      type: String,
      required: true,
    },
  },
  data() {
    return {
      checklistList: [],
      selectedItems: [],
      newRow: null,
      newRowErrors: {},
      editingId: null,
      editForm: {
        standar: '',
        referensi: '',
        dokumen: '',
        nilai: null,
      },
      editErrors: {},
      loading: false,
      saving: false,
    };
  },
  mounted() {
    if (this.kodelap) {
      this.fetchChecklist();
    }
  },
  watch: {
    kodelap: {
      handler(newVal) {
        if (newVal) {
          this.fetchChecklist();
        }
      },
      immediate: true,
    },
  },
  methods: {
    async fetchChecklist() {
      if (!this.kodelap) return;

      this.loading = true;
      try {
        const response = await axios.get(`/api/au-laporan-audit/${this.kodelap}/checklist`);
        this.checklistList = response.data.data || response.data;
      } catch (error) {
        console.error('Error fetching checklist:', error);
        if (error.response?.status !== 404) {
          Swal.fire('Error', 'Gagal mengambil data checklist', 'error');
        }
      } finally {
        this.loading = false;
      }
    },
    addNewRow() {
      if (this.newRow) {
        Swal.fire('Peringatan', 'Selesaikan input data baru terlebih dahulu', 'warning');
        return;
      }
      if (this.editingId) {
        Swal.fire('Peringatan', 'Selesaikan edit data terlebih dahulu', 'warning');
        return;
      }

      this.newRow = {
        standar: '',
        referensi: '',
        dokumen: '',
        nilai: null,
      };
      this.newRowErrors = {};
    },
    async saveNewRow() {
      this.newRowErrors = {};

      if (!this.newRow.standar || this.newRow.standar.trim() === '') {
        this.newRowErrors.standar = 'Standar harus diisi';
        return;
      }
      if (this.newRow.nilai === null) {
        Swal.fire('Peringatan', 'Pilih ketersediaan dokumen (Ya/Tidak)', 'warning');
        return;
      }

      this.saving = true;
      try {
        await axios.post(`/api/au-laporan-audit/${this.kodelap}/checklist`, this.newRow);

        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: 'Checklist berhasil ditambahkan',
          timer: 1500,
          showConfirmButton: false,
        });

        this.newRow = null;
        this.newRowErrors = {};
        this.fetchChecklist();
      } catch (error) {
        console.error('Error saving checklist:', error);
        if (error.response?.status === 422) {
          this.newRowErrors = error.response.data.errors || {};
        } else {
          Swal.fire('Error', error.response?.data?.message || 'Gagal menyimpan data', 'error');
        }
      } finally {
        this.saving = false;
      }
    },
    cancelNewRow() {
      this.newRow = null;
      this.newRowErrors = {};
    },
    startEdit(item) {
      if (this.newRow) {
        Swal.fire('Peringatan', 'Selesaikan input data baru terlebih dahulu', 'warning');
        return;
      }
      if (this.editingId) {
        Swal.fire('Peringatan', 'Selesaikan edit data terlebih dahulu', 'warning');
        return;
      }

      this.editingId = item.nochecklist;
      this.editForm = {
        standar: item.standar || '',
        referensi: item.referensi || '',
        dokumen: item.dokumen || '',
        nilai: item.nilai,
      };
      this.editErrors = {};
    },
    async saveEdit() {
      this.editErrors = {};

      if (!this.editForm.standar || this.editForm.standar.trim() === '') {
        this.editErrors.standar = 'Standar harus diisi';
        return;
      }
      if (this.editForm.nilai === null) {
        Swal.fire('Peringatan', 'Pilih ketersediaan dokumen (Ya/Tidak)', 'warning');
        return;
      }

      this.saving = true;
      try {
        await axios.put(`/api/au-checklist/${this.editingId}`, this.editForm);

        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: 'Checklist berhasil diupdate',
          timer: 1500,
          showConfirmButton: false,
        });

        this.editingId = null;
        this.editForm = { standar: '', referensi: '', dokumen: '', nilai: null };
        this.editErrors = {};
        this.fetchChecklist();
      } catch (error) {
        console.error('Error updating checklist:', error);
        if (error.response?.status === 422) {
          this.editErrors = error.response.data.errors || {};
        } else {
          Swal.fire('Error', error.response?.data?.message || 'Gagal mengupdate data', 'error');
        }
      } finally {
        this.saving = false;
      }
    },
    cancelEdit() {
      this.editingId = null;
      this.editForm = { standar: '', referensi: '', dokumen: '', nilai: null };
      this.editErrors = {};
    },
    toggleSelectAll(event) {
      if (event.target.checked) {
        this.selectedItems = this.checklistList.map(item => item.nochecklist);
      } else {
        this.selectedItems = [];
      }
    },
    confirmDeleteSelected() {
      if (this.selectedItems.length === 0) {
        Swal.fire('Peringatan', 'Pilih checklist yang akan dihapus', 'warning');
        return;
      }

      Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus ${this.selectedItems.length} checklist?`,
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
          axios.delete(`/api/au-checklist/${id}`)
        );

        await Promise.all(deletePromises);

        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: 'Checklist berhasil dihapus',
          timer: 1500,
          showConfirmButton: false,
        });

        this.selectedItems = [];
        this.fetchChecklist();
      } catch (error) {
        console.error('Error deleting checklist:', error);
        Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
      }
    },
  },
};
</script>
