<template>
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Administrasi SIM</h1>
                    <p class="mt-2 text-sm text-gray-600">Dashboard monitoring aktivitas pengguna sistem</p>
                </div>
                <button @click="refreshAllData" :disabled="isRefreshing"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                    <svg v-if="!isRefreshing" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span>{{ isRefreshing ? 'Memuat...' : 'Refresh' }}</span>
                </button>
            </div>

            <!-- Statistics Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Total Logins -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Login (14 Hari)</p>
                            <p class="text-2xl font-bold text-gray-900">{{ totalLogins }}</p>
                        </div>
                    </div>
                </div>

                <!-- Peak Login Time -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Waktu Login Terbanyak</p>
                            <p class="text-lg font-bold text-gray-900">{{ peakLoginTime }}</p>
                        </div>
                    </div>
                </div>

                <!-- Most Used Browser -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Browser Terpopuler</p>
                            <p class="text-lg font-bold text-gray-900">{{ mostUsedBrowser }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Switcher -->
            <div v-if="userRoles.length > 0" class="mb-6 bg-white rounded-lg shadow p-4">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex-1 min-w-[250px]">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ganti Role</label>
                        <select v-model="selectedRole" @change="handleRoleChange"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Role</option>
                            <option v-for="role in userRoles" :key="role.koderole" :value="role.koderole">
                                {{ role.namarole }}
                            </option>
                        </select>
                    </div>
                    <div v-if="currentRole" class="text-sm">
                        <span class="text-gray-600">Role Aktif:</span>
                        <span class="ml-2 px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-semibold">{{
                            getCurrentRoleName() }}</span>
                    </div>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Login Statistics Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">User Login 2 Minggu Terakhir</h2>
                    <div v-if="loadingLoginStats" class="flex justify-center items-center h-64">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                    <div v-else class="relative" style="height: 300px;">
                        <canvas ref="loginChart" class="w-full h-full"></canvas>
                    </div>
                </div>

                <!-- Login Time Distribution Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Perbandingan Waktu Login (WIB)</h2>
                    <div v-if="loadingTimeDistribution" class="flex justify-center items-center h-64">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                    <div v-else class="relative" style="height: 300px;">
                        <canvas ref="timeChart" class="w-full h-full"></canvas>
                    </div>
                </div>

                <!-- Browser Statistics Chart -->
                <div class="bg-white rounded-lg shadow p-6 lg:col-span-2">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Perbandingan Penggunaan Browser</h2>
                    <div v-if="loadingBrowserStats" class="flex justify-center items-center h-64">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-700 mb-2 text-center">Browser</h3>
                            <div class="relative" style="height: 300px;">
                                <canvas ref="browserChart" class="w-full h-full"></canvas>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-700 mb-2 text-center">Versi Browser</h3>
                            <div class="relative" style="height: 300px;">
                                <canvas ref="browserVersionChart" class="w-full h-full"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { Chart, registerables } from 'chart.js';
import axios from 'axios';
import Swal from 'sweetalert2';

Chart.register(...registerables);

const loginChart = ref(null);
const timeChart = ref(null);
const browserChart = ref(null);
const browserVersionChart = ref(null);

const loadingLoginStats = ref(true);
const loadingTimeDistribution = ref(true);
const loadingBrowserStats = ref(true);

const userRoles = ref([]);
const selectedRole = ref('');
const currentRole = ref('');
const isRefreshing = ref(false);

// Summary statistics
const totalLogins = ref(0);
const peakLoginTime = ref('-');
const mostUsedBrowser = ref('-');

let loginChartInstance = null;
let timeChartInstance = null;
let browserChartInstance = null;
let browserVersionChartInstance = null;

onMounted(async () => {
    await fetchUserRoles();
    await fetchLoginStatistics();
    await fetchLoginTimeDistribution();
    await fetchBrowserStatistics();
});

const fetchUserRoles = async () => {
    try {
        const response = await axios.get('/api/admin/user-roles');
        if (response.data.success) {
            userRoles.value = response.data.data;
        }
    } catch (error) {
        // Silently fail - roles are optional
    }
};

const handleRoleChange = async () => {
    if (!selectedRole.value) return;

    try {
        const response = await axios.post('/api/admin/change-role', {
            koderole: selectedRole.value
        });

        if (response.data.success) {
            currentRole.value = selectedRole.value;
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Role berhasil diubah',
                timer: 2000,
                showConfirmButton: false
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.response?.data?.message || 'Gagal mengubah role'
        });
    }
};

const getCurrentRoleName = () => {
    const role = userRoles.value.find(r => r.koderole === currentRole.value);
    return role ? role.namarole : currentRole.value;
};

const refreshAllData = async () => {
    isRefreshing.value = true;
    try {
        await Promise.all([
            fetchLoginStatistics(),
            fetchLoginTimeDistribution(),
            fetchBrowserStatistics()
        ]);

        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data berhasil diperbarui',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000
        });
    } catch (error) {
        // Silently fail
    } finally {
        isRefreshing.value = false;
    }
};

