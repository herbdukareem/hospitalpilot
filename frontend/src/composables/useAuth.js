import { computed } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

export function useAuth() {
  const authStore = useAuthStore()
  const router = useRouter()

  // Computed properties
  const user = computed(() => authStore.user)
  const isAuthenticated = computed(() => authStore.isAuthenticated)
  const loading = computed(() => authStore.loading)
  const error = computed(() => authStore.error)
  const userFullName = computed(() => authStore.userFullName)
  const userRoles = computed(() => authStore.userRoles)
  const userPermissions = computed(() => authStore.userPermissions)
  const userInstitution = computed(() => authStore.userInstitution)

  // Methods
  async function login(credentials) {
    const result = await authStore.login(credentials)
    
    if (result.success) {
      // Redirect to dashboard after successful login
      router.push({ name: 'Dashboard' })
    }
    
    return result
  }

  async function logout() {
    await authStore.logout()
    router.push({ name: 'Login' })
  }

  async function fetchUser() {
    return await authStore.fetchUser()
  }

  function hasPermission(permission) {
    return authStore.hasPermission(permission)
  }

  function hasAnyPermission(permissions) {
    return authStore.hasAnyPermission(permissions)
  }

  function hasAllPermissions(permissions) {
    return authStore.hasAllPermissions(permissions)
  }

  function hasRole(role) {
    return authStore.hasRole(role)
  }

  function hasAnyRole(roles) {
    return authStore.hasAnyRole(roles)
  }

  function clearError() {
    authStore.clearError()
  }

  return {
    // State
    user,
    isAuthenticated,
    loading,
    error,
    userFullName,
    userRoles,
    userPermissions,
    userInstitution,
    // Methods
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
}

