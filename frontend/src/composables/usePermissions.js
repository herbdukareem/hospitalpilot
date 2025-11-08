import { computed } from 'vue'
import { useAuthStore } from '../stores/auth'

export function usePermissions() {
  const authStore = useAuthStore()

  // Computed properties
  const permissions = computed(() => authStore.userPermissions)
  const roles = computed(() => authStore.userRoles)

  // Permission checking methods
  function can(permission) {
    return authStore.hasPermission(permission)
  }

  function canAny(permissions) {
    return authStore.hasAnyPermission(permissions)
  }

  function canAll(permissions) {
    return authStore.hasAllPermissions(permissions)
  }

  // Role checking methods
  function isRole(role) {
    return authStore.hasRole(role)
  }

  function isAnyRole(roles) {
    return authStore.hasAnyRole(roles)
  }

  // Module-specific permission helpers
  function canView(module) {
    return can(`${module}.view`)
  }

  function canCreate(module) {
    return can(`${module}.create`)
  }

  function canEdit(module) {
    return can(`${module}.edit`)
  }

  function canDelete(module) {
    return can(`${module}.delete`)
  }

  // Combined permission check
  function canManage(module) {
    return canAny([
      `${module}.create`,
      `${module}.edit`,
      `${module}.delete`,
    ])
  }

  // Check if user is admin
  function isAdmin() {
    return isAnyRole(['Super Admin', 'Admin'])
  }

  // Check if user is super admin
  function isSuperAdmin() {
    return isRole('Super Admin')
  }

  return {
    // State
    permissions,
    roles,
    // Permission methods
    can,
    canAny,
    canAll,
    // Role methods
    isRole,
    isAnyRole,
    // Module-specific helpers
    canView,
    canCreate,
    canEdit,
    canDelete,
    canManage,
    // Admin checks
    isAdmin,
    isSuperAdmin,
  }
}

