<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Elemen Penilaian Akreditasi</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola elemen dan aspek penilaian SPMI</p>
          </div>
          <button
            @click="openCreateModal(null)"
            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Elemen
          </button>
        </div>
      </div>

      <!-- Filter & Search -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Edisi Penilaian</label>
            <select
              v-model="selectedKodespmi"
              @change="handleEdisiChange"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">-- Pilih Edisi --</option>
              <option v-for="edisi in edisiList" :key="edisi.kodespmi" :value="edisi.kodespmi">
                {{ edisi.namaspmi }}
              </option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pencarian</label>
            <input
              v-model="searchQuery"
              @input="handleSearch"
              type="text"
              placeholder="Cari nomor butir, elemen, atau aspek..."
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
            />
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300" style="width: 80px;">No Butir</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Elemen Penilaian</th>
              <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300">Aspek Penilaian</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300" style="width: 80px;">Bobot</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300" style="width: 100px;">Detail</th>
              <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-300" style="width: 180px;">Hapus</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            <tr v-if="loading">
              <td colspan="6" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="butirData.length === 0">
              <td colspan="6" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data
              </td>
            </tr>
            <template v-else v-for="(item, index) in butirData" :key="`${item.nobutirspmi}-${item.kodespmi}`">
              <tr :class="[
                'hover:bg-gray-50 dark:hover:bg-gray-700',
                item.level === 1 ? 'bg-gray-100 dark:bg-gray-700/50' : ''
              ]">
                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 align-top">
                  {{ item.nobutirspmi }}
                </td>
                <td :colspan="item.level === 1 ? 2 : 1" class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 align-top">
                  <div :class="item.level === 1 ? 'font-semibold' : ''" v-html="item.butirspmi"></div>
                </td>
                <td v-if="item.level === 2" class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 align-top">
                  <div v-html="stripHtmlTags(item.aspeknilai)"></div>
                </td>
                <td class="px-4 py-3 text-center text-sm text-gray-900 dark:text-gray-100 align-top">
                  {{ item.bobot || '-' }}
                </td>
                <td class="px-4 py-3 text-center align-top">
                  <button
                    v-if="item.level === 1"
                    @click="openCreateModal(item.nobutirspmi)"
                    class="inline-flex items-center justify-center w-8 h-8 rounded bg-blue-600 text-white hover:bg-blue-700"
                    title="Tambah Sub-Elemen"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                  </button>
                </td>
                <td class="px-4 py-3 text-center align-top">
                  <div class="flex items-center justify-center gap-2">
                    <button
                      @click="openEditModal(item)"
                      class="inline-flex items-center justify-center w-8 h-8 rounded bg-orange-500 text-white hover:bg-orange-600"
                      title="Edit"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </button>
                    <button
                      @click="confirmDelete(item)"
                      class="inline-flex items-center justify-center w-8 h-8 rounded bg-red-600 text-white hover:bg-red-700"
                      title="Hapus"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <div class="text-sm text-gray-700 dark:text-gray-300">
          Total {{ pagination.total }} elemen penilaian
        </div>
        <div class="flex gap-2">
          <button
            @click="changePage(pagination.current_page - 1)"
            :disabled="pagination.current_page === 1"
            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-white"
          >
            Sebelumnya
          </button>
          <span class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">
            Halaman {{ pagination.current_page }} dari {{ pagination.last_page }}
          </span>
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

    <!-- Modal Create/Edit -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-3xl max-h-[90vh] overflow-y-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
          {{ isEdit ? 'Edit' : 'Tambah' }} {{ parentNoButir ? 'Sub-Elemen' : 'Elemen' }} Penilaian
        </h2>
        <form @submit.prevent="submitForm">
          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">No Butir *</label>
              <input
                v-model="form.nobutirspmi"
                type="text"
                required
                :disabled="isEdit"
                :class="[
                  'w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500',
                  isEdit ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed' : 'dark:bg-gray-700 dark:text-white'
                ]"
                placeholder="Contoh: 1 atau 1.1"
              />
              <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                {{ parentNoButir ? `Sub dari ${parentNoButir}` : 'Nomor elemen utama' }}
              </p>
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bobot</label>
              <input
                v-model="form.bobot"
                type="number"
                step="0.01"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="Contoh: 10"
              />
            </div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Elemen Penilaian *</label>
            <textarea
              v-model="form.butirspmi"
              required
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
              placeholder="Masukkan elemen penilaian"
            ></textarea>
          </div>

          <div class="mb-4" v-if="parentNoButir || form.level === 2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Aspek Penilaian</label>
            <textarea
              v-model="form.aspeknilai"
              rows="2"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
              placeholder="Masukkan aspek penilaian"
            ></textarea>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sumber Data</label>
            <input
              v-model="form.sumberdata"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
              placeholder="Contoh: Dokumen, Wawancara, Observasi"
            />
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rumus</label>
            <input
              v-model="form.rumus"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
              placeholder="Rumus perhitungan (jika ada)"
            />
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keterangan</label>
            <textarea
              v-model="form.keterangan"
              rows="2"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500"
              placeholder="Keterangan tambahan"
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
  name: 'SmButirspmiList',
  components: {
    MainLayout,
  },
  data() {
    return {
      butirData: [],
      edisiList: [],
      selectedKodespmi: '',
      loading: false,
      searchQuery: '',
      searchTimeout: null,
      pagination: {
        current_page: 1,
        per_page: 50,
        total: 0,
        last_page: 1,
      },
      showModal: false,
      isEdit: false,
      submitting: false,
      parentNoButir: null,
      form: {
        nobutirspmi: '',
        kodespmi: '',
        parentnobutirspmi: null,
        level: 1,
        butirspmi: '',
        bobot: null,
        aspeknilai: '',
        sumberdata: '',
        rumus: '',
        islabel: 'N',
        keterangan: '',
      },
    };
  },
  mounted() {
    this.fetchEdisiList();
  },
  methods: {
    stripHtmlTags(html) {
      if (!html) return '-';
      const tmp = document.createElement('DIV');
      tmp.innerHTML = html;
      return tmp.textContent || tmp.innerText || '-';
    },
    async fetchEdisiList() {
      try {
        const response = await axios.get('/api/sm-butirspmi/edisi-list');
        if (response.data.success) {
          this.edisiList = response.data.data;
          if (this.edisiList.length > 0) {
            this.selectedKodespmi = this.edisiList[0].kodespmi;
            this.fetchData();
          }
        }
      } catch (error) {
        console.error('Error fetching edisi list:', error);
      }
    },
    async fetchData() {
      if (!this.selectedKodespmi) return;
      
      this.loading = true;
      try {
        const response = await axios.get('/api/sm-butirspmi', {
          params: {
            page: this.pagination.current_page,
            per_page: this.pagination.per_page,
            search: this.searchQuery,
            kodespmi: this.selectedKodespmi,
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
    async openCreateModal(parentNo = null) {
      if (!this.selectedKodespmi) {
        alert('Pilih edisi penilaian terlebih dahulu');
        return;
      }

      this.isEdit = false;
      this.parentNoButir = parentNo;
      
      // Get next no butir
      try {
        const response = await axios.get('/api/sm-butirspmi/next-no', {
          params: {
            kodespmi: this.selectedKodespmi,
            parent_no_butir: parentNo,
          },
        });
        
        this.form = {
          nobutirspmi: response.data.next_no,
          kodespmi: this.selectedKodespmi,
          parentnobutirspmi: parentNo,
          level: parentNo ? 2 : 1,
          butirspmi: '',
          bobot: null,
          aspeknilai: '',
          sumberdata: '',
          rumus: '',
          islabel: 'N',
          keterangan: '',
        };
        this.showModal = true;
      } catch (error) {
        console.error('Error getting next no:', error);
        alert('Gagal mendapatkan nomor butir');
      }
    },
    async openEditModal(item) {
      this.isEdit = true;
      this.parentNoButir = item.parentnobutirspmi;
      try {
        const response = await axios.get(`/api/sm-butirspmi/${item.nobutirspmi}/${item.kodespmi}`);
        if (response.data.success) {
          const data = response.data.data;
          this.form = {
            nobutirspmi: data.nobutirspmi,
            kodespmi: data.kodespmi,
            parentnobutirspmi: data.parentnobutirspmi,
            level: data.level,
            butirspmi: data.butirspmi,
            bobot: data.bobot,
            aspeknilai: data.aspeknilai,
            sumberdata: data.sumberdata,
            rumus: data.rumus,
            islabel: data.islabel || 'N',
            keterangan: data.keterangan,
          };
          this.showModal = true;
        }
      } catch (error) {
        console.error('Error fetching detail:', error);
        alert('Gagal memuat detail data');
      }
    },
    closeModal() {
      this.showModal = false;
      this.parentNoButir = null;
      this.form = {
        nobutirspmi: '',
        kodespmi: '',
        parentnobutirspmi: null,
        level: 1,
        butirspmi: '',
        bobot: null,
        aspeknilai: '',
        sumberdata: '',
        rumus: '',
        islabel: 'N',
        keterangan: '',
      };
    },
    async submitForm() {
      this.submitting = true;
      try {
        let response;
        if (this.isEdit) {
          response = await axios.put(
            `/api/sm-butirspmi/${this.form.nobutirspmi}/${this.form.kodespmi}`,
            this.form
          );
        } else {
          response = await axios.post('/api/sm-butirspmi', this.form);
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
      if (confirm(`Apakah Anda yakin ingin menghapus butir "${item.nobutirspmi}"?`)) {
        try {
          const response = await axios.delete('/api/sm-butirspmi', {
            params: {
              nobutirspmi: item.nobutirspmi,
              kodespmi: item.kodespmi,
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
