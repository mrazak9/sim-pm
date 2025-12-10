import { ref } from 'vue';
import axios from 'axios';

export function useAuChecklistIsoApi() {
  const loading = ref(false);
  const error = ref(null);

  const getList = async (params = {}) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/au-checklist-iso', { params });
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch data';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getById = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get(`/api/au-checklist-iso/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch data';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const create = async (data) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.post('/api/au-checklist-iso', data);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const update = async (id, data) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.put(`/api/au-checklist-iso/${id}`, data);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const remove = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.delete(`/api/au-checklist-iso/${id}`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const toggleActive = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.post(`/api/au-checklist-iso/${id}/toggle-active`);
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to toggle status';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getActive = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await axios.get('/api/au-checklist-iso/active');
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch active data';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  return { loading, error, getList, getById, create, update, remove, toggleActive, getActive };
}
