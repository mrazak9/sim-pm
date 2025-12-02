<template>
  <MainLayout>
    <div class="mx-auto max-w-4xl">
      <!-- Form Surat Pengajuan -->
      <div class="rounded-lg border border-gray-300 bg-white shadow-lg dark:border-gray-600 dark:bg-gray-800">
        <!-- Kop Surat -->
        <div class="border-b-2 border-gray-400 p-6">
          <div class="flex items-center gap-6">
            <div class="flex-shrink-0">
              <img src="/images/logo.png" alt="Logo" class="h-20 w-20 object-contain" onerror="this.style.display='none'" />
            </div>
            <div class="flex-1 text-center">
              <h1 class="text-xl font-bold text-blue-800 dark:text-blue-400">Universitas Indonesia Membangun</h1>
              <p class="text-sm text-gray-600 dark:text-gray-400">Jl. Soekarno-Hatta No 448</p>
              <p class="text-sm text-gray-600 dark:text-gray-400">Telepon: (022), Fax. (022), Homepage: http://www.inaba.ac.id/</p>
              <p class="mt-1 text-sm font-semibold text-gray-700 dark:text-gray-300">KANTOR PENJAMINAN MUTU</p>
            </div>
          </div>
        </div>

        <!-- Judul Form -->
        <div class="border-b border-gray-200 bg-gray-50 px-6 py-3 dark:border-gray-700 dark:bg-gray-700">
          <h2 class="text-center text-lg font-bold text-gray-900 dark:text-white">
            PERMINTAAN PERUBAHAN DOKUMEN
          </h2>
        </div>

        <!-- Form Content -->
        <form @submit.prevent="handleSubmit" class="p-6">
          <!-- Section: PENGAJUAN -->
          <div class="mb-6">
            <div class="mb-2 bg-gray-100 px-4 py-2 text-center font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-300">
              PENGAJUAN
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
              <!-- Unit -->
              <div class="flex items-center gap-2">
                <label class="w-32 text-sm font-medium text-gray-700 dark:text-gray-300">Unit *</label>
                <span class="text-gray-500">:</span>
                <select
                  v-model="form.kodeunit"
                  required
                  class="flex-1 rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                >
                  <option value="">Pilih Unit</option>
                  <option v-for="unit in unitKerjas" :key="unit.kodeunit" :value="unit.kodeunit">
                    {{ unit.namaunit }}
                  </option>
                </select>
              </div>

              <!-- Tanggal Usulan -->
              <div class="flex items-center gap-2">
                <label class="w-32 text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Usulan *</label>
                <span class="text-gray-500">:</span>
                <input
                  v-model="form.tglusulan"
                  type="date"
                  required
                  class="flex-1 rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
              </div>

              <!-- Nama Pemohon (readonly, dari user login) -->
              <div class="flex items-center gap-2">
                <label class="w-32 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Pemohon *</label>
                <span class="text-gray-500">:</span>
                <input
                  v-model="form.namapemohon"
                  type="text"
                  required
                  readonly
                  class="flex-1 rounded border border-gray-300 bg-gray-100 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-600 dark:text-white"
                />
              </div>

              <!-- Jenis Perubahan -->
              <div class="flex items-center gap-2">
                <label class="w-32 text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Perubahan</label>
                <span class="text-gray-500">:</span>
                <select
                  v-model="form.jnsperubahan"
                  required
                  class="flex-1 rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                >
                  <option value="B">Baru</option>
                  <option value="R">Revisi</option>
                  <option value="H">Hapus</option>
                </select>
              </div>
            </div>

            <!-- Jenis Dokumen (Radio Buttons) -->
            <div class="mt-4">
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Dokumen</label>
              <div class="flex flex-wrap gap-4">
                <label v-for="jenis in jenisDokumen" :key="jenis.kode" class="flex items-center">
                  <input
                    type="radio"
                    :value="jenis.kode"
                    v-model="form.kodejnsdoc"
                    class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                  />
                  <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ jenis.nama }}</span>
                </label>
              </div>
            </div>
          </div>

          <!-- Section: DOKUMEN -->
          <div class="mb-6">
            <div class="mb-2 bg-gray-100 px-4 py-2 text-center font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-300">
              DOKUMEN
            </div>
            <div class="space-y-4">
              <!-- Kepada Unit -->
              <div class="flex items-center gap-2">
                <label class="w-32 text-sm font-medium text-gray-700 dark:text-gray-300">Kepada Unit *</label>
                <span class="text-gray-500">:</span>
                <select
                  v-model="form.kodeunittujuan"
                  required
                  class="flex-1 rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                >
                  <option value="">Pilih Unit Tujuan</option>
                  <option v-for="unit in unitKerjas" :key="unit.kodeunit" :value="unit.kodeunit">
                    {{ unit.namaunit }}
                  </option>
                </select>
              </div>

              <!-- No. Dokumen -->
              <div class="flex items-center gap-2">
                <label class="w-32 text-sm font-medium text-gray-700 dark:text-gray-300">No. Dokumen *</label>
                <span class="text-gray-500">:</span>
                <input
                  v-model="form.nodoc"
                  type="text"
                  required
                  placeholder="Contoh: SPMI UEU/STD01/01"
                  class="flex-1 rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
              </div>

              <!-- Nama Dokumen -->
              <div class="flex items-center gap-2">
                <label class="w-32 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Dokumen</label>
                <span class="text-gray-500">:</span>
                <input
                  v-model="form.namadoc"
                  type="text"
                  required
                  placeholder="Masukkan nama dokumen"
                  class="flex-1 rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
              </div>

              <!-- No. Revisi -->
              <div class="flex items-center gap-2">
                <label class="w-32 text-sm font-medium text-gray-700 dark:text-gray-300">No. Revisi</label>
                <span class="text-gray-500">:</span>
                <input
                  v-model="form.norevisi"
                  type="number"
                  min="0"
                  class="w-20 rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
              </div>

              <!-- Uraian & Upload -->
              <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                  <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Uraian</label>
                  <textarea
                    v-model="form.uraian"
                    rows="4"
                    placeholder="Masukkan uraian perubahan..."
                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                  ></textarea>
                </div>
                <div>
                  <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Draft</label>
                  <input
                    type="file"
                    @change="handleFileChange"
                    accept=".pdf,.doc,.docx"
                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm file:mr-4 file:rounded file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                  />
                  <p class="mt-1 text-xs text-red-500">Pilih beberapa file, maksimal @5MB</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Section: TANDA TANGAN -->
          <div class="mb-6">
            <div class="mb-2 bg-gray-100 px-4 py-2 text-center font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-300">
              TANDA TANGAN
            </div>
            <div class="grid grid-cols-2 gap-4">
              <!-- Diajukan Oleh -->
              <div class="border-r border-gray-300 pr-4">
                <p class="text-sm font-medium text-gray-700 underline dark:text-gray-300">Diajukan Oleh:</p>
                <div class="mt-2 flex h-20 items-center justify-center rounded border border-dashed border-gray-300 bg-gray-50 dark:border-gray-600 dark:bg-gray-700">
                  <span class="text-xs text-gray-400">[ Tanda Tangan ]</span>
                </div>
                <p class="mt-2 text-center text-sm font-medium text-gray-700 dark:text-gray-300">
                  {{ form.namapemohon || '(Nama Pemohon)' }}
                </p>
              </div>

              <!-- Diperiksa Oleh -->
              <div class="pl-4">
                <p class="text-sm font-medium text-gray-700 underline dark:text-gray-300">Diperiksa Oleh:</p>
                
                <!-- Status Persetujuan -->
                <div class="mt-2 flex items-center gap-3">
                  <span class="text-xs text-gray-600 dark:text-gray-400">Persetujuan:</span>
                  <!-- Jika MR atau Admin bisa mengubah status -->
                  <template v-if="canApprove">
                    <label class="flex items-center">
                      <input type="radio" v-model="form.isapprove" value="2" class="h-3 w-3 text-red-600" />
                      <span class="ml-1 text-xs text-gray-600 dark:text-gray-400">Ditolak</span>
                    </label>
                    <label class="flex items-center">
                      <input type="radio" v-model="form.isapprove" value="1" class="h-3 w-3 text-green-600" />
                      <span class="ml-1 text-xs text-gray-600 dark:text-gray-400">Diterima</span>
                    </label>
                    <label class="flex items-center">
                      <input type="radio" v-model="form.isapprove" value="" class="h-3 w-3" />
                      <span class="ml-1 text-xs text-gray-600 dark:text-gray-400">Dalam Proses</span>
                    </label>
                  </template>
                  <!-- Jika bukan MR/Admin, tampilkan status readonly -->
                  <template v-else>
                    <label class="flex items-center">
                      <input type="radio" :checked="form.isapprove === '2'" disabled class="h-3 w-3" />
                      <span class="ml-1 text-xs text-gray-600 dark:text-gray-400">Ditolak</span>
                    </label>
                    <label class="flex items-center">
                      <input type="radio" :checked="form.isapprove === '1'" disabled class="h-3 w-3" />
                      <span class="ml-1 text-xs text-gray-600 dark:text-gray-400">Diterima</span>
                    </label>
                    <label class="flex items-center">
                      <input type="radio" :checked="!form.isapprove || form.isapprove === ''" disabled class="h-3 w-3" />
                      <span class="ml-1 text-xs text-gray-600 dark:text-gray-400">Dalam Proses</span>
                    </label>
                  </template>
                </div>

                <!-- MR Selection / Display -->
                <div class="mt-2">
                  <!-- Jika user adalah MR, tampilkan nama MR (readonly) -->
                  <div v-if="userInfo.is_mr && userInfo.mr_data" class="flex h-20 items-center justify-center rounded border border-dashed border-gray-300 bg-gray-50 dark:border-gray-600 dark:bg-gray-700">
                    <span class="text-xs text-gray-400">[ Tanda Tangan MR ]</span>
                  </div>
                  <!-- Jika admin, bisa pilih MR -->
                  <div v-else-if="userInfo.can_select_mr">
                    <select
                      v-model="form.idmr"
                      class="w-full rounded border border-gray-300 px-2 py-1 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    >
                      <option value="">Pilih MR</option>
                      <option v-for="mr in mrList" :key="mr.idmr" :value="mr.idmr">
                        {{ mr.nama }}
                      </option>
                    </select>
                    <div class="mt-1 flex h-16 items-center justify-center rounded border border-dashed border-gray-300 bg-gray-50 dark:border-gray-600 dark:bg-gray-700">
                      <span class="text-xs text-gray-400">[ Tanda Tangan MR ]</span>
                    </div>
                  </div>
                  <!-- Default: tampilkan placeholder -->
                  <div v-else class="flex h-20 items-center justify-center rounded border border-dashed border-gray-300 bg-gray-50 dark:border-gray-600 dark:bg-gray-700">
                    <span class="text-xs text-gray-400">[ Tanda Tangan MR ]</span>
                  </div>
                </div>

                <!-- Nama MR -->
                <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
                  <template v-if="userInfo.is_mr && userInfo.mr_data">
                    {{ userInfo.mr_data.nama }}
                  </template>
                  <template v-else-if="selectedMrName">
                    {{ selectedMrName }}
                  </template>
                  <template v-else>
                    * Manajemen Representatif
                  </template>
                </p>
              </div>
            </div>
          </div>

          <!-- Error Alert -->
          <div v-if="errorMessage" class="mb-4 rounded-lg border border-red-300 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20">
            <p class="text-sm text-red-800 dark:text-red-400">{{ errorMessage }}</p>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-700">
            <button
              type="button"
              @click="$router.push('/dokumen/usulan-internal')"
              class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="loading"
              class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
            >
              <svg v-if="loading" class="mr-2 h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ isEdit ? 'Simpan Perubahan' : 'Ajukan Usulan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useUsulanDokumenApi } from '@/composables/useUsulanDokumenApi';

