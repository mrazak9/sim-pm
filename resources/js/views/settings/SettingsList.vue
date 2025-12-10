<template>
    <MainLayout>
        <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pengaturan Aplikasi</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola pengaturan umum aplikasi</p>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="border-b border-gray-200 dark:border-gray-700">
                <nav class="flex px-6 -mb-px gap-8">
                    <button v-for="group in settingGroups" :key="group.key" @click="activeGroup = group.key" :class="[
                        'py-4 px-2 border-b-2 font-medium text-sm transition-colors whitespace-nowrap',
                        activeGroup === group.key
                            ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'
                    ]">
                        {{ group.label }}
                    </button>
                </nav>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex justify-center items-center py-12">
                <svg class="h-12 w-12 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </div>

            <!-- Settings Form -->
            <div v-else class="p-6">
                <form @submit.prevent="saveSettings">
                    <div class="space-y-6">
                        <!-- General Settings -->
                        <div v-if="activeGroup === 'general'">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Nama Aplikasi
                                    </label>
                                    <input v-model="settings.app_name" type="text"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Versi Aplikasi
                                    </label>
                                    <input v-model="settings.app_version" type="text"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Deskripsi Aplikasi
                                    </label>
                                    <textarea v-model="settings.app_description" rows="3"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Nama Institusi
                                    </label>
                                    <input v-model="settings.institution_name" type="text"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Email Institusi
                                    </label>
                                    <input v-model="settings.institution_email" type="email"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Telepon Institusi
                                    </label>
                                    <input v-model="settings.institution_phone" type="text"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Website Institusi
                                    </label>
                                    <input v-model="settings.institution_website" type="url"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Alamat Institusi
                                    </label>
                                    <textarea v-model="settings.institution_address" rows="3"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Appearance Settings -->
                        <div v-if="activeGroup === 'appearance'">
                            <div class="space-y-6">
                                <!-- Logo Upload -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Logo Aplikasi
                                    </label>
                                    <div class="flex items-start gap-4">
                                        <div v-if="logoPreview || settings.logo"
                                            class="w-32 h-32 border-2 border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden bg-gray-50 dark:bg-gray-700 flex items-center justify-center">
                                            <img :src="logoPreview || settings.logo" alt="Logo"
                                                class="max-w-full max-h-full object-contain" />
                                        </div>
                                        <div v-else
                                            class="w-32 h-32 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 flex items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <input type="file" ref="logoInput" @change="handleLogoUpload"
                                                accept="image/*" class="hidden" />
                                            <button type="button" @click="$refs.logoInput.click()"
                                                class="px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                                Pilih File
                                            </button>
                                            <button v-if="logoPreview || settings.logo" type="button"
                                                @click="removeLogo"
                                                class="ml-2 px-4 py-2 bg-red-50 dark:bg-red-900/20 border border-red-300 dark:border-red-600 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors">
                                                Hapus
                                            </button>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                                Format: PNG, JPG, SVG. Maksimal 2MB. Rekomendasi: 200x200px
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Logo Dark Mode Upload -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Logo Dark Mode (Opsional)
                                    </label>
                                    <div class="flex items-start gap-4">
                                        <div v-if="logoDarkPreview || settings.logo_dark"
                                            class="w-32 h-32 border-2 border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden bg-gray-800 flex items-center justify-center">
                                            <img :src="logoDarkPreview || settings.logo_dark" alt="Logo Dark"
                                                class="max-w-full max-h-full object-contain" />
                                        </div>
                                        <div v-else
                                            class="w-32 h-32 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg bg-gray-800 flex items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <input type="file" ref="logoDarkInput" @change="handleLogoDarkUpload"
                                                accept="image/*" class="hidden" />
                                            <button type="button" @click="$refs.logoDarkInput.click()"
                                                class="px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                                Pilih File
                                            </button>
                                            <button v-if="logoDarkPreview || settings.logo_dark" type="button"
                                                @click="removeLogoDark"
                                                class="ml-2 px-4 py-2 bg-red-50 dark:bg-red-900/20 border border-red-300 dark:border-red-600 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors">
                                                Hapus
                                            </button>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                                Logo alternatif untuk dark mode
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Logo Icon Upload -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Logo Icon (Sidebar Collapsed)
                                    </label>
                                    <div class="flex items-start gap-4">
                                        <div v-if="logoIconPreview || settings.logo_icon"
                                            class="w-20 h-20 border-2 border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden bg-gray-50 dark:bg-gray-700 flex items-center justify-center">
                                            <img :src="logoIconPreview || settings.logo_icon" alt="Logo Icon"
                                                class="max-w-full max-h-full object-contain" />
                                        </div>
                                        <div v-else
                                            class="w-20 h-20 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 flex items-center justify-center">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <input type="file" ref="logoIconInput" @change="handleLogoIconUpload"
                                                accept="image/*" class="hidden" />
                                            <button type="button" @click="$refs.logoIconInput.click()"
                                                class="px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                                Pilih File
                                            </button>
                                            <button v-if="logoIconPreview || settings.logo_icon" type="button"
                                                @click="removeLogoIcon"
                                                class="ml-2 px-4 py-2 bg-red-50 dark:bg-red-900/20 border border-red-300 dark:border-red-600 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors">
                                                Hapus
                                            </button>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                                Format: PNG, JPG, SVG. Rekomendasi: 64x64px (persegi)
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Favicon Upload -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Favicon
                                    </label>
                                    <div class="flex items-start gap-4">
                                        <div v-if="faviconPreview || settings.favicon"
                                            class="w-16 h-16 border-2 border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden bg-gray-50 dark:bg-gray-700 flex items-center justify-center">
                                            <img :src="faviconPreview || settings.favicon" alt="Favicon"
                                                class="max-w-full max-h-full object-contain" />
                                        </div>
                                        <div v-else
                                            class="w-16 h-16 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <input type="file" ref="faviconInput" @change="handleFaviconUpload"
                                                accept="image/*" class="hidden" />
                                            <button type="button" @click="$refs.faviconInput.click()"
                                                class="px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                                Pilih File
                                            </button>
                                            <button v-if="faviconPreview || settings.favicon" type="button"
                                                @click="removeFavicon"
                                                class="ml-2 px-4 py-2 bg-red-50 dark:bg-red-900/20 border border-red-300 dark:border-red-600 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors">
                                                Hapus
                                            </button>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                                Format: ICO, PNG. Rekomendasi: 32x32px atau 64x64px
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Other Appearance Settings -->
                                <div
                                    class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Warna Utama
                                        </label>
                                        <input v-model="settings.primary_color" type="color"
                                            class="w-full h-12 px-2 py-1 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500" />
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Sidebar Expanded Default
                                        </label>
                                        <select v-model="settings.sidebar_expanded_default"
                                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                                            <option value="true">Ya</option>
                                            <option value="false">Tidak</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- System Settings -->
                        <div v-if="activeGroup === 'system'">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Mode Maintenance
                                    </label>
                                    <select v-model="settings.maintenance_mode"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                                        <option value="false">Tidak Aktif</option>
                                        <option value="true">Aktif</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Timezone
                                    </label>
                                    <input v-model="settings.timezone" type="text"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Pesan Maintenance
                                    </label>
                                    <textarea v-model="settings.maintenance_message" rows="3"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Format Tanggal
                                    </label>
                                    <input v-model="settings.date_format" type="text"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Format Waktu
                                    </label>
                                    <input v-model="settings.time_format" type="text"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                                </div>
                            </div>
                        </div>

                        <!-- Feature Flags -->
                        <div v-if="activeGroup === 'features'">
                            <div class="space-y-4">
                                <div
                                    class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-900 dark:text-white">Registrasi User
                                            Baru</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Izinkan user baru untuk
                                            mendaftar</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" v-model="settings.enable_registration" true-value="true"
                                            false-value="false" class="sr-only peer">
                                        <div
                                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                        </div>
                                    </label>
                                </div>

                                <div
                                    class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-900 dark:text-white">Notifikasi</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Aktifkan sistem notifikasi
                                        </p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" v-model="settings.enable_notifications" true-value="true"
                                            false-value="false" class="sr-only peer">
                                        <div
                                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="loadSettings"
                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Reset
                        </button>
                        <button type="submit" :disabled="saving"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ saving ? 'Menyimpan...' : 'Simpan Perubahan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import MainLayout from '@/layouts/MainLayout.vue';

