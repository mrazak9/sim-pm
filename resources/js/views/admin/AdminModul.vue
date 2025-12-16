<template>
    <div class="admin-modul">
        <!-- Header -->
        <div class="page-header">
            <div class="header-content">
                <div class="header-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor"
                        viewBox="0 0 16 16">
                        <path
                            d="M1.5 0A1.5 1.5 0 0 0 0 1.5v13A1.5 1.5 0 0 0 1.5 16h13a1.5 1.5 0 0 0 1.5-1.5v-13A1.5 1.5 0 0 0 14.5 0h-13zM1 1.5a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 .5.5v13a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-13z" />
                        <path
                            d="M4 4h1v1H4V4zm2 0h1v1H6V4zm2 0h1v1H8V4zM4 6h1v1H4V6zm2 0h1v1H6V6zm2 0h1v1H8V6zM4 8h1v1H4V8zm2 0h1v1H6V8zm2 0h1v1H8V8zm-6 2h1v1H2v-1zm2 0h1v1H4v-1zm2 0h1v1H6v-1zm2 0h1v1H8v-1zm-6 2h1v1H2v-1zm2 0h1v1H4v-1zm2 0h1v1H6v-1zm2 0h1v1H8v-1z" />
                    </svg>
                </div>
                <div class="header-text">
                    <h1>Referensi Modul</h1>
                    <p>Master data modul dengan inline editing</p>
                </div>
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
                        <th @click="sortBy('kodemodul')" class="sortable col-kode">
                            Kode
                            <span :class="getSortIcon('kodemodul')"></span>
                        </th>
                        <th @click="sortBy('namamodul')" class="sortable col-nama">
                            Nama Modul
                            <span :class="getSortIcon('namamodul')"></span>
                        </th>
                        <th class="action-col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Existing Data Rows -->
                    <tr v-for="(item, index) in modulList" :key="item.kodemodul" :class="{
                        'alternate-bg': index % 2 === 1,
                        'edit-mode': editingId === item.kodemodul
                    }">
                        <template v-if="editingId === item.kodemodul">
                            <!-- Edit Mode -->
                            <td>{{ item.kodemodul }}</td>
                            <td>
                                <input v-model="editForm.namamodul" type="text" class="form-input-inline" maxlength="50"
                                    @keyup.enter="saveEdit" @keyup.esc="cancelEdit" />
                            </td>
                            <td class="action-col">
                                <button @click="saveEdit" class="btn-action btn-save" title="Simpan">
                                    💾
                                </button>
                                <button @click="cancelEdit" class="btn-action btn-cancel" title="Batal">
                                    ✖
                                </button>
                            </td>
                        </template>
                        <template v-else>
                            <!-- View Mode -->
                            <td>{{ item.kodemodul }}</td>
                            <td>{{ item.namamodul }}</td>
                            <td class="action-col">
                                <button @click="editRow(item)" class="btn-action btn-edit" title="Edit">
                                    ✎
                                </button>
                                <button @click="deleteRow(item)" class="btn-action btn-delete" title="Hapus">
                                    🗑
                                </button>
                            </td>
                        </template>
                    </tr>

                    <!-- Insert New Row -->
                    <tr class="insert-row">
                        <td>
                            <input v-model="newForm.kodemodul" type="text" class="form-input-inline"
                                placeholder="Kode..." maxlength="15" @keyup.enter="addNew" />
                        </td>
                        <td>
                            <input v-model="newForm.namamodul" type="text" class="form-input-inline"
                                placeholder="Nama Modul..." maxlength="50" @keyup.enter="addNew" />
                        </td>
                        <td class="action-col">
                            <button @click="addNew" class="btn-action btn-add" title="Tambah">
                                ➕
                            </button>
                        </td>
                    </tr>

                    <!-- No Data -->
                    <tr v-if="modulList.length === 0">
                        <td colspan="3" class="no-data">
                            <span class="no-data-icon">📦</span>
                            <p>Belum ada data modul</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// State
const loading = ref(false);
const error = ref(null);
const modulList = ref([]);
const editingId = ref(null);

// Sorting
const sortField = ref('kodemodul');
const sortOrder = ref('asc');

// Forms
const newForm = ref({
    kodemodul: '',
    namamodul: '',
});

const editForm = ref({
    kodemodul: '',
    namamodul: '',
});

