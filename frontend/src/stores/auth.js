import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import client from '../api/client'
import { useModuleStore } from './modules'

export const useAuthStore = defineStore('auth', () => {
  // State
  const user = ref(null)
  const token = ref(localStorage.getItem('auth_token') || null)
  const loading = ref(false)
  const error = ref(null)

  // Getters
  const isAuthenticated = computed(() => !!token.value && !!user.value)
  const userFullName = computed(() => user.value?.name || '')
  const userRoles = computed(() => user.value?.roles || [])
  const userPermissions = computed(() => user.value?.permissions || [])
  const userInstitution = computed(() => user.value?.institution || null)

  // Actions
  async function login(credentials) {
    loading.value = true
    error.value = null

    try {
      // Make login request - returns user data and Bearer token
      const response = await client.post('/login', credentials)
      const { user: userData, token: authToken } = response.data

      // Store token in localStorage
      token.value = authToken
      localStorage.setItem('auth_token', authToken)

      // Store user data
      user.value = userData

      // Initialize modules store with user's modules
      const moduleStore = useModuleStore()
      moduleStore.setUserModules(userData.modules || [])

      return { success: true }
    } catch (err) {
      error.value = err.response?.data?.message || 'Login failed'
      return { success: false, error: error.value }
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    loading.value = true

    try {
      // Call logout endpoint to revoke token on server
      await client.post('/logout')
    } catch (err) {
      console.error('Logout error:', err)
    } finally {
      // Clear local state regardless of API call success
      token.value = null
      user.value = null
      localStorage.removeItem('auth_token')

      // Clear modules
      const moduleStore = useModuleStore()
      moduleStore.clearModules()

      loading.value = false
    }
  }

  async function fetchUser() {
    if (!token.value) {
      return { success: false, error: 'No token available' }
    }

    loading.value = true
    error.value = null

    try {
      const response = await client.get('/user')
      user.value = response.data.user

      // Update modules store
      const moduleStore = useModuleStore()
      moduleStore.setUserModules(response.data.user.modules || [])

      return { success: true }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch user'
      
      // If unauthorized, clear auth state
      if (err.response?.status === 401) {
        token.value = null
        user.value = null
        localStorage.removeItem('auth_token')
      }

      return { success: false, error: error.value }
    } finally {
      loading.value = false
    }
  }

  function hasPermission(permission) {
    if (!user.value) return false
    return userPermissions.value.includes(permission)
  }

  function hasAnyPermission(permissions) {
    if (!user.value) return false
    return permissions.some(permission => userPermissions.value.includes(permission))
  }

  function hasAllPermissions(permissions) {
    if (!user.value) return false
    return permissions.every(permission => userPermissions.value.includes(permission))
  }

  function hasRole(role) {
    if (!user.value) return false
    return userRoles.value.includes(role)
  }

  function hasAnyRole(roles) {
    if (!user.value) return false
    return roles.some(role => userRoles.value.includes(role))
  }

  function clearError() {
    error.value = null
  }

  return {
    // State
    user,
    token,
    loading,
    error,
    // Getters
    isAuthenticated,
    userFullName,
    userRoles,
    userPermissions,
    userInstitution,
    // Actions
    login,
    logout,
    fetchUser,
    hasPermission,
    hasAnyPermission,
    hasAllPermissions,
    hasRole,
    hasAnyRole,
    clearError,
  }
})

