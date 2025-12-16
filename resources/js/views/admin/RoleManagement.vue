<template>
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Manajemen Role</h1>
                <p class="mt-2 text-sm text-gray-600">Kelola role pengguna sistem</p>
            </div>

            <!-- Toolbar -->
            <div class="bg-white rounded-lg shadow mb-6 p-4">
                <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
                    <!-- Search -->
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <input v-model="searchQuery" @input="handleSearch" type="text"
                                placeholder="Cari kode atau nama role..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Add Button -->
                    <button @click="addNewRole"
                        class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Role</span>
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                                    Kode Role
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Role
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Loading State -->
                            <tr v-if="loading">
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <div class="flex justify-center items-center">
                                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600">
                                        </div>
                                        <span class="ml-3 text-gray-600">Memuat data...</span>
                                    </div>
                                </td>
                            </tr>

                            <!-- Empty State -->
                            <tr v-else-if="roles.length === 0">
                                <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="mt-2">Tidak ada data role</p>
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-for="role in roles" :key="role.koderole" class="hover:bg-gray-50">
                                <!-- Kode Role (Read-only for existing, editable for new) -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input v-if="role.isNew" v-model="role.koderole" type="text" placeholder="Kode Role"
                                        maxlength="10"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent uppercase"
                                        @input="role.koderole = role.koderole.toUpperCase()">
                                    <span v-else class="text-sm font-medium text-gray-900">{{ role.koderole }}</span>
                                </td>

                                <!-- Nama Role (Editable) -->
                                <td class="px-6 py-4">
                                    <input v-if="role.isEditing || role.isNew" v-model="role.namarole" type="text"
                                        placeholder="Nama Role"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <span v-else class="text-sm text-gray-900">{{ role.namarole }}</span>
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Edit Mode Actions -->
                                        <template v-if="role.isEditing || role.isNew">
                                            <button @click="saveRole(role)" :disabled="role.isSaving"
                                                class="text-green-600 hover:text-green-900 disabled:opacity-50"
                                                title="Simpan">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                            <button @click="cancelEdit(role)" :disabled="role.isSaving"
                                                class="text-gray-600 hover:text-gray-900 disabled:opacity-50"
                                                title="Batal">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </template>

                                        <!-- View Mode Actions -->
                                        <template v-else>
                                            <button @click="editRole(role)" class="text-blue-600 hover:text-blue-900"
                                                title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button @click="confirmDelete(role)" class="text-red-600 hover:text-red-900"
                                                title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </template>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="meta.total > 0" class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan {{ ((meta.current_page - 1) * meta.per_page) + 1 }} -
                            {{ Math.min(meta.current_page * meta.per_page, meta.total) }} dari {{ meta.total }} data
                        </div>
                        <div class="flex gap-2">
                            <button @click="changePage(meta.current_page - 1)" :disabled="meta.current_page === 1"
                                class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                                Previous
                            </button>
                            <button @click="changePage(meta.current_page + 1)"
                                :disabled="meta.current_page === meta.last_page"
                                class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

const roles = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const meta = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0
});

let searchTimeout = null;

onMounted(() => {
    fetchRoles();
});

const fetchRoles = async (page = 1) => {
    try {
        loading.value = true;
        const params = {
            page,
            per_page: meta.value.per_page,
            search: searchQuery.value
        };

        const response = await axios.get('/api/admin/roles', { params });

        if (response.data.success) {
            roles.value = response.data.data.map(role => ({
                ...role,
                isEditing: false,
                isNew: false,
                isSaving: false,
                originalData: { ...role }
            }));
            meta.value = response.data.meta;
        }
    } catch (error) {
        console.error('Failed to fetch roles:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.response?.data?.message || 'Gagal memuat data role'
        });
    } finally {
        loading.value = false;
    }
};

const handleSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetchRoles(1);
    }, 500);
};

const changePage = (page) => {
    if (page >= 1 && page <= meta.value.last_page) {
        fetchRoles(page);
    }
};

const addNewRole = () => {
    // Check if there's already a new role being added
    const hasNewRole = roles.value.some(r => r.isNew);
    if (hasNewRole) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Selesaikan penambahan role yang sedang berlangsung terlebih dahulu'
        });
        return;
    }

    // Add new empty role at the top
    roles.value.unshift({
        koderole: '',
        namarole: '',
        isEditing: false,
        isNew: true,
        isSaving: false,
        originalData: null
    });
};

const editRole = (role) => {
    // Save original data for cancel
    role.originalData = {
        koderole: role.koderole,
        namarole: role.namarole
    };
    role.isEditing = true;
};

const cancelEdit = (role) => {
    if (role.isNew) {
        // Remove new role
        const index = roles.value.findIndex(r => r === role);
        roles.value.splice(index, 1);
    } else {
        // Restore original data
        role.koderole = role.originalData.koderole;
        role.namarole = role.originalData.namarole;
        role.isEditing = false;
    }
};

const saveRole = async (role) => {
    // Validation
    if (!role.koderole || !role.koderole.trim()) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Kode role harus diisi'
        });
        return;
    }

    if (!role.namarole || !role.namarole.trim()) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Nama role harus diisi'
        });
        return;
    }

    try {
        role.isSaving = true;

        if (role.isNew) {
            // Create new role
            const response = await axios.post('/api/admin/roles', {
                koderole: role.koderole.trim().toUpperCase(),
                namarole: role.namarole.trim()
            });

            if (response.data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Role berhasil ditambahkan',
                    timer: 2000,
                    showConfirmButton: false
                });
                fetchRoles(meta.value.current_page);
            }
        } else {
            // Update existing role
            const response = await axios.put(`/api/admin/roles/${role.koderole}`, {
                namarole: role.namarole.trim()
            });

            if (response.data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Role berhasil diupdate',
                    timer: 2000,
                    showConfirmButton: false
                });
                role.isEditing = false;
                role.originalData = {
                    koderole: role.koderole,
                    namarole: role.namarole
                };
            }
        }
    } catch (error) {
        console.error('Failed to save role:', error);
        const errorMessage = error.response?.data?.message || 'Gagal menyimpan role';
        const errors = error.response?.data?.errors;

        let errorText = errorMessage;
        if (errors) {
            errorText += '\n' + Object.values(errors).flat().join('\n');
        }

        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: errorText
        });
    } finally {
        role.isSaving = false;
    }
};

const confirmDelete = (role) => {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus role "${role.namarole}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteRole(role);
        }
    });
};

const deleteRole = async (role) => {
    try {
        const response = await axios.delete(`/api/admin/roles/${role.koderole}`);

        if (response.data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Role berhasil dihapus',
                timer: 2000,
                showConfirmButton: false
            });
            fetchRoles(meta.value.current_page);
        }
    } catch (error) {
        console.error('Failed to delete role:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.response?.data?.message || 'Gagal menghapus role'
        });
    }
};
</script>
