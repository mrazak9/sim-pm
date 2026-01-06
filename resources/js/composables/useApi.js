import { ref } from 'vue'
import axios from 'axios'

export function useApi() {
    const loading = ref(false)
    const error = ref(null)

    // Generic GET request
    const get = async (url, config = {}) => {
        loading.value = true
        error.value = null
        try {
            const response = await axios.get(url, config)
            return response.data
        } catch (err) {
            error.value = err.response?.data?.message || err.message
            throw err
        } finally {
            loading.value = false
        }
    }

    // Generic POST request
    const post = async (url, data = {}, config = {}) => {
        loading.value = true
        error.value = null
        try {
            const response = await axios.post(url, data, config)
            return response.data
        } catch (err) {
            error.value = err.response?.data?.message || err.message
            throw err
        } finally {
            loading.value = false
        }
    }

    // Generic PUT request
    const put = async (url, data = {}, config = {}) => {
        loading.value = true
        error.value = null
        try {
            const response = await axios.put(url, data, config)
            return response.data
        } catch (err) {
            error.value = err.response?.data?.message || err.message
            throw err
        } finally {
            loading.value = false
        }
    }

    // Generic DELETE request
    const del = async (url, config = {}) => {
        loading.value = true
        error.value = null
        try {
            const response = await axios.delete(url, config)
            return response.data
        } catch (err) {
            error.value = err.response?.data?.message || err.message
            throw err
        } finally {
            loading.value = false
        }
    }

    // Borang Data API
    const getBorangData = async (periodebanpt, kodeunit) => {
        return get(`/api/borang/data/${periodebanpt}/${kodeunit}`)
    }

    const getBorangForm = async (periodebanpt, kodebanpt, kodeunit, nobutir) => {
        return get(`/api/borang/${periodebanpt}/${kodebanpt}/${kodeunit}/${nobutir}`)
    }

    const storeBorangData = async (data) => {
        return post('/api/borang/store', data)
    }

    const deleteBorangData = async (periodebanpt, kodebanpt, kodeunit, nobutir) => {
        return del(`/api/borang/${periodebanpt}/${kodebanpt}/${kodeunit}/${nobutir}`)
    }

    const copyFromPreviousPeriode = async (data) => {
        return post('/api/borang/copy-from-previous-periode', data)
    }

    const deleteAllBorangData = async (data) => {
        return post('/api/borang/delete-all', data)
    }

    const pullBorangData = async (data) => {
        return post('/api/borang/pull-data', data)
    }

    // Borang Mapping API
    const getBorangMappings = async () => {
        return get('/api/borang-mapping')
    }

    const getBorangMapping = async (kodebanpt, nobutir) => {
        return get(`/api/borang-mapping/${kodebanpt}/${nobutir}`)
    }

    const storeBorangMapping = async (data) => {
        return post('/api/borang-mapping', data)
    }

    const updateBorangMapping = async (kodebanpt, nobutir, data) => {
        return put(`/api/borang-mapping/${kodebanpt}/${nobutir}`, data)
    }

    const deleteBorangMapping = async (kodebanpt, nobutir) => {
        return del(`/api/borang-mapping/${kodebanpt}/${nobutir}`)
    }

    const getBorangEditions = async () => {
        return get('/api/borang-mapping/editions/list')
    }

    const getBorangAnswerTypes = async () => {
        return get('/api/borang-mapping/answer-types/list')
    }

    const getBorangMappingsByEdition = async (kodebanpt) => {
        return get(`/api/borang-mapping/edition/${kodebanpt}`)
    }

    const getButirByEdition = async (kodebanpt) => {
        return get(`/api/borang-mapping/butir/${kodebanpt}`)
    }

    const testBorangQuery = async (sourceQuery) => {
        return post('/api/borang-mapping/test-query', { source_query: sourceQuery })
    }

    // Borang Sync Log API
    const getBorangSyncLogs = async (filters = {}) => {
        return get('/api/borang-sync-logs', { params: filters })
    }

    const getBorangSyncLogDetail = async (id) => {
        return get(`/api/borang-sync-logs/${id}`)
    }

    const createBorangSyncLog = async (data) => {
        return post('/api/borang-sync-logs', data)
    }

    const updateBorangSyncLog = async (id, data) => {
        return put(`/api/borang-sync-logs/${id}`, data)
    }

    const deleteBorangSyncLog = async (id) => {
        return del(`/api/borang-sync-logs/${id}`)
    }

    // Periode BANPT API
    const getPeriodes = async () => {
        return get('/api/periode-banpt')
    }

    const getPeriodeById = async (periodebanpt) => {
        return get(`/api/periode-banpt/${periodebanpt}`)
    }

    const createPeriode = async (data) => {
        return post('/api/periode-banpt', data)
    }

    const updatePeriode = async (periodebanpt, data) => {
        return put(`/api/periode-banpt/${periodebanpt}`, data)
    }

    const deletePeriode = async (periodebanpt) => {
        return del(`/api/periode-banpt/${periodebanpt}`)
    }

    const getPeriodeUnits = async (periodebanpt) => {
        return get(`/api/periode-banpt/${periodebanpt}/units`)
    }

    const getUnits = async (periodebanpt) => {
        return get(`/api/periode-banpt/${periodebanpt}/units`)
    }

    const getEditions = async () => {
        return get('/api/periode-banpt/editions/list')
    }

    const getUnitSettings = async (periodebanpt, kodeunit) => {
        return get(`/api/periode-banpt/${periodebanpt}/units/${kodeunit}/settings`)
    }

    const saveUnitSettings = async (periodebanpt, kodeunit, data) => {
        return post(`/api/periode-banpt/${periodebanpt}/units/${kodeunit}/settings`, { kodebanpt: data })
    }

    const deleteUnitSettings = async (periodebanpt, kodeunit) => {
        return del(`/api/periode-banpt/${periodebanpt}/units/${kodeunit}/settings`)
    }

    const deleteAllSettings = async (periodebanpt) => {
        return del(`/api/periode-banpt/${periodebanpt}/settings`)
    }

    const getMappingData = async (periodebanpt, kodelevel = 1) => {
        return get(`/api/periode-banpt/${periodebanpt}/mapping-data/${kodelevel}`)
    }

    return {
        loading,
        error,
        // Generic methods
        get,
        post,
        put,
        del,
        // Borang Data
        getBorangData,
        getBorangForm,
        storeBorangData,
        deleteBorangData,
        copyFromPreviousPeriode,
        deleteAllBorangData,
        pullBorangData,
        // Borang Mapping
        getBorangMappings,
        getBorangMapping,
        storeBorangMapping,
        updateBorangMapping,
        deleteBorangMapping,
        getBorangEditions,
        getBorangAnswerTypes,
        getBorangMappingsByEdition,
        getButirByEdition,
        testBorangQuery,
        // Periode BANPT
        getBorangSyncLogs,
        getBorangSyncLogDetail,
        createBorangSyncLog,
        updateBorangSyncLog,
        deleteBorangSyncLog,
        // Periode BANPT
        getPeriodes,
        getPeriodeById,
        createPeriode,
        updatePeriode,
        deletePeriode,
        getPeriodeUnits,
        getUnits,
        getEditions,
        getUnitSettings,
        saveUnitSettings,
        deleteUnitSettings,
        deleteAllSettings,
        getMappingData,
    }
}