const route = useRoute();
const router = useRouter();
const { loading, getUsulan, createUsulan, updateUsulan, getJenisDokumen, getManajemenRepresentatif, getCurrentUserInfo, getUnitKerjaUsulan } = useUsulanDokumenApi();

const isEdit = computed(() => !!route.params.id);
const usulanId = ref(null);

const unitKerjas = ref([]);
const jenisDokumen = ref([]);
const mrList = ref([]);
const userInfo = ref({
  user: null,
  is_mr: false,
  is_admin: false,
  mr_data: null,
  can_select_mr: false,
});
const errorMessage = ref('');

const form = ref({
  kodeunit: '',
  kodeunittujuan: '',
  kodejnsdoc: '',
  nodoc: '',
  namadoc: '',
  namapemohon: '',
  tglusulan: new Date().toISOString().split('T')[0],
  jnsperubahan: 'B',
  norevisi: 0,
  uraian: '',
  file_draft: null,
  idmr: '',
  isapprove: '',
});

// Computed untuk cek apakah user bisa approve/reject
const canApprove = computed(() => {
  return userInfo.value.is_mr || userInfo.value.is_admin || userInfo.value.can_select_mr;
});

// Computed untuk nama MR yang dipilih
const selectedMrName = computed(() => {
  if (!form.value.idmr) return null;
  const mr = mrList.value.find(m => m.idmr == form.value.idmr);
  return mr ? mr.nama : null;
});

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    if (file.size > 5 * 1024 * 1024) {
      alert('Ukuran file maksimal 5MB');
      event.target.value = '';
      return;
    }
    form.value.file_draft = file;
  }
};

