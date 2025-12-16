<template>
    <div class="dashboard-tendik">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Tenaga Kependidikan</h1>
            <p class="text-gray-600 mt-1">Statistik dan Distribusi Tenaga Kependidikan</p>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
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
            <!-- KPI Card -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="kpi-card kpi-card-indigo rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Total Tenaga Kependidikan</p>
                            <p class="text-3xl font-bold mt-2">{{ formatNumber(totalTendik) }}</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="kpi-card kpi-card-teal rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Jenis Tenaga</p>
                            <p class="text-3xl font-bold mt-2">{{ jumlahJenisTenaga }}</p>
                        </div>
                        <div class="kpi-icon-bg rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="kpi-card kpi-card-cyan rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-90">Jenjang Pendidikan</p>
                            <p class="text-3xl font-bold mt-2">{{ jumlahJenjangPendidikan }}</p>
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

            <!-- Grid Layout for Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Tendik per Jenjang Pendidikan - Pie Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        📚 Tenaga Kependidikan per Jenjang Pendidikan
                    </h2>
                    <div class="h-96 flex items-center justify-center">
                        <Pie :data="tendikPerJenjangChartData" :options="pieChartOptions" />
                    </div>
                </div>

                <!-- Tendik per Jenis - Pie Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        👥 Tenaga Kependidikan per Jenis
                    </h2>
                    <div class="h-96 flex items-center justify-center">
                        <Pie :data="tendikPerJenisChartData" :options="pieChartOptions" />
                    </div>
                </div>
            </div>

            <!-- Summary Table -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Ringkasan Data</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Total Tenaga Kependidikan</span>
                            <span class="text-2xl font-bold text-indigo-600">{{ formatNumber(totalTendik) }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Jumlah Jenis Tenaga</span>
                            <span class="text-2xl font-bold text-teal-600">{{ jumlahJenisTenaga }}</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Jumlah Jenjang Pendidikan</span>
                            <span class="text-2xl font-bold text-cyan-600">{{ jumlahJenjangPendidikan }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="text-gray-700 font-medium">Status</span>
                            <span class="text-lg font-semibold text-green-600">Aktif (AA, CL)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Table: Jenjang Pendidikan -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Detail per Jenjang Pendidikan</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jenjang
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jumlah
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Persentase
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="item in tendikPerJenjang" :key="item.namasingkat">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ item.namasingkat }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-900">
                                        {{ formatNumber(item.jumlah) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                        <span
                                            class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            {{ calculatePercentage(item.jumlah, totalTendik) }}%
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Table: Jenis Tenaga -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Detail per Jenis Tenaga</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jenis
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jumlah
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Persentase
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="item in tendikPerJenis" :key="item.jenis">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ item.jenis }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-900">
                                        {{ formatNumber(item.jumlah) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                        <span
                                            class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                            {{ calculatePercentage(item.jumlah, totalTendik) }}%
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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
    ArcElement,
    Title,
    Tooltip,
    Legend
} from 'chart.js';
import ChartDataLabels from 'chartjs-plugin-datalabels';
import { Pie } from 'vue-chartjs';

// Register ChartJS components
ChartJS.register(
    ArcElement,
    Title,
    Tooltip,
    Legend,
    ChartDataLabels
);

// State
const loading = ref(false);
const error = ref(null);
const tendikPerJenjang = ref([]);
const tendikPerJenis = ref([]);
const totalTendik = ref(0);

// Computed - Metrics
const jumlahJenisTenaga = computed(() => tendikPerJenis.value.length);
const jumlahJenjangPendidikan = computed(() => tendikPerJenjang.value.length);

// Chart Data - Tendik per Jenjang Pendidikan (Pie Chart)
const tendikPerJenjangChartData = computed(() => {
    const colors = [
        'rgba(239, 68, 68, 0.8)',   // Red
        'rgba(59, 130, 246, 0.8)',  // Blue
        'rgba(34, 197, 94, 0.8)',   // Green
        'rgba(168, 85, 247, 0.8)',  // Purple
        'rgba(249, 115, 22, 0.8)',  // Orange
        'rgba(236, 72, 153, 0.8)',  // Pink
        'rgba(14, 165, 233, 0.8)',  // Sky
    ];

    return {
        labels: tendikPerJenjang.value.map(item => item.namasingkat),
        datasets: [{
            label: 'Jumlah Tendik',
            data: tendikPerJenjang.value.map(item => item.jumlah),
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    };
});

// Chart Data - Tendik per Jenis (Pie Chart)
const tendikPerJenisChartData = computed(() => {
    const colors = [
        'rgba(59, 130, 246, 0.8)',  // Blue
        'rgba(34, 197, 94, 0.8)',   // Green
        'rgba(168, 85, 247, 0.8)',  // Purple
        'rgba(249, 115, 22, 0.8)',  // Orange
        'rgba(236, 72, 153, 0.8)',  // Pink
        'rgba(14, 165, 233, 0.8)',  // Sky
        'rgba(251, 191, 36, 0.8)',  // Amber
        'rgba(156, 163, 175, 0.8)', // Gray
    ];

    return {
        labels: tendikPerJenis.value.map(item => item.jenis),
        datasets: [{
            label: 'Jumlah Tendik',
            data: tendikPerJenis.value.map(item => item.jumlah),
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: '#fff'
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
                // Only show label if percentage > 3% to avoid clutter
                return percentage > 3 ? value + '\n(' + percentage + '%)' : '';
            }
        }
    }
};

// Methods
const loadDashboardData = async () => {
    loading.value = true;
    error.value = null;

    try {
        const response = await axios.get('/api/dashboard/tendik');

        if (response.data.success) {
            const data = response.data.data;
            tendikPerJenjang.value = data.tendik_per_jenjang || [];
            tendikPerJenis.value = data.tendik_per_jenis || [];
            totalTendik.value = data.total_tendik || 0;
        } else {
            error.value = 'Gagal memuat data dashboard tenaga kependidikan';
        }
    } catch (err) {
        console.error('Error loading dashboard tendik data:', err);
        error.value = err.response?.data?.message || 'Terjadi kesalahan saat memuat data';
    } finally {
        loading.value = false;
    }
};

const formatNumber = (num) => {
    if (!num) return '0';
    return new Intl.NumberFormat('id-ID').format(num);
};

const calculatePercentage = (value, total) => {
    if (!total) return '0.0';
    return ((value / total) * 100).toFixed(1);
};

// Lifecycle
onMounted(() => {
    loadDashboardData();
});
</script>

<style scoped>
.dashboard-tendik {
    padding: 2rem;
    max-width: 1920px;
    margin: 0 auto;
}

/* KPI Cards with Gradient */
.kpi-card {
    position: relative;
    overflow: hidden;
}

.kpi-card-indigo {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
}

.kpi-card-teal {
    background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
}

.kpi-card-cyan {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
}

.kpi-icon-bg {
    background-color: rgba(255, 255, 255, 0.2);
}

@media (max-width: 640px) {
    .dashboard-tendik {
        padding: 1rem;
    }
}
</style>
