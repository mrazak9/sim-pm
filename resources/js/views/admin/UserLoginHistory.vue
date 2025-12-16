<template>
    <div class="user-login-history">
        <!-- Header -->
        <div class="page-header">
            <div class="header-content">
                <div class="header-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor"
                        viewBox="0 0 16 16">
                        <path
                            d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022l-.074.997zm2.004.45a7.003 7.003 0 0 0-.985-.299l.219-.976c.383.086.76.2 1.126.342l-.36.933zm1.37.71a7.01 7.01 0 0 0-.439-.27l.493-.87a8.025 8.025 0 0 1 .979.654l-.615.789a6.996 6.996 0 0 0-.418-.302zm1.834 1.79a6.99 6.99 0 0 0-.653-.796l.724-.69c.27.285.52.59.747.91l-.818.576zm.744 1.352a7.08 7.08 0 0 0-.214-.468l.893-.45a7.976 7.976 0 0 1 .45 1.088l-.95.313a7.023 7.023 0 0 0-.179-.483zm.53 2.507a6.991 6.991 0 0 0-.1-1.025l.985-.17c.067.386.106.778.116 1.17l-1 .025zm-.131 1.538c.033-.17.06-.339.081-.51l.993.123a7.957 7.957 0 0 1-.23 1.155l-.964-.267c.046-.165.086-.332.12-.501zm-.952 2.379c.184-.29.346-.594.486-.908l.914.405c-.16.36-.345.706-.555 1.038l-.845-.535zm-.964 1.205c.122-.122.239-.248.35-.378l.758.653a8.073 8.073 0 0 1-.401.432l-.707-.707z" />
                        <path d="M8 1a7 7 0 1 0 4.95 11.95l.707.707A8.001 8.001 0 1 1 8 0v1z" />
                        <path
                            d="M7.5 3a.5.5 0 0 1 .5.5v5.21l3.248 1.856a.5.5 0 0 1-.496.868l-3.5-2A.5.5 0 0 1 7 9V3.5a.5.5 0 0 1 .5-.5z" />
                    </svg>
                </div>
                <div class="header-text">
                    <h1>Riwayat Login User</h1>
                    <p>Monitoring aktivitas login user berdasarkan role</p>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-group">
                <label for="roleFilter">Filter Role:</label>
                <select id="roleFilter" v-model="filters.role" @change="fetchData" class="form-select">
                    <option value="">Semua Role</option>
                    <option v-for="role in roles" :key="role.value" :value="role.value">
                        {{ role.label }}
                    </option>
                </select>
            </div>

            <div class="filter-group">
                <label for="perPage">Tampilkan:</label>
                <select id="perPage" v-model="pagination.perPage" @change="fetchData" class="form-select">
                    <option :value="10">10</option>
                    <option :value="15">15</option>
                    <option :value="20">20</option>
                    <option :value="25">25</option>
                    <option :value="30">30</option>
                </select>
                <span class="per-page-label">baris per halaman</span>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="loading-container">
            <div class="spinner"></div>
            <p>Memuat data...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="error-container">
            <i class="fas fa-exclamation-triangle"></i>
            <p>{{ error }}</p>
            <button @click="fetchData" class="btn-retry">Coba Lagi</button>
        </div>

        <!-- Data Table -->
        <div v-else class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th @click="sortBy('t_userid')" class="sortable">
                            User
                            <span :class="getSortIcon('t_userid')"></span>
                        </th>
                        <th @click="sortBy('t_username')" class="sortable">
                            Nama
                            <span :class="getSortIcon('t_username')"></span>
                        </th>
                        <th @click="sortBy('t_logintime')" class="sortable">
                            Login
                            <span :class="getSortIcon('t_logintime')"></span>
                        </th>
                        <th @click="sortBy('t_logouttime')" class="sortable">
                            Logout
                            <span :class="getSortIcon('t_logouttime')"></span>
                        </th>
                        <th>IP Address</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in loginHistory" :key="item.sessionid"
                        :class="{ 'alternate-bg': index % 2 === 1 }">
                        <td>{{ item.user_id }}</td>
                        <td>{{ item.username }}</td>
                        <td>{{ formatDateTime(item.login_time) }}</td>
                        <td>{{ formatDateTime(item.logout_time) }}</td>
                        <td>{{ item.ip_address || '-' }}</td>
                        <td>{{ item.os_info || '-' }}</td>
                    </tr>
                    <tr v-if="loginHistory.length === 0">
                        <td colspan="6" class="no-data">
                            <i class="fas fa-inbox"></i>
                            <p>Tidak ada data riwayat login</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="!loading && loginHistory.length > 0" class="pagination-container">
            <div class="pagination-info">
                Menampilkan {{ pagination.from }} - {{ pagination.to }} dari {{ pagination.total }} data
            </div>
            <div class="pagination-controls">
                <button @click="goToPage(1)" :disabled="pagination.currentPage === 1" class="btn-page"
                    title="Halaman Pertama">
                    «
                </button>
                <button @click="goToPage(pagination.currentPage - 1)" :disabled="pagination.currentPage === 1"
                    class="btn-page" title="Sebelumnya">
                    ‹
                </button>

                <span class="page-numbers">
                    <button v-for="page in visiblePages" :key="page" @click="goToPage(page)"
                        :class="['btn-page', { active: page === pagination.currentPage }]">
                        {{ page }}
                    </button>
                </span>

                <button @click="goToPage(pagination.currentPage + 1)"
                    :disabled="pagination.currentPage === pagination.lastPage" class="btn-page" title="Selanjutnya">
                    ›
                </button>
                <button @click="goToPage(pagination.lastPage)"
                    :disabled="pagination.currentPage === pagination.lastPage" class="btn-page"
                    title="Halaman Terakhir">
                    »
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import dayjs from 'dayjs';

