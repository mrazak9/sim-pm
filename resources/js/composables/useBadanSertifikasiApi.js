import { ref } from 'vue';
import axios from 'axios';

export function useBadanSertifikasiApi() {
  const loading = ref(false);
  const error = ref(null);

  const getList = async (params = {}) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/badan-sertifikasi', { params });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal mengambil data';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getById = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get(`/api/badan-sertifikasi/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal mengambil data';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const create = async (data) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.post('/api/badan-sertifikasi', data);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal menambahkan data';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const update = async (id, data) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.put(`/api/badan-sertifikasi/${id}`, data);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal mengupdate data';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const remove = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.delete(`/api/badan-sertifikasi/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal menghapus data';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getActive = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/badan-sertifikasi/active');
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal mengambil data';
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
