<template>
    <MainLayout>
        <div>
            <!-- Header -->
            <div class="mb-6">
                <div class="mb-4">
                    <router-link to="/mutu/akreditasi/data-source-mappings"
                        class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Daftar Mapping
                    </router-link>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ isEdit ? 'Edit Mapping' : 'Tambah Mapping Baru' }}
                </h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    <template v-if="isEdit">Update konfigurasi mapping database eksternal</template>
                    <template v-else>Buat konfigurasi mapping database eksternal baru</template>
                </p>
            </div>

            <!-- Success Message -->
            <div v-if="successMessage" class="mb-6 rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <p class="ml-3 text-sm font-medium text-green-800 dark:text-green-400">
                        {{ successMessage }}
                    </p>
                </div>
            </div>

            <!-- Error Message -->
            <div v-if="errorMessage" class="mb-6 rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd" />
                    </svg>
                    <p class="ml-3 text-sm text-red-800 dark:text-red-400">{{ errorMessage }}</p>
                </div>
            </div>

            <form @submit.prevent="handleSubmit">
                <!-- SECTION 1: Informasi Dasar & Konfigurasi Database -->
                <div
                    class="mb-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                        1️⃣ Informasi Dasar & Konfigurasi Database
                    </h2>

                    <!-- Nama Mapping -->
                    <div class="mb-4">
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                            Nama Mapping <span class="text-red-500">*</span>
                        </label>
                        <input v-model="form.name" type="text" required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Contoh: SIAKAD - Data Mahasiswa" />
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                            Deskripsi
                        </label>
                        <textarea v-model="form.description" rows="2"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Deskripsi mapping..."></textarea>
                    </div>

                    <!-- Konfigurasi Database -->
                    <div class="mb-4">
                        <h3 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                            Konfigurasi Database
                        </h3>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <!-- Tipe Data -->
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Tipe Data
                                    <span class="text-red-500">*</span></label>
                                <select v-model="form.type" required
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Tipe</option>
                                    <option v-for="(label, value) in availableTypes" :key="value" :value="value">
                                        {{ label }}
                                    </option>
                                </select>
                            </div>

                            <!-- Connection -->
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Connection
                                    <span class="text-red-500">*</span></label>
                                <select v-model="form.connection" required
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Connection</option>
                                    <option v-for="(label, value) in availableConnections" :key="value" :value="value">
                                        {{ label }}
                                    </option>
                                </select>
                            </div>

                            <!-- Nama Tabel -->
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Nama Tabel
                                    <span class="text-red-500">*</span></label>
                                <input v-model="form.table_name" type="text" required
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 font-mono text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="mahasiswa" />
                            </div>
                        </div>
                    </div>

                    <!-- Test Connection Button -->
                    <div class="flex justify-end">
                        <button v-if="form.connection && form.table_name" type="button" @click="testConnection"
                            :disabled="loadingTest"
                            class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50 dark:bg-green-500 dark:hover:bg-green-600">
                            <svg v-if="!loadingTest" class="mr-2 h-5 w-5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <svg v-else class="mr-2 h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            {{ loadingTest ? 'Testing...' : 'Test Connection & Preview Data' }}
                        </button>
                    </div>
                </div>

                <!-- SECTION 2: Preview Data (Collapsible) -->
                <div v-if="showPreviewSection"
                    class="mb-6 rounded-lg border border-blue-200 bg-blue-50 shadow-sm dark:border-blue-800 dark:bg-blue-900/20">
                    <!-- Header -->
                    <div class="flex items-center justify-between border-b border-blue-200 p-4 dark:border-blue-800">
                        <div class="flex items-center gap-3">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                2️⃣ Preview Data dari Database
                            </h2>
                            <span
                                class="rounded-full bg-blue-600 px-2.5 py-0.5 text-xs font-medium text-white dark:bg-blue-500">
                                {{ databaseSampleData?.count || 0 }} rows
                            </span>
                        </div>
                        <button type="button" @click="showPreviewSection = false"
                            class="rounded-lg p-1 text-gray-400 hover:bg-blue-100 hover:text-gray-900 dark:hover:bg-blue-900 dark:hover:text-white">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>

                    <!-- Info Panel -->
                    <div class="border-b border-blue-200 bg-white p-4 dark:border-blue-800 dark:bg-gray-800">
                        <div class="grid grid-cols-2 gap-4 text-sm md:grid-cols-4">
                            <div>
                                <span class="text-gray-600 dark:text-gray-400">Connection:</span>
                                <span class="ml-2 font-semibold text-gray-900 dark:text-white">{{ form.connection
                                }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600 dark:text-gray-400">Tabel:</span>
                                <span class="ml-2 font-semibold text-gray-900 dark:text-white">{{ form.table_name
                                }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600 dark:text-gray-400">Total Kolom:</span>
                                <span class="ml-2 font-semibold text-gray-900 dark:text-white">
                                    {{ databaseSampleData?.columns?.length || 0 }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-600 dark:text-gray-400">Total Data:</span>
                                <span class="ml-2 font-semibold text-gray-900 dark:text-white">
                                    {{ databaseSampleData?.total_available || 0 }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="overflow-x-auto p-4">
                        <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                            <thead
                                class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th class="px-4 py-3">#</th>
                                    <th v-for="column in databaseSampleData?.columns" :key="column" class="px-4 py-3">
                                        {{ column }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, index) in databaseSampleData?.data" :key="index"
                                    class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ index + 1 }}</td>
                                    <td v-for="column in databaseSampleData?.columns" :key="column" class="px-4 py-3">
                                        {{ row[column] }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Helper Text -->
                    <div class="border-t border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                        <p class="text-xs text-gray-600 dark:text-gray-400">
                            💡 <strong>Tip:</strong> Gunakan nama kolom di atas sebagai referensi untuk membuat Column
                            Mappings di section berikutnya.
                        </p>
                    </div>
                </div>

                <!-- SECTION 3: Column Mappings & Settings -->
                <div
                    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                        3️⃣ Column Mappings & Settings
                    </h2>

                    <!-- Column Mappings -->
                    <div class="mb-6">
                        <div class="mb-3 flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-900 dark:text-white">
                                Column Mappings <span class="text-red-500">*</span>
                            </label>
                            <button type="button" @click="addColumnMapping"
                                class="inline-flex items-center rounded-lg bg-green-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600">
                                <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Tambah Kolom
                            </button>
                        </div>

                        <!-- Empty State -->
                        <div v-if="columnMappings.length === 0"
                            class="rounded-lg border-2 border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Belum ada column mapping. Klik "Tambah Kolom" untuk menambahkan.
                            </p>
                        </div>

                        <!-- Mapping List -->
                        <div v-else class="space-y-2">
                            <div v-for="(mapping, index) in columnMappings" :key="index"
                                class="grid grid-cols-12 gap-3 rounded-lg border border-gray-300 bg-gray-50 p-3 dark:border-gray-600 dark:bg-gray-700">
                                <div class="col-span-5">
                                    <input v-model="mapping.local" type="text" placeholder="Local column (c1, c2, ...)"
                                        class="block w-full rounded-lg border border-gray-300 bg-white p-2 font-mono text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white" />
                                </div>
                                <div class="col-span-1 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                                <div class="col-span-5">
                                    <input v-model="mapping.external" type="text" placeholder="External column"
                                        class="block w-full rounded-lg border border-gray-300 bg-white p-2 font-mono text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white" />
                                </div>
                                <div class="col-span-1 flex items-center">
                                    <button type="button" @click="removeColumnMapping(index)"
                                        class="rounded p-1 text-red-600 hover:bg-red-100 dark:text-red-400 dark:hover:bg-red-900/20">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Mapped Data Button -->
                        <div v-if="columnMappings.length > 0 && form.connection && form.table_name"
                            class="mt-4 flex justify-end">
                            <button type="button" @click="checkMappedSampleData" :disabled="loadingMappedSample"
                                class="inline-flex items-center rounded-lg bg-purple-600 px-4 py-2 text-sm font-medium text-white hover:bg-purple-700 disabled:opacity-50 dark:bg-purple-500 dark:hover:bg-purple-600">
                                <svg v-if="!loadingMappedSample" class="mr-2 h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else class="mr-2 h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4">
                                    </circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                {{ loadingMappedSample ? 'Memuat...' : 'Cek Contoh Data Sesuai Mapping' }}
                            </button>
                        </div>
                    </div>

                    <!-- Priority & Status -->
                    <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Priority</label>
                            <input v-model.number="form.priority" type="number" min="0"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="0" />
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Semakin tinggi priority, semakin diprioritaskan
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Status</label>
                            <label class="flex items-center">
                                <input v-model="form.is_active" type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700" />
                                <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">Aktif</span>
                            </label>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <router-link to="/mutu/akreditasi/data-source-mappings"
                            class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">
                            Batal
                        </router-link>
                        <button type="submit" :disabled="saving"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600">
                            {{ saving ? 'Menyimpan...' : (isEdit ? 'Update' : 'Simpan') }}
                        </button>
                    </div>
                </div>
            </form>

            <!-- Mapped Sample Data Modal -->
            <div v-if="showMappedSampleModal"
                class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto bg-gray-900 bg-opacity-50 p-4">
                <div class="relative w-full max-w-6xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between border-b border-gray-200 p-5 dark:border-gray-700">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                Contoh Data Sesuai Mapping
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Menampilkan {{ mappedSampleData?.count || 0 }} dari {{ mappedSampleData?.total_available
                                    || 0 }} data
                            </p>
                        </div>
                        <button type="button" @click="showMappedSampleModal = false"
                            class="rounded-lg bg-transparent p-1.5 text-sm text-gray-400 hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-gray-600 dark:hover:text-white">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="max-h-[70vh] overflow-auto p-5">
                        <div class="mb-4 rounded-lg bg-purple-50 p-4 dark:bg-purple-900/20">
                            <div class="flex items-start gap-3">
                                <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-purple-800 dark:text-purple-300">
                                        Data ini hanya menampilkan kolom yang sudah di-mapping
                                    </p>
                                    <p class="mt-1 text-xs text-purple-700 dark:text-purple-400">
                                        Total kolom yang ditampilkan: {{ mappedSampleData?.mapped_columns?.length || 0
                                        }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                                <thead
                                    class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th class="px-4 py-3">#</th>
                                        <th v-for="column in mappedSampleData?.columns" :key="column" class="px-4 py-3">
                                            {{ column }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, index) in mappedSampleData?.data" :key="index"
                                        class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ index + 1 }}
                                        </td>
                                        <td v-for="column in mappedSampleData?.columns" :key="column" class="px-4 py-3">
                                            {{ row[column] }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex items-center justify-end border-t border-gray-200 p-5 dark:border-gray-700">
                        <button type="button" @click="showMappedSampleModal = false"
                            class="rounded-lg bg-gray-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-700 dark:bg-gray-500 dark:hover:bg-gray-600">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'
import MainLayout from '@/layouts/MainLayout.vue'

const route = useRoute()
const router = useRouter()

const isEdit = computed(() => !!route.params.id)
const saving = ref(false)
const loading = ref(false)
const errorMessage = ref(null)
const successMessage = ref(null)

// Collapsible sections
const showPreviewSection = ref(false)
const databaseSampleData = ref(null)

// Sample Data Modal
const loadingTest = ref(false)

const availableTypes = ref({})
const availableConnections = ref({})

const form = ref({
    name: '',
    type: '',
    connection: '',
    table_name: '',
    description: '',
    priority: 0,
    is_active: true,
})

const columnMappings = ref([])

const addColumnMapping = () => {
    columnMappings.value.push({ local: '', external: '' })
}

const removeColumnMapping = (index) => {
    columnMappings.value.splice(index, 1)
}

const fetchOptions = async () => {
    try {
        const response = await axios.get('/api/data-source-mappings/options')
        if (response.data.success) {
            availableTypes.value = response.data.data.types
            availableConnections.value = response.data.data.connections
        }
    } catch (err) {
        console.error('Failed to fetch options:', err)
    }
}

const fetchMapping = async () => {
    if (!isEdit.value) return

    loading.value = true
    try {
        const response = await axios.get(`/api/data-source-mappings/${route.params.id}`)
        if (response.data.success) {
            const data = response.data.data
            form.value = {
                name: data.name,
                type: data.type,
                connection: data.connection,
                table_name: data.table_name,
                description: data.description || '',
                priority: data.priority || 0,
                is_active: data.is_active,
            }

            // Convert column_mappings object to array
            const mappings = data.column_mappings || {}
            columnMappings.value = Object.entries(mappings).map(([local, external]) => ({
                local,
                external,
            }))
        }
    } catch (err) {
        console.error('Failed to fetch mapping:', err)
        errorMessage.value = 'Gagal memuat data mapping'
    } finally {
        loading.value = false
    }
}

const handleSubmit = async () => {
    errorMessage.value = null
    successMessage.value = null

    // Validate column mappings
    if (columnMappings.value.length === 0) {
        errorMessage.value = 'Minimal harus ada 1 column mapping'
        window.scrollTo({ top: 0, behavior: 'smooth' })
        return
    }

    // Convert column mappings array to object
    const mappingsObject = {}
    columnMappings.value.forEach(mapping => {
        if (mapping.local && mapping.external) {
            mappingsObject[mapping.local] = mapping.external
        }
    })

    if (Object.keys(mappingsObject).length === 0) {
        errorMessage.value = 'Column mapping tidak boleh kosong'
        window.scrollTo({ top: 0, behavior: 'smooth' })
        return
    }

    const data = {
        ...form.value,
        column_mappings: mappingsObject,
    }

    saving.value = true

    try {
        let response
        if (isEdit.value) {
            response = await axios.put(`/api/data-source-mappings/${route.params.id}`, data)
        } else {
            response = await axios.post('/api/data-source-mappings', data)
        }

        if (response.data.success) {
            successMessage.value = isEdit.value ? 'Mapping berhasil diupdate!' : 'Mapping berhasil dibuat!'
            window.scrollTo({ top: 0, behavior: 'smooth' })

            // Redirect after 1.5 seconds
            setTimeout(() => {
                router.push('/mutu/akreditasi/data-source-mappings')
            }, 1500)
        }
    } catch (err) {
        console.error('Failed to save mapping:', err)
        errorMessage.value = err.response?.data?.message || 'Gagal menyimpan mapping'
        window.scrollTo({ top: 0, behavior: 'smooth' })
    } finally {
        saving.value = false
    }
}

const testConnection = async () => {
    loadingTest.value = true
    errorMessage.value = null
    databaseSampleData.value = null
    showPreviewSection.value = false

    try {
        const response = await axios.post('/api/data-source-mappings/test-connection', {
            connection: form.value.connection,
            table_name: form.value.table_name,
        })

        if (response.data.success) {
            successMessage.value = 'Koneksi berhasil! Mengambil contoh data...'

            // Fetch sample data automatically after successful connection
            try {
                const sampleResponse = await axios.post('/api/data-source-mappings/sample-data', {
                    connection: form.value.connection,
                    table_name: form.value.table_name,
                })

                if (sampleResponse.data.success) {
                    const data = sampleResponse.data.data
                    // Extract column names from first row
                    const columns = data.data.length > 0 ? Object.keys(data.data[0]) : []

                    databaseSampleData.value = {
                        ...data,
                        columns: columns
                    }
                    showPreviewSection.value = true
                    successMessage.value = 'Koneksi berhasil! Data preview ditampilkan di bawah.'
                }
            } catch (err) {
                console.error('Failed to fetch sample data:', err)
                successMessage.value = 'Koneksi berhasil! Tabel ditemukan.'
            }

            setTimeout(() => {
                successMessage.value = null
            }, 3000)
        }
    } catch (err) {
        console.error('Failed to test connection:', err)
        errorMessage.value = err.response?.data?.message || 'Gagal test koneksi'
    } finally {
        loadingTest.value = false
    }
}

// Mapped Sample Data Modal
const showMappedSampleModal = ref(false)
const loadingMappedSample = ref(false)
const mappedSampleData = ref(null)

const checkMappedSampleData = async () => {
    loadingMappedSample.value = true
    errorMessage.value = null

    try {
        // Convert columnMappings array to object
        const mappingsObject = {}
        columnMappings.value.forEach(mapping => {
            if (mapping.local && mapping.external) {
                mappingsObject[mapping.local] = mapping.external
            }
        })

        if (Object.keys(mappingsObject).length === 0) {
            errorMessage.value = 'Tidak ada column mapping yang valid'
            return
        }

        const response = await axios.post('/api/data-source-mappings/mapped-sample-data', {
            connection: form.value.connection,
            table_name: form.value.table_name,
            column_mappings: mappingsObject,
        })

        if (response.data.success) {
            const data = response.data.data
            // Extract column names from first row
            const columns = data.data.length > 0 ? Object.keys(data.data[0]) : []

            mappedSampleData.value = {
                ...data,
                columns: columns
            }
            showMappedSampleModal.value = true
        }
    } catch (err) {
        console.error('Failed to fetch mapped sample data:', err)
        errorMessage.value = err.response?.data?.message || 'Gagal mengambil contoh data'
        window.scrollTo({ top: 0, behavior: 'smooth' })
    } finally {
        loadingMappedSample.value = false
    }
}

onMounted(() => {
    fetchOptions()
    fetchMapping()
})
</script>
