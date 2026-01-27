<template>
    <MainLayout>
        <div class="borang-mapping-form">
            <!-- Page Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                        {{ isEdit ? 'Edit Mapping' : 'Create New Mapping' }}
                    </h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ isEdit ? 'Update borang mapping configuration' : 'Create a new borang mapping configuration'
                        }}
                    </p>
                </div>
                <router-link to="/mutu/akreditasi-old/mapping"
                    class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Mapping
                </router-link>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
            </div>

            <!-- Form -->
            <div v-else class="rounded-lg bg-white shadow dark:bg-gray-800 overflow-hidden">
                <form @submit.prevent="saveMapping">
                    <div class="p-6 space-y-6">
                        <!-- SECTION 1: Basic Information -->
                        <div>
                            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Edition
                                        *</label>
                                    <select v-model="form.kodebanpt" :disabled="isEdit"
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 disabled:opacity-50">
                                        <option value="">Select Edition</option>
                                        <option v-for="edition in editions" :key="edition.kodebanpt"
                                            :value="edition.kodebanpt">
                                            {{ edition.kodebanpt }} - {{ edition.namabanpt }}
                                        </option>
                                    </select>
                                    <p v-if="errors.kodebanpt" class="mt-1 text-sm text-red-600">{{ errors.kodebanpt }}
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Butir
                                        *</label>
                                    <select v-model="form.nobutir" :disabled="isEdit || !form.kodebanpt"
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 disabled:opacity-50">
                                        <option value="">Select Butir</option>
                                        <option v-for="butir in butirList" :key="butir.nobutir" :value="butir.nobutir">
                                            {{ butir.nobutir }} - {{ butir.butirbanpt }}
                                        </option>
                                    </select>
                                    <p v-if="errors.nobutir" class="mt-1 text-sm text-red-600">{{ errors.nobutir }}</p>
                                    <p v-if="butirStats" class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                        Available: {{ butirStats.count }} / {{ butirStats.total_butir }}
                                        ({{ butirStats.mapped_count }} already mapped)
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Database
                                        Connection</label>
                                    <select v-model="form.db_connection"
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                        <option value="simmutu">SIMMUTU</option>
                                        <option value="siakad">SIAKAD</option>
                                        <option value="mutu">Mutu</option>
                                        <option value="gate">Gate</option>
                                        <option value="akademik">Akademik</option>
                                        <option value="sdm">SDM</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Source Query -->
                        <div class="border-t border-gray-200 pt-6">
                            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Data Source</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Source
                                        Table</label>
                                    <input v-model="form.source_table" type="text" placeholder="e.g., table_name"
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Source
                                        Query</label>
                                    <div class="mb-2 flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400">
                                        <span>Scope:</span>
                                        <select v-model="perUnitScope"
                                            class="rounded-md border border-gray-300 px-2 py-1 text-sm dark:bg-gray-700 dark:border-gray-600">
                                            <option value="all">All Unit</option>
                                            <option value="perunit">Per Unit</option>
                                        </select>
                                        <span v-if="perUnitScope === 'perunit'" class="text-xs">
                                            Tambahkan filter unit ke query.
                                        </span>
                                    </div>
                                    <textarea v-model="form.source_query" rows="4"
                                        placeholder="SELECT * FROM table_name"
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 font-mono text-sm dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500"></textarea>
                                    <div v-if="perUnitScope === 'perunit'" class="mt-4 space-y-4">
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Field
                                                unit</label>
                                            <select v-model="unitFilterField"
                                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option value="kodeunit">kodeunit</option>
                                                <option value="namaunit">namaunit</option>
                                                <option value="idunit">idunit</option>
                                            </select>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                Placeholder query akan menggunakan <code>:{{ unitFilterField }}</code>.
                                            </p>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                                                kolom unit di query</label>
                                            <input v-model="unitFilterColumn" type="text"
                                                placeholder="contoh: kodeunit / namaunit / u.kodeunit"
                                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nilai
                                                unit (untuk test)</label>
                                            <div class="mt-1 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                                <select v-model="unitValueSource"
                                                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600">
                                                    <option value="list">Pilih dari daftar unit</option>
                                                    <option value="manual">Input manual</option>
                                                </select>
                                                <select v-if="unitValueSource === 'list'" v-model="testUnitValue"
                                                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600">
                                                    <option value="">Pilih unit</option>
                                                    <option v-for="unit in unitOptions" :key="unit.value"
                                                        :value="unit.value">
                                                        {{ unit.label }}
                                                    </option>
                                                </select>
                                                <input v-else v-model="testUnitValue" type="text"
                                                    placeholder="contoh: 4302162201 / Akuntansi"
                                                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" @click="testQuery"
                                        :disabled="!form.source_query || testingQuery"
                                        class="mt-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50">
                                        {{ testingQuery ? 'Testing...' : 'Test Connection' }}
                                    </button>
                                    <div v-if="queryTestResult" class="mt-3 rounded-lg p-3"
                                        :class="queryTestResult.success ? 'bg-green-50 dark:bg-green-900' : 'bg-red-50 dark:bg-red-900'">
                                        <p class="text-sm font-medium"
                                            :class="queryTestResult.success ? 'text-green-800 dark:text-green-200' : 'text-red-800 dark:text-red-200'">
                                            {{ queryTestResult.message }}
                                        </p>
                                        <div v-if="queryTestResult.success && queryTestResult.columns"
                                            class="mt-3 space-y-3">
                                            <div>
                                                <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-2">
                                                    Columns found ({{ queryTestResult.columns.length }}):</p>
                                                <div class="flex flex-wrap gap-1">
                                                    <span v-for="col in queryTestResult.columns" :key="col"
                                                        class="rounded bg-blue-100 px-2 py-1 text-xs text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                        {{ col }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                                    <textarea v-model="form.description" rows="3" placeholder="Describe this mapping..."
                                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: Column Mapping -->
                        <div class="border-t border-gray-200 pt-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Column Mapping</h2>
                                <button v-if="columns.length < 20" type="button" @click="addColumn"
                                    class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                    <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    Add Column
                                </button>
                            </div>

                            <div v-if="columns.length === 0"
                                class="rounded-lg bg-yellow-50 p-4 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                <p class="text-sm">No columns configured. Please add at least one column.</p>
                            </div>

                            <div v-else class="space-y-4">
                                <div v-for="(column, index) in columns" :key="index"
                                    class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="font-medium text-gray-900 dark:text-white">Column {{
                                            column.column_number }}</h3>
                                        <button v-if="columns.length > 1" type="button" @click="removeColumn(index)"
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Remove
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <!-- Column Number -->
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Column
                                                Number *</label>
                                            <select v-model.number="column.column_number"
                                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option v-for="n in 20" :key="n" :value="n">c{{ n }}</option>
                                            </select>
                                        </div>

                                        <!-- Label -->
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Label
                                                *</label>
                                            <input v-model="column.label" type="text" placeholder="e.g., Nama Dosen"
                                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                                        </div>

                                        <!-- Column Type -->
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type
                                                *</label>
                                            <select v-model="column.column_type"
                                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option value="TB">Text Box</option>
                                                <option value="TA">Text Area</option>
                                                <option value="RB">Radio Button</option>
                                                <option value="IT">Input Table</option>
                                                <option value="NA">No Answer</option>
                                            </select>
                                        </div>

                                        <!-- Is Pulled -->
                                        <div v-if="['RB', 'IT'].includes(column.column_type)">
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pull
                                                from Query?</label>
                                            <select v-model="column.is_pulled"
                                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option value="Y">Yes (Pull from Query)</option>
                                                <option value="N">No (Manual Input)</option>
                                            </select>
                                        </div>

                                        <!-- Source Column (jika is_pulled = Y) -->
                                        <div
                                            v-if="['RB', 'IT'].includes(column.column_type) && column.is_pulled === 'Y'">
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Source
                                                Column *</label>
                                            <select v-model="column.source_column"
                                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option value="">-- Select Column --</option>
                                                <option v-for="col in queryTestResult?.columns || []" :key="col"
                                                    :value="col">
                                                    {{ col }}
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Options (jika is_pulled = N) -->
                                        <div v-if="['RB', 'IT'].includes(column.column_type) && column.is_pulled === 'N'"
                                            class="sm:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                Options *
                                            </label>
                                            <input v-model="column.optionsText" type="text"
                                                placeholder="Pisahkan dengan | (contoh: S1|S2|S3)"
                                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 dark:bg-gray-700 dark:border-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                Pisahkan pilihan dengan | (pipe). Contoh: PNS|Non-PNS|Kontrak
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="flex items-center gap-2">
                                <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Active</span>
                            </label>
                        </div>

                        <!-- Data Usage Warning (Edit Mode) -->
                        <div v-if="isEdit && dataCount > 0" class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900">
                            <div class="flex gap-3">
                                <svg class="h-5 w-5 flex-shrink-0 text-yellow-600 dark:text-yellow-400"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                                        Mapping ini memiliki {{ dataCount }} data yang menggunakannya
                                    </p>
                                    <p class="mt-1 text-xs text-yellow-700 dark:text-yellow-300">
                                        Anda tidak bisa mengedit mapping jika sudah ada data. Silakan hapus data
                                        terlebih dahulu atau buat mapping baru.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 border-t border-gray-200 pt-6">
                            <button type="submit"
                                :disabled="submitting || (isEdit && dataCount > 0) || columns.length === 0"
                                class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                                {{ submitting ? 'Saving...' : (isEdit ? 'Update Mapping' : 'Create Mapping') }}
                            </button>
                            <router-link to="/mutu/akreditasi-old/mapping"
                                class="rounded-lg bg-gray-300 px-6 py-2 text-sm font-medium text-gray-700 hover:bg-gray-400">
                                Cancel
                            </router-link>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import { useApi } from '@/composables/useApi';

