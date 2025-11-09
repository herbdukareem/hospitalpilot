import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useModuleStore } from '../stores/modules'

const routes = [
  // Public routes
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/auth/LoginView.vue'),
    meta: { requiresAuth: false, layout: 'blank' },
  },
  {
    path: '/verify-patient/:code',
    name: 'PatientVerification',
    component: () => import('../modules/PatientManagement/views/PatientVerification.vue'),
    meta: { requiresAuth: false, layout: 'blank' },
  },

  // Protected routes
  {
    path: '/',
    component: () => import('../layouts/AppLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'Dashboard',
        component: () => import('../modules/Dashboard/views/DashboardView.vue'),
        meta: { module: 'dashboard', permission: 'dashboard.view' },
      },
      // Patient Module
      {
        path: 'patients',
        name: 'PatientManagement',
        component: () => import('../modules/PatientManagement/views/PatientList.vue'),
        meta: { module: 'patient', permission: 'patient.view' },
      },
      {
        path: 'patients/create',
        name: 'PatientCreate',
        component: () => import('../modules/PatientManagement/views/PatientCreateEdit.vue'),
        meta: { module: 'patient', permission: 'patient.create' },
      },
      {
        path: 'patients/:id',
        name: 'PatientDetail',
        component: () => import('../modules/PatientManagement/views/PatientDetail.vue'),
        meta: { module: 'patient', permission: 'patient.view' },
      },
      {
        path: 'patients/:id/edit',
        name: 'PatientEdit',
        component: () => import('../modules/PatientManagement/views/PatientCreateEdit.vue'),
        meta: { module: 'patient', permission: 'patient.edit' },
      },
      // Billing Module
      {
        path: 'billing',
        name: 'Billing',
        component: () => import('../modules/Billing/views/BillingList.vue'),
        meta: { module: 'billing', permission: 'billing.view' },
      },
      // Claims Module
      {
        path: 'claims',
        name: 'Claims',
        component: () => import('../modules/Claims/views/ClaimsList.vue'),
        meta: { module: 'claims', permission: 'claims.view' },
      },
      // Inventory Module
      {
        path: 'inventory',
        name: 'Inventory',
        component: () => import('../modules/Inventory/views/InventoryList.vue'),
        meta: { module: 'inventory', permission: 'inventory.view' },
      },
    ],
  },

  // 404 Not Found
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('../views/NotFound.vue'),
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Navigation guards
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()
  const moduleStore = useModuleStore()

  // Check if route requires authentication
  const requiresAuth = to.meta.requiresAuth !== false

  if (requiresAuth) {
    // Check if user is authenticated
    if (!authStore.isAuthenticated) {
      // Redirect to login
      return next({ name: 'Login', query: { redirect: to.fullPath } })
    }

    // If user is authenticated but user data is not loaded, fetch it
    if (!authStore.user) {
      const result = await authStore.fetchUser()
      if (!result.success) {
        return next({ name: 'Login', query: { redirect: to.fullPath } })
      }
    }

    // Check module access
    if (to.meta.module) {
      if (!moduleStore.hasModuleAccess(to.meta.module)) {
        // User doesn't have access to this module
        return next({ name: 'Dashboard' })
      }

      // Update current module
      moduleStore.switchModule(to.meta.module)
    }

    // Check permission
    if (to.meta.permission) {
      if (!authStore.hasPermission(to.meta.permission)) {
        // User doesn't have required permission
        return next({ name: 'Dashboard' })
      }
    }
  } else {
    // If user is already authenticated and trying to access login page
    if (to.name === 'Login' && authStore.isAuthenticated) {
      return next({ name: 'Dashboard' })
    }
  }

  next()
})

export default router

