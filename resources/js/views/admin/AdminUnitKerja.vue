<template>
    <div class="admin-unit-kerja">
        <!-- Header -->
        <div class="page-header">
            <div class="header-content">
                <div class="header-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor"
                        viewBox="0 0 16 16">
                        <path
                            d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zM2.5 2a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3z" />
                    </svg>
                </div>
                <div class="header-text">
                    <h1>Referensi Unit Kerja</h1>
                    <p>Manajemen unit/satuan kerja dengan struktur hierarki</p>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-group">
                <label for="search">Pencarian:</label>
                <input id="search" v-model="filters.search" @input="onSearchChange" type="text"
                    placeholder="Cari kode atau nama unit..." class="form-input" />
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
            <span class="error-icon">⚠</span>
            <p>{{ error }}</p>
            <button @click="fetchData" class="btn-retry">Coba Lagi</button>
        </div>

        <!-- Data Table -->
        <div v-else class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th @click="sortBy('kodeunit')" class="sortable">
                            Kode
                            <span :class="getSortIcon('kodeunit')"></span>
                        </th>
                        <th @click="sortBy('namaunit')" class="sortable">
                            Nama Unit
                            <span :class="getSortIcon('namaunit')"></span>
                        </th>
                        <th class="action-col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in unitKerjaList" :key="item.kodeunit"
                        :class="{ 'alternate-bg': index % 2 === 1 }">
                        <td>{{ item.kodeunit }}</td>
                        <td>
                            <span :style="{ paddingLeft: item.indent + 'px' }">
                                {{ item.namaunit }}
                            </span>
                        </td>
                        <td class="action-col">
                            <button @click="editUnit(item)" class="btn-edit" title="Edit">
                                ✎
                            </button>
                        </td>
                    </tr>
                    <tr v-if="unitKerjaList.length === 0">
                        <td colspan="3" class="no-data">
                            <span class="no-data-icon">📁</span>
                            <p>Tidak ada data unit kerja</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="!loading && unitKerjaList.length > 0" class="pagination-container">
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

        <!-- Edit Modal -->
        <div v-if="showEditModal" class="modal-overlay" @click.self="closeEditModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Unit Kerja</h2>
                    <button @click="closeEditModal" class="btn-close">×</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Unit</label>
                        <input v-model="editForm.kodeunit" type="text" class="form-input" disabled />
                    </div>
                    <div class="form-group">
                        <label>Nama Unit <span class="required">*</span></label>
                        <input v-model="editForm.namaunit" type="text" class="form-input" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button @click="closeEditModal" class="btn-cancel">Batal</button>
                    <button @click="saveEdit" class="btn-save" :disabled="saving">
                        {{ saving ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

// State
const loading = ref(false);
const error = ref(null);
const unitKerjaList = ref([]);
const showEditModal = ref(false);
const saving = ref(false);

// Filters
const filters = ref({
    search: '',
});

let searchTimeout = null;

// Sorting
const sortField = ref('infoleft');
const sortOrder = ref('asc');

// Pagination
const pagination = ref({
    currentPage: 1,
    perPage: 15,
    total: 0,
    lastPage: 1,
    from: 0,
    to: 0,
});

// Edit form
const editForm = ref({
    kodeunit: '',
    namaunit: '',
});

// Computed
const visiblePages = computed(() => {
    const pages = [];
    const current = pagination.value.currentPage;
    const last = pagination.value.lastPage;

    let start = Math.max(1, current - 2);
    let end = Math.min(last, start + 4);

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

        if (filters.value.search) {
            params.search = filters.value.search;
        }

        const response = await axios.get('/api/admin/unit-kerja', { params });

        if (response.data.success) {
            unitKerjaList.value = response.data.data;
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
        console.error('Error fetching unit kerja:', err);
        error.value = err.response?.data?.message || err.message || 'Gagal memuat data unit kerja';
    } finally {
        loading.value = false;
    }
};

const onSearchChange = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        pagination.value.currentPage = 1;
        fetchData();
    }, 500);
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

const editUnit = (unit) => {
    editForm.value = {
        kodeunit: unit.kodeunit,
        namaunit: unit.namaunit,
    };
    showEditModal.value = true;
};

const closeEditModal = () => {
    showEditModal.value = false;
    editForm.value = {
        kodeunit: '',
        namaunit: '',
    };
};

const saveEdit = async () => {
    if (!editForm.value.namaunit.trim()) {
        alert('Nama unit harus diisi');
        return;
    }

    saving.value = true;

    try {
        const response = await axios.put(`/api/admin/unit-kerja/${editForm.value.kodeunit}`, {
            namaunit: editForm.value.namaunit,
        });

        if (response.data.success) {
            alert('Unit kerja berhasil diupdate');
            closeEditModal();
            fetchData();
        }
    } catch (err) {
        console.error('Error updating unit kerja:', err);
        alert(err.response?.data?.message || 'Gagal mengupdate unit kerja');
    } finally {
        saving.value = false;
    }
};

// Lifecycle
onMounted(() => {
    fetchData();
});
</script>

<style scoped>
.admin-unit-kerja {
    padding: 20px;
    max-width: 900px;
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

.form-input,
.form-select {
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    min-width: 150px;
    transition: all 0.2s;
}

.form-input {
    min-width: 250px;
}

.form-input:focus,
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

.error-icon {
    font-size: 48px;
    display: block;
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

.action-col {
    width: 80px;
    text-align: center;
}

.btn-edit {
    padding: 6px 12px;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: background 0.2s;
}

.btn-edit:hover {
    background: #5568d3;
}

.no-data {
    text-align: center;
    padding: 60px 20px !important;
    color: #9ca3af;
}

.no-data-icon {
    font-size: 48px;
    display: block;
    margin-bottom: 12px;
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

/* Modal */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    color: #111827;
}

.btn-close {
    background: none;
    border: none;
    font-size: 32px;
    color: #9ca3af;
    cursor: pointer;
    line-height: 1;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s;
}

.btn-close:hover {
    color: #374151;
}

.modal-body {
    padding: 24px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 500;
    color: #374151;
}

.required {
    color: #ef4444;
}

.form-group .form-input {
    width: 100%;
    min-width: auto;
}

.form-group .form-input:disabled {
    background: #f9fafb;
    color: #6b7280;
    cursor: not-allowed;
}

.modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

.btn-cancel,
.btn-save {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-cancel {
    background: #f3f4f6;
    color: #374151;
}

.btn-cancel:hover {
    background: #e5e7eb;
}

.btn-save {
    background: #667eea;
    color: white;
}

.btn-save:hover:not(:disabled) {
    background: #5568d3;
}

.btn-save:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-unit-kerja {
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

    .form-input,
    .form-select {
        width: 100%;
    }

    .pagination-container {
        flex-direction: column;
        gap: 12px;
    }
}
</style>
