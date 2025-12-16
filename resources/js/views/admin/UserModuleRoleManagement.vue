<template>
  <div class="p-6">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800">Manajemen Akses User</h1>
      <p class="text-gray-600 mt-1">Kelola akses modul dan role untuk setiap user</p>
    </div>

    <!-- User Selection -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
      <label class="block text-sm font-medium text-gray-700 mb-2">Pilih User</label>
      <select
        v-model="selectedUserId"
        @change="loadUserRoles"
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
      >
        <option value="">-- Pilih User --</option>
        <option v-for="user in users" :key="user.id" :value="user.id">
          {{ user.name }} ({{ user.email }})
        </option>
      </select>
    </div>

    <!-- Current Assignments -->
    <div v-if="selectedUserId" class="bg-white rounded-lg shadow">
      <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Akses Saat Ini</h2>
        <button
          @click="showAddModal = true"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
        >
          + Tambah Akses
        </button>
      </div>

      <div v-if="loading" class="p-6">
        <div class="animate-pulse space-y-4">
          <div v-for="i in 3" :key="i" class="h-16 bg-gray-200 rounded"></div>
        </div>
      </div>

      <div v-else-if="userRoles.length === 0" class="p-6 text-center text-gray-500">
        User belum memiliki akses ke modul apapun
      </div>

      <div v-else class="divide-y divide-gray-200">
        <div
          v-for="role in userRoles"
          :key="role.id"
          class="p-6 hover:bg-gray-50 flex items-center justify-between"
        >
          <div class="flex-1">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <span class="text-xl">📋</span>
              </div>
              <div>
                <div class="font-semibold text-gray-800">{{ role.module.name }}</div>
                <div class="text-sm text-gray-600 mt-1">
                  Role: <span class="font-medium">{{ role.role.name }}</span>
                  <span v-if="role.unit_kerja" class="ml-2">
                    | Unit: {{ role.unit_kerja.nama }}
                  </span>
                </div>
                <div class="text-xs text-gray-500 mt-1">
                  Diberikan: {{ formatDate(role.granted_at) }}
                  <span v-if="role.granted_by">
                    oleh {{ role.granted_by.name }}
                  </span>
                </div>
              </div>
            </div>
          </div>
          <button
            @click="confirmRevoke(role)"
            class="px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
          >
            Hapus
          </button>
        </div>
      </div>
    </div>

    <!-- Add Access Modal -->
    <div
      v-if="showAddModal"
      class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50"
      @click.self="showAddModal = false"
    >
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6">
        <h3 class="text-xl font-semibold mb-4">Tambah Akses</h3>
        
        <form @submit.prevent="handleAddAccess" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Modul</label>
            <select
              v-model="newAccess.module_id"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">-- Pilih Modul --</option>
              <option v-for="module in modules" :key="module.id" :value="module.id">
                {{ module.name }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
            <select
              v-model="newAccess.role_id"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">-- Pilih Role --</option>
              <option v-for="role in roles" :key="role.id" :value="role.id">
                {{ role.name }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Unit Kerja (Opsional)
            </label>
            <select
              v-model="newAccess.unit_kerja_id"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">-- Semua Unit --</option>
              <option v-for="unit in unitKerjas" :key="unit.id" :value="unit.id">
                {{ unit.nama }}
              </option>
            </select>
          </div>

          <div class="flex gap-3 pt-4">
            <button
              type="button"
              @click="showAddModal = false"
              class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="saving"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
            >
              {{ saving ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const users = ref([]);
const modules = ref([]);
const roles = ref([]);
const unitKerjas = ref([]);
const selectedUserId = ref('');
const userRoles = ref([]);
const loading = ref(false);
const saving = ref(false);
const showAddModal = ref(false);

const newAccess = ref({
  module_id: '',
  role_id: '',
  unit_kerja_id: '',
});

onMounted(async () => {
  await Promise.all([
    loadUsers(),
    loadModules(),
    loadRoles(),
    loadUnitKerjas(),
  ]);
});

async function loadUsers() {
  try {
    const response = await axios.get('/api/users');
    users.value = response.data.data;
  } catch (error) {
    console.error('Failed to load users:', error);
  }
}

async function loadModules() {
  try {
    const response = await axios.get('/api/modules');
    modules.value = response.data.data;
  } catch (error) {
    console.error('Failed to load modules:', error);
  }
}

async function loadRoles() {
  try {
    const response = await axios.get('/api/roles');
    roles.value = response.data;
  } catch (error) {
    console.error('Failed to load roles:', error);
  }
}

async function loadUnitKerjas() {
  try {
    const response = await axios.get('/api/unit-kerja');
    unitKerjas.value = response.data.data;
  } catch (error) {
    console.error('Failed to load unit kerjas:', error);
  }
}

async function loadUserRoles() {
  if (!selectedUserId.value) return;

  try {
    loading.value = true;
    const response = await axios.get(`/api/user-module-roles/user/${selectedUserId.value}`);
    userRoles.value = response.data.data;
  } catch (error) {
    console.error('Failed to load user roles:', error);
    alert('Gagal memuat data akses user');
  } finally {
    loading.value = false;
  }
}

async function handleAddAccess() {
  try {
    saving.value = true;
    
    await axios.post('/api/user-module-roles/assign', {
      user_id: selectedUserId.value,
      ...newAccess.value,
    });

    alert('Akses berhasil ditambahkan');
    showAddModal.value = false;
    newAccess.value = { module_id: '', role_id: '', unit_kerja_id: '' };
    await loadUserRoles();
  } catch (error) {
    console.error('Failed to add access:', error);
    alert(error.response?.data?.message || 'Gagal menambahkan akses');
  } finally {
    saving.value = false;
  }
}

async function confirmRevoke(role) {
  if (!confirm(`Hapus akses ${role.module.name} - ${role.role.name}?`)) return;

  try {
    await axios.delete(`/api/user-module-roles/${role.id}`);
    alert('Akses berhasil dihapus');
    await loadUserRoles();
  } catch (error) {
    console.error('Failed to revoke access:', error);
    alert('Gagal menghapus akses');
  }
}

function formatDate(date) {
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
}
</script>
