<template>
    <div class="dashboard-dosen">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Dosen</h1>
            <p class="text-gray-600 mt-1">Periode Aktif: {{ periodeAktif || '-' }}</p>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600"></div>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <p class="text-red-800">{{ error }}</p>
            <button @click="loadDashboardData" class="mt-2 text-red-600 hover:text-red-800 underline">
                Coba Lagi
            </button>
        </div>

        <!-- Dashboard Content -->
        <div v-else class="space-y-6">
            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="kpi-card kpi-card-purple rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Total Dosen</p>
                            <p class="text-3xl font-bold mt-2">{{ formatNumber(totalDosen) }}</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="kpi-card kpi-card-blue rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Total Mahasiswa</p>
                            <p class="text-3xl font-bold mt-2">{{ formatNumber(totalMahasiswa) }}</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="kpi-card kpi-card-green rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Rasio Dosen:Mahasiswa</p>
                            <p class="text-3xl font-bold mt-2">{{ rasioDosenMahasiswa }}</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="kpi-card kpi-card-orange rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Rata-rata Kehadiran</p>
                            <p class="text-3xl font-bold mt-2">{{ rataRataKehadiran }}%</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid Layout for Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Dosen per Jenjang Pendidikan - Pie Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Dosen per Jenjang Pendidikan</h2>
                    <div class="h-80 flex items-center justify-center">
                        <Pie :data="dosenPerJenjangChartData" :options="pieChartOptions" />
                    </div>
                </div>

                <!-- Dosen per Jabatan Fungsional - Doughnut Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Dosen per Jabatan Fungsional</h2>
                    <div class="h-80 flex items-center justify-center">
                        <Doughnut :data="dosenPerJabatanChartData" :options="doughnutChartOptions" />
                    </div>
                </div>
            </div>

            <!-- Jumlah Dosen per Prodi - Bar Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Top 10 Prodi - Jumlah Dosen</h2>
                <div class="h-80">
                    <Bar :data="jumlahDosenPerProdiChartData" :options="barChartOptions" />
                </div>
            </div>

            <!-- Kehadiran Dosen per Prodi - Horizontal Bar Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Top 10 Prodi - Kehadiran Dosen (%)</h2>
                <div class="h-80">
                    <Bar :data="kehadiranPerProdiChartData" :options="horizontalBarChartOptions" />
                </div>
            </div>

            <!-- Top 25 Dosen dengan Kehadiran Tertinggi -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Top 25 Dosen - Kehadiran Tertinggi</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Rank
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    NIP
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Dosen
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jml Mengajar
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jml Hadir
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    % Kehadiran
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="(dosen, index) in kehadiranPerDosen" :key="dosen.nip"
                                :class="{ 'bg-green-50': index < 3 }">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <span v-if="index === 0" class="text-yellow-500">🥇</span>
                                    <span v-else-if="index === 1" class="text-gray-400">🥈</span>
                                    <span v-else-if="index === 2" class="text-orange-600">🥉</span>
                                    <span v-else>{{ index + 1 }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ dosen.nip }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ dosen.namadosen }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-900">
                                    {{ dosen.jmlmengajar }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-900">
                                    {{ dosen.jmlhadir }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                        :class="getKehadiranBadgeClass(dosen.persenhadir)">
                                        {{ formatNumber(dosen.persenhadir) }}%
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary Table -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Ringkasan Data</h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                        <span class="text-gray-700 font-medium">Total Dosen Aktif</span>
                        <span class="text-2xl font-bold text-purple-600">{{ formatNumber(totalDosen) }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                        <span class="text-gray-700 font-medium">Total Mahasiswa Aktif</span>
                        <span class="text-2xl font-bold text-blue-600">{{ formatNumber(totalMahasiswa) }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                        <span class="text-gray-700 font-medium">Rasio Dosen:Mahasiswa</span>
                        <span class="text-2xl font-bold text-green-600">{{ rasioDosenMahasiswa }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                        <span class="text-gray-700 font-medium">Rata-rata Kehadiran Dosen</span>
                        <span class="text-2xl font-bold text-orange-600">{{ rataRataKehadiran }}%</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                        <span class="text-gray-700 font-medium">Jumlah Program Studi</span>
                        <span class="text-2xl font-bold text-gray-800">{{ jumlahDosenPerProdi.length }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    ArcElement,
    Title,
    Tooltip,
    Legend
} from 'chart.js';
import ChartDataLabels from 'chartjs-plugin-datalabels';
import { Bar, Pie, Doughnut } from 'vue-chartjs';

// Register ChartJS components
ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    ArcElement,
    Title,
    Tooltip,
    Legend,
    ChartDataLabels
);

// State
const loading = ref(false);
const error = ref(null);
const periodeAktif = ref('');
const dosenPerJenjang = ref([]);
const dosenPerJabatan = ref([]);
const kehadiranPerProdi = ref([]);
const kehadiranPerDosen = ref([]);
const jumlahDosenPerProdi = ref([]);
const jumlahMahasiswaPerProdi = ref([]);
const totalDosen = ref(0);
const totalMahasiswa = ref(0);

// Computed - KPI Metrics
const rasioDosenMahasiswa = computed(() => {
    if (totalDosen.value === 0) return '0:0';
    const rasio = Math.round(totalMahasiswa.value / totalDosen.value);
    return `1:${rasio}`;
});

const rataRataKehadiran = computed(() => {
    if (kehadiranPerProdi.value.length === 0) return '0';
    const total = kehadiranPerProdi.value.reduce((sum, item) => sum + parseFloat(item.persenhadir || 0), 0);
    const avg = total / kehadiranPerProdi.value.length;
    return avg.toFixed(1);
});

// Chart Data - Dosen per Jenjang Pendidikan (Pie Chart)
const dosenPerJenjangChartData = computed(() => {
    const colors = [
        'rgba(239, 68, 68, 0.8)',   // Red
        'rgba(59, 130, 246, 0.8)',  // Blue
        'rgba(34, 197, 94, 0.8)',   // Green
        'rgba(168, 85, 247, 0.8)',  // Purple
        'rgba(249, 115, 22, 0.8)',  // Orange
    ];

    return {
        labels: dosenPerJenjang.value.map(item => item.namapendidikan || 'Tidak Diketahui'),
        datasets: [{
            label: 'Jumlah Dosen',
            data: dosenPerJenjang.value.map(item => item.jumlah_dosen),
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    };
});

// Chart Data - Dosen per Jabatan Fungsional (Doughnut Chart)
const dosenPerJabatanChartData = computed(() => {
    const colors = [
        'rgba(59, 130, 246, 0.8)',
        'rgba(34, 197, 94, 0.8)',
        'rgba(168, 85, 247, 0.8)',
        'rgba(249, 115, 22, 0.8)',
        'rgba(236, 72, 153, 0.8)',
        'rgba(14, 165, 233, 0.8)',
        'rgba(251, 191, 36, 0.8)',
    ];

    return {
        labels: dosenPerJabatan.value.map(item => item.jabatanfungsional || 'Tidak Diketahui'),
        datasets: [{
            label: 'Jumlah Dosen',
            data: dosenPerJabatan.value.map(item => item.jumlah_dosen),
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    };
});

// Chart Data - Jumlah Dosen per Prodi (Bar Chart)
const jumlahDosenPerProdiChartData = computed(() => {
    const top10 = [...jumlahDosenPerProdi.value]
        .sort((a, b) => b.jumlah_dosen - a.jumlah_dosen)
        .slice(0, 10);

    return {
        labels: top10.map(item => item.namasingkat || item.namaunit),
        datasets: [{
            label: 'Jumlah Dosen',
            data: top10.map(item => item.jumlah_dosen),
            backgroundColor: 'rgba(168, 85, 247, 0.8)',
            borderColor: 'rgb(168, 85, 247)',
            borderWidth: 1
        }]
    };
});

// Chart Data - Kehadiran per Prodi (Horizontal Bar Chart)
const kehadiranPerProdiChartData = computed(() => {
    const top10 = [...kehadiranPerProdi.value]
        .sort((a, b) => b.persenhadir - a.persenhadir)
        .slice(0, 10);

    return {
        labels: top10.map(item => item.namasingkat || item.namaunit),
        datasets: [{
            label: 'Kehadiran (%)',
            data: top10.map(item => item.persenhadir),
            backgroundColor: 'rgba(34, 197, 94, 0.8)',
            borderColor: 'rgb(34, 197, 94)',
            borderWidth: 1
        }]
    };
});

// Chart Options
const pieChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'right',
            labels: {
                boxWidth: 15,
                padding: 10,
                font: {
                    size: 11
                }
            }
        },
        tooltip: {
            callbacks: {
                label: function (context) {
                    const label = context.label || '';
                    const value = context.parsed || 0;
                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                    const percentage = ((value / total) * 100).toFixed(1);
                    return label + ': ' + formatNumber(value) + ' (' + percentage + '%)';
                }
            }
        },
        datalabels: {
            color: '#fff',
            font: {
                weight: 'bold',
                size: 14
            },
            formatter: (value, context) => {
                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                const percentage = ((value / total) * 100).toFixed(1);
                return value + '\n(' + percentage + '%)';
            }
        }
    }
};

const doughnutChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'right',
            labels: {
                boxWidth: 15,
                padding: 10,
                font: {
                    size: 11
                }
            }
        },
        tooltip: {
            callbacks: {
                label: function (context) {
                    const label = context.label || '';
                    const value = context.parsed || 0;
                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                    const percentage = ((value / total) * 100).toFixed(1);
                    return label + ': ' + formatNumber(value) + ' (' + percentage + '%)';
                }
            }
        },
        datalabels: {
            color: '#fff',
            font: {
                weight: 'bold',
                size: 12
            },
            formatter: (value, context) => {
                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                const percentage = ((value / total) * 100).toFixed(1);
                // Only show label if percentage > 5% to avoid clutter
                return percentage > 5 ? value + '\n(' + percentage + '%)' : '';
            }
        }
    }
};

const barChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        },
        tooltip: {
            callbacks: {
                label: function (context) {
                    return formatNumber(context.parsed.y) + ' dosen';
                }
            }
        },
        datalabels: {
            anchor: 'end',
            align: 'top',
            color: '#4B5563',
            font: {
                weight: 'bold',
                size: 11
            },
            formatter: (value) => {
                return formatNumber(value);
            }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                callback: function (value) {
                    return formatNumber(value);
                }
            }
        }
    }
};

