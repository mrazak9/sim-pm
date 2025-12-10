<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ isEdit ? 'Edit' : 'Tambah' }} Laporan Audit Internal
                    </h3>
                    <router-link :to="{ name: 'au-laporan-audit-list' }"
                        class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </router-link>
                </div>
            </div>

            <!-- Form Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                            Periode Audit <span class="text-red-600">*</span>
                        </label>
                        <select v-model="form.periodeaudit" :disabled="isEdit" @change="onPeriodeChange"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Periode</option>
                            <option v-for="p in periodeList" :key="p.periodeaudit" :value="p.periodeaudit">
                                {{ p.keterangan }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                            Unit Kerja <span class="text-red-600">*</span>
                        </label>
                        <select v-model="form.kodeunit" :disabled="isEdit" @change="onUnitChange"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Unit</option>
                            <option v-for="u in unitList" :key="u.kodeunit" :value="u.kodeunit">
                                {{ u.namaunit }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Status</label>
                        <select v-model="form.isselesai"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="T">Belum Selesai</option>
                            <option value="Y">Selesai</option>
                        </select>
                    </div>
                </div>

                <div v-if="kodelap" class="mt-4 rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
                    <p class="text-sm text-blue-800 dark:text-blue-300">
                        <strong>Kode Laporan:</strong> {{ kodelap }}
                    </p>
                </div>

                <div v-if="!canShowTabs" class="mt-4 rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20">
                    <p class="text-sm text-yellow-800 dark:text-yellow-300">
                        Silakan pilih Periode Audit dan Unit Kerja terlebih dahulu untuk melanjutkan input data.
                    </p>
                </div>
            </div>

            <!-- Tabs -->
            <div v-if="canShowTabs">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex space-x-4 px-6" aria-label="Tabs">
                        <button @click="activeTab = 'tab1'"
                            :class="activeTab === 'tab1' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400'"
                            class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium">
                            Daftar Hadir
                        </button>
                        <button @click="activeTab = 'tab2'"
                            :class="activeTab === 'tab2' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400'"
                            class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium">
                            Perencanaan
                        </button>
                        <button @click="activeTab = 'tab3'"
                            :class="activeTab === 'tab3' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400'"
                            class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium">
                            Checklist
                        </button>
                        <button @click="activeTab = 'tab4'"
                            :class="activeTab === 'tab4' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400'"
                            class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium">
                            Temuan Positif
                        </button>
                        <button @click="activeTab = 'tab5'"
                            :class="activeTab === 'tab5' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400'"
                            class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium">
                            Temuan Audit
                        </button>
                    </nav>
                </div>

                <div class="p-6">
                    <div v-show="activeTab === 'tab1'">
                        <AuPelaksanaanTab :kodelap="kodelap" :key="tabKey" />
                    </div>
                    <div v-show="activeTab === 'tab2'">
                        <AuJadwalAuditTab :kodelap="kodelap" :key="tabKey" />
                    </div>
                    <div v-show="activeTab === 'tab3'">
                        <AuChecklistTab :kodelap="kodelap" :key="tabKey" />
                    </div>
                    <div v-show="activeTab === 'tab4'">
                        <AuSaranAuditTab :kodelap="kodelap" :key="tabKey" />
                    </div>
                    <div v-show="activeTab === 'tab5'">
                        <AuTemuanAuditTab :kodelap="kodelap" :key="tabKey" />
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
import AuPelaksanaanTab from './tabs/AuPelaksanaanTab.vue';
import AuJadwalAuditTab from './tabs/AuJadwalAuditTab.vue';
import AuChecklistTab from './tabs/AuChecklistTab.vue';
import AuSaranAuditTab from './tabs/AuSaranAuditTab.vue';
import AuTemuanAuditTab from './tabs/AuTemuanAuditTab.vue';

export default {
    name: 'AuLaporanAuditForm',
    components: {
        MainLayout,
        AuPelaksanaanTab,
        AuJadwalAuditTab,
        AuChecklistTab,
        AuSaranAuditTab,
        AuTemuanAuditTab,
    },
    data() {
        return {
            isEdit: false,
            kodelap: null,
            form: {
                periodeaudit: '',
                kodeunit: '',
                isselesai: 'T',
            },
            periodeList: [],
            unitList: [],
            errors: {},
            activeTab: 'tab1',
            tabKey: 0,
        };
    },
    computed: {
        canShowTabs() {
            return this.form.periodeaudit && this.form.kodeunit;
        },
    },
    mounted() {
        this.fetchPeriode();
        this.fetchUnit();

        if (this.$route.params.kodelap) {
            this.isEdit = true;
            this.kodelap = this.$route.params.kodelap;
            this.fetchLaporan();
        }
    },
    methods: {
        async fetchPeriode() {
            try {
                const response = await axios.get('/api/periode-audit/active');
                this.periodeList = response.data.data || response.data;
            } catch (error) {
                console.error('Error fetching periode:', error);
            }
        },
        async fetchUnit() {
            try {
                const response = await axios.get('/api/ms-unit');
                this.unitList = response.data.data || response.data;
            } catch (error) {
                console.error('Error fetching unit:', error);
            }
        },
        async fetchLaporan() {
            try {
                const response = await axios.get(`/api/au-laporan-audit/${this.kodelap}`);
                const data = response.data.data || response.data;

                this.form = {
                    periodeaudit: data.periodeaudit,
                    kodeunit: data.kodeunit,
                    isselesai: data.isselesai || 'T',
                };
            } catch (error) {
                console.error('Error fetching laporan:', error);
                Swal.fire('Error', 'Gagal mengambil data laporan', 'error');
                this.$router.push({ name: 'au-laporan-audit-list' });
            }
        },
        async onPeriodeChange() {
            this.generateKodelap();
            if (!this.isEdit && this.canShowTabs) {
                await this.ensureLaporanExists();
            }
        },
        async onUnitChange() {
            this.generateKodelap();
            if (!this.isEdit && this.canShowTabs) {
                await this.ensureLaporanExists();
            }
        },
        generateKodelap() {
            if (this.form.periodeaudit && this.form.kodeunit) {
                this.kodelap = `${this.form.periodeaudit}-${this.form.kodeunit}`;
            }
        },
        async ensureLaporanExists() {
            try {
                const response = await axios.post('/api/au-laporan-audit', this.form);
                const data = response.data.data || response.data;
                this.kodelap = data.kodelap;

                this.tabKey++;

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Laporan audit berhasil dibuat. Silakan lanjutkan input data di tab.',
                    timer: 2000,
                    showConfirmButton: false,
                });
            } catch (error) {
                if (error.response?.status === 422) {
                    this.errors = error.response.data.errors || {};
                } else if (error.response?.data?.message) {
                    Swal.fire('Error', error.response.data.message, 'error');
                }
            }
        },
        async updateLaporan() {
            try {
                await axios.put(`/api/au-laporan-audit/${this.kodelap}`, {
                    isselesai: this.form.isselesai,
                });

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Laporan audit berhasil diupdate',
                    timer: 2000,
                    showConfirmButton: false,
                });
            } catch (error) {
                console.error('Error updating laporan:', error);
                Swal.fire('Error', error.response?.data?.message || 'Gagal mengupdate laporan', 'error');
            }
        },
    },
    watch: {
        'form.isselesai'() {
            if (this.isEdit && this.kodelap) {
                this.updateLaporan();
            }
        },
    },
};
</script>