const route = useRoute();
const router = useRouter();
const { get, post, put } = useApi();

const loading = ref(true);
const submitting = ref(false);
const testingQuery = ref(false);
const queryTestResult = ref(null);
const editions = ref([]);
const butirList = ref([]);
const butirStats = ref(null);
const errors = ref({});
const dataCount = ref(0);
const editionUnits = ref([]);

const form = ref({
    kodebanpt: '',
    nobutir: '',
    db_connection: 'simmutu',
    is_active: true,
    source_table: '',
    source_query: '',
    description: '',
});

const columns = ref([]);
const perUnitScope = ref('all');
const unitFilterField = ref('kodeunit');
const unitFilterColumn = ref('kodeunit');
const unitValueSource = ref('list');
const testUnitValue = ref('');

const isEdit = computed(() => !!route.params.kodebanpt);

const loadEditions = async () => {
    try {
        const response = await get('/api/borang-mapping/editions/list');
        if (response.success && Array.isArray(response.data)) {
            editions.value = response.data;
        }
    } catch (error) {
        console.error('Error loading editions:', error);
    }
};

const loadEditionUnits = async () => {
    if (!form.value.kodebanpt) {
        editionUnits.value = [];
        return;
    }

    try {
        const response = await get(`/api/borang-mapping/edition/${form.value.kodebanpt}/detail`);
        if (response.success && response.data?.units) {
            editionUnits.value = response.data.units;
            if (unitValueSource.value === 'list' && !testUnitValue.value) {
                const first = unitOptions.value[0];
                testUnitValue.value = first ? first.value : '';
            }
        } else {
            editionUnits.value = [];
        }
    } catch (error) {
        console.error('Error loading edition units:', error);
        editionUnits.value = [];
    }
};

