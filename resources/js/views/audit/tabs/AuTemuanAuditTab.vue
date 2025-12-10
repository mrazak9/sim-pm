<template>
    <div>
        <div class="mb-4 flex items-center justify-between">
            <h6 class="text-base font-semibold text-gray-900 dark:text-white">Temuan Audit</h6>
            <div class="flex gap-2">
                <button @click="openModal()"
                    class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Temuan
                </button>
                <button @click="confirmDeleteSelected" :disabled="selectedItems.length === 0"
                    class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Hapus ({{ selectedItems.length }})
                </button>
            </div>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="flex items-center justify-center py-12">
            <svg class="h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <span class="ml-2 text-gray-600 dark:text-gray-400">Memuat data...</span>
        </div>

        <!-- Empty -->
        <div v-else-if="temuanList.length === 0"
            class="rounded-lg border-2 border-dashed border-gray-300 p-12 text-center dark:border-gray-600">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Belum ada temuan audit</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Klik "Tambah Temuan" untuk menambahkan temuan baru.
            </p>
        </div>

        <!-- Table -->
        <div v-else class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="w-10 px-3 py-3 text-center">
                                <input type="checkbox" @change="toggleSelectAll"
                                    :checked="selectedItems.length === temuanList.length && temuanList.length > 0"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600" />
                            </th>
                            <th
                                class="px-3 py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                No</th>
                            <th
                                class="px-3 py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Lingkup/Bagian</th>
                            <th
                                class="px-3 py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Auditee</th>
                            <th
                                class="px-3 py-3 text-center text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Mayor</th>
                            <th
                                class="px-3 py-3 text-center text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Minor</th>
                            <th
                                class="px-3 py-3 text-center text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                OBS</th>
                            <th
                                class="px-3 py-3 text-center text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Status</th>
                            <th
                                class="w-24 px-3 py-3 text-center text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-900">
                        <tr v-for="(item, index) in temuanList" :key="item.notemuan"
                            class="hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3 text-center">
                                <input type="checkbox" :value="item.notemuan" v-model="selectedItems"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600" />
                            </td>
                            <td class="px-3 py-3">
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ index + 1 }}</span>
                            </td>
                            <td class="px-3 py-3">
                                <p class="text-sm text-gray-900 dark:text-white">{{ item.lingkupaudit || '-' }}</p>
                                <p v-if="item.bagian" class="text-xs text-gray-500">{{ item.bagian }}</p>
                            </td>
                            <td class="px-3 py-3">
                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ item.auditee || '-' }}</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <span v-if="item.mayor"
                                    class="inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800">{{
                                        item.mayor }}</span>
                                <span v-else class="text-gray-400">-</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <span v-if="item.minor"
                                    class="inline-flex rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800">{{
                                        item.minor }}</span>
                                <span v-else class="text-gray-400">-</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <span v-if="item.observasi"
                                    class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">{{
                                        item.observasi }}</span>
                                <span v-else class="text-gray-400">-</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <span :class="getStatusClass(item.statuskoreksi)">{{ getStatusText(item.statuskoreksi)
                                    }}</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <button @click="openModal(item)"
                                    class="rounded p-1.5 text-amber-600 hover:bg-amber-100 dark:hover:bg-amber-900/30"
                                    title="Edit">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center px-4 py-6 pt-20">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>
                <div class="relative w-full max-w-4xl rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div
                        class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ isEdit ? 'Edit' : 'Tambah' }}
                            Temuan Audit</h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="border-b border-gray-200 bg-gray-50 px-6 dark:border-gray-700 dark:bg-gray-900">
                        <nav class="flex space-x-4">
                            <button v-for="tab in modalTabs" :key="tab.id" @click="activeModalTab = tab.id"
                                :class="[activeModalTab === tab.id ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700', 'border-b-2 px-1 py-3 text-sm font-medium']">
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>

                    <div class="max-h-[60vh] overflow-y-auto px-6 py-4">
                        <!-- Tab: Info Dasar -->
                        <div v-show="activeModalTab === 'info'" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Auditee
                                    <span class="text-red-500">*</span></label>
                                <input v-model="form.auditee" type="text" placeholder="Kode/Nama auditee" maxlength="15"
                                    :class="['w-full rounded-md border px-3 py-2 text-sm', errors.auditee ? 'border-red-500' : 'border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white']" />
                                <p class="mt-1 text-xs text-gray-500">Maksimal 15 karakter</p>
                                <p v-if="errors.auditee" class="mt-1 text-xs text-red-600">{{ errors.auditee }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Lingkup
                                    Audit</label>
                                <input v-model="form.lingkupaudit" type="text" placeholder="Lingkup audit"
                                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div>
                                <label
                                    class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Bagian</label>
                                <input v-model="form.bagian" type="text" placeholder="Bagian"
                                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal
                                    Audit</label>
                                <input v-model="form.tglaudit" type="date"
                                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Wakil
                                    Manajemen</label>
                                <input v-model="form.wakilmanajemen" type="text" placeholder="Nama wakil manajemen"
                                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Status
                                    Koreksi</label>
                                <select v-model.number="form.statuskoreksi"
                                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option :value="null">Pilih Status</option>
                                    <option :value="0">Open</option>
                                    <option :value="1">Close</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label
                                    class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Kriteria</label>
                                <textarea v-model="form.kriteria" rows="2" placeholder="Kriteria audit"
                                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Tipe
                                    Temuan</label>
                                <div class="flex flex-wrap gap-6">
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="radio" v-model="form.tipeTemuan" value="mayor"
                                            class="h-4 w-4 border-gray-300 text-red-600 focus:ring-red-500" />
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Mayor</span>
                                    </label>
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="radio" v-model="form.tipeTemuan" value="minor"
                                            class="h-4 w-4 border-gray-300 text-yellow-600 focus:ring-yellow-500" />
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Minor</span>
                                    </label>
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="radio" v-model="form.tipeTemuan" value="observasi"
                                            class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500" />
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Observasi</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Uraian -->
                        <div v-show="activeModalTab === 'uraian'">
                            <div class="mb-3 flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Uraian
                                    Temuan</label>
                                <button @click="addDetailItem('uraian')" type="button"
                                    class="text-sm text-blue-600 hover:text-blue-800">+ Tambah Uraian</button>
                            </div>
                            <div v-for="(item, idx) in form.uraian" :key="'uraian-' + idx" class="mb-3 flex gap-2">
                                <textarea v-model="form.uraian[idx].uraian" rows="2" placeholder="Uraian temuan..."
                                    class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                                <button @click="removeDetailItem('uraian', idx)" type="button"
                                    class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <p v-if="form.uraian.length === 0" class="text-sm text-gray-500">Belum ada uraian.</p>
                        </div>

                        <!-- Tab: Akar Penyebab -->
                        <div v-show="activeModalTab === 'akar'">
                            <div class="mb-3 flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Akar
                                    Penyebab</label>
                                <button @click="addDetailItem('akar_penyebab')" type="button"
                                    class="text-sm text-blue-600 hover:text-blue-800">+ Tambah</button>
                            </div>
                            <div v-for="(item, idx) in form.akar_penyebab" :key="'akar-' + idx" class="mb-3 flex gap-2">
                                <textarea v-model="form.akar_penyebab[idx].akarpenyebab" rows="2"
                                    placeholder="Akar penyebab..."
                                    class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                                <button @click="removeDetailItem('akar_penyebab', idx)" type="button"
                                    class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <p v-if="form.akar_penyebab.length === 0" class="text-sm text-gray-500">Belum ada data.</p>
                        </div>

                        <!-- Tab: Analisis Penyebab -->
                        <div v-show="activeModalTab === 'analisis'">
                            <div class="mb-3 flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Analisis
                                    Penyebab</label>
                                <button @click="addDetailItem('analisis_penyebab')" type="button"
                                    class="text-sm text-blue-600 hover:text-blue-800">+ Tambah</button>
                            </div>
                            <div v-for="(item, idx) in form.analisis_penyebab" :key="'analisis-' + idx"
                                class="mb-3 flex gap-2">
                                <textarea v-model="form.analisis_penyebab[idx].analispenyebab" rows="2"
                                    placeholder="Analisis penyebab..."
                                    class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                                <button @click="removeDetailItem('analisis_penyebab', idx)" type="button"
                                    class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <p v-if="form.analisis_penyebab.length === 0" class="text-sm text-gray-500">Belum ada data.
                            </p>
                        </div>

                        <!-- Tab: Akibat -->
                        <div v-show="activeModalTab === 'akibat'">
                            <div class="mb-3 flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Akibat</label>
                                <button @click="addDetailItem('akibat')" type="button"
                                    class="text-sm text-blue-600 hover:text-blue-800">+ Tambah</button>
                            </div>
                            <div v-for="(item, idx) in form.akibat" :key="'akibat-' + idx" class="mb-3 flex gap-2">
                                <textarea v-model="form.akibat[idx].akibat" rows="2" placeholder="Akibat dari temuan..."
                                    class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                                <button @click="removeDetailItem('akibat', idx)" type="button"
                                    class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <p v-if="form.akibat.length === 0" class="text-sm text-gray-500">Belum ada data.</p>
                        </div>

                        <!-- Tab: Saran Perbaikan -->
                        <div v-show="activeModalTab === 'saran'">
                            <div class="mb-3 flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Saran
                                    Perbaikan</label>
                                <button @click="addDetailItem('saran_perbaikan')" type="button"
                                    class="text-sm text-blue-600 hover:text-blue-800">+ Tambah</button>
                            </div>
                            <div v-for="(item, idx) in form.saran_perbaikan" :key="'saran-' + idx"
                                class="mb-3 flex gap-2">
                                <textarea v-model="form.saran_perbaikan[idx].saranperbaikan" rows="2"
                                    placeholder="Saran perbaikan..."
                                    class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                                <button @click="removeDetailItem('saran_perbaikan', idx)" type="button"
                                    class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <p v-if="form.saran_perbaikan.length === 0" class="text-sm text-gray-500">Belum ada data.
                            </p>
                        </div>

                        <!-- Tab: Tindakan Koreksi -->
                        <div v-show="activeModalTab === 'koreksi'">
                            <div class="mb-3 flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Tindakan
                                    Koreksi</label>
                                <button @click="addDetailItem('tindakan_koreksi')" type="button"
                                    class="text-sm text-blue-600 hover:text-blue-800">+ Tambah</button>
                            </div>
                            <div v-for="(item, idx) in form.tindakan_koreksi" :key="'koreksi-' + idx"
                                class="mb-3 flex gap-2">
                                <textarea v-model="form.tindakan_koreksi[idx].tindakankoreksi" rows="2"
                                    placeholder="Tindakan koreksi..."
                                    class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>
                                <button @click="removeDetailItem('tindakan_koreksi', idx)" type="button"
                                    class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <p v-if="form.tindakan_koreksi.length === 0" class="text-sm text-gray-500">Belum ada data.
                            </p>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                        <button @click="closeModal"
                            class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300">Batal</button>
                        <button @click="saveData" :disabled="saving"
                            class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                            <svg v-if="saving" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            {{ saving ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
    name: 'AuTemuanAuditTab',
    props: {
        kodelap: { type: String, required: true },
    },
    data() {
        return {
            temuanList: [],
            selectedItems: [],
            showModal: false,
            isEdit: false,
            editId: null,
            activeModalTab: 'info',
            modalTabs: [
                { id: 'info', label: 'Info Dasar' },
                { id: 'uraian', label: 'Uraian' },
                { id: 'akar', label: 'Akar Penyebab' },
                { id: 'analisis', label: 'Analisis Penyebab' },
                { id: 'akibat', label: 'Akibat' },
                { id: 'saran', label: 'Saran Perbaikan' },
                { id: 'koreksi', label: 'Tindakan Koreksi' },
            ],
            form: {
                auditee: '',
                lingkupaudit: '',
                bagian: '',
                tglaudit: '',
                wakilmanajemen: '',
                kriteria: '',
                statuskoreksi: '',
                tipeTemuan: '', // 'mayor', 'minor', atau 'observasi'
                uraian: [],
                akar_penyebab: [],
                analisis_penyebab: [],
                akibat: [],
                saran_perbaikan: [],
                tindakan_koreksi: [],
            },
            errors: {},
            loading: false,
            saving: false,
        };
    },
    mounted() {
        if (this.kodelap) this.fetchTemuan();
    },
    watch: {
        kodelap: {
            handler(newVal) { if (newVal) this.fetchTemuan(); },
            immediate: true,
        },
    },
    methods: {
        async fetchTemuan() {
            if (!this.kodelap) return;
            this.loading = true;
            try {
                const response = await axios.get(`/api/au-laporan-audit/${this.kodelap}/temuan-audit`);
                this.temuanList = response.data.data || response.data;
            } catch (error) {
                console.error('Error fetching temuan:', error);
                if (error.response?.status !== 404) {
                    Swal.fire('Error', 'Gagal mengambil data temuan audit', 'error');
                }
            } finally {
                this.loading = false;
            }
        },
        openModal(item = null) {
            this.errors = {};
            this.activeModalTab = 'info';
            if (item) {
                this.isEdit = true;
                this.editId = item.notemuan;

                // Determine tipeTemuan from mayor/minor/observasi values
                let tipeTemuan = '';
                if (item.mayor && item.mayor > 0) {
                    tipeTemuan = 'mayor';
                } else if (item.minor && item.minor > 0) {
                    tipeTemuan = 'minor';
                } else if (item.observasi && item.observasi > 0) {
                    tipeTemuan = 'observasi';
                }

                this.form = {
                    auditee: item.auditee || '',
                    lingkupaudit: item.lingkupaudit || '',
                    bagian: item.bagian || '',
                    tglaudit: item.tglaudit || '',
                    wakilmanajemen: item.wakilmanajemen || '',
                    kriteria: item.kriteria || '',
                    statuskoreksi: item.statuskoreksi !== null && item.statuskoreksi !== undefined ? item.statuskoreksi : null,
                    tipeTemuan: tipeTemuan,
                    uraian: item.uraian?.map(u => ({ kodeuraian: u.kodeuraian, uraian: u.uraian })) || [],
                    akar_penyebab: item.akar_penyebab?.map(a => ({ kodeakarpenyebab: a.kodeakarpenyebab, akarpenyebab: a.akarpenyebab })) || [],
                    analisis_penyebab: item.analisis_penyebab?.map(a => ({ kodeanalispenyebab: a.kodeanalispenyebab, analispenyebab: a.analispenyebab })) || [],
                    akibat: item.akibat?.map(a => ({ kodeakibat: a.kodeakibat, akibat: a.akibat })) || [],
                    saran_perbaikan: item.saran_perbaikan?.map(s => ({ kodesaranperbaikan: s.kodesaranperbaikan, saranperbaikan: s.saranperbaikan })) || [],
                    tindakan_koreksi: item.tindakan_koreksi?.map(t => ({ kodetindakankoreksi: t.kodetindakankoreksi, tindakankoreksi: t.tindakankoreksi })) || [],
                };
            } else {
                this.isEdit = false;
                this.editId = null;
                this.form = {
                    auditee: '',
                    lingkupaudit: '',
                    bagian: '',
                    tglaudit: '',
                    wakilmanajemen: '',
                    kriteria: '',
                    statuskoreksi: null,
                    tipeTemuan: '',
                    uraian: [],
                    akar_penyebab: [],
                    analisis_penyebab: [],
                    akibat: [],
                    saran_perbaikan: [],
                    tindakan_koreksi: [],
                };
            }
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.isEdit = false;
            this.editId = null;
            this.errors = {};
        },
        addDetailItem(type) {
            const templates = {
                uraian: { uraian: '' },
                akar_penyebab: { akarpenyebab: '' },
                analisis_penyebab: { analispenyebab: '' },
                akibat: { akibat: '' },
                saran_perbaikan: { saranperbaikan: '' },
                tindakan_koreksi: { tindakankoreksi: '' }
            };
            this.form[type].push({ ...templates[type] });
        },
        removeDetailItem(type, index) {
            this.form[type].splice(index, 1);
        },

        async saveData() {
            this.errors = {};
            if (!this.form.auditee) { this.errors.auditee = 'Auditee harus diisi'; this.activeModalTab = 'info'; return; }

            this.saving = true;
            try {
                // Convert tipeTemuan to mayor/minor/observasi
                let mayor = null, minor = null, observasi = null;
                if (this.form.tipeTemuan === 'mayor') {
                    mayor = 1;
                } else if (this.form.tipeTemuan === 'minor') {
                    minor = 1;
                } else if (this.form.tipeTemuan === 'observasi') {
                    observasi = 1;
                }

                const payload = {
                    auditee: this.form.auditee,
                    lingkupaudit: this.form.lingkupaudit,
                    bagian: this.form.bagian,
                    tglaudit: this.form.tglaudit,
                    wakilmanajemen: this.form.wakilmanajemen,
                    kriteria: this.form.kriteria,
                    statuskoreksi: this.form.statuskoreksi,
                    mayor: mayor,
                    minor: minor,
                    observasi: observasi,
                    uraian: this.form.uraian.filter(u => u.uraian?.trim()),
                    akar_penyebab: this.form.akar_penyebab.filter(a => a.akarpenyebab?.trim()),
                    analisis_penyebab: this.form.analisis_penyebab.filter(a => a.analispenyebab?.trim()),
                    akibat: this.form.akibat.filter(a => a.akibat?.trim()),
                    saran_perbaikan: this.form.saran_perbaikan.filter(s => s.saranperbaikan?.trim()),
                    tindakan_koreksi: this.form.tindakan_koreksi.filter(t => t.tindakankoreksi?.trim()),
                };

                if (this.isEdit) {
                    await axios.put(`/api/au-temuan-audit/${this.editId}`, payload);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Temuan audit berhasil diupdate', timer: 1500, showConfirmButton: false });
                } else {
                    await axios.post(`/api/au-laporan-audit/${this.kodelap}/temuan-audit`, payload);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Temuan audit berhasil ditambahkan', timer: 1500, showConfirmButton: false });
                }
                this.closeModal();
                this.fetchTemuan();
            } catch (error) {
                console.error('Error saving temuan:', error);
                if (error.response?.status === 422) {
                    this.errors = error.response.data.errors || {};
                } else {
                    Swal.fire('Error', error.response?.data?.message || 'Gagal menyimpan data', 'error');
                }
            } finally {
                this.saving = false;
            }
        },
        toggleSelectAll(event) {
            this.selectedItems = event.target.checked ? this.temuanList.map(item => item.notemuan) : [];
        },
        confirmDeleteSelected() {
            if (this.selectedItems.length === 0) return;
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus ${this.selectedItems.length} temuan?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => { if (result.isConfirmed) this.deleteSelected(); });
        },
        async deleteSelected() {
            try {
                await Promise.all(this.selectedItems.map(id => axios.delete(`/api/au-temuan-audit/${id}`)));
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Temuan audit berhasil dihapus', timer: 1500, showConfirmButton: false });
                this.selectedItems = [];
                this.fetchTemuan();
            } catch (error) {
                Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
            }
        },
        getStatusClass(status) {
            const classes = {
                0: 'inline-flex rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800',
                1: 'inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800',
            };
            return classes[status] || 'text-gray-400';
        },
        getStatusText(status) {
            const texts = { 0: 'Open', 1: 'Close' };
            return texts[status] !== undefined ? texts[status] : '-';
        },
    },
};
</script>
