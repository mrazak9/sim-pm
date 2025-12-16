<template>
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Manajemen User</h1>
                <p class="mt-2 text-sm text-gray-600">Kelola user dan role pengguna sistem</p>
            </div>

            <!-- Toolbar -->
            <div class="bg-white rounded-lg shadow mb-6 p-4">
                <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
                    <div class="flex flex-col sm:flex-row gap-4 flex-1">
                        <!-- Search -->
                        <div class="flex-1 max-w-md">
                            <div class="relative">
                                <input v-model="searchQuery" @input="handleSearch" type="text"
                                    placeholder="Cari username, nama, atau email..."
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Status Filter -->
                        <select v-model="statusFilter" @change="fetchUsers(1)"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                    <!-- Add Button -->
                    <button @click="openAddModal"
                        class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah User</span>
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
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Username
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Lengkap
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Email
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Roles
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-40">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Loading State -->
                            <tr v-if="loading">
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex justify-center items-center">
                                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600">
                                        </div>
                                        <span class="ml-3 text-gray-600">Memuat data...</span>
                                    </div>
                                </td>
                            </tr>

                            <!-- Empty State -->
                            <tr v-else-if="users.length === 0">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <p class="mt-2">Tidak ada data user</p>
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-for="user in users" :key="user.userid" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">{{ user.username }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">{{ user.userdesc }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-500">{{ user.email || '-' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        <span v-for="role in (user.legacy_roles || [])" :key="role.id"
                                            class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800"
                                            :title="role.unit_name ? `Unit: ${role.unit_name}` : ''">
                                            {{ role.display_name || role.name }}
                                        </span>
                                        <span v-if="!user.legacy_roles || user.legacy_roles.length === 0"
                                            class="text-sm text-gray-400">-</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        :class="user.isactive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                        class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full">
                                        {{ user.isactive ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="openEditModal(user)" class="text-blue-600 hover:text-blue-900"
                                            title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button @click="confirmDelete(user)" class="text-red-600 hover:text-red-900"
                                            title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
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

            <!-- Add/Edit Modal -->
            <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" @click.self="closeModal">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                    <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="closeModal"></div>

                    <div
                        class="relative inline-block w-full max-w-2xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-lg">
                        <!-- Modal Header -->
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">
                                {{ isEditMode ? 'Edit User' : 'Tambah User' }}
                            </h3>
                            <button @click="closeModal" class="text-gray-400 hover:text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Modal Body -->
                        <div class="space-y-4">
                            <!-- Username -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                                <input v-model="formData.username" type="text" :disabled="isEditMode"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed">
                            </div>

                            <!-- Nama Lengkap -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                                <input v-model="formData.userdesc" type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input v-model="formData.email" type="email"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            <!-- Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Password {{ isEditMode ? '(kosongkan jika tidak diubah)' : '*' }}
                                </label>
                                <input v-model="formData.password" type="password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                                <select v-model="formData.isactive"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option :value="1">Aktif</option>
                                    <option :value="0">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="flex justify-end gap-3 mt-6">
                            <button @click="closeModal" :disabled="isSaving"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50">
                                Batal
                            </button>
                            <button @click="saveUser" :disabled="isSaving"
                                class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700 disabled:opacity-50 flex items-center gap-2">
                                <svg v-if="isSaving" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span>{{ isSaving ? 'Menyimpan...' : 'Simpan' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Management Modal -->
            <div v-if="showRoleModal" class="fixed inset-0 z-50 overflow-y-auto" @click.self="closeRoleModal">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                    <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="closeRoleModal">
                    </div>

                    <div
                        class="relative inline-block w-full max-w-2xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-lg">
                        <!-- Modal Header -->
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">Kelola Role User</h3>
                                <p class="text-sm text-gray-500 mt-1">{{ selectedUser?.userdesc }} ({{
                                    selectedUser?.username }})</p>
                            </div>
                            <button @click="closeRoleModal" class="text-gray-400 hover:text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Add Role Form -->
                        <div class="bg-gray-50 p-4 rounded-lg mb-4">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Tambah Role</h4>
                            <div class="flex gap-3">
                                <select v-model="newRole.koderole"
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="">Pilih Role</option>
                                    <option v-for="role in availableRoles" :key="role.koderole" :value="role.koderole">
                                        {{ role.namarole }}
                                    </option>
                                </select>
                                <input v-model="newRole.kodeunit" type="text" placeholder="Kode Unit (opsional)"
                                    class="w-40 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <button @click="addRole" :disabled="!newRole.koderole || isAddingRole"
                                    class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <svg v-if="isAddingRole" class="animate-spin h-5 w-5" fill="none"
                                        viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    <span v-else>Tambah</span>
                                </button>
                            </div>
                        </div>

                        <!-- Current Roles List -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Role Saat Ini</h4>
                            <div v-if="userRoles.length === 0" class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="mt-2">User belum memiliki role</p>
                            </div>
                            <div v-else class="space-y-2">
                                <div v-for="role in userRoles" :key="role.id"
                                    class="flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ role.namarole }}</p>
                                        <p class="text-xs text-gray-500">
                                            Kode: {{ role.koderole }}
                                            <span v-if="role.kodeunit"> | Unit: {{ role.kodeunit }}</span>
                                        </p>
                                    </div>
                                    <button @click="removeRole(role)"
                                        class="text-red-600 hover:text-red-900 p-1 rounded hover:bg-red-50">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="flex justify-end mt-6">
                            <button @click="closeRoleModal"
                                class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">
                                Selesai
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

const users = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const statusFilter = ref('');
const meta = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0
});

// Modal states
const showModal = ref(false);
const showRoleModal = ref(false);
const isEditMode = ref(false);
const isSaving = ref(false);
const selectedUser = ref(null);

// Form data
const formData = ref({
    username: '',
    userdesc: '',
    email: '',
    password: '',
    isactive: 1
});

// Role management
const userRoles = ref([]);
const availableRoles = ref([]);
const newRole = ref({
    koderole: '',
    kodeunit: ''
});
const isAddingRole = ref(false);

let searchTimeout = null;

onMounted(() => {
    fetchUsers();
    fetchAvailableRoles();
});

const fetchUsers = async (page = 1) => {
    try {
        loading.value = true;
        const params = {
            page,
            per_page: meta.value.per_page,
            search: searchQuery.value,
        };

        // Add is_active filter if status is selected
        if (statusFilter.value !== '') {
            params.is_active = statusFilter.value === '1';
        }

        const response = await axios.get('/api/users', { params });

        if (response.data.success) {
            users.value = response.data.data;
            meta.value = response.data.meta;
        } else {
            throw new Error(response.data.message || 'Response not successful');
        }
    } catch (error) {
        let errorMessage = 'Gagal memuat data user';

        if (error.response?.status === 401) {
            errorMessage = 'Sesi Anda telah berakhir. Silakan login kembali.';
            // Redirect to login after showing error
            setTimeout(() => {
                window.location.href = '/login';
            }, 2000);
        } else if (error.response?.status === 403) {
            errorMessage = 'Anda tidak memiliki akses ke halaman ini.';
        } else if (error.response?.data?.message) {
            errorMessage = error.response.data.message;
        }

        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: errorMessage
        });
    } finally {
        loading.value = false;
    }
};

const fetchAvailableRoles = async () => {
    try {
        const response = await axios.get('/api/admin/users/available-roles');
        if (response.data.success) {
            availableRoles.value = response.data.data;
        }
    } catch (error) {
        // Silently fail - roles will be empty
    }
};

const handleSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetchUsers(1);
    }, 500);
};

