<template>
    <div class="periode-mapping">
        <!-- Section Header -->
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                Mapping Unit - Edisi Borang
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Pilih edisi borang yang akan digunakan untuk setiap unit/satuan kerja
            </p>
        </div>

        <!-- Level Access Filter -->
        <div class="mb-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Level Akses
            </label>
            <select v-model="selectedLevel" @change="onLevelChange"
                class="block w-full rounded-lg border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                <option value="1">Universitas</option>
                <option value="2">Fakultas</option>
                <option value="3">Program Studi</option>
            </select>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex items-center justify-center py-8">
            <div class="h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="rounded-lg bg-red-50 p-4 text-red-800 dark:bg-red-900/20 dark:text-red-400">
            {{ error }}
        </div>

        <!-- Empty State -->
        <div v-else-if="!units || units.length === 0" class="rounded-lg bg-yellow-50 p-4 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400">
            Tidak ada unit yang tersedia
        </div>

        <!-- Mapping Table (for Universitas and Program Studi) -->
        <div v-else-if="selectedLevel !== '2'" class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">
                            Kode Unit
                        </th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">
                            Satuan Kerja
                        </th>
                        <th v-for="edition in editions" :key="edition.kodebanpt"
                            class="px-4 py-3 text-center text-sm font-semibold text-gray-900 dark:text-white">
                            {{ edition.namabanpt }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <tr v-for="unit in units" :key="unit.kodeunit"
                        class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-300">
                            {{ unit.kodeunit }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-300">
                            {{ unit.namaunit }}
                        </td>
                        <td v-for="edition in editions" :key="`${unit.kodeunit}-${edition.kodebanpt}`"
                            class="px-4 py-3 text-center">
                            <input type="checkbox"
                                :checked="isChecked(unit.kodeunit, edition.kodebanpt)"
                                @change="updateMapping(unit.kodeunit, edition.kodebanpt, $event)"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 cursor-pointer" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Fakultas List (no checkboxes) -->
        <div v-else class="rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Daftar Fakultas</h3>
            </div>
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                <div v-for="unit in units" :key="unit.kodeunit"
                    class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800">
                    <p class="text-sm text-gray-900 dark:text-gray-300">
                        <span class="font-medium">{{ unit.kodeunit }}</span> - {{ unit.namaunit }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-4 rounded-lg bg-blue-50 p-4 text-sm text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
            <p v-if="selectedLevel !== '2'">
                <strong>Catatan:</strong> Centang kotak untuk mengaktifkan edisi borang pada unit tertentu.
                Hanya edisi yang dicentang yang akan tersedia untuk pengisian data.
            </p>
            <p v-else>
                <strong>Catatan:</strong> Tingkat Fakultas tidak memiliki akreditasi, hanya menampilkan daftar fakultas.
            </p>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useApi } from '@/composables/useApi';

const props = defineProps({
    periodebanpt: {
        type: String,
        required: true,
    },
});

const loading = ref(false);
const error = ref(null);
const selectedLevel = ref('1');
const units = ref([]);
const editions = ref([]);
const mappings = ref({});

const { getMappingData, saveUnitSettings } = useApi();

const isChecked = (kodeunit, kodebanpt) => {
    const key = `${kodeunit}_${kodebanpt}`;
    return mappings.value[key] === true;
};

const updateMapping = (kodeunit, kodebanpt, event) => {
    const key = `${kodeunit}_${kodebanpt}`;
    mappings.value[key] = event.target.checked;
};

const loadData = async () => {
    try {
        loading.value = true;
        error.value = null;

        // Load all data in one request
        const response = await getMappingData(props.periodebanpt, selectedLevel.value);
        
        if (!response.success) {
            error.value = response.message || 'Gagal memuat data mapping';
            return;
        }

        const data = response.data;
        
        units.value = Array.isArray(data.units) ? data.units : [];
        editions.value = Array.isArray(data.editions) ? data.editions : [];
        mappings.value = data.mappings || {};

        console.log('Loaded mapping data:', {
            level: selectedLevel.value,
            units: units.value.length,
            editions: editions.value.length,
            mappings: Object.keys(mappings.value).length,
        });
    } catch (err) {
        error.value = err.response?.data?.message || err.message || 'Gagal memuat data mapping';
        console.error('Error loading mapping data:', err);
    } finally {
        loading.value = false;
    }
};

const onLevelChange = () => {
    loadData();
};

const getMappings = () => {
    const result = {};
    Object.entries(mappings.value).forEach(([key, checked]) => {
        if (checked === true) {
            const [kodeunit, kodebanpt] = key.split('_');
            if (!result[kodeunit]) {
                result[kodeunit] = [];
            }
            result[kodeunit].push(kodebanpt);
        }
    });
    return result;
};

const saveMappings = async () => {
    try {
        const mappingsByUnit = getMappings();
        
        // Save mappings for all units (including those with no selections)
        for (const unit of units.value) {
            const kodebanptArray = mappingsByUnit[unit.kodeunit] || [];
            await saveUnitSettings(props.periodebanpt, unit.kodeunit, kodebanptArray);
        }
    } catch (err) {
        console.error('Failed to save mappings:', err);
        throw err;
    }
};

onMounted(() => {
    if (props.periodebanpt) {
        loadData();
    }
});

defineExpose({
    getMappings,
    saveMappings,
});
</script>
