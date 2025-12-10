<template>
  <MainLayout>
    <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
      <!-- Header -->
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Laporan Audit Internal
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ laporan.kodelap }}</p>
          </div>
          <div class="flex items-center gap-2">
            <router-link :to="{ name: 'au-laporan-audit-edit', params: { kodelap: kodelap } }"
              class="inline-flex items-center rounded-md bg-yellow-500 px-4 py-2 text-sm font-medium text-white hover:bg-yellow-600">
              <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
              Edit
            </router-link>
            <router-link :to="{ name: 'au-laporan-audit-list' }"
              class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
              <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              Kembali
            </router-link>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex justify-center items-center py-12">
        <svg class="h-12 w-12 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
          </path>
        </svg>
      </div>

      <div v-else>
        <!-- Info Laporan -->
        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Kode Laporan</p>
              <p class="text-sm font-medium text-gray-900 dark:text-white">{{ laporan.kodelap }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Periode Audit</p>
              <p class="text-sm font-medium text-gray-900 dark:text-white">
                {{ laporan.periode_audit?.keterangan || '-' }}
              </p>
            </div>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Unit Kerja</p>
              <p class="text-sm font-medium text-gray-900 dark:text-white">
                {{ laporan.unit?.namaunit || '-' }}
              </p>
            </div>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Tanggal Audit</p>
              <p class="text-sm font-medium text-gray-900 dark:text-white">
                {{ formatDate(laporan.tglaudit) }}
              </p>
            </div>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Status</p>
              <span :class="getStatusClass(laporan.isselesai)">
                {{ laporan.isselesai === 'Y' ? 'Selesai' : 'Belum Selesai' }}
              </span>
            </div>
          </div>
        </div>

        <!-- Tabs -->
        <div class="border-b border-gray-200 dark:border-gray-700">
          <nav class="flex px-6 -mb-px gap-6 overflow-x-auto">
            <button v-for="tab in tabs" :key="tab.key" @click="activeTab = tab.key" :class="[
              'py-4 px-1 border-b-2 font-medium text-sm transition-colors whitespace-nowrap',
              activeTab === tab.key
                ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'
            ]">
              {{ tab.label }}
              <span class="ml-2 rounded-full bg-gray-100 px-2 py-0.5 text-xs dark:bg-gray-700">{{ tab.count }}</span>
            </button>
          </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
          <!-- Tab 1: Daftar Hadir -->
          <div v-if="activeTab === 'pelaksanaan'">
            <div v-if="laporan.pelaksanaan && laporan.pelaksanaan.length > 0" class="overflow-x-auto">
              <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                  <tr>
                    <th class="px-4 py-3 w-16">No</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Unit</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in laporan.pelaksanaan" :key="item.kodepelaksanaan"
                    class="border-b bg-white dark:border-gray-700 dark:bg-gray-800">
                    <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.urutan }}</td>
                    <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.uraian }}</td>
                    <td class="px-4 py-3 text-gray-900 dark:text-white">
                      {{ item.unit?.namaunit || '-' }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <p class="mt-2">Belum ada data daftar hadir</p>
            </div>
          </div>

          <!-- Tab 2: Perencanaan -->
          <div v-if="activeTab === 'jadwal'">
            <div v-if="laporan.jadwal_audit && laporan.jadwal_audit.length > 0" class="overflow-x-auto">
              <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                  <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Kegiatan</th>
                    <th class="px-4 py-3">Auditor</th>
                    <th class="px-4 py-3">Auditee</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in laporan.jadwal_audit" :key="item.nojadwal"
                    class="border-b bg-white dark:border-gray-700 dark:bg-gray-800">
                    <td class="px-4 py-3 text-gray-900 dark:text-white">
                      {{ formatDate(item.tanggal) }}
                    </td>
                    <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.waktu || '-' }}</td>
                    <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.kegiatan }}</td>
                    <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.auditor || '-' }}
                    </td>
                    <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.auditee || '-' }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <p class="mt-2">Belum ada jadwal audit</p>
            </div>
          </div>

          <!-- Tab 3: Checklist -->
          <div v-if="activeTab === 'checklist'">
            <div v-if="laporan.checklist && laporan.checklist.length > 0" class="overflow-x-auto">
              <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                  <tr>
                    <th class="px-4 py-3 w-24">Klausul</th>
                    <th class="px-4 py-3">Pertanyaan</th>
                    <th class="px-4 py-3 w-24">Jawaban</th>
                    <th class="px-4 py-3">Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in laporan.checklist" :key="item.nochecklist"
                    class="border-b bg-white dark:border-gray-700 dark:bg-gray-800">
                    <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.klausul }}</td>
                    <td class="px-4 py-3 text-gray-900 dark:text-white">{{ item.pertanyaan }}</td>
                    <td class="px-4 py-3">
                      <span :class="getJawabanClass(item.jawaban)">{{ item.jawaban }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-900 dark:text-white">
                      {{ item.keterangan || '-' }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
              </svg>
              <p class="mt-2">Belum ada checklist</p>
            </div>
          </div>

          <!-- Tab 4: Temuan Positif -->
          <div v-if="activeTab === 'saran'">
            <div v-if="laporan.saran_audit && laporan.saran_audit.length > 0" class="space-y-4">
              <div v-for="(item, index) in laporan.saran_audit" :key="item.kodesaranaudit"
                class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-700">
                <div class="flex items-start gap-3">
                  <span
                    class="flex h-6 w-6 items-center justify-center rounded-full bg-green-100 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300">
                    {{ index + 1 }}
                  </span>
                  <div>
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ item.saran }}</h4>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                      {{ item.keterangan || '-' }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
              </svg>
              <p class="mt-2">Belum ada temuan positif</p>
            </div>
          </div>

          <!-- Tab 5: Temuan Audit -->
          <div v-if="activeTab === 'temuan'">
            <div v-if="laporan.temuan_audit && laporan.temuan_audit.length > 0" class="space-y-4">
              <div v-for="(item, index) in laporan.temuan_audit" :key="item.notemuan"
                class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-start justify-between mb-3">
                  <div class="flex items-center gap-3">
                    <span
                      class="flex h-6 w-6 items-center justify-center rounded-full bg-red-100 text-xs font-medium text-red-800 dark:bg-red-900 dark:text-red-300">
                      {{ index + 1 }}
                    </span>
                    <h4 class="font-medium text-gray-900 dark:text-white">
                      Temuan {{ item.jenistemuan }}
                    </h4>
                  </div>
                  <span :class="getJenisClass(item.jenistemuan)">{{ item.jenistemuan }}</span>
                </div>
                <div class="ml-9 space-y-2">
                  <p class="text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Klausul:</span>
                    <span class="ml-2 text-gray-900 dark:text-white">{{ item.klausul }}</span>
                  </p>
                  <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ item.uraian || 'Detail temuan akan ditampilkan di sini' }}
                  </p>
                </div>
              </div>
            </div>
            <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
              <p class="mt-2">Belum ada temuan audit</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
  name: 'AuLaporanAuditDetail',
  components: {
    MainLayout,
  },
  data() {
    return {
      kodelap: null,
      laporan: {},
      loading: false,
      activeTab: 'pelaksanaan',
    };
  },
  computed: {
    tabs() {
      return [
        { key: 'pelaksanaan', label: 'Daftar Hadir', count: this.laporan.pelaksanaan?.length || 0 },
        { key: 'jadwal', label: 'Perencanaan', count: this.laporan.jadwal_audit?.length || 0 },
        { key: 'checklist', label: 'Checklist', count: this.laporan.checklist?.length || 0 },
        { key: 'saran', label: 'Temuan Positif', count: this.laporan.saran_audit?.length || 0 },
        { key: 'temuan', label: 'Temuan Audit', count: this.laporan.temuan_audit?.length || 0 },
      ];
    },
  },
  mounted() {
    this.kodelap = this.$route.params.kodelap;
    this.fetchLaporan();
  },
  methods: {
    async fetchLaporan() {
      this.loading = true;
      try {
        const response = await axios.get(`/api/au-laporan-audit/${this.kodelap}`);
        this.laporan = response.data.data || response.data;
      } catch (error) {
        console.error('Error fetching laporan:', error);
        Swal.fire('Error', 'Gagal mengambil data laporan', 'error');
        this.$router.push({ name: 'au-laporan-audit-list' });
      } finally {
        this.loading = false;
      }
    },
    formatDate(date) {
      if (!date) return '-';
      return new Date(date).toLocaleDateString('id-ID');
    },
    getStatusClass(isselesai) {
      if (isselesai === 'Y') {
        return 'inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-300';
      }
      return 'inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    },
    getJawabanClass(jawaban) {
      const classes = {
        C: 'inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-300',
        NC: 'inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800 dark:bg-red-900 dark:text-red-300',
        OFI: 'inline-flex rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
      };
      return classes[jawaban] || 'inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    },
    getJenisClass(jenis) {
      const classes = {
        'NC Major': 'inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800 dark:bg-red-900 dark:text-red-300',
        'NC Minor': 'inline-flex rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
        OFI: 'inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800 dark:bg-blue-900 dark:text-blue-300',
      };
      return classes[jenis] || 'inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    },
  },
};
</script>