const changePage = (page) => {
    if (page >= 1 && page <= meta.value.last_page) {
        fetchUsers(page);
    }
};

const openAddModal = () => {
    isEditMode.value = false;
    formData.value = {
        username: '',
        userdesc: '',
        email: '',
        password: '',
        isactive: 1
    };
    showModal.value = true;
};

const openEditModal = (user) => {
    isEditMode.value = true;
    selectedUser.value = user;
    formData.value = {
        username: user.username,
        userdesc: user.userdesc,
        email: user.email || '',
        password: '',
        isactive: user.isactive
    };
    showModal.value = true;
    showRoleModal.value = true;
    fetchUserRoles(user.userid);
};

const closeModal = () => {
    showModal.value = false;
    selectedUser.value = null;
};

const closeRoleModal = () => {
    showRoleModal.value = false;
    showModal.value = false;
    selectedUser.value = null;
    userRoles.value = [];
    newRole.value = { koderole: '', kodeunit: '' };
};

const saveUser = async () => {
    // Validation
    if (!formData.value.userdesc.trim()) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Nama lengkap harus diisi'
        });
        return;
    }

    if (!isEditMode.value) {
        if (!formData.value.username.trim()) {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: 'Username harus diisi'
            });
            return;
        }

        if (!formData.value.password) {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: 'Password harus diisi'
            });
            return;
        }
    }

    try {
        isSaving.value = true;

        if (isEditMode.value) {
            // Update user
            const response = await axios.put(`/api/admin/users/${selectedUser.value.userid}`, formData.value);

            if (response.data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'User berhasil diupdate',
                    timer: 2000,
                    showConfirmButton: false
                });
                closeModal();
                fetchUsers(meta.value.current_page);
            }
        } else {
            // Create new user
            const response = await axios.post('/api/admin/users', formData.value);

            if (response.data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'User berhasil ditambahkan',
                    timer: 2000,
                    showConfirmButton: false
                });
                closeModal();
                fetchUsers(meta.value.current_page);
            }
        }
    } catch (error) {
        const errorMessage = error.response?.data?.message || 'Gagal menyimpan user';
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
        isSaving.value = false;
    }
};

