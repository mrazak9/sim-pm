<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button @click="$router.back()"
                            class="text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </button>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ isEdit ? 'Edit' : 'Tambah' }} Penugasan Audit ISO
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="handleSubmit" class="p-6">
                <div class="space-y-6">
                    <!-- Periode Audit ISO & No SK -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Periode Audit ISO <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.periodeauditiso" :disabled="isEdit" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white disabled:opacity-50">
                                <option value="">Pilih Periode</option>
                                <option v-for="periode in periodeList" :key="periode.periodeauditiso"
                                    :value="periode.periodeauditiso">
                                    {{ periode.periodeauditiso }} - {{ periode.namaperiode }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">No SK</label>
                            <input v-model="form.nosk" type="text" maxlength="30"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Nomor SK" />
                        </div>
                    </div>

                    <!-- Perihal -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Perihal</label>
                        <input v-model="form.perihal" type="text" maxlength="255"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Perihal penugasan" />
                    </div>

                    <!-- Tanggal SK & Pemberi Tugas -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal SK
                                Tugas</label>
                            <input v-model="form.tglsktgs" type="date"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Pemberi Tugas <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.pemberitugas" @change="updateNamaPemberiTugas" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Pemberi Tugas</option>
                                <option v-for="pegawai in pegawaiList" :key="pegawai.idpeg" :value="pegawai.idpeg">
                                    {{ pegawai.namapeg }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Tema Audit & Lingkup -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Tema
                                Audit</label>
                            <input v-model="form.temaaudit" type="text" maxlength="100"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Tema audit" />
                        </div>

                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Lingkup</label>
                            <input v-model="form.lingkup" type="text" maxlength="100"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Lingkup audit" />
                        </div>
                    </div>

                    <!-- Tanggal Rapat -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Awal
                                Rapat</label>
                            <input v-model="form.tglawalrapat" type="date"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Akhir
                                Rapat</label>
                            <input v-model="form.tglakhirrapat" type="date" :min="form.tglawalrapat"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>
                    </div>

                    <!-- File SK ISO -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">File SK
                            ISO</label>
                        <input v-model="form.fileskiso" type="text" maxlength="100"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Nama file SK ISO" />
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                    <button type="button" @click="$router.back()"
                        class="rounded-lg border border-gray-300 px-6 py-2 hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">
                        Batal
                    </button>
                    <button type="submit" :disabled="loading"
                        class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50">
                        <span v-if="loading"
                            class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                        <span v-else>{{ isEdit ? 'Simpan Perubahan' : 'Simpan' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </MainLayout>
</template>

<script>
import { ref, onMounted, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
    name: 'AuPenugasanIsoForm',
    components: {
        MainLayout
    },
    setup() {
        const router = useRouter();
        const route = useRoute();
        const loading = ref(false);
        const periodeList = ref([]);
        const pegawaiList = ref([]);

        const form = ref({
            periodeauditiso: '',
            nosk: '',
            perihal: '',
            tglsktgs: '',
            pemberitugas: '',
            namapemberitugas: '',
            temaaudit: '',
            lingkup: '',
            tglawalrapat: '',
            tglakhirrapat: '',
            fileskiso: ''
        });

        const isEdit = computed(() => !!route.params.id);

        const loadPeriodeList = async () => {
            try {
                const response = await axios.get('/api/periode-audit-iso');
                if (response.data.success) {
                    periodeList.value = response.data.data;
                }
            } catch (error) {
                console.error('Error loading periode:', error);
            }
        };

        const loadPegawaiList = async () => {
            try {
                const response = await axios.get('/api/pegawai');
                if (response.data.success) {
                    pegawaiList.value = response.data.data;
                }
            } catch (error) {
                console.error('Error loading pegawai:', error);
            }
        };

        const loadData = async () => {
            if (!isEdit.value) return;

            loading.value = true;
            try {
                const response = await axios.get(`/api/au-penugasan-iso/${route.params.id}`);
                if (response.data.success) {
                    const data = response.data.data;
                    form.value = {
                        periodeauditiso: data.periodeauditiso,
                        nosk: data.nosk || '',
                        perihal: data.perihal || '',
                        tglsktgs: data.tglsktgs || '',
                        pemberitugas: data.pemberitugas || '',
                        namapemberitugas: data.namapemberitugas || '',
                        temaaudit: data.temaaudit || '',
                        lingkup: data.lingkup || '',
                        tglawalrapat: data.tglawalrapat || '',
                        tglakhirrapat: data.tglakhirrapat || '',
                        fileskiso: data.fileskiso || ''
                    };
                }
            } catch (error) {
                console.error('Error loading data:', error);
                alert('Gagal memuat data penugasan ISO');
                router.back();
            } finally {
                loading.value = false;
            }
        };

        const updateNamaPemberiTugas = () => {
            const pegawai = pegawaiList.value.find(p => p.idpeg === form.value.pemberitugas);
            if (pegawai) {
                form.value.namapemberitugas = pegawai.namapeg;
            }
        };

        const handleSubmit = async () => {
            loading.value = true;
            try {
                const payload = { ...form.value };

                let response;
                if (isEdit.value) {
                    response = await axios.put(`/api/au-penugasan-iso/${route.params.id}`, payload);
                } else {
                    response = await axios.post('/api/au-penugasan-iso', payload);
                }

                if (response.data.success) {
                    alert(response.data.message);
                    router.push({ name: 'au-penugasan-iso-list' });
                }
            } catch (error) {
                console.error('Error saving data:', error);
                const message = error.response?.data?.message || 'Gagal menyimpan data';
                alert(message);
            } finally {
                loading.value = false;
            }
        };

        onMounted(() => {
            loadPeriodeList();
            loadPegawaiList();
            loadData();
        });

        return {
            loading,
            periodeList,
            pegawaiList,
            form,
            isEdit,
            updateNamaPemberiTugas,
            handleSubmit
        };
    }
};
</script>