const fetchCurrentUserInfo = async () => {
  try {
    const response = await getCurrentUserInfo();
    if (response.success) {
      userInfo.value = response.data;
      
      // Set nama pemohon dari user yang login
      if (response.data.user && !isEdit.value) {
        form.value.namapemohon = response.data.user.display_name || response.data.user.name;
      }

      // Jika user adalah MR, auto-set idmr
      if (response.data.is_mr && response.data.mr_data) {
        form.value.idmr = response.data.mr_data.idmr;
      }
    }
  } catch (error) {
    console.error('Failed to fetch user info:', error);
  }
};

const fetchUnitKerjas = async () => {
  try {
    const response = await getUnitKerjaUsulan();
    if (response.success) {
      unitKerjas.value = response.data || [];
    }
  } catch (error) {
    console.error('Failed to fetch unit kerja:', error);
  }
};

const fetchJenisDokumen = async () => {
  try {
    const response = await getJenisDokumen('I'); // Internal only
    if (response.success) {
      jenisDokumen.value = response.data || [];
      // Set default jenis dokumen
      if (jenisDokumen.value.length > 0 && !form.value.kodejnsdoc) {
        form.value.kodejnsdoc = jenisDokumen.value[0].kode;
      }
    }
  } catch (error) {
    console.error('Failed to fetch jenis dokumen:', error);
  }
};

