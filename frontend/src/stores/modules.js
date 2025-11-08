import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useModuleStore = defineStore('modules', () => {
  // State
  const userModules = ref([])
  const currentModule = ref(null)
  const moduleHistory = ref([])

  // Getters
  const hasModules = computed(() => userModules.value.length > 0)
  
  const sortedModules = computed(() => {
    return [...userModules.value].sort((a, b) => {
      // Dashboard should always be first
      if (a.slug === 'dashboard') return -1
      if (b.slug === 'dashboard') return 1
      return (a.order || 0) - (b.order || 0)
    })
  })

  const currentModuleName = computed(() => currentModule.value?.name || '')
  const currentModuleSlug = computed(() => currentModule.value?.slug || '')
  const currentModuleIcon = computed(() => currentModule.value?.icon || 'mdi-view-dashboard')
  const currentModuleColor = computed(() => currentModule.value?.color || '#2196F3')

  // Actions
  function setUserModules(modules) {
    userModules.value = modules
    
    // If no current module is set and we have modules, set dashboard as default
    if (!currentModule.value && modules.length > 0) {
      const dashboard = modules.find(m => m.slug === 'dashboard')
      if (dashboard) {
        currentModule.value = dashboard
      } else {
        currentModule.value = modules[0]
      }
    }
  }

  function switchModule(moduleSlug) {
    const module = userModules.value.find(m => m.slug === moduleSlug)
    
    if (!module) {
      console.warn(`Module ${moduleSlug} not found in user's accessible modules`)
      return false
    }

    // Add current module to history before switching
    if (currentModule.value && currentModule.value.slug !== moduleSlug) {
      moduleHistory.value.push({
        ...currentModule.value,
        timestamp: Date.now()
      })

      // Keep only last 10 modules in history
      if (moduleHistory.value.length > 10) {
        moduleHistory.value.shift()
      }
    }

    currentModule.value = module
    
    // Store in localStorage for persistence
    localStorage.setItem('current_module', moduleSlug)
    
    return true
  }

  function hasModuleAccess(moduleSlug) {
    return userModules.value.some(m => m.slug === moduleSlug)
  }

  function getModuleBySlug(moduleSlug) {
    return userModules.value.find(m => m.slug === moduleSlug) || null
  }

  function clearModules() {
    userModules.value = []
    currentModule.value = null
    moduleHistory.value = []
    localStorage.removeItem('current_module')
  }

  function restoreCurrentModule() {
    const savedModuleSlug = localStorage.getItem('current_module')
    if (savedModuleSlug && hasModuleAccess(savedModuleSlug)) {
      switchModule(savedModuleSlug)
    }
  }

  function getRecentModules(limit = 5) {
    return moduleHistory.value
      .slice(-limit)
      .reverse()
      .filter((module, index, self) => 
        // Remove duplicates
        index === self.findIndex(m => m.slug === module.slug)
      )
  }

  return {
    // State
    userModules,
    currentModule,
    moduleHistory,
    // Getters
    hasModules,
    sortedModules,
    currentModuleName,
    currentModuleSlug,
    currentModuleIcon,
    currentModuleColor,
    // Actions
    setUserModules,
    switchModule,
    hasModuleAccess,
    getModuleBySlug,
    clearModules,
    restoreCurrentModule,
    getRecentModules,
  }
})

