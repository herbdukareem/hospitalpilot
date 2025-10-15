import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import axios from 'axios';

export const useAuthStore = defineStore('auth', () => {
  // State
  const user = ref(null);
  const token = ref(localStorage.getItem('auth_token'));
  const permissions = ref([]);
  const isLoading = ref(false);

  // Getters
  const isAuthenticated = computed(() => !!token.value && !!user.value);
  const hasPermission = computed(() => (permission) => {
    if (!permissions.value.length) return false;
    return permissions.value.includes(permission) || permissions.value.includes('*');
  });

  // Actions
  const login = async (credentials) => {
    isLoading.value = true;
    try {
      const response = await axios.post('/api/auth/login', credentials);
      
      token.value = response.data.token;
      user.value = response.data.user;
      permissions.value = response.data.permissions || [];
      
      localStorage.setItem('auth_token', token.value);
      
      // Set default authorization header
      axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`;
      
      return response.data;
    } catch (error) {
      throw error;
    } finally {
      isLoading.value = false;
    }
  };

  const logout = async () => {
    try {
      if (token.value) {
        await axios.post('/api/auth/logout');
      }
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      // Clear state regardless of API call success
      user.value = null;
      token.value = null;
      permissions.value = [];
      
      localStorage.removeItem('auth_token');
      delete axios.defaults.headers.common['Authorization'];
      
      // Redirect to login
      window.location.href = '/login';
    }
  };

  const fetchUser = async () => {
    if (!token.value) return;
    
    try {
      const response = await axios.get('/api/user');
      user.value = response.data.user;
      permissions.value = response.data.permissions || [];
    } catch (error) {
      console.error('Failed to fetch user:', error);
      logout();
    }
  };

  const register = async (userData) => {
    isLoading.value = true;
    try {
      const response = await axios.post('/api/auth/register', userData);
      
      token.value = response.data.token;
      user.value = response.data.user;
      permissions.value = response.data.permissions || [];
      
      localStorage.setItem('auth_token', token.value);
      axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`;
      
      return response.data;
    } catch (error) {
      throw error;
    } finally {
      isLoading.value = false;
    }
  };

  const updateProfile = async (profileData) => {
    try {
      const response = await axios.put('/api/user/profile', profileData);
      user.value = { ...user.value, ...response.data.user };
      return response.data;
    } catch (error) {
      throw error;
    }
  };

  const changePassword = async (passwordData) => {
    try {
      const response = await axios.put('/api/user/password', passwordData);
      return response.data;
    } catch (error) {
      throw error;
    }
  };

  // Initialize auth state
  const initialize = () => {
    if (token.value) {
      axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`;
      fetchUser();
    }
  };

  return {
    // State
    user,
    token,
    permissions,
    isLoading,
    
    // Getters
    isAuthenticated,
    hasPermission,
    
    // Actions
    login,
    logout,
    register,
    fetchUser,
    updateProfile,
    changePassword,
    initialize,
  };
});
