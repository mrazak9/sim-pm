<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Statistika Kuesioner Non Akademik</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Lihat distribusi jawaban kuesioner per pertanyaan</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Group <span class="text-red-500">*</span>
                        </label>
                        <select v-model="filters.kodegroup" @change="onGroupChange"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Group</option>
                            <option v-for="group in groupOptions" :key="group.kodegroup" :value="group.kodegroup">
                                {{ group.namagroup }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Periode <span class="text-red-500">*</span>
                        </label>
                        <select v-model="filters.periodequisioner" @change="onPeriodeChange"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Periode</option>
                            <option v-for="periode in periodeOptions" :key="periode.periodequisioner" :value="periode.periodequisioner">
                                {{ periode.namaperiodequisioner }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Kuesioner <span class="text-red-500">*</span>
                        </label>
                        <select v-model="filters.kodequisioner" @change="onKuesionerChange"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            :disabled="!filters.kodegroup || !filters.periodequisioner">
                            <option value="">Pilih Kuesioner</option>
                            <option v-for="kuesioner in kuesionerOptions" :key="kuesioner.kodequisioner" :value="kuesioner.kodequisioner">
                                {{ kuesioner.kodequisioner }} - {{ kuesioner.namaquisioner }}
                            </option>
                        </select>
                    </div>
                    <div v-if="showUnitFilter">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit</label>
                        <select v-model="filters.kodeunit"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Unit</option>
                            <option v-for="unit in unitOptions" :key="unit.kodeunit" :value="unit.kodeunit">
                                {{ unit.namaunit }}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="loadStatistik"
                        :disabled="!filters.kodegroup || !filters.periodequisioner || !filters.kodequisioner"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed">
                        Tampilkan Statistik
                    </button>
                    <button @click="resetFilters"
                        class="inline-flex items-center rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <!-- Loading -->
                <div v-if="loading" class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <p class="mt-4 text-gray-600 dark:text-gray-400">Memuat statistik...</p>
                </div>

                <!-- Empty State -->
                <div v-else-if="!statistikData" class="text-center py-12">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <p class="mt-4 text-gray-600 dark:text-gray-400">Pilih filter dan klik "Tampilkan Statistik" untuk melihat data</p>
                </div>

                <!-- Statistik Data -->
                <div v-else>
                    <!-- Summary -->
                    <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ statistikData.namaquisioner }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Kode: {{ statistikData.kodequisioner }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ statistikData.total_responden }}</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400">Total Responden</div>
                            </div>
                        </div>
                    </div>

                    <!-- Questions List -->
                    <div class="space-y-6">
                        <div v-for="(question, index) in statistikData.questions" :key="question.noquestion"
                            class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 bg-white dark:bg-gray-800">
                            <!-- Question Header -->
                            <div class="mb-3" :style="{ paddingLeft: (question.level * 20) + 'px' }">
                                <div class="flex items-start gap-3">
                                    <span class="flex-shrink-0 inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 text-sm font-semibold">
                                        {{ index + 1 }}
                                    </span>
                                    <div class="flex-1">
                                        <h5 class="font-medium text-gray-900 dark:text-white">{{ question.question }}</h5>
                                        <div class="flex items-center gap-4 mt-1">
                                            <span class="text-xs text-gray-500 dark:text-gray-400">Kode: {{ question.kodequestion }}</span>
                                            <span class="text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                                {{ question.answertype || 'N/A' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Answer Statistics -->
                            <div class="ml-11" :style="{ paddingLeft: (question.level * 20) + 'px' }">
                                <div v-if="question.answer_stats && question.answer_stats.length > 0" class="space-y-2">
                                    <div v-for="stat in question.answer_stats" :key="stat.kodeai"
                                        class="flex items-center gap-3">
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <span class="text-sm text-gray-700 dark:text-gray-300">
                                                    {{ stat.valstring }}
                                                </span>
                                                <span class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ stat.count }} ({{ stat.percentage }}%)
                                                </span>
                                            </div>
                                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                                <div class="bg-blue-600 dark:bg-blue-500 h-2 rounded-full transition-all duration-300"
                                                    :style="{ width: stat.percentage + '%' }"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-else class="text-sm text-gray-500 dark:text-gray-400 italic">
                                    Tidak ada jawaban
                                </div>
                            </div>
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
    name: 'QuStatistikKuesionerList',
    components: { MainLayout },
    data() {
        return {
            filters: {
                kodegroup: '',
                periodequisioner: '',
                kodequisioner: '',
                kodeunit: '',
            },
            groupOptions: [],
            periodeOptions: [],
            kuesionerOptions: [],
            unitOptions: [],
            statistikData: null,
            loading: false,
        };
    },
    computed: {
        showUnitFilter() {
            return this.filters.kodegroup === 'M' || this.filters.kodegroup === 'P';
        },
    },
    mounted() {
        this.fetchFilterOptions();
    },
    methods: {
        async fetchFilterOptions() {
            try {
                const response = await axios.get('/api/qu-statistik-kuesioner/filter-options');
                if (response.data.success) {
                    this.groupOptions = response.data.data.group;
                    this.periodeOptions = response.data.data.periode;
                    this.unitOptions = response.data.data.unit;
                }
            } catch (error) {
                console.error('Error fetching filter options:', error);
                Swal.fire('Error', 'Gagal mengambil filter options', 'error');
            }
        },
        async onGroupChange() {
            this.filters.kodequisioner = '';
            this.kuesionerOptions = [];
            this.statistikData = null;
            if (this.filters.kodegroup && this.filters.periodequisioner) {
                await this.fetchKuesionerOptions();
            }
        },
        async onPeriodeChange() {
            this.filters.kodequisioner = '';
            this.kuesionerOptions = [];
            this.statistikData = null;
            if (this.filters.kodegroup && this.filters.periodequisioner) {
                await this.fetchKuesionerOptions();
            }
        },
        onKuesionerChange() {
            this.statistikData = null;
        },
        async fetchKuesionerOptions() {
            try {
                console.log('Fetching kuesioner options with:', {
                    kodegroup: this.filters.kodegroup,
                    periodequisioner: this.filters.periodequisioner,
                });
                
                const response = await axios.get('/api/qu-statistik-kuesioner/filter-options', {
                    params: {
                        kodegroup: this.filters.kodegroup,
                        periodequisioner: this.filters.periodequisioner,
                    },
                });
                
                console.log('Kuesioner options response:', response.data);
                
                if (response.data.success && response.data.data.kuesioner) {
                    this.kuesionerOptions = response.data.data.kuesioner;
                    console.log('Kuesioner options set:', this.kuesionerOptions);
                } else {
                    console.log('No kuesioner data in response');
                }
            } catch (error) {
                console.error('Error fetching kuesioner options:', error);
                if (error.response) {
                    console.error('Error response:', error.response.data);
                }
            }
        },
        async loadStatistik() {
            if (!this.filters.kodegroup || !this.filters.periodequisioner || !this.filters.kodequisioner) {
                Swal.fire('Peringatan', 'Pilih group, periode, dan kuesioner terlebih dahulu', 'warning');
                return;
            }

            this.loading = true;
            try {
                const params = {
                    kodegroup: this.filters.kodegroup,
                    periodequisioner: this.filters.periodequisioner,
                    kodequisioner: this.filters.kodequisioner,
                };

                if (this.filters.kodeunit) {
                    params.kodeunit = this.filters.kodeunit;
                }

                const response = await axios.get('/api/qu-statistik-kuesioner/statistik', { params });
                if (response.data.success) {
                    this.statistikData = response.data.data;
                }
            } catch (error) {
                console.error('Error loading statistik:', error);
                if (error.response && error.response.data) {
                    console.error('Error details:', error.response.data);
                }
                Swal.fire('Error', 'Gagal memuat statistik', 'error');
            } finally {
                this.loading = false;
            }
        },
        resetFilters() {
            this.filters = {
                kodegroup: '',
                periodequisioner: '',
                kodequisioner: '',
                kodeunit: '',
            };
            this.kuesionerOptions = [];
            this.statistikData = null;
        },
    },
};
</script>