// State
const loading = ref(false);
const error = ref(null);
const loginHistory = ref([]);
const roles = ref([]);

// Filters
const filters = ref({
    role: '',
});

// Sorting
const sortField = ref('t_logintime');
const sortOrder = ref('desc');

// Pagination
const pagination = ref({
    currentPage: 1,
    perPage: 15,
    total: 0,
    lastPage: 1,
    from: 0,
    to: 0,
});

// Computed
const visiblePages = computed(() => {
    const pages = [];
    const current = pagination.value.currentPage;
    const last = pagination.value.lastPage;

    // Show max 5 pages
    let start = Math.max(1, current - 2);
    let end = Math.min(last, start + 4);

    // Adjust start if we're near the end
    if (end - start < 4) {
        start = Math.max(1, end - 4);
    }

    for (let i = start; i <= end; i++) {
        pages.push(i);
    }

    return pages;
});

// Methods
const fetchData = async () => {
    loading.value = true;
    error.value = null;

    try {
        const params = {
            page: pagination.value.currentPage,
            per_page: pagination.value.perPage,
            sort_by: sortField.value,
            sort_order: sortOrder.value,
        };

        if (filters.value.role) {
            params.role = filters.value.role;
        }

        console.log('Fetching data with params:', params);
        const response = await axios.get('/api/admin/user-login-history', { params });
        console.log('Response:', response.data);

        if (response.data.success) {
            loginHistory.value = response.data.data;
            pagination.value = {
                currentPage: response.data.meta.current_page,
                perPage: response.data.meta.per_page,
                total: response.data.meta.total,
                lastPage: response.data.meta.last_page,
                from: response.data.meta.from,
                to: response.data.meta.to,
            };
        }
    } catch (err) {
        console.error('Error fetching login history:', err);
        console.error('Error response:', err.response);
        error.value = err.response?.data?.message || err.message || 'Gagal memuat data riwayat login';
    } finally {
        loading.value = false;
    }
};

const fetchRoles = async () => {
    try {
        const response = await axios.get('/api/admin/user-login-history/roles');
        if (response.data.success) {
            roles.value = response.data.data;
        }
    } catch (err) {
        console.error('Error fetching roles:', err);
    }
};

const sortBy = (field) => {
    if (sortField.value === field) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortField.value = field;
        sortOrder.value = 'asc';
    }
    fetchData();
};

const getSortIcon = (field) => {
    if (sortField.value !== field) {
        return 'sort-icon';
    }
    return sortOrder.value === 'asc' ? 'sort-icon sort-up' : 'sort-icon sort-down';
};

const goToPage = (page) => {
    if (page >= 1 && page <= pagination.value.lastPage) {
        pagination.value.currentPage = page;
        fetchData();
    }
};

const formatDateTime = (dateTime) => {
    if (!dateTime) return '-';
    try {
        return dayjs(dateTime).format('DD/MM/YYYY HH:mm:ss');
    } catch (err) {
        return dateTime;
    }
};

