import { ref } from 'vue';
import axios from 'axios';

export function useManajemenRepresentatifApi() {
  const loading = ref(false);
  const error = ref(null);

  const getMrList = async (params = {}) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/manajemen-representatif', { params });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch MR list';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getMr = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get(`/api/manajemen-representatif/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch MR';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const createMr = async (data) => {
    loading.value = true;
    error.value = null;
    try {
      const formData = new FormData();
      Object.keys(data).forEach((key) => {
        if (data[key] !== null && data[key] !== undefined) {
          formData.append(key, data[key]);
        }
      });
      const response = await axios.post('/api/manajemen-representatif', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create MR';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const updateMr = async (id, data) => {
    loading.value = true;
    error.value = null;
    try {
      const formData = new FormData();
      Object.keys(data).forEach((key) => {
        if (data[key] !== null && data[key] !== undefined) {
          formData.append(key, data[key]);
        }
      });
      formData.append('_method', 'PUT');
      const response = await axios.post(`/api/manajemen-representatif/${id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update MR';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const deleteSk = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.delete(`/api/manajemen-representatif/${id}/delete-sk`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete SK file';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const deleteMr = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.delete(`/api/manajemen-representatif/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete MR';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const toggleActive = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.post(`/api/manajemen-representatif/${id}/toggle-active`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to toggle status';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getActiveMr = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/manajemen-representatif/active');
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch active MR';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  return {
    loading,
    error,
    getMrList,
    getMr,
    createMr,
    updateMr,
    deleteMr,
    toggleActive,
    getActiveMr,
    deleteSk,
  };
}