const unitOptions = computed(() => {
    const options = [];
    const field = unitFilterField.value;

    editionUnits.value.forEach((unit) => {
        const value = unit[field];
        if (!value) return;
        const label = `${unit.kodeunit || '-'} - ${unit.namaunit || '-'}${unit.program ? ` (${unit.program})` : ''}`;
        options.push({ value: String(value), label });
    });

    return options;
});

const loadButir = async () => {
    if (!form.value.kodebanpt) {
        butirList.value = [];
        butirStats.value = null;
        return;
    }

    try {
        const includeNobutir = isEdit.value ? (form.value.nobutir || route.params.nobutir) : '';
        const includeParam = includeNobutir ? `?include=${encodeURIComponent(includeNobutir)}` : '';
        const response = await get(`/api/borang-mapping/butir/${form.value.kodebanpt}${includeParam}`);
        if (response.success && Array.isArray(response.data)) {
            butirList.value = response.data;
            butirStats.value = {
                count: response.count,
                total_butir: response.total_butir,
                mapped_count: response.mapped_count,
            };
        }
    } catch (error) {
        console.error('Error loading butir:', error);
        butirList.value = [];
        butirStats.value = null;
    }
};

const loadMapping = async () => {
    if (!isEdit.value) {
        loading.value = false;
        addColumn();
        return;
    }

    try {
        const { kodebanpt, nobutir } = route.params;
        const response = await get(`/api/borang-mapping/${kodebanpt}/${nobutir}`);

        if (response.success && response.data) {
            const mapping = response.data;
            form.value.kodebanpt = mapping.kodebanpt;
            form.value.nobutir = mapping.nobutir;
            form.value.db_connection = mapping.db_connection || 'simmutu';
            form.value.is_active = mapping.is_active === 'Y' || mapping.is_active === true;
            form.value.source_table = mapping.source_table || '';
            form.value.source_query = mapping.source_query || '';
            form.value.description = mapping.description || '';
            perUnitScope.value = mapping.source_query?.includes(':kodeunit') ? 'perunit' : 'all';
            if (mapping.source_query?.includes(':namaunit')) {
                perUnitScope.value = 'perunit';
                unitFilterField.value = 'namaunit';
            } else if (mapping.source_query?.includes(':idunit')) {
                perUnitScope.value = 'perunit';
                unitFilterField.value = 'idunit';
            } else {
                unitFilterField.value = 'kodeunit';
            }

            // Load columns
            if (response.columns && Array.isArray(response.columns)) {
                columns.value = response.columns.map(col => ({
                    column_number: col.column_number,
                    label: col.label,
                    column_type: col.column_type,
                    is_pulled: col.is_pulled || 'N',
                    source_column: col.source_column || '',
                    options: col.options || [],
                    optionsText: col.options ? col.options.join('|') : '',
                }));
            }

            // Load data count
            await loadDataCount(kodebanpt, nobutir);
        }
    } catch (error) {
        console.error('Error loading mapping:', error);
        alert('Error loading mapping');
        router.push('/mutu/akreditasi-old/mapping');
    } finally {
        loading.value = false;
    }
};

