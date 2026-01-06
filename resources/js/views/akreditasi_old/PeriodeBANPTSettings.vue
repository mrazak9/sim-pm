<template>
    <MainLayout>
        <div class="periode-settings">
            <!-- Page Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Konfigurasi Periode</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Atur unit kerja dan edisi borang untuk periode {{ periodebanpt }}
                    </p>
                </div>
                <router-link to="/mutu/akreditasi-old/periode"
                    class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                    Kembali
                </router-link>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900/20 dark:text-red-400">
                {{ error }}
            </div>

            <!-- Settings Form -->
            <div v-else class="space-y-6">
                <!-- Units List -->
                <div class="rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Unit Kerja</h2>
                    </div>

                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        <div v-for="unit in units" :key="unit.kodeunit" class="px-6 py-4">
                            <div class="mb-4 flex items-center justify-between">
                                <div>
                                    <h3 class="font-medium text-gray-900 dark:text-white">{{ unit.namaunit }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ unit.kodeunit }} - {{
                                        unit.jenjang }}</p>
                                </div>
                                <button @click="toggleUnitExpand(unit.kodeunit)"
                                    class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                    {{ expandedUnits.includes(unit.kodeunit) ? 'Tutup' : 'Buka' }}
                                </button>
                            </div>

                            <!-- Borang Selection -->
                            <div v-if="expandedUnits.includes(unit.kodeunit)" class="mt-4 space-y-3">
                                <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                                    <label v-for="edition in editions" :key="edition.kodebanpt"
                                        class="flex items-center">
                                        <input type="checkbox" :value="edition.kodebanpt"
                                            :checked="isEditionSelected(unit.kodeunit, edition.kodebanpt)"
                                            @change="toggleEdition(unit.kodeunit, edition.kodebanpt)"
                                            class="h-4 w-4 rounded border-gray-300 text-blue-600" />
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                            {{ edition.kodebanpt }}
                                        </span>
                                    </label>
                                </div>

                                <div class="flex gap-2 pt-4">
                                    <button @click="saveUnitSettings(unit.kodeunit)"
                                        :disabled="savingUnit === unit.kodeunit"
                                        class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50">
                                        <svg v-if="savingUnit === unit.kodeunit" class="mr-2 h-5 w-5 animate-spin"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        {{ savingUnit === unit.kodeunit ? 'Menyimpan...' : 'Simpan' }}
                                    </button>
                                    <button @click="deleteUnitSettings(unit.kodeunit)"
                                        :disabled="deletingUnit === unit.kodeunit"
                                        class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50">
                                        {{ deletingUnit === unit.kodeunit ? 'Menghapus...' : 'Hapus Semua' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delete All Settings -->
                <div class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
                    <h3 class="font-medium text-red-900 dark:text-red-400">Hapus Semua Konfigurasi</h3>
                    <p class="mt-1 text-sm text-red-800 dark:text-red-300">
                        Hapus semua konfigurasi unit dan borang untuk periode ini
                    </p>
                    <button @click="deleteAllSettings" :disabled="deletingAll"
                        class="mt-4 inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50">
                        {{ deletingAll ? 'Menghapus...' : 'Hapus Semua' }}
                    </button>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const route = useRoute();
const periodebanpt = route.params.periodebanpt;

const loading = ref(true);
const error = ref(null);
const units = ref([]);
const editions = ref([]);
const expandedUnits = ref([]);
const savingUnit = ref(null);
const deletingUnit = ref(null);
const deletingAll = ref(false);

const unitSettings = ref({}); // { kodeunit: [kodebanpt, ...] }

const { getPeriodeUnits, getEditions, getUnitSettings, saveUnitSettings: saveSettings, deleteUnitSettings: deleteSettings, deleteAllSettings: deleteAll } = useApi();

const loadData = async () => {
    try {
        loading.value = true;
        error.value = null;

        const [unitsRes, editionsRes] = await Promise.all([
            getPeriodeUnits(periodebanpt),
            getEditions(),
        ]);

        units.value = unitsRes.data || [];
        editions.value = editionsRes.data || [];

        // Load settings for each unit
        for (const unit of units.value) {
            const settingsRes = await getUnitSettings(periodebanpt, unit.kodeunit);
            unitSettings.value[unit.kodeunit] = (settingsRes.data || []).map(s => s.kodebanpt);
        }
    } catch (err) {
        error.value = 'Gagal memuat data';
        console.error(err);
    } finally {
        loading.value = false;
    }
};

const toggleUnitExpand = (kodeunit) => {
    const index = expandedUnits.value.indexOf(kodeunit);
    if (index > -1) {
        expandedUnits.value.splice(index, 1);
    } else {
        expandedUnits.value.push(kodeunit);
    }
};

const isEditionSelected = (kodeunit, kodebanpt) => {
    return (unitSettings.value[kodeunit] || []).includes(kodebanpt);
};

const toggleEdition = (kodeunit, kodebanpt) => {
    if (!unitSettings.value[kodeunit]) {
        unitSettings.value[kodeunit] = [];
    }

    const index = unitSettings.value[kodeunit].indexOf(kodebanpt);
    if (index > -1) {
        unitSettings.value[kodeunit].splice(index, 1);
    } else {
        unitSettings.value[kodeunit].push(kodebanpt);
    }
};

const saveUnitSettings = async (kodeunit) => {
    try {
        savingUnit.value = kodeunit;
        await saveSettings(periodebanpt, kodeunit, {
            kodebanpt: unitSettings.value[kodeunit] || [],
        });
    } catch (err) {
        error.value = 'Gagal menyimpan pengaturan';
        console.error(err);
    } finally {
        savingUnit.value = null;
    }
};

const deleteUnitSettings = async (kodeunit) => {
    if (!confirm('Hapus semua pengaturan untuk unit ini?')) {
        return;
    }

    try {
        deletingUnit.value = kodeunit;
        await deleteSettings(periodebanpt, kodeunit);
        unitSettings.value[kodeunit] = [];
    } catch (err) {
        error.value = 'Gagal menghapus pengaturan';
        console.error(err);
    } finally {
        deletingUnit.value = null;
    }
};

const deleteAllSettings = async () => {
    if (!confirm('Hapus SEMUA pengaturan untuk periode ini? Tindakan ini tidak dapat dibatalkan.')) {
        return;
    }

    try {
        deletingAll.value = true;
        await deleteAll(periodebanpt);
        unitSettings.value = {};
        for (const unit of units.value) {
            unitSettings.value[unit.kodeunit] = [];
        }
    } catch (err) {
        error.value = 'Gagal menghapus pengaturan';
        console.error(err);
    } finally {
        deletingAll.value = false;
    }
};

onMounted(() => {
    loadData();
});
</script>