const horizontalBarChartOptions = {
    indexAxis: 'y',
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        },
        tooltip: {
            callbacks: {
                label: function (context) {
                    return formatNumber(context.parsed.x) + '%';
                }
            }
        },
        datalabels: {
            anchor: 'end',
            align: 'right',
            color: '#4B5563',
            font: {
                weight: 'bold',
                size: 11
            },
            formatter: (value) => {
                return formatNumber(value) + '%';
            }
        }
    },
    scales: {
        x: {
            beginAtZero: true,
            max: 100,
            ticks: {
                callback: function (value) {
                    return value + '%';
                }
            }
        }
    }
};

// Methods
const loadDashboardData = async () => {
    loading.value = true;
    error.value = null;

    try {
        const response = await axios.get('/api/dashboard/dosen');

        if (response.data.success) {
            const data = response.data.data;
            periodeAktif.value = data.periode_aktif;
            dosenPerJenjang.value = data.dosen_per_jenjang || [];
            dosenPerJabatan.value = data.dosen_per_jabatan || [];
            kehadiranPerProdi.value = data.kehadiran_per_prodi || [];
            kehadiranPerDosen.value = data.kehadiran_per_dosen || [];
            jumlahDosenPerProdi.value = data.jumlah_dosen_per_prodi || [];
            jumlahMahasiswaPerProdi.value = data.jumlah_mahasiswa_per_prodi || [];
            totalDosen.value = data.total_dosen || 0;
            totalMahasiswa.value = data.total_mahasiswa || 0;
        } else {
            error.value = 'Gagal memuat data dashboard dosen';
        }
    } catch (err) {
        console.error('Error loading dashboard dosen data:', err);
        error.value = err.response?.data?.message || 'Terjadi kesalahan saat memuat data';
    } finally {
        loading.value = false;
    }
};

const formatNumber = (num) => {
    if (!num) return '0';
    return new Intl.NumberFormat('id-ID').format(num);
};

const getKehadiranBadgeClass = (persenhadir) => {
    const persen = parseFloat(persenhadir);
    if (persen >= 90) return 'bg-green-100 text-green-800';
    if (persen >= 75) return 'bg-blue-100 text-blue-800';
    if (persen >= 60) return 'bg-yellow-100 text-yellow-800';
    return 'bg-red-100 text-red-800';
};

// Lifecycle
onMounted(() => {
    loadDashboardData();
});
</script>

<style scoped>
.dashboard-dosen {
    padding: 2rem;
    max-width: 1920px;
    margin: 0 auto;
}

/* KPI Cards with Gradient */
.kpi-card {
    position: relative;
    overflow: hidden;
}

.kpi-card-purple {
    background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
}

.kpi-card-blue {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.kpi-card-green {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
}

.kpi-card-orange {
    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
}

.kpi-icon-bg {
    background-color: rgba(255, 255, 255, 0.2);
}

@media (max-width: 640px) {
    .dashboard-dosen {
        padding: 1rem;
    }
}
</style>
