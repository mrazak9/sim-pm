<template>
    <div class="dashboard-home">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Eksekutif</h1>
            <p class="text-gray-600 mt-1">Periode Aktif: {{ periodeAktif || '-' }}</p>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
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
                            <p class="text-sm font-medium opacity-90">Mahasiswa Baru</p>
                            <p class="text-3xl font-bold mt-2">{{ formatNumber(totalMahasiswaBaru) }}</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="kpi-card kpi-card-purple rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Total Lulusan</p>
                            <p class="text-3xl font-bold mt-2">{{ formatNumber(totalLulusan) }}</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="kpi-card kpi-card-orange rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Total Program Studi</p>
                            <p class="text-3xl font-bold mt-2">{{ prodiList.length }}</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trend Student Body - Line Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Trend Jumlah Mahasiswa</h2>
                <div class="h-80">
                    <Line :data="studentBodyChartData" :options="lineChartOptions" />
                </div>
            </div>

            <!-- Grid Layout for Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Mahasiswa Baru per Fakultas - Bar Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Mahasiswa Baru per Fakultas</h2>
                    <div class="h-80">
                        <Bar :data="mabaFakultasChartData" :options="barChartOptions" />
                    </div>
                </div>

                <!-- Lulusan per Fakultas - Bar Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Lulusan per Fakultas</h2>
                    <div class="h-80">
                        <Bar :data="lulusanFakultasChartData" :options="barChartOptions" />
                    </div>
                </div>

                <!-- Top 10 Provinsi Asal Mahasiswa - Horizontal Bar Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Top 10 Provinsi Asal Mahasiswa</h2>
                    <div class="h-80">
                        <Bar :data="provinsiChartData" :options="horizontalBarChartOptions" />
                    </div>
                </div>

                <!-- Mahasiswa Baru per Prodi - Doughnut Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Top 10 Prodi - Mahasiswa Baru</h2>
                    <div class="h-80 flex items-center justify-center">
                        <Doughnut :data="mabaProdiChartData" :options="doughnutChartOptions" />
                    </div>
                </div>
            </div>

            <!-- Comparison Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Lulusan per Prodi - Pie Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Top 10 Prodi - Lulusan</h2>
                    <div class="h-80 flex items-center justify-center">
                        <Pie :data="lulusanProdiChartData" :options="pieChartOptions" />
                    </div>
                </div>

                <!-- Summary Table -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Ringkasan Data</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Total Mahasiswa Aktif</span>
                            <span class="text-2xl font-bold text-blue-600">{{ formatNumber(totalMahasiswa) }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Mahasiswa Baru (Periode Ini)</span>
                            <span class="text-2xl font-bold text-green-600">{{ formatNumber(totalMahasiswaBaru)
                                }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Lulusan (Periode Ini)</span>
                            <span class="text-2xl font-bold text-purple-600">{{ formatNumber(totalLulusan) }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Jumlah Program Studi</span>
                            <span class="text-2xl font-bold text-orange-600">{{ prodiList.length }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Provinsi Terbanyak</span>
                            <span class="text-lg font-bold text-gray-800">{{ topProvinsi }}</span>
                        </div>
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
    PointElement,
    LineElement,
    BarElement,
    ArcElement,
    Title,
    Tooltip,
    Legend,
    Filler
} from 'chart.js';
import { Line, Bar, Doughnut, Pie } from 'vue-chartjs';

// Register ChartJS components
ChartJS.register(
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    BarElement,
    ArcElement,
    Title,
    Tooltip,
    Legend,
    Filler
);

// State
const loading = ref(false);
const error = ref(null);
const periodeAktif = ref('');
const studentBody = ref([]);
const mahasiswaAsal = ref([]);
const mahasiswaBaruFakultas = ref([]);
const mahasiswaBaruProdi = ref([]);
const lulusanFakultas = ref([]);
const lulusanProdi = ref([]);
const fakultasList = ref([]);
const prodiList = ref([]);

// Computed - KPI Metrics
const totalMahasiswa = computed(() => {
    if (studentBody.value.length === 0) return 0;
    return studentBody.value[0]?.count || 0;
});

const totalMahasiswaBaru = computed(() => {
    return mahasiswaBaruFakultas.value
        .filter(item => item.periodemasuk === periodeAktif.value)
        .reduce((sum, item) => sum + (parseInt(item.jumlah) || 0), 0);
});

const totalLulusan = computed(() => {
    return lulusanFakultas.value
        .filter(item => item.periode === periodeAktif.value)
        .reduce((sum, item) => sum + (parseInt(item.jumlah) || 0), 0);
});

const topProvinsi = computed(() => {
    if (mahasiswaAsal.value.length === 0) return '-';
    return mahasiswaAsal.value[0]?.namapropinsi || '-';
});

// Chart Data - Student Body Trend (Line Chart)
const studentBodyChartData = computed(() => {
    const sortedData = [...studentBody.value].sort((a, b) => a.periode.localeCompare(b.periode));
    return {
        labels: sortedData.map(item => item.periode),
        datasets: [{
            label: 'Jumlah Mahasiswa',
            data: sortedData.map(item => item.count),
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    };
});

// Chart Data - Mahasiswa Baru per Fakultas (Bar Chart)
const mabaFakultasChartData = computed(() => {
    const currentData = mahasiswaBaruFakultas.value
        .filter(item => item.periodemasuk === periodeAktif.value)
        .sort((a, b) => b.jumlah - a.jumlah)
        .slice(0, 10);

    return {
        labels: currentData.map(item => item.namasingkat || item.namaunit),
        datasets: [{
            label: 'Mahasiswa Baru',
            data: currentData.map(item => item.jumlah),
            backgroundColor: 'rgba(34, 197, 94, 0.8)',
            borderColor: 'rgb(34, 197, 94)',
            borderWidth: 1
        }]
    };
});

// Chart Data - Lulusan per Fakultas (Bar Chart)
const lulusanFakultasChartData = computed(() => {
    const currentData = lulusanFakultas.value
        .filter(item => item.periode === periodeAktif.value)
        .sort((a, b) => b.jumlah - a.jumlah)
        .slice(0, 10);

    return {
        labels: currentData.map(item => item.namasingkat || item.namaunit),
        datasets: [{
            label: 'Lulusan',
            data: currentData.map(item => item.jumlah),
            backgroundColor: 'rgba(168, 85, 247, 0.8)',
            borderColor: 'rgb(168, 85, 247)',
            borderWidth: 1
        }]
    };
});

// Chart Data - Top 10 Provinsi (Horizontal Bar Chart)
const provinsiChartData = computed(() => {
    const top10 = mahasiswaAsal.value
        .filter(item => item.periode === periodeAktif.value)
        .sort((a, b) => b.count - a.count)
        .slice(0, 10);

    return {
        labels: top10.map(item => item.namapropinsi),
        datasets: [{
            label: 'Jumlah Mahasiswa',
            data: top10.map(item => item.count),
            backgroundColor: 'rgba(249, 115, 22, 0.8)',
            borderColor: 'rgb(249, 115, 22)',
            borderWidth: 1
        }]
    };
});

// Chart Data - Mahasiswa Baru per Prodi (Doughnut Chart)
const mabaProdiChartData = computed(() => {
    const top10 = mahasiswaBaruProdi.value
        .filter(item => item.periodemasuk === periodeAktif.value)
        .sort((a, b) => b.jumlah - a.jumlah)
        .slice(0, 10);

    const colors = [
        'rgba(59, 130, 246, 0.8)',
        'rgba(34, 197, 94, 0.8)',
        'rgba(168, 85, 247, 0.8)',
        'rgba(249, 115, 22, 0.8)',
        'rgba(236, 72, 153, 0.8)',
        'rgba(14, 165, 233, 0.8)',
        'rgba(132, 204, 22, 0.8)',
        'rgba(251, 146, 60, 0.8)',
        'rgba(139, 92, 246, 0.8)',
        'rgba(244, 63, 94, 0.8)'
    ];

    return {
        labels: top10.map(item => item.namasingkat || item.namaunit),
        datasets: [{
            label: 'Mahasiswa Baru',
            data: top10.map(item => item.jumlah),
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    };
});

// Chart Data - Lulusan per Prodi (Pie Chart)
const lulusanProdiChartData = computed(() => {
    const top10 = lulusanProdi.value
        .filter(item => item.periode === periodeAktif.value)
        .sort((a, b) => b.jumlah - a.jumlah)
        .slice(0, 10);

    const colors = [
        'rgba(239, 68, 68, 0.8)',
        'rgba(59, 130, 246, 0.8)',
        'rgba(34, 197, 94, 0.8)',
        'rgba(168, 85, 247, 0.8)',
        'rgba(249, 115, 22, 0.8)',
        'rgba(236, 72, 153, 0.8)',
        'rgba(14, 165, 233, 0.8)',
        'rgba(132, 204, 22, 0.8)',
        'rgba(251, 146, 60, 0.8)',
        'rgba(139, 92, 246, 0.8)'
    ];

    return {
        labels: top10.map(item => item.namasingkat || item.namaunit),
        datasets: [{
            label: 'Lulusan',
            data: top10.map(item => item.jumlah),
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    };
});

// Chart Options
const lineChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true,
            position: 'top',
        },
        tooltip: {
            mode: 'index',
            intersect: false,
            callbacks: {
                label: function (context) {
                    return context.dataset.label + ': ' + formatNumber(context.parsed.y);
                }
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
                    return formatNumber(context.parsed.y) + ' mahasiswa';
                }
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
                    return formatNumber(context.parsed.x) + ' mahasiswa';
                }
            }
        }
    },
    scales: {
        x: {
            beginAtZero: true,
            ticks: {
                callback: function (value) {
                    return formatNumber(value);
                }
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
        }
    }
};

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
        }
    }
};

// Methods
const loadDashboardData = async () => {
    loading.value = true;
    error.value = null;

    try {
        const response = await axios.get('/api/dashboard');

        if (response.data.success) {
            const data = response.data.data;
            periodeAktif.value = data.periode_aktif;
            studentBody.value = data.student_body || [];
            mahasiswaAsal.value = data.mahasiswa_asal || [];
            mahasiswaBaruFakultas.value = data.mahasiswa_baru_fakultas || [];
            mahasiswaBaruProdi.value = data.mahasiswa_baru_prodi || [];
            lulusanFakultas.value = data.lulusan_fakultas || [];
            lulusanProdi.value = data.lulusan_prodi || [];
            fakultasList.value = data.fakultas_list || [];
            prodiList.value = data.prodi_list || [];
        } else {
            error.value = 'Gagal memuat data dashboard';
        }
    } catch (err) {
        console.error('Error loading dashboard data:', err);
        error.value = err.response?.data?.message || 'Terjadi kesalahan saat memuat data';
    } finally {
        loading.value = false;
    }
};

const formatNumber = (num) => {
    if (!num) return '0';
    return new Intl.NumberFormat('id-ID').format(num);
};

// Lifecycle
onMounted(() => {
    loadDashboardData();
});
</script>

<style scoped>
.dashboard-home {
    padding: 2rem;
    max-width: 1920px;
    margin: 0 auto;
}

/* KPI Cards with Gradient */
.kpi-card {
    position: relative;
    overflow: hidden;
}

.kpi-card-blue {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.kpi-card-green {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
}

.kpi-card-purple {
    background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
}

.kpi-card-orange {
    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
}

.kpi-icon-bg {
    background-color: rgba(255, 255, 255, 0.2);
}

@media (max-width: 640px) {
    .dashboard-home {
        padding: 1rem;
    }
}
</style>