const confirmDelete = (user) => {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus user "${user.userdesc}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteUser(user);
        }
    });
};

const deleteUser = async (user) => {
    try {
        const response = await axios.delete(`/api/admin/users/${user.userid}`);

        if (response.data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'User berhasil dihapus',
                timer: 2000,
                showConfirmButton: false
            });
            fetchUsers(meta.value.current_page);
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.response?.data?.message || 'Gagal menghapus user'
        });
    }
};

// Role Management Functions
const fetchUserRoles = async (userid) => {
    try {
        const response = await axios.get(`/api/admin/users/${userid}/roles`);
        if (response.data.success) {
            userRoles.value = response.data.data;
        }
    } catch (error) {
        // Silently fail - roles will be empty
    }
};

const addRole = async () => {
    if (!newRole.value.koderole) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Pilih role terlebih dahulu'
        });
        return;
    }

    try {
        isAddingRole.value = true;
        const response = await axios.post(`/api/admin/users/${selectedUser.value.userid}/roles`, newRole.value);

        if (response.data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Role berhasil ditambahkan',
                timer: 2000,
                showConfirmButton: false
            });
            newRole.value = { koderole: '', kodeunit: '' };
            fetchUserRoles(selectedUser.value.userid);
            fetchUsers(meta.value.current_page);
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.response?.data?.message || 'Gagal menambahkan role'
        });
    } finally {
        isAddingRole.value = false;
    }
};

const removeRole = async (role) => {
    try {
        const result = await Swal.fire({
            title: 'Konfirmasi',
            text: `Hapus role "${role.namarole}" dari user ini?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        });

        if (!result.isConfirmed) return;

        const response = await axios.delete(`/api/admin/users/${selectedUser.value.userid}/roles`, {
            data: {
                koderole: role.koderole,
                kodeunit: role.kodeunit
            }
        });

        if (response.data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Role berhasil dihapus',
                timer: 2000,
                showConfirmButton: false
            });
            fetchUserRoles(selectedUser.value.userid);
            fetchUsers(meta.value.current_page);
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.response?.data?.message || 'Gagal menghapus role'
        });
    }
};
</script>
