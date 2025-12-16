<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden">
      <!-- Header -->
      <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-white">Pilih Modul & Role</h1>
            <p class="text-blue-100 mt-1">Selamat datang, {{ user?.name }}</p>
          </div>
          <div class="flex gap-3">
            <button @click="showChangePassword = true"
              class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-colors">
              Ganti Password
            </button>
            <button @click="handleLogout"
              class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
              Logout
            </button>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="flex" style="min-height: 500px">
        <!-- Sidebar - Module List -->
        <div class="w-1/3 bg-gray-50 border-r border-gray-200 p-6">
          <h2 class="text-lg font-semibold text-gray-800 mb-4">Daftar Modul</h2>

          <div v-if="loading" class="space-y-3">
            <div v-for="i in 5" :key="i" class="h-16 bg-gray-200 rounded-lg animate-pulse"></div>
          </div>

          <div v-else-if="modules.length === 0" class="text-center py-8">
            <div class="text-6xl mb-4">🔒</div>
            <p class="text-gray-700 font-medium mb-2">Tidak ada modul yang tersedia</p>
            <p class="text-gray-500 text-sm">Silakan hubungi administrator untuk mendapatkan akses</p>
          </div>

          <div v-else class="space-y-2">
            <button v-for="module in modules" :key="module.code" @click="activeModule = module.code" :class="[
              'w-full text-left px-4 py-3 rounded-lg transition-all',
              activeModule === module.code
                ? 'bg-blue-600 text-white shadow-lg'
                : 'bg-white text-gray-700 hover:bg-gray-100'
            ]">
              <div class="flex items-center gap-3">
                <div :class="[
                  'w-10 h-10 rounded-lg flex items-center justify-center',
                  activeModule === module.code ? 'bg-white/20' : 'bg-blue-100'
                ]">
                  <span :class="[
                    'text-xl',
                    activeModule === module.code ? 'text-white' : 'text-blue-600'
                  ]">📋</span>
                </div>
                <div class="flex-1">
                  <div class="font-medium">{{ module.name }}</div>
                  <div :class="[
                    'text-xs mt-0.5',
                    activeModule === module.code ? 'text-blue-100' : 'text-gray-500'
                  ]">
                    {{ module.roles.length }} role tersedia
                  </div>
                </div>
              </div>
            </button>
          </div>
        </div>

        <!-- Main Panel - Role Selection -->
        <div class="flex-1 p-8">
          <div v-if="loading" class="space-y-4">
            <div class="h-8 w-64 bg-gray-200 rounded animate-pulse"></div>
            <div class="grid grid-cols-2 gap-4">
              <div v-for="i in 4" :key="i" class="h-24 bg-gray-200 rounded-lg animate-pulse"></div>
            </div>
          </div>

          <div v-else-if="selectedModule">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">
              Daftar Role {{ selectedModule.name }}
            </h2>
            <p class="text-gray-600 mb-6">{{ selectedModule.description }}</p>

            <div class="grid grid-cols-2 gap-4">
              <button v-for="(role, index) in selectedModule.roles" :key="index"
                @click="handleAccessModule(selectedModule.code, role)" :disabled="accessing"
                class="group relative bg-white border-2 border-gray-200 rounded-xl p-6 hover:border-blue-500 hover:shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                <div class="flex items-start gap-4">
                  <div
                    class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-500 transition-colors">
                    <span class="text-2xl group-hover:scale-110 transition-transform">👤</span>
                  </div>
                  <div class="flex-1 text-left">
                    <div class="font-semibold text-gray-800 group-hover:text-blue-600">
                      {{ role.role_name }}
                    </div>
                    <div v-if="role.unit_name" class="text-sm text-gray-600 mt-1">
                      {{ role.unit_name }}
                    </div>
                    <div v-else class="text-sm text-gray-400 mt-1">
                      Semua Unit
                    </div>
                  </div>
                  <div class="text-blue-500 opacity-0 group-hover:opacity-100 transition-opacity">
                    →
                  </div>
                </div>
              </button>
            </div>
          </div>

          <div v-else class="flex items-center justify-center h-full">
            <div class="text-center text-gray-400">
              <div class="text-6xl mb-4">📱</div>
              <p>Pilih modul dari sidebar</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Change Password Modal -->
    <div v-if="showChangePassword" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50"
      @click.self="showChangePassword = false">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6">
        <h3 class="text-xl font-semibold mb-4">Ganti Password</h3>

        <form @submit.prevent="handleChangePassword" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Password Lama
            </label>
            <input v-model="passwordForm.old_password" type="password" required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Password Baru
            </label>
            <input v-model="passwordForm.new_password" type="password" required minlength="6"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Konfirmasi Password Baru
            </label>
            <input v-model="passwordForm.confirm_password" type="password" required minlength="6"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
          </div>

          <div class="flex gap-3 pt-4">
            <button type="button" @click="showChangePassword = false"
              class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
              Batal
            </button>
            <button type="submit" :disabled="changingPassword"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
              {{ changingPassword ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();

const user = ref(null);
const modules = ref([]);
const activeModule = ref(null);
const loading = ref(true);
const accessing = ref(false);
const showChangePassword = ref(false);
const changingPassword = ref(false);

const passwordForm = ref({
  old_password: '',
  new_password: '',
  confirm_password: '',
});

const selectedModule = computed(() => {
  return modules.value.find(m => m.code === activeModule.value);
});

onMounted(async () => {
  await loadMenu();
});

async function loadMenu() {
  try {
    loading.value = true;
    const response = await axios.get('/api/module-access/menu');

    if (response.data.success) {
      user.value = response.data.data.user;
      modules.value = response.data.data.modules || [];

      // Auto-select first module
      if (modules.value.length > 0) {
        activeModule.value = modules.value[0].code;
      }
    }
  } catch (error) {
    console.error('Failed to load menu:', error);
    const errorMessage = error.response?.data?.message || 'Gagal memuat menu. Silakan refresh halaman.';
    alert(errorMessage);
  } finally {
    loading.value = false;
  }
}

async function handleAccessModule(moduleCode, role) {
  try {
    accessing.value = true;

    const response = await axios.post('/api/module-access/access', {
      module_code: moduleCode,
      role_code: role.role_code,
      unit_kerja_id: role.unit_kerja_id,
    });

    if (response.data.success) {
      const { redirect_url, session_token } = response.data.data;

      // Store session token
      localStorage.setItem('session_token', session_token);

      // Redirect to module
      window.location.href = redirect_url;
    }
  } catch (error) {
    console.error('Failed to access module:', error);
    alert(error.response?.data?.message || 'Gagal mengakses modul');
  } finally {
    accessing.value = false;
  }
}

async function handleChangePassword() {
  if (passwordForm.value.new_password !== passwordForm.value.confirm_password) {
    alert('Password baru dan konfirmasi tidak cocok');
    return;
  }

  try {
    changingPassword.value = true;

    const response = await axios.post('/api/auth/change-password', {
      old_password: passwordForm.value.old_password,
      new_password: passwordForm.value.new_password,
    });

    if (response.data.success) {
      alert('Password berhasil diubah');
      showChangePassword.value = false;
      passwordForm.value = {
        old_password: '',
        new_password: '',
        confirm_password: '',
      };
    }
  } catch (error) {
    console.error('Failed to change password:', error);
    alert(error.response?.data?.message || 'Gagal mengubah password');
  } finally {
    changingPassword.value = false;
  }
}

async function handleLogout() {
  if (!confirm('Yakin ingin logout?')) return;

  try {
    await axios.post('/api/logout');
    localStorage.removeItem('session_token');
    router.push('/login');
  } catch (error) {
    console.error('Logout failed:', error);
    // Force logout anyway
    localStorage.removeItem('session_token');
    router.push('/login');
  }
}
</script>