// Methods
const fetchData = async () => {
    loading.value = true;
    error.value = null;

    try {
        const params = {
            sort_by: sortField.value,
            sort_order: sortOrder.value,
        };

        const response = await axios.get('/api/admin/modul', { params });

        if (response.data.success) {
            modulList.value = response.data.data;
        }
    } catch (err) {
        console.error('Error fetching modul:', err);
        error.value = err.response?.data?.message || err.message || 'Gagal memuat data modul';
    } finally {
        loading.value = false;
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

const addNew = async () => {
    if (!newForm.value.kodemodul.trim()) {
        alert('Kode modul harus diisi');
        return;
    }

    if (!newForm.value.namamodul.trim()) {
        alert('Nama modul harus diisi');
        return;
    }

    try {
        const response = await axios.post('/api/admin/modul', newForm.value);

        if (response.data.success) {
            newForm.value = {
                kodemodul: '',
                namamodul: '',
            };
            fetchData();
        }
    } catch (err) {
        console.error('Error adding modul:', err);
        alert(err.response?.data?.message || 'Gagal menambahkan modul');
    }
};

const editRow = (item) => {
    editingId.value = item.kodemodul;
    editForm.value = {
        kodemodul: item.kodemodul,
        namamodul: item.namamodul,
    };
};

const saveEdit = async () => {
    if (!editForm.value.namamodul.trim()) {
        alert('Nama modul harus diisi');
        return;
    }

    try {
        const response = await axios.put(`/api/admin/modul/${editForm.value.kodemodul}`, {
            namamodul: editForm.value.namamodul,
        });

        if (response.data.success) {
            editingId.value = null;
            editForm.value = {
                kodemodul: '',
                namamodul: '',
            };
            fetchData();
        }
    } catch (err) {
        console.error('Error updating modul:', err);
        alert(err.response?.data?.message || 'Gagal mengupdate modul');
    }
};

const cancelEdit = () => {
    editingId.value = null;
    editForm.value = {
        kodemodul: '',
        namamodul: '',
    };
};

const deleteRow = async (item) => {
    if (!confirm(`Hapus modul "${item.namamodul}"?`)) {
        return;
    }

    try {
        const response = await axios.delete(`/api/admin/modul/${item.kodemodul}`);

        if (response.data.success) {
            fetchData();
        }
    } catch (err) {
        console.error('Error deleting modul:', err);
        alert(err.response?.data?.message || 'Gagal menghapus modul');
    }
};

// Lifecycle
onMounted(() => {
    fetchData();
});
</script>

<style scoped>
.admin-modul {
    padding: 20px;
    max-width: 600px;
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

.col-kode {
    width: 120px;
}

.col-nama {
    width: auto;
}

.action-col {
    width: 100px;
    text-align: center;
}

.data-table td {
    padding: 10px 16px;
    font-size: 14px;
    color: #4b5563;
    border-bottom: 1px solid #f3f4f6;
}

.data-table tbody tr {
    transition: background 0.2s;
}

.data-table tbody tr:hover:not(.insert-row) {
    background: #f9fafb;
}

.data-table tbody tr.alternate-bg {
    background: #fafafa;
}

.data-table tbody tr.alternate-bg:hover {
    background: #f3f4f6;
}

.data-table tbody tr.edit-mode {
    background: #fef3c7 !important;
}

.data-table tbody tr.insert-row {
    background: #e0e7ff;
}

.data-table tbody tr.insert-row:hover {
    background: #dbeafe;
}

.form-input-inline {
    width: 100%;
    padding: 6px 8px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    font-size: 14px;
    transition: all 0.2s;
}

.form-input-inline:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
}

.btn-action {
    padding: 4px 8px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.2s;
    margin: 0 2px;
}

.btn-edit {
    background: #667eea;
    color: white;
}

.btn-edit:hover {
    background: #5568d3;
}

.btn-delete {
    background: #ef4444;
    color: white;
}

.btn-delete:hover {
    background: #dc2626;
}

.btn-save {
    background: #10b981;
    color: white;
}

.btn-save:hover {
    background: #059669;
}

.btn-cancel {
    background: #6b7280;
    color: white;
}

.btn-cancel:hover {
    background: #4b5563;
}

.btn-add {
    background: #10b981;
    color: white;
}

.btn-add:hover {
    background: #059669;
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

/* Responsive */
@media (max-width: 768px) {
    .admin-modul {
        padding: 12px;
    }

    .page-header {
        padding: 16px;
    }

    .header-text h1 {
        font-size: 20px;
    }

    .data-table th,
    .data-table td {
        padding: 8px 12px;
        font-size: 13px;
    }

    .btn-action {
        padding: 3px 6px;
        font-size: 14px;
    }
}
</style>
