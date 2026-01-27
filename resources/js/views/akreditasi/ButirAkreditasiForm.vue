<template>
  <MainLayout>
    <div>
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
          {{ isEdit ? "Edit Butir Akreditasi" : "Tambah Butir Akreditasi" }}
        </h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
          Isi form berikut untuk {{ isEdit ? "mengupdate" : "membuat" }} butir
          akreditasi
        </p>
      </div>

      <div class="rounded-lg bg-white shadow dark:bg-gray-800">
        <!-- Tabs -->
        <div class="border-b border-gray-200 dark:border-gray-700">
          <nav class="flex -mb-px" aria-label="Tabs">
            <button type="button" @click="activeTab = 'basic'" :class="[
              'px-6 py-4 text-sm font-medium border-b-2 transition-colors',
              activeTab === 'basic'
                ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300',
            ]">
              📝 Informasi Dasar
            </button>
            <button type="button" @click="activeTab = 'datasource'" :class="[
              'px-6 py-4 text-sm font-medium border-b-2 transition-colors relative',
              activeTab === 'datasource'
                ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300',
            ]">
              🔄 Data Source
              <span v-if="isFromPeriode && butirType === 'periode'"
                class="ml-2 inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300">
                Konfigurasi di sini
              </span>
            </button>
          </nav>
        </div>

        <form @submit.prevent="handleSubmit" class="p-6 space-y-6">
          <!-- Tab: Basic Information -->
          <div v-show="activeTab === 'basic'" class="space-y-6">
            <!-- Tipe Butir -->
            <div
              class="rounded-lg border-2 border-purple-200 bg-purple-50 p-4 dark:border-purple-800 dark:bg-purple-900/20">
              <label class="mb-3 block text-sm font-medium text-gray-900 dark:text-white">
                Tipe Butir <span class="text-red-500">*</span>
                <span v-if="isTypeLocked" class="ml-2 text-xs font-normal text-gray-500 dark:text-gray-400">
                  (Terkunci - tidak dapat diubah)
                </span>
              </label>
              <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label :class="[
                  'flex items-center rounded-lg border-2 p-4 transition-all',
                  isTypeLocked
                    ? 'cursor-not-allowed opacity-60'
                    : 'cursor-pointer',
                  butirType === 'template'
                    ? 'border-purple-600 bg-purple-100 dark:border-purple-500 dark:bg-purple-900/40'
                    : 'border-gray-300 hover:border-gray-400 dark:border-gray-600 dark:hover:border-gray-500',
                ]">
                  <input type="radio" v-model="butirType" value="template" :disabled="isTypeLocked"
                    class="h-4 w-4 border-gray-300 text-purple-600 focus:ring-purple-500 disabled:cursor-not-allowed disabled:opacity-50" />
                  <div class="ml-3">
                    <div class="flex items-center gap-2">
                      <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      <span class="font-medium text-gray-900 dark:text-white">Template</span>
                    </div>
                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                      Master butir yang bisa di-copy ke berbagai periode
                    </p>
                  </div>
                </label>

                <label :class="[
                  'flex items-center rounded-lg border-2 p-4 transition-all',
                  isTypeLocked
                    ? 'cursor-not-allowed opacity-60'
                    : 'cursor-pointer',
                  butirType === 'periode'
                    ? 'border-blue-600 bg-blue-100 dark:border-blue-500 dark:bg-blue-900/40'
                    : 'border-gray-300 hover:border-gray-400 dark:border-gray-600 dark:hover:border-gray-500',
                ]">
                  <input type="radio" v-model="butirType" value="periode" :disabled="isTypeLocked"
                    class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50" />
                  <div class="ml-3">
                    <div class="flex items-center gap-2">
                      <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                      </svg>
                      <span class="font-medium text-gray-900 dark:text-white">Per-Periode</span>
                    </div>
                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                      Butir untuk periode akreditasi spesifik
                    </p>
                  </div>
                </label>
              </div>
            </div>

            <!-- Periode Selection (only for per-periode type) -->
            <div v-if="butirType === 'periode'"
              class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
              <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                Periode Akreditasi <span class="text-red-500">*</span>
                <span v-if="isFromPeriode" class="ml-2 text-xs font-normal text-gray-500 dark:text-gray-400">
                  (Terkunci - tidak dapat diubah)
                </span>
              </label>
              <select v-model="form.periode_akreditasi_id" required :disabled="isFromPeriode"
                class="block w-full rounded-lg border border-gray-300 bg-white p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-60 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                @change="handlePeriodeChange">
                <option :value="null">Pilih Periode</option>
                <option v-for="periode in periodeList" :key="periode.id" :value="periode.id">
                  {{ periode.nama }} ({{ periode.instrumen }})
                </option>
              </select>
              <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                {{ periodeHelpText }}
              </p>
            </div>

            <!-- Kode & Nama -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                  Kode <span class="text-red-500">*</span>
                </label>
                <input v-model="form.kode" type="text" required :class="[
                  'block w-full rounded-lg border p-2.5 text-sm focus:ring-2',
                  hasFieldError('kode')
                    ? 'border-red-500 bg-red-50 text-red-900 placeholder-red-700 focus:border-red-500 focus:ring-red-500 dark:border-red-500 dark:bg-red-900/20 dark:text-red-400'
                    : 'border-gray-300 bg-gray-50 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400',
                ]" placeholder="Contoh: 1.1" />
                <p v-if="hasFieldError('kode')" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ getFieldError("kode") }}
                </p>
              </div>

              <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                  Nama Butir <span class="text-red-500">*</span>
                </label>
                <input v-model="form.nama" type="text" required :class="[
                  'block w-full rounded-lg border p-2.5 text-sm focus:ring-2',
                  hasFieldError('nama')
                    ? 'border-red-500 bg-red-50 text-red-900 placeholder-red-700 focus:border-red-500 focus:ring-red-500 dark:border-red-500 dark:bg-red-900/20 dark:text-red-400'
                    : 'border-gray-300 bg-gray-50 text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400',
                ]" placeholder="Nama butir akreditasi" />
                <p v-if="hasFieldError('nama')" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ getFieldError("nama") }}
                </p>
              </div>
            </div>

            <!-- Deskripsi -->
            <div>
              <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                Deskripsi
              </label>
              <textarea v-model="form.deskripsi" rows="4"
                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                placeholder="Deskripsi butir akreditasi..."></textarea>
            </div>

            <!-- Instrumen, Kategori, Bobot -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                  Instrumen <span class="text-red-500">*</span>
                </label>
                <select v-model="form.instrumen" required :disabled="butirType === 'periode'"
                  @change="handleInstrumenChange"
                  class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                  <option value="">Pilih Instrumen</option>
                  <option v-for="ins in instrumenList" :key="ins" :value="ins">
                    {{ ins }}
                  </option>
                </select>
                <p v-if="butirType === 'periode'" class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                  Instrumen diambil dari periode yang dipilih
                </p>
              </div>

              <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                  Kategori
                </label>
                <select v-model="form.kategori"
                  class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                  <option value="">Pilih Kategori</option>
                  <option v-for="kat in kategoriList" :key="kat" :value="kat">
                    {{ kat }}
                  </option>
                </select>
              </div>

              <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                  Bobot
                </label>
                <input v-model.number="form.bobot" type="number" step="0.01" min="0" max="100"
                  class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                  placeholder="0.00" />
              </div>
            </div>

            <!-- Parent & Urutan -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
              <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                  Parent Butir
                </label>
                <select v-model="form.parent_id" :disabled="loadingParents"
                  class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                  <option :value="null">Tidak ada (Root Level)</option>
                  <option v-for="parent in availableParents" :key="parent.id" :value="parent.id"
                    :disabled="isCircularReference(parent.id)">
                    {{ parent.kode }} - {{ parent.nama }}
                  </option>
                </select>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                  Pilih parent jika butir ini merupakan sub-butir dari butir
                  lain
                </p>
              </div>

              <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                  Urutan
                </label>
                <input v-model.number="form.urutan" type="number" min="0"
                  class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                  placeholder="0" />
              </div>
            </div>

            <!-- Is Mandatory Checkbox -->
            <div>
              <label class="flex items-center">
                <input v-model="form.is_mandatory" type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-blue-600" />
                <span class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                  Butir Wajib
                </span>
              </label>
              <p class="ml-6 mt-1 text-xs text-gray-500 dark:text-gray-400">
                Centang jika butir ini wajib diisi
              </p>
            </div>
          </div>
          <!-- End Tab: Basic Information -->

          <!-- Tab: Data Source -->
          <div v-show="activeTab === 'datasource'" class="space-y-6">
            <!-- Info Banner -->
            <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
              <div class="flex items-start">
                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                    clip-rule="evenodd" />
                </svg>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-blue-800 dark:text-blue-400">Konfigurasi Data Source</h3>
                  <p class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                    Aktifkan data source untuk mengambil data otomatis dari database eksternal (SIAKAD, GATE, Legacy,
                    Mutu).
                    Data akan disinkronkan ke database lokal untuk pengisian butir akreditasi.
                  </p>
                </div>
              </div>
            </div>

            <!-- Enable Data Source Toggle -->
            <div class="rounded-lg border-2 border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900/20">
              <label class="flex items-center cursor-pointer">
                <input v-model="dataSource.enabled" type="checkbox"
                  class="h-5 w-5 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700" />
                <span class="ml-3 text-sm font-medium text-gray-900 dark:text-white">
                  Aktifkan Data Source
                </span>
              </label>
              <p class="ml-8 mt-1 text-xs text-gray-600 dark:text-gray-400">
                Centang untuk mengaktifkan sinkronisasi data otomatis
              </p>
            </div>

            <!-- Data Source Configuration (shown when enabled) -->
            <div v-if="dataSource.enabled" class="space-y-6">
              <!-- Mapping Selection Mode -->
              <div
                class="rounded-lg border-2 border-purple-200 bg-purple-50 p-4 dark:border-purple-800 dark:bg-purple-900/20">
                <label class="mb-3 block text-sm font-medium text-gray-900 dark:text-white">
                  Mode Konfigurasi <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                  <label :class="[
                    'flex items-center rounded-lg border-2 p-4 transition-all cursor-pointer',
                    dataSource.mode === 'mapping'
                      ? 'border-purple-600 bg-purple-100 dark:border-purple-500 dark:bg-purple-900/40'
                      : 'border-gray-300 hover:border-gray-400 dark:border-gray-600 dark:hover:border-gray-500',
                  ]">
                    <input type="radio" v-model="dataSource.mode" value="mapping"
                      class="h-4 w-4 border-gray-300 text-purple-600 focus:ring-purple-500" />
                    <div class="ml-3">
                      <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                          viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span class="font-medium text-gray-900 dark:text-white">Gunakan Master Mapping</span>
                      </div>
                      <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                        Pilih dari mapping yang sudah dikonfigurasi (Recommended)
                      </p>
                    </div>
                  </label>

                  <label :class="[
                    'flex items-center rounded-lg border-2 p-4 transition-all cursor-pointer',
                    dataSource.mode === 'manual'
                      ? 'border-blue-600 bg-blue-100 dark:border-blue-500 dark:bg-blue-900/40'
                      : 'border-gray-300 hover:border-gray-400 dark:border-gray-600 dark:hover:border-gray-500',
                  ]">
                    <input type="radio" v-model="dataSource.mode" value="manual"
                      class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500" />
                    <div class="ml-3">
                      <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                          viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="font-medium text-gray-900 dark:text-white">Konfigurasi Manual</span>
                      </div>
                      <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                        Atur tabel dan kolom secara manual
                      </p>
                    </div>
                  </label>
                </div>
              </div>

              <!-- Master Mapping Selection (when mode = mapping) -->
              <div v-if="dataSource.mode === 'mapping'" class="space-y-4">
                <div>
                  <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                    Pilih Master Mapping <span class="text-red-500">*</span>
                  </label>
                  <select v-model="dataSource.mapping_id" required @change="handleMappingChange"
                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option :value="null">Pilih Mapping</option>
                    <option v-for="mapping in availableMappings" :key="mapping.id" :value="mapping.id">
                      {{ mapping.name }} ({{ mapping.type }} - {{ mapping.connection }})
                    </option>
                  </select>
                  <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                    Pilih mapping yang sudah dikonfigurasi di Master Data Source Mapping
                  </p>
                </div>

                <!-- Show selected mapping details -->
                <div v-if="selectedMapping"
                  class="rounded-lg border border-gray-300 bg-gray-50 p-4 dark:border-gray-600 dark:bg-gray-800">
                  <div class="mb-3 flex items-center justify-between">
                    <h4 class="text-sm font-medium text-gray-900 dark:text-white">Detail Mapping</h4>
                    <button type="button" @click="checkSampleData" :disabled="loadingSample"
                      class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                      <svg v-if="!loadingSample" class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                      <svg v-else class="mr-1 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                      </svg>
                      {{ loadingSample ? 'Memuat...' : 'Cek Contoh Data' }}
                    </button>
                  </div>
                  <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Tipe:</span>
                      <span class="font-medium text-gray-900 dark:text-white">{{ selectedMapping.type }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Connection:</span>
                      <span class="font-medium text-gray-900 dark:text-white">{{ selectedMapping.connection }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Tabel:</span>
                      <span class="font-medium text-gray-900 dark:text-white">{{ selectedMapping.table_name }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Jumlah Kolom:</span>
                      <span class="font-medium text-gray-900 dark:text-white">{{
                        Object.keys(selectedMapping.column_mappings || {}).length }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Manual Configuration (when mode = manual) -->
              <div v-if="dataSource.mode === 'manual'" class="space-y-6">
                <!-- Header with Check Sample Button -->
                <div v-if="isEdit && dataSource.type && dataSource.connection" class="flex items-center justify-between rounded-lg border border-blue-200 bg-blue-50 p-3 dark:border-blue-800 dark:bg-blue-900/20">
                  <span class="text-sm font-medium text-gray-900 dark:text-white">Konfigurasi Manual</span>
                  <button type="button" @click="checkSampleData" :disabled="loadingSample"
                    class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg v-if="!loadingSample" class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else class="mr-1 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                      </path>
                    </svg>
                    {{ loadingSample ? 'Memuat...' : 'Cek Contoh Data' }}
                  </button>
                </div>

                <!-- Type & Connection -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                      Tipe Data <span class="text-red-500">*</span>
                    </label>
                    <select v-model="dataSource.type" required
                      class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                      <option value="">Pilih Tipe Data</option>
                      <option value="mahasiswa">Data Mahasiswa</option>
                      <option value="dosen">Data Dosen</option>
                      <option value="penelitian">Data Penelitian</option>
                      <option value="pengabdian">Data Pengabdian</option>
                      <option value="publikasi">Data Publikasi</option>
                      <option value="lulusan">Data Lulusan</option>
                      <option value="custom">Custom Query</option>
                    </select>
                  </div>

                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                      Database Connection <span class="text-red-500">*</span>
                    </label>
                    <select v-model="dataSource.connection" required
                      class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                      <option value="">Pilih Database</option>
                      <option value="siakad">SIAKAD</option>
                      <option value="gate">GATE</option>
                      <option value="simmutu">SIMMUTU</option>
                      <option value="mutu">Mutu</option>
                    </select>
                  </div>
                </div>

                <!-- Custom Query (for custom type in manual mode) -->
                <div v-if="dataSource.type === 'custom'">
                  <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                    Custom Query <span class="text-red-500">*</span>
                  </label>
                  <textarea v-model="dataSource.query" rows="6" required
                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 font-mono text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="SELECT * FROM table WHERE ..."></textarea>
                  <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                    Tulis query SQL untuk mengambil data. Gunakan SELECT saja (read-only).
                  </p>
                </div>
              </div>

              <!-- Filters -->
              <div>
                <div class="mb-3 flex items-center justify-between">
                  <label class="text-sm font-medium text-gray-900 dark:text-white">
                    Filter Data
                  </label>
                  <button type="button" @click="addFilter"
                    class="inline-flex items-center rounded-lg bg-green-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-700">
                    <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Filter
                  </button>
                </div>

                <div v-if="dataSource.filters.length === 0"
                  class="rounded-lg border-2 border-dashed border-gray-300 p-4 text-center dark:border-gray-600">
                  <p class="text-sm text-gray-500 dark:text-gray-400">
                    Belum ada filter. Klik "Tambah Filter" untuk menambahkan kondisi filter.
                  </p>
                </div>

                <div v-else class="space-y-3">
                  <div v-for="(filter, index) in dataSource.filters" :key="index"
                    class="grid grid-cols-12 gap-3 rounded-lg border border-gray-300 bg-white p-3 dark:border-gray-600 dark:bg-gray-800">
                    <div class="col-span-4">
                      <input v-model="filter.field" type="text" placeholder="Field name"
                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    </div>
                    <div class="col-span-3">
                      <select v-model="filter.operator"
                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="=">=</option>
                        <option value="!=">!=</option>
                        <option value=">">></option>
                        <option value="<">></option>
                        <option value=">=">>=</option>
                        <option value="<=">>=</option>
                        <option value="LIKE">LIKE</option>
                        <option value="IN">IN</option>
                      </select>
                    </div>
                    <div class="col-span-4">
                      <input v-model="filter.value" type="text" placeholder="Value"
                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    </div>
                    <div class="col-span-1 flex items-center">
                      <button type="button" @click="removeFilter(index)"
                        class="rounded p-1 text-red-600 hover:bg-red-100 dark:text-red-400 dark:hover:bg-red-900/20">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Permissions -->
              <div>
                <label class="mb-3 block text-sm font-medium text-gray-900 dark:text-white">
                  Permissions
                </label>
                <div class="space-y-2">
                  <label class="flex items-center">
                    <input v-model="dataSource.allow_edit" type="checkbox"
                      class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700" />
                    <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">Allow Edit</span>
                  </label>
                  <label class="flex items-center">
                    <input v-model="dataSource.allow_delete" type="checkbox"
                      class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700" />
                    <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">Allow Delete</span>
                  </label>
                  <label class="flex items-center">
                    <input v-model="dataSource.allow_add" type="checkbox"
                      class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700" />
                    <span class="ml-2 text-sm text-gray-900 dark:text-gray-300">Allow Add New</span>
                  </label>
                </div>
              </div>

              <!-- Auto Sync -->
              <div
                class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-800 dark:bg-yellow-900/20">
                <label class="flex items-center cursor-pointer">
                  <input v-model="dataSource.auto_sync" type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-yellow-600 focus:ring-2 focus:ring-yellow-500 dark:border-gray-600 dark:bg-gray-700" />
                  <span class="ml-2 text-sm font-medium text-gray-900 dark:text-white">
                    Auto Sync
                  </span>
                </label>
                <p class="ml-6 mt-1 text-xs text-gray-600 dark:text-gray-400">
                  Sinkronkan data otomatis setiap kali halaman pengisian dibuka
                </p>
              </div>
            </div>
          </div>
          <!-- End Tab: Data Source -->

          <!-- Error Message -->
          <div v-if="localError" class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
            <div class="flex items-start">
              <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                  clip-rule="evenodd" />
              </svg>
              <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800 dark:text-red-400">
                  Terjadi kesalahan saat menyimpan data
                </h3>
                <div v-if="typeof localError === 'string'" class="mt-2 text-sm text-red-700 dark:text-red-400">
                  {{ localError }}
                </div>
                <div v-else-if="localError.errors" class="mt-2 text-sm text-red-700 dark:text-red-400">
                  <ul class="list-disc space-y-1 pl-5">
                    <li v-for="(messages, field) in localError.errors" :key="field">
                      <span class="font-medium">{{ formatFieldName(field) }}:</span>
                      {{ Array.isArray(messages) ? messages[0] : messages }}
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- Success Message -->
          <div v-if="successMessage" class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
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

          <!-- Actions -->
          <div class="flex items-center gap-3">
            <button type="submit" :disabled="loading"
              class="rounded-lg bg-blue-600 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600">
              <span v-if="loading">Menyimpan...</span>
              <span v-else>{{ isEdit ? "Update" : "Simpan" }}</span>
            </button>
            <router-link to="/mutu/akreditasi/butir"
              class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">
              Batal
            </router-link>
          </div>
        </form>
      </div>
    </div>

    <!-- Sample Data Modal -->
    <div v-if="showSampleModal" @click="showSampleModal = false"
      class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
      <div @click.stop class="max-h-[90vh] w-full max-w-6xl overflow-hidden rounded-lg bg-white shadow-xl dark:bg-gray-800">
        <!-- Modal Header -->
        <div class="flex items-center justify-between border-b border-gray-200 p-4 dark:border-gray-700">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Contoh Data dari Data Source
          </h3>
          <button @click="showSampleModal = false" type="button"
            class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-gray-700 dark:hover:text-white">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                clip-rule="evenodd" />
            </svg>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="overflow-y-auto p-4" style="max-height: calc(90vh - 140px)">
          <div v-if="sampleDataError" class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-red-900/20 dark:text-red-400">
            {{ sampleDataError }}
          </div>

          <div v-else-if="sampleData">
            <!-- Info -->
            <div class="mb-4 rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
              <div class="grid grid-cols-2 gap-4 text-sm md:grid-cols-4">
                <div>
                  <span class="text-gray-600 dark:text-gray-400">Data Ditampilkan:</span>
                  <span class="ml-2 font-semibold text-gray-900 dark:text-white">{{ sampleData.count }}</span>
                </div>
                <div v-if="sampleData.total_available">
                  <span class="text-gray-600 dark:text-gray-400">Total Tersedia:</span>
                  <span class="ml-2 font-semibold text-gray-900 dark:text-white">{{ sampleData.total_available }}</span>
                </div>
                <div v-if="sampleData.mapping_info">
                  <span class="text-gray-600 dark:text-gray-400">Connection:</span>
                  <span class="ml-2 font-semibold text-gray-900 dark:text-white">{{ sampleData.mapping_info.connection }}</span>
                </div>
                <div v-if="sampleData.mapping_info">
                  <span class="text-gray-600 dark:text-gray-400">Tabel:</span>
                  <span class="ml-2 font-semibold text-gray-900 dark:text-white">{{ sampleData.mapping_info.table }}</span>
                </div>
              </div>
            </div>

            <!-- Data Table -->
            <div class="overflow-x-auto">
              <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                  <tr>
                    <th class="px-4 py-3">#</th>
                    <th v-for="(value, key) in sampleData.data[0]" :key="key" class="px-4 py-3">
                      {{ key }}
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(row, index) in sampleData.data" :key="index"
                    class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ index + 1 }}</td>
                    <td v-for="(value, key) in row" :key="key" class="px-4 py-3">
                      {{ value }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div v-if="sampleData.count === 0" class="py-8 text-center text-gray-500 dark:text-gray-400">
              Tidak ada data yang ditemukan
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-end border-t border-gray-200 p-4 dark:border-gray-700">
          <button @click="showSampleModal = false" type="button"
            class="rounded-lg bg-gray-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-700">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAkreditasiApi } from "@/composables/useAkreditasiApi";
import MainLayout from "@/layouts/MainLayout.vue";
import axios from "axios";

const route = useRoute();
const router = useRouter();
const {
  loading,
  getButirList,
  getInstrumenList,
  getKategoriList,
  getPeriodeList,
} = useAkreditasiApi();

const isEdit = computed(() => !!route.params.id);
const localError = ref(null);
const successMessage = ref(null);
const loadingParents = ref(false);

// Sample Data Modal
const showSampleModal = ref(false);
const loadingSample = ref(false);
const sampleData = ref(null);
const sampleDataError = ref(null);

const butirType = ref("template"); // 'template' or 'periode'
const periodeList = ref([]);
const activeTab = ref("basic"); // 'basic' or 'datasource'

// Check if opened from periode detail (mode should be locked)
const isFromPeriode = computed(
  () => route.query.from === "periode" && route.query.periode_id
);
const isTypeLocked = computed(
  () =>
    isFromPeriode.value || (isEdit.value && form.value.periode_akreditasi_id)
);

// Helper text for periode selection
const periodeHelpText = computed(() => {
  return isFromPeriode.value
    ? 'Periode ini terkunci karena dibuka dari detail periode'
    : 'Pilih periode untuk butir ini';
});

// Data Source Configuration
const dataSource = ref({
  enabled: false,
  mode: "mapping", // 'mapping' or 'manual'
  mapping_id: null,
  type: "",
  connection: "",
  table: "",
  query: "",
  filters: [],
  allow_edit: true,
  allow_delete: false,
  allow_add: true,
  auto_sync: false,
});

const availableMappings = ref([]);
const selectedMapping = computed(() => {
  if (!dataSource.value.mapping_id) return null;
  return availableMappings.value.find(m => m.id === dataSource.value.mapping_id);
});

const form = ref({
  kode: "",
  nama: "",
  deskripsi: "",
  instrumen: "",
  kategori: "",
  bobot: null,
  parent_id: null,
  urutan: 0,
  is_mandatory: false,
  metadata: {},
  periode_akreditasi_id: null,
});

const instrumenList = ref([]);
const kategoriList = ref([]);
const allButirs = ref([]);
const currentButirId = ref(null);

// Helper functions for data source filters
const addFilter = () => {
  dataSource.value.filters.push({
    field: "",
    operator: "=",
    value: "",
  });
};

const removeFilter = (index) => {
  dataSource.value.filters.splice(index, 1);
};

// Fetch available mappings
const fetchMappings = async () => {
  try {
    const response = await axios.get('/api/data-source-mappings', {
      params: { per_page: 'all', is_active: true }
    });
    availableMappings.value = response.data.data || [];
  } catch (error) {
    console.error('Failed to fetch mappings:', error);
  }
};

// Handle mapping selection change
const handleMappingChange = () => {
  if (selectedMapping.value) {
    // Auto-populate type and connection from selected mapping
    dataSource.value.type = selectedMapping.value.type;
    dataSource.value.connection = selectedMapping.value.connection;
  }
};

// Available parents (excluding self and descendants)
const availableParents = computed(() => {
  return allButirs.value.filter((butir) => {
    // Exclude self in edit mode
    if (isEdit.value && butir.id === currentButirId.value) {
      return false;
    }

    // Filter by type
    if (butirType.value === "template") {
      // For template: only show other templates with same instrumen
      return (
        !butir.periode_akreditasi_id && butir.instrumen === form.value.instrumen
      );
    } else {
      // For per-periode: only show butirs from same periode
      return butir.periode_akreditasi_id === form.value.periode_akreditasi_id;
    }
  });
});

// Watch butirType changes
watch(butirType, (newType) => {
  // Clear periode when switching to template
  if (newType === "template") {
    form.value.periode_akreditasi_id = null;
  }
  // Clear parent when switching types
  form.value.parent_id = null;
  // Refresh parent list
  fetchParents();
});

// Check if selecting this parent would create a circular reference
const isCircularReference = (parentId) => {
  if (!isEdit.value) return false;
  if (!currentButirId.value) return false;
  if (parentId === currentButirId.value) return true;

  // Check if the parent is actually a descendant of the current butir
  const isDescendant = (butirId, potentialAncestorId) => {
    const butir = allButirs.value.find((b) => b.id === butirId);
    if (!butir || !butir.parent_id) return false;
    if (butir.parent_id === potentialAncestorId) return true;
    return isDescendant(butir.parent_id, potentialAncestorId);
  };

  return isDescendant(parentId, currentButirId.value);
};

// Clear messages when form changes
watch(
  form,
  () => {
    if (localError.value || successMessage.value) {
      localError.value = null;
      successMessage.value = null;
    }
  },
  { deep: true }
);

const fetchInstrumen = async () => {
  try {
    const response = await getInstrumenList();
    instrumenList.value = response.data || [];

    // Set default if creating new and query param exists
    if (!isEdit.value && route.query.instrumen) {
      form.value.instrumen = route.query.instrumen;
    }
  } catch (error) {
    console.error("Failed to fetch instrumen:", error);
  }
};

const fetchKategori = async (instrumen = null) => {
  try {
    const ins = instrumen || form.value.instrumen || "4.0";
    const response = await getKategoriList(ins);
    kategoriList.value = response.data || [];
  } catch (error) {
    console.error("Failed to fetch kategori:", error);
  }
};

const fetchPeriodes = async () => {
  try {
    const response = await getPeriodeList({ per_page: 100 });
    periodeList.value = response.data || [];
  } catch (error) {
    console.error("Failed to fetch periodes:", error);
  }
};

const fetchParents = async () => {
  loadingParents.value = true;
  try {
    const params = { per_page: "all" };

    // Filter based on type
    if (butirType.value === "template") {
      params.template_only = true;
      if (form.value.instrumen) {
        params.instrumen = form.value.instrumen;
      }
    } else {
      // For per-periode, only get butirs from the selected periode
      if (form.value.periode_akreditasi_id) {
        params.periode_akreditasi_id = form.value.periode_akreditasi_id;
      }
    }

    const response = await getButirList(params);
    allButirs.value = response.data || [];
  } catch (error) {
    console.error("Failed to fetch parents:", error);
  } finally {
    loadingParents.value = false;
  }
};

const handleInstrumenChange = () => {
  fetchKategori(form.value.instrumen);
  fetchParents();
};

const handlePeriodeChange = () => {
  // Get instrumen from selected periode
  const selectedPeriode = periodeList.value.find(
    (p) => p.id === form.value.periode_akreditasi_id
  );
  if (selectedPeriode) {
    form.value.instrumen = selectedPeriode.instrumen;
    fetchKategori(selectedPeriode.instrumen);
  }
  // Clear parent and refresh list
  form.value.parent_id = null;
  fetchParents();
};

const formatFieldName = (field) => {
  const fieldNames = {
    kode: "Kode",
    nama: "Nama Butir",
    deskripsi: "Deskripsi",
    instrumen: "Instrumen",
    kategori: "Kategori",
    bobot: "Bobot",
    parent_id: "Parent Butir",
    urutan: "Urutan",
    is_mandatory: "Wajib",
    metadata: "Metadata",
  };
  return fieldNames[field] || field;
};

const hasFieldError = (field) => {
  return localError.value?.errors && localError.value.errors[field];
};

const getFieldError = (field) => {
  if (!hasFieldError(field)) return null;
  const error = localError.value.errors[field];
  return Array.isArray(error) ? error[0] : error;
};

// Check sample data from data source
const checkSampleData = async () => {
  if (!isEdit.value) {
    alert('Simpan butir terlebih dahulu sebelum mengecek contoh data');
    return;
  }

  loadingSample.value = true;
  sampleDataError.value = null;
  sampleData.value = null;

  try {
    const response = await axios.get(
      `/api/butir-akreditasis/${route.params.id}/mappings/sample`
    );

    if (response.data.success) {
      sampleData.value = response.data.data;
      showSampleModal.value = true;
    } else {
      sampleDataError.value = response.data.message || 'Gagal mengambil sample data';
    }
  } catch (error) {
    console.error('Error fetching sample data:', error);
    sampleDataError.value = error.response?.data?.message || 'Gagal mengambil sample data';
    showSampleModal.value = true;
  } finally {
    loadingSample.value = false;
  }
};

const handleSubmit = async () => {
  // Clear previous messages
  localError.value = null;
  successMessage.value = null;

  try {
    // Build metadata with data_source
    const metadata = {};

    // Add data_source to metadata if enabled
    if (dataSource.value.enabled) {
      // Validate based on mode
      if (dataSource.value.mode === 'mapping') {
        if (!dataSource.value.mapping_id) {
          localError.value = "Master Mapping harus dipilih";
          activeTab.value = "datasource";
          return;
        }

        metadata.data_source = {
          enabled: true,
          mode: 'mapping',
          mapping_id: dataSource.value.mapping_id,
          filters: dataSource.value.filters.filter((f) => f.field && f.value),
          allow_edit: dataSource.value.allow_edit,
          allow_delete: dataSource.value.allow_delete,
          allow_add: dataSource.value.allow_add,
          auto_sync: dataSource.value.auto_sync,
        };
      } else {
        // Manual mode
        if (!dataSource.value.type) {
          localError.value = "Tipe Data Source harus dipilih";
          activeTab.value = "datasource";
          return;
        }
        if (!dataSource.value.connection) {
          localError.value = "Database Connection harus dipilih";
          activeTab.value = "datasource";
          return;
        }

        metadata.data_source = {
          enabled: true,
          mode: 'manual',
          type: dataSource.value.type,
          connection: dataSource.value.connection,
          table: dataSource.value.table || null,
          query: dataSource.value.query || null,
          filters: dataSource.value.filters.filter((f) => f.field && f.value),
          allow_edit: dataSource.value.allow_edit,
          allow_delete: dataSource.value.allow_delete,
          allow_add: dataSource.value.allow_add,
          auto_sync: dataSource.value.auto_sync,
        };
      }
    } else {
      metadata.data_source = {
        enabled: false,
      };
    }

    // Prepare data
    const data = { ...form.value, metadata };

    // Set periode_akreditasi_id based on type
    if (butirType.value === "template") {
      data.periode_akreditasi_id = null;
    } else {
      // Validate periode is selected for per-periode type
      if (!data.periode_akreditasi_id) {
        localError.value =
          "Periode akreditasi harus dipilih untuk butir per-periode";
        return;
      }
    }

    // Clean up null/empty values
    if (data.deskripsi === "") data.deskripsi = null;
    if (data.kategori === "") data.kategori = null;
    if (data.bobot === "" || data.bobot === null) data.bobot = null;
    if (data.parent_id === "" || data.parent_id === null) data.parent_id = null;

    let response;
    if (isEdit.value) {
      response = await axios.put(
        `/api/butir-akreditasi/${route.params.id}`,
        data
      );
      successMessage.value = "Butir akreditasi berhasil diupdate!";
    } else {
      response = await axios.post("/api/butir-akreditasi", data);
      successMessage.value = "Butir akreditasi berhasil dibuat!";
    }

    // Show success message briefly then redirect
    setTimeout(() => {
      router.push("/akreditasi/butir");
    }, 1500);
  } catch (err) {
    console.error("Error saving butir:", err);

    // Handle different error types
    if (err.response?.data) {
      const errorData = err.response.data;

      // Laravel validation errors
      if (errorData.errors) {
        localError.value = {
          message: errorData.message || "Validasi gagal",
          errors: errorData.errors,
        };
      }
      // Simple error message
      else if (errorData.message) {
        localError.value = errorData.message;
      }
      // Unknown error format
      else {
        localError.value = "Terjadi kesalahan saat menyimpan data";
      }
    }
    // Network or other errors
    else if (err.message) {
      localError.value = err.message;
    }
    // Fallback error
    else {
      localError.value = "Terjadi kesalahan yang tidak diketahui";
    }

    // Scroll to top to show error
    window.scrollTo({ top: 0, behavior: "smooth" });
  }
};

onMounted(async () => {
  await fetchInstrumen();
  await fetchKategori();
  await fetchPeriodes();
  await fetchMappings();

  if (isEdit.value) {
    // Edit mode: load existing data
    localError.value = null;
    try {
      const response = await axios.get(
        `/api/butir-akreditasi/${route.params.id}`
      );
      const data = response.data.data;

      currentButirId.value = data.id;

      // Determine type based on periode_akreditasi_id OR if opened from periode detail
      if (isFromPeriode.value) {
        // Opened from periode detail - force periode mode
        butirType.value = "periode";
        form.value.periode_akreditasi_id = parseInt(route.query.periode_id);
      } else {
        // Normal edit - determine from data
        butirType.value = data.periode_akreditasi_id ? "periode" : "template";
      }

      Object.assign(form.value, {
        kode: data.kode,
        nama: data.nama,
        deskripsi: data.deskripsi,
        instrumen: data.instrumen,
        kategori: data.kategori,
        bobot: data.bobot,
        parent_id: data.parent_id,
        urutan: data.urutan,
        is_mandatory: data.is_mandatory,
        // Don't overwrite periode_akreditasi_id if already set from query (isFromPeriode)
        periode_akreditasi_id: isFromPeriode.value
          ? form.value.periode_akreditasi_id
          : data.periode_akreditasi_id,
      });

      // Load data_source from metadata
      if (data.metadata && data.metadata.data_source) {
        const ds = data.metadata.data_source;
        dataSource.value = {
          enabled: ds.enabled || false,
          mode: ds.mode || 'manual', // default to manual for backward compatibility
          mapping_id: ds.mapping_id || null,
          type: ds.type || "",
          connection: ds.connection || "",
          table: ds.table || "",
          query: ds.query || "",
          filters: ds.filters || [],
          allow_edit: ds.allow_edit !== undefined ? ds.allow_edit : true,
          allow_delete: ds.allow_delete !== undefined ? ds.allow_delete : false,
          allow_add: ds.allow_add !== undefined ? ds.allow_add : true,
          auto_sync: ds.auto_sync || false,
        };
      }

      // Fetch kategori for selected instrumen
      if (data.instrumen) {
        await fetchKategori(data.instrumen);
      }

      // Fetch parents after determining type
      await fetchParents();
    } catch (err) {
      console.error("Error loading butir:", err);
      localError.value = "Gagal memuat data butir akreditasi";
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  } else {
    // Create mode
    // Set parent_id from query param if creating new sub-butir
    if (route.query.parent_id) {
      form.value.parent_id = parseInt(route.query.parent_id);
    }

    // Set periode from query param if provided (from periode detail or create new)
    if (route.query.periode_id) {
      butirType.value = "periode";
      form.value.periode_akreditasi_id = parseInt(route.query.periode_id);
      // Auto-select instrumen from periode
      const selectedPeriode = periodeList.value.find(
        (p) => p.id === form.value.periode_akreditasi_id
      );
      if (selectedPeriode) {
        form.value.instrumen = selectedPeriode.instrumen;
        await fetchKategori(selectedPeriode.instrumen);
      }
    }

    // If opened from periode detail in edit mode, ensure periode mode is set
    if (isEdit.value && isFromPeriode.value) {
      butirType.value = "periode";
      if (route.query.periode_id) {
        form.value.periode_akreditasi_id = parseInt(route.query.periode_id);
      }
    }

    await fetchParents();
  }
});
</script>