const fetchMrList = async () => {
  try {
    const response = await getManajemenRepresentatif();
    if (response.success) {
      mrList.value = response.data || [];
    }
  } catch (error) {
    console.error('Failed to fetch MR list:', error);
  }
};

const loadUsulan = async () => {
  if (!isEdit.value) return;

  try {
    const response = await getUsulan(route.params.id);
    if (response.success) {
      const data = response.data;
      form.value = {
        kodeunit: data.kodeunit || '',
        kodeunittujuan: data.kodeunittujuan || '',
        kodejnsdoc: data.kodejnsdoc || '',
        nodoc: data.nodoc || '',
        namadoc: data.namadoc || '',
        namapemohon: data.namapemohon || '',
        tglusulan: data.tglusulan || '',
        jnsperubahan: data.jnsperubahan || 'B',
        norevisi: data.norevisi || 0,
        uraian: data.uraian || '',
        file_draft: null,
        idmr: data.idmr || '',
        isapprove: data.isapprove || '',
      };
      usulanId.value = data.id;
    }
  } catch (error) {
    console.error('Failed to load usulan:', error);
    errorMessage.value = 'Gagal memuat data usulan';
  }
};

const handleSubmit = async () => {
  errorMessage.value = '';

  // Prepare data with MR info
  const submitData = { ...form.value };
  
  // If user is MR, use their MR data
  if (userInfo.value.is_mr && userInfo.value.mr_data) {
    submitData.idmr = userInfo.value.mr_data.idmr;
    submitData.namamr = userInfo.value.mr_data.nama;
  } else if (form.value.idmr) {
    // If admin selected MR
    const selectedMr = mrList.value.find(m => m.idmr == form.value.idmr);
    if (selectedMr) {
      submitData.namamr = selectedMr.nama;
    }
  }

  try {
    let response;
    if (isEdit.value) {
      response = await updateUsulan(usulanId.value, submitData);
    } else {
      response = await createUsulan(submitData);
    }

    if (response.success) {
      alert(isEdit.value ? 'Usulan berhasil diperbarui' : 'Usulan berhasil diajukan');
      router.push('/dokumen/usulan-internal');
    }
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Gagal menyimpan usulan';
  }
};

onMounted(async () => {
  // Fetch user info first to set pemohon name
  await fetchCurrentUserInfo();
  
  // Then fetch other data
  fetchUnitKerjas();
  fetchJenisDokumen();
  fetchMrList();
  
  if (route.params.id) {
    usulanId.value = route.params.id;
    loadUsulan();
  }
});
</script>