const fetchLoginStatistics = async () => {
    try {
        loadingLoginStats.value = true;
        const response = await axios.get('/api/admin/login-statistics');

        if (response.data.success) {
            loadingLoginStats.value = false;
            await nextTick();
            // Add small delay to ensure DOM is ready
            setTimeout(() => {
                renderLoginChart(response.data.data);
            }, 100);
        }
    } catch (error) {
        loadingLoginStats.value = false;
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Data',
            text: 'Tidak dapat memuat statistik login. Silakan refresh halaman.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    }
};

const fetchLoginTimeDistribution = async () => {
    try {
        loadingTimeDistribution.value = true;
        const response = await axios.get('/api/admin/login-time-distribution');

        if (response.data.success) {
            loadingTimeDistribution.value = false;
            await nextTick();
            // Add small delay to ensure DOM is ready
            setTimeout(() => {
                renderTimeChart(response.data.data);
            }, 50);
        }
    } catch (error) {
        loadingTimeDistribution.value = false;
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Data',
            text: 'Tidak dapat memuat distribusi waktu login. Silakan refresh halaman.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    }
};

const fetchBrowserStatistics = async () => {
    try {
        loadingBrowserStats.value = true;
        const response = await axios.get('/api/admin/browser-statistics');

        if (response.data.success) {
            loadingBrowserStats.value = false;
            await nextTick();
            // Add small delay to ensure DOM is ready
            setTimeout(() => {
                renderBrowserCharts(response.data.data);
            }, 50);
        }
    } catch (error) {
        loadingBrowserStats.value = false;
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Data',
            text: 'Tidak dapat memuat statistik browser. Silakan refresh halaman.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    }
};

const renderLoginChart = (data) => {
    if (!loginChart.value) {
        return;
    }

    if (loginChartInstance) {
        loginChartInstance.destroy();
    }

    // Calculate total logins
    totalLogins.value = data.reduce((sum, item) => sum + item.count, 0);

    const ctx = loginChart.value.getContext('2d');
    loginChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
            }),
            datasets: [{
                label: 'Jumlah Login',
                data: data.map(item => item.count),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
};

const renderTimeChart = (data) => {
    if (!timeChart.value) {
        return;
    }

    if (timeChartInstance) {
        timeChartInstance.destroy();
    }

    // Find peak login time
    const maxTime = data.reduce((max, item) => item.count > max.count ? item : max, data[0]);
    peakLoginTime.value = maxTime ? maxTime.label : '-';

    const ctx = timeChart.value.getContext('2d');
    const colors = [
        'rgb(59, 130, 246)',
        'rgb(16, 185, 129)',
        'rgb(245, 158, 11)',
        'rgb(239, 68, 68)',
        'rgb(156, 163, 175)'
    ];

    timeChartInstance = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: data.map(item => item.label),
            datasets: [{
                data: data.map(item => item.count),
                backgroundColor: colors,
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const percentage = data[context.dataIndex].percentage;
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
};

const renderBrowserCharts = (data) => {
    if (!browserChart.value || !browserVersionChart.value) {
        return;
    }

    // Find most used browser
    if (data.length > 0) {
        const maxBrowser = data.reduce((max, item) => item.count > max.count ? item : max, data[0]);
        mostUsedBrowser.value = maxBrowser ? `${maxBrowser.name} (${maxBrowser.percentage}%)` : '-';
    }

    // Browser Chart (Inner - by brand)
    if (browserChartInstance) {
        browserChartInstance.destroy();
    }

    const browserCtx = browserChart.value.getContext('2d');
    const browserColors = [
        'rgb(59, 130, 246)',
        'rgb(16, 185, 129)',
        'rgb(245, 158, 11)',
        'rgb(239, 68, 68)',
        'rgb(156, 163, 175)',
        'rgb(139, 92, 246)'
    ];

    browserChartInstance = new Chart(browserCtx, {
        type: 'doughnut',
        data: {
            labels: data.map(item => item.name),
            datasets: [{
                data: data.map(item => item.count),
                backgroundColor: browserColors,
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const percentage = data[context.dataIndex].percentage;
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Browser Version Chart (Outer - detailed versions)
    if (browserVersionChartInstance) {
        browserVersionChartInstance.destroy();
    }

    const versionCtx = browserVersionChart.value.getContext('2d');
    const versionLabels = [];
    const versionData = [];
    const versionColors = [];

    data.forEach((browser, browserIndex) => {
        browser.versions.forEach(version => {
            versionLabels.push(`${browser.name} ${version.version}`);
            versionData.push(version.count);
            versionColors.push(browserColors[browserIndex % browserColors.length]);
        });
    });

    browserVersionChartInstance = new Chart(versionCtx, {
        type: 'doughnut',
        data: {
            labels: versionLabels,
            datasets: [{
                data: versionData,
                backgroundColor: versionColors,
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            size: 10
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = versionData.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(2);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
};
</script>
