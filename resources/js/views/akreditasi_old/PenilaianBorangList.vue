<template>
    <MainLayout>
        <div class="penilaian-borang-list">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Daftar Penilaian Borang</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Kelola penilaian borang berdasarkan periode dan satuan kerja
                </p>
            </div>

            <div class="mb-6 rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Periode
                            Penilaian</label>
                        <select v-model="filters.periodebanpt"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                            @change="refreshSpmiList">
                            <option value="">Pilih Periode</option>
                            <option v-for="periode in periodeOptions" :key="periode.periodebanpt"
                                :value="periode.periodebanpt">
                                {{ periode.namaperiodebanpt }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Satuan Kerja</label>
                        <select v-model="filters.kodeunit"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                            @change="refreshSpmiList">
                            <option value="">Pilih Unit</option>
                            <option v-for="unit in unitOptions" :key="unit.kodeunit" :value="unit.kodeunit">
                                {{ unit.label }}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cari</label>
                    <div class="mt-1 flex flex-col gap-2 sm:flex-row sm:items-center">
                        <select v-model="filters.searchColumn"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm sm:w-40 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="namapegawai">Nama Auditor</option>
                            <option value="namaunit">Satuan Kerja</option>
                        </select>
                        <input v-model="filters.searchText" type="text" placeholder="Ketik untuk mencari"
                            class="w-full flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                        <div class="flex gap-2">
                            <button @click="applySearch"
                                class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                                Filter
                            </button>
                            <button @click="resetFilters"
                                class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
                                Refresh
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-6 rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pilih Edisi
                    Penilaian</label>
                <select v-model="filters.kodebanpt"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    @change="fetchRows">
                    <option value="">Pilih Edisi</option>
                    <option v-for="spmi in spmiOptions" :key="spmi.kodebanpt" :value="spmi.kodebanpt">
                        {{ spmi.namabanpt }}
                    </option>
                </select>
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                    Menampilkan {{ filteredRows.length }} data
                </p>
            </div>

            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-10 w-10 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <div v-else class="rounded-lg bg-white shadow dark:bg-gray-800">
                <div v-if="filteredRows.length === 0" class="p-8 text-center text-sm text-gray-500">
                    Belum ada data penilaian.
                </div>
                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-gray-200 bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Nama Auditor
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Satuan Kerja
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Jabatan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Keterangan
                                </th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in filteredRows" :key="row.key"
                                class="border-b border-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-4 py-3">{{ row.namapegawai || '-' }}</td>
                                <td class="px-4 py-3">{{ row.namaunit || '-' }}</td>
                                <td class="px-4 py-3">{{ row.jabatan || '-' }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        :class="statusBadgeClass(row.keterangan)"
                                        class="rounded-full px-2 py-1 text-xs font-semibold">
                                        {{ row.keterangan }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <button
                                        class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                                        @click="goToDetail(row)">
                                        Nilai
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const { get, post } = useApi();
const router = useRouter();

const loading = ref(false);
const rows = ref([]);
const periodeOptions = ref([]);
const unitOptions = ref([]);
const spmiOptions = ref([]);

const filters = ref({
    periodebanpt: '',
    kodeunit: '',
    kodebanpt: '',
    searchColumn: 'namapegawai',
    searchText: '',
});

const filteredRows = computed(() => {
    if (!filters.value.searchText) {
        return rows.value;
    }
    const text = filters.value.searchText.toLowerCase();
    const col = filters.value.searchColumn;
    return rows.value.filter((row) => {
        const value = String(row[col] || '').toLowerCase();
        return value.includes(text);
    });
});

const statusBadgeClass = (status) => {
    if (status === 'Selesai') {
        return 'bg-green-100 text-green-800';
    }
    if (status === 'Proses') {
        return 'bg-yellow-100 text-yellow-800';
    }
    return 'bg-gray-100 text-gray-800';
};

const fetchPeriodeOptions = async () => {
    const response = await get('/api/penilaian-borang/periode/list');
    periodeOptions.value = response.data || [];
    if (!filters.value.periodebanpt && periodeOptions.value.length > 0) {
        filters.value.periodebanpt = periodeOptions.value[0].periodebanpt;
    }
};

const fetchUnitOptions = async () => {
    const response = await get('/api/ms-unit/prodi-list');
    unitOptions.value = buildUnitOptions(response.data || []);
    if (!filters.value.kodeunit && unitOptions.value.length > 0) {
        filters.value.kodeunit = unitOptions.value[0].kodeunit;
    }
};

const buildUnitOptions = (units) => {
    const sorted = [...units].sort((a, b) => {
        if (a.infoleft === undefined || b.infoleft === undefined) {
            return (a.namaunit || '').localeCompare(b.namaunit || '');
        }
        return a.infoleft - b.infoleft;
    });

    const stack = [];
    return sorted.map((unit) => {
        while (stack.length && stack[stack.length - 1] < unit.inforight) {
            stack.pop();
        }
        const depth = stack.length;
        if (unit.inforight) {
            stack.push(unit.inforight);
        }
        const prefix = depth > 0 ? `${'-- '.repeat(depth)}` : '';
        return {
            ...unit,
            label: `${prefix}${unit.namaunit}`,
        };
    });
};

const fetchSpmiOptions = async () => {
    const response = await get('/api/penilaian-borang/spmi/list', {
        params: {
            kodeunit: filters.value.kodeunit || null,
        },
    });
    spmiOptions.value = response.data || [];
};

const hydratePegawaiNames = async (items) => {
    const ids = [...new Set(items.map((row) => row.idpegawai).filter(Boolean))];
    if (ids.length === 0) {
        return;
    }
    try {
        const response = await post('/api/penilaian-borang/pegawai/nama', { ids });
        const map = response.data || {};
        rows.value = items.map((row) => ({
            ...row,
            namapegawai: map[row.idpegawai] || row.namapegawai || '-',
        }));
    } catch (error) {
        console.error('Error fetching pegawai names:', error);
    }
};

const fetchRows = async () => {
    loading.value = true;
    try {
        const response = await get('/api/penilaian-borang', {
            params: {
                periodebanpt: filters.value.periodebanpt || null,
                kodeunit: filters.value.kodeunit || null,
                kodebanpt: filters.value.kodebanpt || null,
            },
        });
        const data = response.data || [];
        rows.value = data;
        await hydratePegawaiNames(data);
    } catch (error) {
        console.error('Error fetching penilaian:', error);
        rows.value = [];
    } finally {
        loading.value = false;
    }
};

const refreshSpmiList = async () => {
    filters.value.kodebanpt = '';
    try {
        await fetchSpmiOptions();
    } catch (error) {
        console.error('Error fetching spmi options:', error);
        spmiOptions.value = [];
    }
    await fetchRows();
};

const applySearch = () => {
    // client-side filter via computed
};

const resetFilters = async () => {
    filters.value.searchText = '';
};

const goToDetail = (row) => {
    if (!filters.value.kodebanpt) {
        window.alert('Pilih edisi penilaian terlebih dahulu.');
        return;
    }
    router.push({
        path: `/mutu/akreditasi-old/penilaian/${row.periodebanpt}/${row.kodeunit}/${row.idpegawai}/${filters.value.kodebanpt}`,
    });
};

onMounted(async () => {
    await fetchPeriodeOptions();
    await fetchUnitOptions();
    await refreshSpmiList();
});
</script>

<style scoped>
/* Component styles */
</style>