const applyPerUnitScope = () => {
    const query = form.value.source_query || '';
    const paramName = unitFilterField.value || 'kodeunit';
    const column = unitFilterColumn.value || paramName;

    if (perUnitScope.value === 'perunit') {
        if (query.includes(`:${paramName}`)) {
            return;
        }
        const inserted = insertUnitFilter(query, column, paramName);
        form.value.source_query = inserted;
        return;
    }

    if (query.includes(`:${paramName}`)) {
        form.value.source_query = removeUnitFilter(query, column, paramName);
    }
};

const loadDataCount = async (kodebanpt, nobutir) => {
    try {
        const response = await get(`/api/borang-mapping/${kodebanpt}/${nobutir}/data-count`);
        if (response.success) {
            dataCount.value = response.data_count || 0;
        }
    } catch (error) {
        console.error('Error loading data count:', error);
        dataCount.value = 0;
    }
};

const addColumn = () => {
    if (columns.value.length >= 20) {
        alert('Maximum 20 columns allowed');
        return;
    }

    const nextNumber = columns.value.length > 0
        ? Math.max(...columns.value.map(c => c.column_number)) + 1
        : 1;

    columns.value.push({
        column_number: nextNumber,
        label: '',
        column_type: 'TB',
        is_pulled: 'N',
        source_column: '',
        options: [],
        optionsText: '',
    });
};

