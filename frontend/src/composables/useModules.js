import { computed } from 'vue'
import { useModuleStore } from '../stores/modules'
import { useRouter } from 'vue-router'

export function useModules() {
  const moduleStore = useModuleStore()
  const router = useRouter()

  // Computed properties
  const userModules = computed(() => moduleStore.userModules)
  const currentModule = computed(() => moduleStore.currentModule)
  const hasModules = computed(() => moduleStore.hasModules)
  const sortedModules = computed(() => moduleStore.sortedModules)
  const currentModuleName = computed(() => moduleStore.currentModuleName)
  const currentModuleSlug = computed(() => moduleStore.currentModuleSlug)
  const currentModuleIcon = computed(() => moduleStore.currentModuleIcon)
  const currentModuleColor = computed(() => moduleStore.currentModuleColor)

  // Methods
  function switchModule(moduleSlug, redirectPath = null) {
    const success = moduleStore.switchModule(moduleSlug)
    
    if (success && redirectPath) {
      router.push(redirectPath)
    } else if (success) {
      // Default redirect based on module
      const moduleRoutes = {
        dashboard: '/',
        patient: '/patients',
        appointment: '/appointments',
        nursing: '/nursing',
        doctor: '/consultations',
        pharmacy: '/pharmacy',
        laboratory: '/laboratory',
        radiology: '/radiology',
        billing: '/billing',
        claims: '/claims',
        hr: '/hr',
        template: '/templates',
        accounting: '/accounting',
        inventory: '/inventory',
        admin: '/admin',
      }
      
      const route = moduleRoutes[moduleSlug] || '/'
      router.push(route)
    }
    
    return success
  }

  function hasModuleAccess(moduleSlug) {
    return moduleStore.hasModuleAccess(moduleSlug)
  }

  function getModuleBySlug(moduleSlug) {
    return moduleStore.getModuleBySlug(moduleSlug)
  }

  function getRecentModules(limit = 5) {
    return moduleStore.getRecentModules(limit)
  }

  function restoreCurrentModule() {
    moduleStore.restoreCurrentModule()
  }

  return {
    // State
    userModules,
    currentModule,
    hasModules,
    sortedModules,
    currentModuleName,
    currentModuleSlug,
    currentModuleIcon,
    currentModuleColor,
    // Methods
    switchModule,
    hasModuleAccess,
    getModuleBySlug,
    getRecentModules,
    restoreCurrentModule,
  }
}

