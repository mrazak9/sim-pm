import { ref } from 'vue';
import axios from 'axios';

export function useUsulanDokumenApi() {
  const loading = ref(false);
  const error = ref(null);

  /**
   * Get all usulan dokumen with filters
   */
  const getUsulanDokumen = async (params = {}) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/usulan-dokumen', { params });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch usulan dokumen';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Get single usulan dokumen
   */
  const getUsulan = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get(`/api/usulan-dokumen/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch usulan';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Create new usulan dokumen
   */
  const createUsulan = async (data) => {
    loading.value = true;
    error.value = null;
    try {
      const formData = new FormData();
      Object.keys(data).forEach(key => {
        if (data[key] !== null && data[key] !== undefined) {
          formData.append(key, data[key]);
        }
      });
      
      const response = await axios.post('/api/usulan-dokumen', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create usulan';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Update usulan dokumen
   */
  const updateUsulan = async (id, data) => {
    loading.value = true;
    error.value = null;
    try {
      const formData = new FormData();
      formData.append('_method', 'PUT');
      Object.keys(data).forEach(key => {
        if (data[key] !== null && data[key] !== undefined) {
          formData.append(key, data[key]);
        }
      });
      
      const response = await axios.post(`/api/usulan-dokumen/${id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update usulan';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Delete usulan dokumen
   */
  const deleteUsulan = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.delete(`/api/usulan-dokumen/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete usulan';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Get jenis dokumen for dropdown
   */
  const getJenisDokumen = async (tipe = null) => {
    loading.value = true;
    error.value = null;
    try {
      const params = tipe ? { tipe } : {};
      const response = await axios.get('/api/usulan-dokumen/jenis-dokumen', { params });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch jenis dokumen';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Get statistics
   */
  const getStatistics = async (tipe = null) => {
    loading.value = true;
    error.value = null;
    try {
      const params = tipe ? { tipe } : {};
      const response = await axios.get('/api/usulan-dokumen/statistics', { params });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch statistics';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Approve usulan
   */
  const approveUsulan = async (id, data = {}) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.post(`/api/usulan-dokumen/${id}/approve`, data);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to approve usulan';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Reject usulan
   */
  const rejectUsulan = async (id, catatan) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.post(`/api/usulan-dokumen/${id}/reject`, { catatan });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to reject usulan';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Get list of Manajemen Representatif
   */
  const getManajemenRepresentatif = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/usulan-dokumen/manajemen-representatif');
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch MR list';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Get current user info for form
   */
  const getCurrentUserInfo = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/usulan-dokumen/current-user-info');
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch user info';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Get unit kerja for usulan dokumen (from mutu.ms_unit_esa)
   */
  const getUnitKerjaUsulan = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/usulan-dokumen/unit-kerja');
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch unit kerja';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  return {
    loading,
    error,
    getUsulanDokumen,
    getUsulan,
    createUsulan,
    updateUsulan,
    deleteUsulan,
    getJenisDokumen,
    getStatistics,
    approveUsulan,
    rejectUsulan,
    getManajemenRepresentatif,
    getCurrentUserInfo,
    getUnitKerjaUsulan,
  };
}