const removeColumn = (index) => {
    columns.value.splice(index, 1);
};

const testQuery = async () => {
    try {
        testingQuery.value = true;
        queryTestResult.value = null;

        const response = await post('/api/borang-mapping/test-query', {
            source_query: form.value.source_query,
            db_connection: form.value.db_connection,
            kodeunit: perUnitScope.value === 'perunit' && unitFilterField.value === 'kodeunit'
                ? (testUnitValue.value || '')
                : '',
            unit_filter_param: perUnitScope.value === 'perunit' ? unitFilterField.value : null,
            unit_filter_value: perUnitScope.value === 'perunit' ? (testUnitValue.value || '') : null,
        });

        queryTestResult.value = {
            success: response.success,
            message: response.message,
            columns: response.columns,
            count: response.count,
            data: response.data,
        };
    } catch (error) {
        console.error('Error testing query:', error);
        queryTestResult.value = {
            success: false,
            message: error.response?.data?.message || error.message || 'Query test failed',
        };
    } finally {
        testingQuery.value = false;
    }
};

const saveMapping = async () => {
    try {
        submitting.value = true;
        errors.value = {};

        // Validate columns
        if (columns.value.length === 0) {
            alert('Please add at least one column');
            return;
        }

        // Validate each column
        for (let i = 0; i < columns.value.length; i++) {
            const col = columns.value[i];
            if (!col.label) {
                alert(`Column ${i + 1}: Label is required`);
                return;
            }
            if (['RB', 'IT'].includes(col.column_type) && col.is_pulled === 'Y' && !col.source_column) {
                alert(`Column ${i + 1}: Source Column is required when pulling from query`);
                return;
            }
            if (['RB', 'IT'].includes(col.column_type) && col.is_pulled === 'N' && !col.optionsText) {
                alert(`Column ${i + 1}: Options are required for manual input`);
                return;
            }
        }

        // Convert optionsText to options array
        const columnsData = columns.value.map(col => ({
            column_number: col.column_number,
            label: col.label,
            column_type: col.column_type,
            is_pulled: col.is_pulled,
            source_column: col.is_pulled === 'Y' ? col.source_column : null,
            options: col.is_pulled === 'N' && col.optionsText ? col.optionsText.split('|').map(o => o.trim()) : null,
        }));

        const payload = {
            kodebanpt: form.value.kodebanpt,
            nobutir: form.value.nobutir,
            db_connection: form.value.db_connection,
            is_active: form.value.is_active,
            source_table: form.value.source_table,
            source_query: form.value.source_query,
            description: form.value.description,
            columns: columnsData,
        };

        if (isEdit.value) {
            await put(`/api/borang-mapping/${form.value.kodebanpt}/${form.value.nobutir}`, payload);
            alert('Mapping updated successfully');
        } else {
            await post('/api/borang-mapping', payload);
            alert('Mapping created successfully');
        }

        router.push('/mutu/akreditasi-old/mapping');
    } catch (error) {
        console.error('Error saving mapping:', error);
        if (error.response?.data?.errors) {
            errors.value = error.response.data.errors;
        }
        alert('Error saving mapping: ' + (error.response?.data?.message || error.message));
    } finally {
        submitting.value = false;
    }
};

// Watch for edition changes to load butir
watch(() => form.value.kodebanpt, () => {
    loadButir();
    loadEditionUnits();
});

watch(() => perUnitScope.value, () => {
    applyPerUnitScope();
});

watch(() => unitFilterField.value, () => {
    unitFilterColumn.value = getDefaultUnitColumn(unitFilterField.value);
    testUnitValue.value = getDefaultUnitValue(unitFilterField.value);
    if (perUnitScope.value === 'perunit') {
        applyPerUnitScope();
    }
});

