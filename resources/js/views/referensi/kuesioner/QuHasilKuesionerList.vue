<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Hasil Kuesioner Non Akademik
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Lihat hasil dan analisis kuesioner non
                            akademik</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit</label>
                        <select v-model="filters.kodeunit" @change="applyFilters"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Unit</option>
                            <option v-for="unit in unitOptions" :key="unit.kodeunit" :value="unit.kodeunit">
                                {{ unit.namaunit }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Group <span class="text-red-500">*</span>
                        </label>
                        <select v-model="filters.kodegroup" @change="applyFilters"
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
                        <select v-model="filters.periodequisioner" @change="applyFilters"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Periode</option>
                            <option v-for="periode in periodeOptions" :key="periode.periodequisioner"
                                :value="periode.periodequisioner">
                                {{ periode.namaperiodequisioner }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cari</label>
                        <input v-model="filters.search" type="text" placeholder="Kode atau nama..."
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                            @input="debouncedSearch" />
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="applyFilters"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Filter
                    </button>
                    <button @click="resetFilters"
                        class="inline-flex items-center rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                        Refresh
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3 w-16">No</th>
                            <th class="px-6 py-3 w-32">Kode</th>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3 w-32 text-center">Jumlah Responden</th>
                            <th class="px-6 py-3 w-28 text-center">Hasil Angka</th>
                            <th class="px-6 py-3 w-28 text-center">Hasil Huruf</th>
                            <th class="px-6 py-3 w-28 text-center">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="7" class="px-6 py-8 text-center">
                                <svg class="mx-auto h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </td>
                        </tr>
                        <tr v-else-if="items.length === 0">
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <span v-if="!filters.kodegroup || !filters.periodequisioner">Pilih group dan periode
                                    untuk melihat data</span>
                                <span v-else>Tidak ada data</span>
                            </td>
                        </tr>
                        <template v-else>
                            <template v-for="(item, index) in items"
                                :key="`${item.kodequisioner}-${item.kodegroup}-${item.periodequisioner}-${item.kodeunit}`">
                                <tr
                                    class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 text-gray-900 dark:text-white">{{ index + 1 }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{
                                        item.kodequisioner }}</td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-white">{{ item.namaquisioner }}</td>
                                    <td class="px-6 py-4 text-center text-gray-900 dark:text-white">{{
                                        item.jumlahresponden }}</td>
                                    <td class="px-6 py-4 text-center text-gray-900 dark:text-white">{{ item.hasil_angka
                                        || 0 }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span :class="getIndexColor(item.hasil_huruf)" class="font-semibold">
                                            {{ item.hasil_huruf || '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button @click="toggleDetail(item)" class="text-blue-600 hover:text-blue-700"
                                            title="Lihat Detail">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    :d="expandedRows[getRowKey(item)] ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7'" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="expandedRows[getRowKey(item)]" class="bg-gray-50 dark:bg-gray-900">
                                    <td colspan="7" class="px-6 py-4">
                                        <div v-if="loadingDetail[getRowKey(item)]" class="text-center py-4">
                                            <svg class="mx-auto h-6 w-6 animate-spin text-blue-600" fill="none"
                                                viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                    stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>
                                        </div>
                                        <div v-else-if="detailData[getRowKey(item)]" class="space-y-4">
                                            <!-- Summary -->
                                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                                                <div
                                                    class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                                                    <div class="text-sm text-gray-600 dark:text-gray-400">Jumlah
                                                        Pertanyaan</div>
                                                    <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                                        {{ detailData[getRowKey(item)].jumlah_pertanyaan }}
                                                    </div>
                                                </div>
                                                <div
                                                    class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                                                    <div class="text-sm text-gray-600 dark:text-gray-400">Total
                                                        Rata-rata</div>
                                                    <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                                        {{ detailData[getRowKey(item)].total_rata_rata.toFixed(2) }}
                                                    </div>
                                                </div>
                                                <div
                                                    class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                                                    <div class="text-sm text-gray-600 dark:text-gray-400">Index Angka
                                                    </div>
                                                    <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                                        {{ detailData[getRowKey(item)].index_angka }}
                                                    </div>
                                                </div>
                                                <div
                                                    class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                                                    <div class="text-sm text-gray-600 dark:text-gray-400">Index Huruf
                                                    </div>
                                                    <div class="text-2xl font-bold"
                                                        :class="getIndexColor(detailData[getRowKey(item)].index_huruf)">
                                                        {{ detailData[getRowKey(item)].index_huruf }}
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Detail Pertanyaan -->
                                            <div
                                                class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                                                <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                                                    <h4 class="font-semibold text-gray-900 dark:text-white">Detail
                                                        Pertanyaan</h4>
                                                </div>
                                                <div class="overflow-x-auto">
                                                    <table class="w-full text-sm">
                                                        <thead class="bg-gray-50 dark:bg-gray-700">
                                                            <tr>
                                                                <th
                                                                    class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300 w-16">
                                                                    No</th>
                                                                <th
                                                                    class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300 w-32">
                                                                    Kode</th>
                                                                <th
                                                                    class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">
                                                                    Pertanyaan</th>
                                                                <th
                                                                    class="px-4 py-2 text-center text-xs font-medium text-gray-700 dark:text-gray-300 w-24">
                                                                    Bobot</th>
                                                                <th
                                                                    class="px-4 py-2 text-center text-xs font-medium text-gray-700 dark:text-gray-300 w-32">
                                                                    Rata-rata</th>
                                                                <th
                                                                    class="px-4 py-2 text-center text-xs font-medium text-gray-700 dark:text-gray-300 w-32">
                                                                    Nilai Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(detail, idx) in detailData[getRowKey(item)].detail"
                                                                :key="detail.noquestion"
                                                                class="border-b border-gray-200 dark:border-gray-700">
                                                                <td class="px-4 py-2 text-gray-900 dark:text-white">{{
                                                                    idx + 1 }}</td>
                                                                <td class="px-4 py-2 text-gray-900 dark:text-white">{{
                                                                    detail.kodequestion }}</td>
                                                                <td class="px-4 py-2 text-gray-900 dark:text-white">{{
                                                                    detail.question }}</td>
                                                                <td
                                                                    class="px-4 py-2 text-center text-gray-900 dark:text-white">
                                                                    {{ detail.bobot }}</td>
                                                                <td
                                                                    class="px-4 py-2 text-center text-gray-900 dark:text-white">
                                                                    {{ detail.rata_rata ?
                                                                    parseFloat(detail.rata_rata).toFixed(2) : '-' }}
                                                                </td>
                                                                <td
                                                                    class="px-4 py-2 text-center text-gray-900 dark:text-white">
                                                                    {{ detail.nilai_total ?
                                                                    parseFloat(detail.nilai_total).toFixed(2) : '-' }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <!-- Saran Responden -->
                                            <div
                                                class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                                                <div
                                                    class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                                                    <h4 class="font-semibold text-gray-900 dark:text-white">Saran
                                                        Responden</h4>
                                                    <button @click="toggleSaran(item)"
                                                        class="text-blue-600 hover:text-blue-700 text-sm">
                                                        {{ showSaran[getRowKey(item)] ? 'Sembunyikan' : 'Tampilkan' }}
                                                    </button>
                                                </div>
                                                <div v-if="showSaran[getRowKey(item)]" class="p-4">
                                                    <div v-if="loadingSaran[getRowKey(item)]" class="text-center py-4">
                                                        <svg class="mx-auto h-6 w-6 animate-spin text-blue-600"
                                                            fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                                stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor"
                                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                                        </svg>
                                                    </div>
                                                    <div v-else-if="saranData[getRowKey(item)] && saranData[getRowKey(item)].length > 0"
                                                        class="space-y-3">
                                                        <div v-for="(saran, idx) in saranData[getRowKey(item)]"
                                                            :key="idx"
                                                            class="p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                                            <div class="text-sm text-gray-900 dark:text-white">{{
                                                                saran.saran }}</div>
                                                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                                <span v-if="saran.namaresponden" class="font-medium">{{ saran.namaresponden }}</span>
                                                                <span v-if="saran.namaresponden && saran.tglpengisian"> - </span>
                                                                {{ formatDate(saran.tglpengisian) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div v-else class="text-center text-gray-500 py-4">Tidak ada saran
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </MainLayout>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';
import MainLayout from '@/layouts/MainLayout.vue';

export default {
    name: 'QuHasilKuesionerList',
    components: { MainLayout },
    data() {
        return {
            items: [],
            loading: false,
            filters: {
                kodegroup: '',
                periodequisioner: '',
                kodeunit: '',
                search: '',
            },
            groupOptions: [],
            periodeOptions: [],
            unitOptions: [],
            expandedRows: {},
            loadingDetail: {},
            detailData: {},
            showSaran: {},
            loadingSaran: {},
            saranData: {},
            searchTimeout: null,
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
                const response = await axios.get('/api/qu-hasil-kuesioner/filter-options');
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
        debouncedSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.applyFilters();
            }, 500);
        },
        async applyFilters() {
            if (!this.filters.kodegroup || !this.filters.periodequisioner) {
                this.items = [];
                return;
            }

            this.loading = true;
            try {
                const response = await axios.get('/api/qu-hasil-kuesioner', { params: this.filters });
                if (response.data.success) {
                    this.items = response.data.data;
                    this.expandedRows = {};
                    this.detailData = {};
                    this.showSaran = {};
                    this.saranData = {};
                }
            } catch (error) {
                console.error('Error fetching data:', error);
                Swal.fire('Error', 'Gagal mengambil data', 'error');
            } finally {
                this.loading = false;
            }
        },
        resetFilters() {
            this.filters = {
                kodegroup: '',
                periodequisioner: '',
                kodeunit: '',
                search: '',
            };
            this.items = [];
            this.expandedRows = {};
            this.detailData = {};
            this.showSaran = {};
            this.saranData = {};
        },
        getRowKey(item) {
            return `${item.kodequisioner}-${item.kodegroup}-${item.periodequisioner}-${item.kodeunit}`;
        },
        async toggleDetail(item) {
            const key = this.getRowKey(item);

            if (this.expandedRows[key]) {
                this.expandedRows[key] = false;
                return;
            }

            this.expandedRows[key] = true;

            if (!this.detailData[key]) {
                this.loadingDetail[key] = true;
                try {
                    const params = {
                        kodequisioner: item.kodequisioner,
                        kodegroup: item.kodegroup,
                        periodequisioner: item.periodequisioner,
                    };
                    
                    // Only add kodeunit if it exists and is not empty
                    if (item.kodeunit) {
                        params.kodeunit = item.kodeunit;
                    }
                    
                    const response = await axios.get('/api/qu-hasil-kuesioner/detail', { params });
                    if (response.data.success) {
                        this.detailData[key] = response.data.data;
                    }
                } catch (error) {
                    console.error('Error fetching detail:', error);
                    if (error.response && error.response.data) {
                        console.error('Error details:', error.response.data);
                    }
                    Swal.fire('Error', 'Gagal mengambil detail', 'error');
                } finally {
                    this.loadingDetail[key] = false;
                }
            }
        },
        async toggleSaran(item) {
            const key = this.getRowKey(item);

            if (this.showSaran[key]) {
                this.showSaran[key] = false;
                return;
            }

            this.showSaran[key] = true;

            if (!this.saranData[key]) {
                this.loadingSaran[key] = true;
                try {
                    const params = {
                        kodequisioner: item.kodequisioner,
                        kodegroup: item.kodegroup,
                        periodequisioner: item.periodequisioner,
                    };
                    
                    // Only add kodeunit if it exists and is not empty
                    if (item.kodeunit) {
                        params.kodeunit = item.kodeunit;
                    }
                    
                    const response = await axios.get('/api/qu-hasil-kuesioner/saran', { params });
                    if (response.data.success) {
                        this.saranData[key] = response.data.data;
                    }
                } catch (error) {
                    console.error('Error fetching saran:', error);
                    if (error.response && error.response.data) {
                        console.error('Error details:', error.response.data);
                    }
                    Swal.fire('Error', 'Gagal mengambil saran', 'error');
                } finally {
                    this.loadingSaran[key] = false;
                }
            }
        },
        getIndexColor(index) {
            const colors = {
                'A': 'text-green-600 dark:text-green-400',
                'B': 'text-blue-600 dark:text-blue-400',
                'C': 'text-yellow-600 dark:text-yellow-400',
                'D': 'text-orange-600 dark:text-orange-400',
                'E': 'text-red-600 dark:text-red-400',
            };
            return colors[index] || 'text-gray-600 dark:text-gray-400';
        },
        formatDate(date) {
            if (!date) return '-';
            const d = new Date(date);
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();
            return `${day}/${month}/${year}`;
        },
    },
};
</script>
