<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Butir Akreditasi</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola butir-butir akreditasi BAN-PT</p>
          </div>
        </div>
      </div>

      <!-- Filter & Search -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Edisi BAN-PT</label>
            <select
              v-model="selectedKodebanpt"
              @change="handleEdisiChange"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              <option value="">-- Pilih Edisi --</option>
              <option v-for="edisi in edisiList" :key="edisi.kodebanpt" :value="edisi.kodebanpt">
                {{ edisi.namabanpt }} ({{ formatDate(edisi.edisi) }})
              </option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pencarian</label>
            <input
              v-model="searchQuery"
              @input="handleSearch"
              type="text"
              placeholder="Cari nomor butir, nama butir, atau sumber data..."
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-700 dark:bg-gray-900">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">No. Butir</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">Nama Butir</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">Sumber Data</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-white">Dok. Pendukung</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-white">Insert</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-white">Detail</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-white">Tabel</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-white">Hapus</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="8" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="butirData.length === 0">
              <td colspan="8" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data
              </td>
            </tr>
            <tr v-else v-for="(item, index) in butirData" :key="`${item.nobutir}-${item.kodebanpt}`" 
                :class="[
                  'hover:bg-gray-50 dark:hover:bg-gray-700',
                  item.level === 0 ? 'bg-gray-100 dark:bg-gray-800 font-semibold' : ''
                ]">
              <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                {{ item.nobutir }}
              </td>
              <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                <div :style="{ paddingLeft: (item.level * 30) + 'px' }" class="flex items-start">
                  <span :class="[
                    item.level === 0 ? 'font-bold text-base' : '',
                    item.level === 1 ? 'font-semibold' : ''
                  ]">
                    {{ item.butirbanpt }}
                  </span>
                </div>
              </td>
              <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                {{ item.sumberdata || '-' }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center">
                <svg v-if="item.islampiran === 'Y'" class="w-5 h-5 text-green-600 dark:text-green-400 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center">
                <button
                  @click="handleInsert(item)"
                  class="inline-flex items-center justify-center w-8 h-8 rounded bg-blue-600 hover:bg-blue-700 text-white transition-colors"
                  title="Insert Sub-Butir"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                </button>
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center">
                <button
                  @click="handleDetail(item)"
                  class="inline-flex items-center justify-center w-8 h-8 rounded bg-yellow-500 hover:bg-yellow-600 text-white transition-colors"
                  title="Detail"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center">
                <button
                  v-if="item.tipejwbn === 'IT'"
                  @click="handleTabel(item)"
                  class="inline-flex items-center justify-center w-8 h-8 rounded bg-cyan-500 hover:bg-cyan-600 text-white transition-colors"
                  title="Input Tabel"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                  </svg>
                </button>
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center">
                <button
                  @click="confirmDelete(item)"
                  class="inline-flex items-center justify-center w-8 h-8 rounded bg-red-600 hover:bg-red-700 text-white transition-colors"
                  title="Hapus"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <div class="text-sm text-gray-700 dark:text-gray-300">
          Menampilkan {{ ((pagination.current_page - 1) * pagination.per_page) + 1 }} 
          sampai {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} 
          dari {{ pagination.total }} data
        </div>
        <div class="flex gap-2">
          <button
            @click="changePage(pagination.current_page - 1)"
            :disabled="pagination.current_page === 1"
            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white"
          >
            Sebelumnya
          </button>
          <button
            @click="changePage(pagination.current_page + 1)"
            :disabled="pagination.current_page === pagination.last_page"
            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white"
          >
            Selanjutnya
          </button>
        </div>
      </div>
    </div>

    <!-- Modal Insert/Edit -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-3xl max-h-[90vh] overflow-y-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
          {{ isInsertSub ? 'Tambah Sub-Butir' : isEdit ? 'Edit Butir' : 'Tambah Butir' }}
        </h2>
        <form @submit.prevent="submitForm">
          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">No. Butir *</label>
              <input
                v-model="form.nobutir"
                type="text"
                required
                :disabled="isEdit"
                :class="[
                  'w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent',
                  isEdit ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed border-gray-300 dark:border-gray-600' : 'border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white'
                ]"
              />
            </div>
            <div class="mb-4" v-if="isInsertSub">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Parent No. Butir</label>
              <input
                v-model="form.parentnobutir"
                type="text"
                disabled
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 dark:text-white rounded-lg cursor-not-allowed"
              />
            </div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Butir *</label>
            <textarea
              v-model="form.butirbanpt"
              rows="3"
              required
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            ></textarea>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Uraian</label>
            <textarea
              v-model="form.uraian"
              rows="2"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            ></textarea>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sumber Data</label>
              <input
                v-model="form.sumberdata"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Satuan</label>
              <input
                v-model="form.satuan"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
          </div>

          <div class="grid grid-cols-3 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Jawaban</label>
              <select
                v-model="form.tipejwbn"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              >
                <option value="">-- Pilih --</option>
                <option value="IT">IT (Input Tabel)</option>
                <option value="T">T (Text)</option>
                <option value="N">N (Number)</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lampiran</label>
              <select
                v-model="form.islampiran"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              >
                <option value="N">Tidak</option>
                <option value="Y">Ya</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Menu</label>
              <select
                v-model="form.ismenu"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              >
                <option value="N">Tidak</option>
                <option value="Y">Ya</option>
              </select>
            </div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keterangan</label>
            <textarea
              v-model="form.keterangan"
              rows="2"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            ></textarea>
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
  name: 'BpButirbanptList',
  components: {
    MainLayout,
  },
  data() {
    return {
      butirData: [],
      edisiList: [],
      loading: false,
      searchQuery: '',
      searchTimeout: null,
      selectedKodebanpt: '',
      pagination: {
        current_page: 1,
        per_page: 10,
        total: 0,
        last_page: 1,
      },
      showModal: false,
      isEdit: false,
      isInsertSub: false,
      submitting: false,
      form: {
        nobutir: '',
        kodebanpt: '',
        parentnobutir: '',
        level: 0,
        butirbanpt: '',
        uraian: '',
        sumberdata: '',
        tipejwbn: '',
        ismenu: 'N',
        islampiran: 'N',
        keterangan: '',
        satuan: '',
        nourut: 0,
      },
    };
  },
  mounted() {
    this.fetchEdisiList();
  },
  methods: {
    async fetchEdisiList() {
      try {
        const response = await axios.get('/api/bp-butirbanpt/edisi-list');
        if (response.data.success) {
          this.edisiList = response.data.data;
          if (this.edisiList.length > 0) {
            this.selectedKodebanpt = this.edisiList[0].kodebanpt;
            this.fetchData();
          }
        }
      } catch (error) {
        console.error('Error fetching edisi list:', error);
        alert('Gagal memuat daftar edisi');
      }
    },
    async fetchData() {
      this.loading = true;
      try {
        const response = await axios.get('/api/bp-butirbanpt', {
          params: {
            page: this.pagination.current_page,
            per_page: this.pagination.per_page,
            search: this.searchQuery,
            kodebanpt: this.selectedKodebanpt,
          },
        });

        if (response.data.success) {
          this.butirData = response.data.data;
          this.pagination = response.data.pagination;
        }
      } catch (error) {
        console.error('Error fetching data:', error);
        alert('Gagal memuat data');
      } finally {
        this.loading = false;
      }
    },
    handleEdisiChange() {
      this.pagination.current_page = 1;
      this.fetchData();
    },
    handleSearch() {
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
    formatDate(date) {
      if (!date) return '-';
      const d = new Date(date);
      const year = d.getFullYear();
      const month = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      return `${day}-${month}-${year}`;
    },
    handleInsert(item) {
      this.isEdit = false;
      this.isInsertSub = true;
      this.form = {
        nobutir: '',
        kodebanpt: this.selectedKodebanpt,
        parentnobutir: item.nobutir,
        level: parseInt(item.level) + 1,
        butirbanpt: '',
        uraian: '',
        sumberdata: '',
        tipejwbn: '',
        ismenu: 'N',
        islampiran: 'N',
        keterangan: '',
        satuan: '',
        nourut: 0,
      };
      this.showModal = true;
    },
    async handleDetail(item) {
      this.isEdit = true;
      this.isInsertSub = false;
      
      try {
        const response = await axios.get(`/api/bp-butirbanpt/${item.nobutir}/${item.kodebanpt}`);
        if (response.data.success) {
          const data = response.data.data;
          this.form = {
            nobutir: data.nobutir,
            kodebanpt: data.kodebanpt,
            parentnobutir: data.parentnobutir || '',
            level: data.level,
            butirbanpt: data.butirbanpt,
            uraian: data.uraian || '',
            sumberdata: data.sumberdata || '',
            tipejwbn: data.tipejwbn || '',
            ismenu: data.ismenu || 'N',
            islampiran: data.islampiran || 'N',
            keterangan: data.keterangan || '',
            satuan: data.satuan || '',
            nourut: data.nourut || 0,
          };
          this.showModal = true;
        }
      } catch (error) {
        console.error('Error fetching detail:', error);
        alert('Gagal memuat detail butir');
      }
    },
    handleTabel(item) {
      // Navigate to tabel detail page
      this.$router.push({
        name: 'bp-butirbanpt-tabel',
        params: {
          nobutir: item.nobutir,
          kodebanpt: item.kodebanpt
        },
        query: {
          nama: item.butirbanpt
        }
      });
    },
    closeModal() {
      this.showModal = false;
      this.isEdit = false;
      this.isInsertSub = false;
      this.form = {
        nobutir: '',
        kodebanpt: '',
        parentnobutir: '',
        level: 0,
        butirbanpt: '',
        uraian: '',
        sumberdata: '',
        tipejwbn: '',
        ismenu: 'N',
        islampiran: 'N',
        keterangan: '',
        satuan: '',
        nourut: 0,
      };
    },
    async submitForm() {
      this.submitting = true;
      try {
        let response;
        if (this.isEdit) {
          response = await axios.put(`/api/bp-butirbanpt/${this.form.nobutir}/${this.form.kodebanpt}`, this.form);
        } else {
          response = await axios.post('/api/bp-butirbanpt', this.form);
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
      if (confirm(`Apakah Anda yakin ingin menghapus butir "${item.butirbanpt}"?`)) {
        try {
          const response = await axios.delete('/api/bp-butirbanpt', {
            data: {
              nobutir: item.nobutir,
              kodebanpt: item.kodebanpt,
            },
          });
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