watch(() => unitFilterColumn.value, () => {
    if (perUnitScope.value === 'perunit') {
        applyPerUnitScope();
    }
});

watch(() => unitValueSource.value, () => {
    testUnitValue.value = getDefaultUnitValue(unitFilterField.value);
});

const getDefaultUnitColumn = (field) => {
    if (field === 'namaunit') return 'namaunit';
    if (field === 'idunit') return 'idunit';
    return 'kodeunit';
};

const getDefaultUnitValue = (field) => {
    if (unitValueSource.value !== 'list') {
        return testUnitValue.value;
    }
    const options = unitOptions.value;
    const found = options.find((option) => option.value);
    return found ? found.value : '';
};

const insertUnitFilter = (query, column, paramName) => {
    let nextQuery = query.trim();
    if (!nextQuery) return nextQuery;
    if (nextQuery.endsWith(';')) {
        nextQuery = nextQuery.slice(0, -1);
    }

    const insertPos = findClauseInsertPosition(nextQuery);
    const hasWhere = hasTopLevelWhere(nextQuery);
    const prefix = hasWhere ? ' AND ' : ' WHERE ';
    const clause = `${column} = :${paramName}`;

    if (insertPos !== null) {
        return nextQuery.slice(0, insertPos) + prefix + clause + ' ' + nextQuery.slice(insertPos);
    }

    return nextQuery + prefix + clause;
};

const removeUnitFilter = (query, column, paramName) => {
    let nextQuery = query;
    const pattern = new RegExp(`\\s+(and|where)\\s+${column.replace('.', '\\\\.')}\\s*=\\s*:${paramName}\\b`, 'ig');
    nextQuery = nextQuery.replace(pattern, '');
    return nextQuery.trim();
};

const findClauseInsertPosition = (query) => {
    const keywords = ['ORDER BY', 'GROUP BY', 'HAVING', 'LIMIT', 'OFFSET'];
    const positions = keywords
        .map((keyword) => findTopLevelKeywordPosition(query, keyword))
        .filter((pos) => pos !== null);
    return positions.length ? Math.min(...positions) : null;
};

const hasTopLevelWhere = (query) => {
    return findTopLevelKeywordPosition(query, 'WHERE') !== null;
};

const findTopLevelKeywordPosition = (query, keyword) => {
    const len = query.length;
    let depth = 0;
    let inSingle = false;
    let inDouble = false;
    const keywordUpper = keyword.toUpperCase();
    const keywordLen = keywordUpper.length;

    for (let i = 0; i < len; i += 1) {
        const ch = query[i];

        if (ch === "'" && !inDouble) {
            inSingle = !inSingle;
            continue;
        }
        if (ch === '"' && !inSingle) {
            inDouble = !inDouble;
            continue;
        }
        if (inSingle || inDouble) continue;

        if (ch === '(') {
            depth += 1;
            continue;
        }
        if (ch === ')') {
            depth = Math.max(depth - 1, 0);
            continue;
        }
        if (depth !== 0) continue;

        if (i + keywordLen <= len) {
            const slice = query.slice(i, i + keywordLen).toUpperCase();
            if (slice === keywordUpper) {
                const before = i > 0 ? query[i - 1] : ' ';
                const after = i + keywordLen < len ? query[i + keywordLen] : ' ';
                const beforeOk = !/[A-Za-z0-9_]/.test(before);
                const afterOk = !/[A-Za-z0-9_]/.test(after);
                if (beforeOk && afterOk) {
                    return i;
                }
            }
        }
    }
    return null;
};

onMounted(async () => {
    await loadEditions();
    if (!isEdit.value && route.query && route.query.kodebanpt) {
        form.value.kodebanpt = String(route.query.kodebanpt);
    }
    if (!isEdit.value && route.query && route.query.nobutir) {
        form.value.nobutir = String(route.query.nobutir);
    }
    await loadMapping();
});
</script>