// Lifecycle
onMounted(() => {
    fetchRoles();
    fetchData();
});
</script>

<style scoped>
.user-login-history {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

/* Header */
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.header-content {
    display: flex;
    align-items: center;
    gap: 16px;
}

.header-icon {
    width: 56px;
    height: 56px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
}

.header-text h1 {
    margin: 0;
    font-size: 24px;
    font-weight: 600;
    color: white;
}

.header-text p {
    margin: 4px 0 0 0;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.9);
}

/* Filter Section */
.filter-section {
    background: white;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    display: flex;
    gap: 20px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-group label {
    font-size: 14px;
    font-weight: 500;
    color: #374151;
}

.form-select {
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    min-width: 150px;
    cursor: pointer;
    transition: all 0.2s;
}

.form-select:hover {
    border-color: #9ca3af;
}

.form-select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.per-page-label {
    font-size: 14px;
    color: #6b7280;
}

/* Loading & Error States */
.loading-container,
.error-container {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.spinner {
    width: 48px;
    height: 48px;
    border: 4px solid #f3f4f6;
    border-top-color: #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 16px;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.error-container i {
    font-size: 48px;
    color: #ef4444;
    margin-bottom: 16px;
}

.error-container p {
    color: #6b7280;
    margin-bottom: 16px;
}

.btn-retry {
    padding: 10px 20px;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.2s;
}

.btn-retry:hover {
    background: #5568d3;
}

/* Table */
.table-container {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table thead {
    background: #f9fafb;
}

.data-table th {
    padding: 12px 16px;
    text-align: left;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    border-bottom: 2px solid #e5e7eb;
    white-space: nowrap;
}

.data-table th.sortable {
    cursor: pointer;
    user-select: none;
    transition: background 0.2s;
}

.data-table th.sortable:hover {
    background: #f3f4f6;
}

.data-table th .sort-icon {
    margin-left: 6px;
    color: #9ca3af;
    font-size: 12px;
    display: inline-block;
}

.data-table th .sort-icon::before {
    content: '⇅';
}

.data-table th .sort-icon.sort-up::before {
    content: '↑';
    color: #667eea;
}

.data-table th .sort-icon.sort-down::before {
    content: '↓';
    color: #667eea;
}

.data-table td {
    padding: 12px 16px;
    font-size: 14px;
    color: #4b5563;
    border-bottom: 1px solid #f3f4f6;
}

.data-table tbody tr {
    transition: background 0.2s;
}

.data-table tbody tr:hover {
    background: #f9fafb;
}

.data-table tbody tr.alternate-bg {
    background: #fafafa;
}

.data-table tbody tr.alternate-bg:hover {
    background: #f3f4f6;
}

.no-data {
    text-align: center;
    padding: 60px 20px !important;
    color: #9ca3af;
}

.no-data i {
    font-size: 48px;
    margin-bottom: 12px;
    display: block;
}

.no-data p {
    margin: 0;
    font-size: 14px;
}

/* Pagination */
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.pagination-info {
    font-size: 14px;
    color: #6b7280;
}

.pagination-controls {
    display: flex;
    gap: 4px;
    align-items: center;
}

.page-numbers {
    display: flex;
    gap: 4px;
    margin: 0 8px;
}

.btn-page {
    padding: 8px 14px;
    border: 1px solid #d1d5db;
    background: white;
    color: #374151;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: all 0.2s;
    min-width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-page:hover:not(:disabled) {
    background: #f9fafb;
    border-color: #9ca3af;
}

.btn-page:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    background: #f9fafb;
}

.btn-page.active {
    background: #667eea;
    color: white;
    border-color: #667eea;
    font-weight: 600;
}

.btn-page.active:hover {
    background: #5568d3;
    border-color: #5568d3;
}

.btn-page i {
    font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
    .user-login-history {
        padding: 12px;
    }

    .page-header {
        padding: 16px;
    }

    .header-text h1 {
        font-size: 20px;
    }

    .filter-section {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-group {
        flex-direction: column;
        align-items: stretch;
    }

    .form-select {
        width: 100%;
    }

    .table-container {
        overflow-x: auto;
    }

    .data-table {
        min-width: 900px;
    }

    .pagination-container {
        flex-direction: column;
        gap: 12px;
    }
}
</style>