const loading = ref(false);
const saving = ref(false);
const activeGroup = ref('general');
const settings = ref({});

// Image upload refs and previews
const logoInput = ref(null);
const logoDarkInput = ref(null);
const logoIconInput = ref(null);
const faviconInput = ref(null);
const logoPreview = ref(null);
const logoDarkPreview = ref(null);
const logoIconPreview = ref(null);
const faviconPreview = ref(null);
const logoFile = ref(null);
const logoDarkFile = ref(null);
const logoIconFile = ref(null);
const faviconFile = ref(null);

const settingGroups = [
    { key: 'general', label: 'Umum' },
    { key: 'appearance', label: 'Tampilan' },
    { key: 'system', label: 'Sistem' },
    { key: 'features', label: 'Fitur' },
];

const loadSettings = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/settings');
        const allSettings = {};

        // Flatten grouped settings
        Object.values(response.data.data).forEach(group => {
            group.forEach(setting => {
                allSettings[setting.key] = setting.value;
            });
        });

        settings.value = allSettings;
    } catch (error) {
        console.error('Error loading settings:', error);
        alert('Gagal memuat pengaturan');
    } finally {
        loading.value = false;
    }
};

// Image upload handlers
const handleLogoUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB');
            return;
        }
        logoFile.value = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            logoPreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const handleLogoDarkUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB');
            return;
        }
        logoDarkFile.value = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            logoDarkPreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const handleLogoIconUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB');
            return;
        }
        logoIconFile.value = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            logoIconPreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const handleFaviconUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB');
            return;
        }
        faviconFile.value = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            faviconPreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const removeLogo = () => {
    logoPreview.value = null;
    logoFile.value = null;
    settings.value.logo = null;
    if (logoInput.value) {
        logoInput.value.value = '';
    }
};

