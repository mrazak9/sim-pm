import { ref } from 'vue';
import axios from 'axios';

export function useBadanSertifikasiIsoApi() {
  const loading = ref(false);
  const error = ref(null);

  const getList = async (params = {}) => {
    loading.value = true;
    error.value = null;
    try {
      console.log('Calling API: /api/badan-sertifikasi-iso with params:', params);
      const response = await axios.get('/api/badan-sertifikasi-iso', { params });
      console.log('API raw response:', response);
      return response.data;
    } catch (err) {
      console.error('API Error:', err);
      console.error('API Error Response:', err.response);
      error.value = err.response?.data?.message || err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getById = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get(`/api/badan-sertifikasi-iso/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const create = async (data) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.post('/api/badan-sertifikasi-iso', data);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const update = async (id, data) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.put(`/api/badan-sertifikasi-iso/${id}`, data);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const remove = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.delete(`/api/badan-sertifikasi-iso/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getActive = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/badan-sertifikasi-iso/active');
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  return {
    loading,
    error,
    getList,
    getById,
    create,
    update,
    remove,
    getActive,
  };
}
