<template>
    <div v-if="isOpen" class="fixed inset-0 z-[9999] overflow-y-auto">
        <div class="flex min-h-screen items-end justify-center px-4 pb-20 pt-4 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="$emit('close')"></div>

            <div
                class="inline-block transform overflow-hidden rounded-lg bg-white text-left align-bottom shadow-xl transition-all dark:bg-gray-800 sm:my-8 sm:w-full sm:max-w-4xl sm:align-middle">
                <!-- Header -->
                <div class="border-b border-gray-200 bg-white px-6 py-4 dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                            Test Mapping: {{ mapping?.name }}
                        </h3>
                        <button type="button" @click="$emit('close')"
                            class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Body -->
                <div class="max-h-[70vh] overflow-y-auto px-6 py-4">
                    <!-- Test Button -->
                    <div class="mb-4">
                        <button @click="runTest" :disabled="testing"
                            class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                            <span v-if="testing" class="flex items-center justify-center">
                                <svg class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                Testing...
                            </span>
                            <span v-else>🧪 Test Koneksi & Validasi Mapping</span>
                        </button>
                    </div>

                    <!-- Test Results -->
                    <div v-if="testResult" class="space-y-4">
                        <!-- Overall Status -->
                        <div :class="[
                            'rounded-lg p-4',
                            testResult.success
                                ? 'bg-green-50 dark:bg-green-900/20'
                                : 'bg-yellow-50 dark:bg-yellow-900/20'
                        ]">
                            <div class="flex items-start">
                                <svg v-if="testResult.success" class="h-5 w-5 text-green-400" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <svg v-else class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div class="ml-3 flex-1">
                                    <h3 :class="[
                                        'text-sm font-medium',
                                        testResult.success ? 'text-green-800 dark:text-green-400' : 'text-yellow-800 dark:text-yellow-400'
                                    ]">
                                        {{ testResult.message }}
                                    </h3>
                                    <div v-if="testResult.warnings && testResult.warnings.length > 0"
                                        class="mt-2 space-y-1">
                                        <p v-for="(warning, index) in testResult.warnings" :key="index"
                                            class="text-sm text-yellow-700 dark:text-yellow-300">
                                            ⚠️ {{ warning }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Test Details -->
                        <div v-if="testResult.data" class="space-y-3">
                            <!-- Connection -->
                            <div v-if="testResult.data.connection"
                                class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <h4 class="mb-2 flex items-center text-sm font-medium text-gray-900 dark:text-white">
                                    <svg class="mr-2 h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Database Connection
                                </h4>
                                <dl class="grid grid-cols-2 gap-2 text-xs">
                                    <dt class="text-gray-500">Connection:</dt>
                                    <dd class="font-medium">{{ testResult.data.connection.name }}</dd>
                                    <dt class="text-gray-500">Status:</dt>
                                    <dd class="font-medium text-green-600">{{ testResult.data.connection.status }}</dd>
                                </dl>
                            </div>

                            <!-- Table -->
                            <div v-if="testResult.data.table"
                                class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <h4 class="mb-2 flex items-center text-sm font-medium text-gray-900 dark:text-white">
                                    <svg class="mr-2 h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Table Validation
                                </h4>
                                <dl class="grid grid-cols-2 gap-2 text-xs">
                                    <dt class="text-gray-500">Table:</dt>
                                    <dd class="font-mono font-medium">{{ testResult.data.table.name }}</dd>
                                    <dt class="text-gray-500">Columns:</dt>
                                    <dd class="font-medium">{{ testResult.data.table.total_columns }}</dd>
                                </dl>
                            </div>

                            <!-- Mapping -->
                            <div v-if="testResult.data.mapping"
                                class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <h4 class="mb-2 flex items-center text-sm font-medium text-gray-900 dark:text-white">
                                    <svg :class="['mr-2 h-4 w-4', testResult.data.mapping.all_valid ? 'text-green-500' : 'text-yellow-500']"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Column Mapping
                                </h4>
                                <dl class="grid grid-cols-2 gap-2 text-xs">
                                    <dt class="text-gray-500">Total:</dt>
                                    <dd class="font-medium">{{ testResult.data.mapping.total_mapped }}</dd>
                                    <dt class="text-gray-500">Valid:</dt>
                                    <dd class="font-medium text-green-600">{{
                                        testResult.data.mapping.valid_columns.length }}
                                    </dd>
                                    <dt class="text-gray-500">Missing:</dt>
                                    <dd
                                        :class="testResult.data.mapping.missing_columns.length > 0 ? 'font-medium text-red-600' : 'font-medium'">
                                        {{ testResult.data.mapping.missing_columns.length }}
                                    </dd>
                                </dl>
                                <div v-if="testResult.data.mapping.missing_columns.length > 0" class="mt-2">
                                    <p class="text-xs text-red-600">
                                        Missing: {{ testResult.data.mapping.missing_columns.join(', ') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Query Test -->
                            <div v-if="testResult.data.query_test"
                                class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <h4 class="mb-2 flex items-center text-sm font-medium text-gray-900 dark:text-white">
                                    <svg :class="['mr-2 h-4 w-4', testResult.data.query_test.success ? 'text-green-500' : 'text-red-500']"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Query Test
                                </h4>
                                <div v-if="testResult.data.query_test.success">
                                    <p class="text-xs text-green-600">✓ Query berhasil</p>
                                    <p v-if="testResult.data.query_test.sql"
                                        class="mt-2 rounded bg-gray-100 p-2 font-mono text-xs dark:bg-gray-700">
                                        {{ testResult.data.query_test.sql }}
                                    </p>
                                </div>
                                <div v-else>
                                    <p class="text-xs text-red-600">✗ Query gagal</p>
                                    <p class="mt-1 text-xs text-red-500">{{ testResult.data.query_test.error }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Error -->
                    <div v-if="testError" class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
                        <div class="flex items-start">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800 dark:text-red-400">Test Gagal</h3>
                                <p class="mt-1 text-sm text-red-700 dark:text-red-300">{{ testError }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Mapping Info -->
                    <div class="mt-4 space-y-3">
                        <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                            <h4 class="mb-2 text-sm font-medium text-gray-900 dark:text-white">Mapping Info</h4>
                            <dl class="grid grid-cols-2 gap-2 text-xs">
                                <dt class="text-gray-500">Type:</dt>
                                <dd class="font-medium">{{ mapping?.type }}</dd>
                                <dt class="text-gray-500">Connection:</dt>
                                <dd class="font-medium">{{ mapping?.connection }}</dd>
                                <dt class="text-gray-500">Table:</dt>
                                <dd class="font-mono font-medium">{{ mapping?.table_name }}</dd>
                                <dt class="text-gray-500">Priority:</dt>
                                <dd class="font-medium">{{ mapping?.priority }}</dd>
                            </dl>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                            <h4 class="mb-2 text-sm font-medium text-gray-900 dark:text-white">Column Mappings</h4>
                            <div class="max-h-40 overflow-y-auto">
                                <table class="w-full text-xs">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th class="px-2 py-1 text-left">Local</th>
                                            <th class="px-2 py-1 text-center">→</th>
                                            <th class="px-2 py-1 text-left">External</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(external, local) in mapping?.column_mappings" :key="local"
                                            class="border-b dark:border-gray-700">
                                            <td class="px-2 py-1 font-mono">{{ local }}</td>
                                            <td class="px-2 py-1 text-center text-gray-400">→</td>
                                            <td class="px-2 py-1 font-mono">{{ external }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-900">
                    <div class="flex justify-end">
                        <button type="button" @click="$emit('close')"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const props = defineProps({
    isOpen: Boolean,
    mapping: Object,
})

defineEmits(['close'])

const testing = ref(false)
const testResult = ref(null)
const testError = ref(null)

const runTest = async () => {
    if (!props.mapping) return

    testing.value = true
    testResult.value = null
    testError.value = null

    try {
        const response = await axios.post(`/api/data-source-mappings/${props.mapping.id}/test-connection`)

        if (response.data.success !== undefined) {
            testResult.value = response.data
        } else {
            testError.value = 'Response format tidak valid'
        }
    } catch (err) {
        console.error('Test failed:', err)
        testError.value = err.response?.data?.message || err.response?.data?.error || 'Test koneksi gagal'
    } finally {
        testing.value = false
    }
}
</script>