const removeLogoDark = () => {
    logoDarkPreview.value = null;
    logoDarkFile.value = null;
    settings.value.logo_dark = null;
    if (logoDarkInput.value) {
        logoDarkInput.value.value = '';
    }
};

const removeLogoIcon = () => {
    logoIconPreview.value = null;
    logoIconFile.value = null;
    settings.value.logo_icon = null;
    if (logoIconInput.value) {
        logoIconInput.value.value = '';
    }
};

const removeFavicon = () => {
    faviconPreview.value = null;
    faviconFile.value = null;
    settings.value.favicon = null;
    if (faviconInput.value) {
        faviconInput.value.value = '';
    }
};

const uploadImage = async (file, key) => {
    const formData = new FormData();
    formData.append('file', file);
    formData.append('key', key);

    try {
        const response = await axios.post('/api/settings/upload-image', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });
        return response.data.path;
    } catch (error) {
        console.error('Error uploading image:', error);
        throw error;
    }
};

const saveSettings = async () => {
    saving.value = true;
    try {
        // Upload images first if any
        if (logoFile.value) {
            const path = await uploadImage(logoFile.value, 'logo');
            settings.value.logo = path;
            logoFile.value = null;
        }
        if (logoDarkFile.value) {
            const path = await uploadImage(logoDarkFile.value, 'logo_dark');
            settings.value.logo_dark = path;
            logoDarkFile.value = null;
        }
        if (logoIconFile.value) {
            const path = await uploadImage(logoIconFile.value, 'logo_icon');
            settings.value.logo_icon = path;
            logoIconFile.value = null;
        }
        if (faviconFile.value) {
            const path = await uploadImage(faviconFile.value, 'favicon');
            settings.value.favicon = path;
            faviconFile.value = null;
        }

        // Save all settings
        const settingsArray = Object.entries(settings.value).map(([key, value]) => ({
            key,
            value: value === null ? '' : String(value),
        }));

        await axios.put('/api/settings', {
            settings: settingsArray,
        });

        alert('Pengaturan berhasil disimpan');
        await loadSettings(); // Reload to get updated paths

        // Clear preview images after successful save
        logoPreview.value = null;
        logoDarkPreview.value = null;
        logoIconPreview.value = null;
        faviconPreview.value = null;

        // Update window.appSettings for immediate effect with cache busting
        const timestamp = Date.now();
        const addCacheBuster = (url) => {
            if (!url) return url;
            const separator = url.includes('?') ? '&' : '?';
            return `${url}${separator}t=${timestamp}`;
        };
        
        window.appSettings = {
            name: settings.value.app_name,
            logo: addCacheBuster(settings.value.logo),
            logoDark: addCacheBuster(settings.value.logo_dark),
            logoIcon: addCacheBuster(settings.value.logo_icon),
            favicon: addCacheBuster(settings.value.favicon),
            primaryColor: settings.value.primary_color,
        };

        // Update page title
        document.title = settings.value.app_name || 'SIM-PM';

        // Update favicon if changed
        if (settings.value.favicon) {
            const link = document.querySelector("link[rel*='icon']") || document.createElement('link');
            link.type = 'image/x-icon';
            link.rel = 'icon';
            link.href = settings.value.favicon;
            document.getElementsByTagName('head')[0].appendChild(link);
        }

        // Trigger a custom event to notify other components
        window.dispatchEvent(new CustomEvent('settings-updated', {
            detail: window.appSettings
        }));
    } catch (error) {
        console.error('Error saving settings:', error);
        alert('Gagal menyimpan pengaturan: ' + (error.response?.data?.message || error.message));
    } finally {
        saving.value = false;
    }
};

onMounted(() => {
    loadSettings();
});
</script>
