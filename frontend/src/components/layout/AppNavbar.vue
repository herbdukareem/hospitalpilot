<template>
  <v-app-bar elevation="1" color="white">
    <v-app-bar-nav-icon @click="$emit('toggle-sidebar')"></v-app-bar-nav-icon>

    <v-toolbar-title class="d-flex align-center">
      <v-icon :color="currentModuleColor" size="28" class="mr-2">
        {{ currentModuleIcon }}
      </v-icon>
      <span class="text-h6 font-weight-bold">{{ currentModuleName }}</span>
    </v-toolbar-title>

    <v-spacer></v-spacer>

    <!-- Module Switcher -->
    <ModuleSwitcher />

    <!-- Notifications -->
    <v-btn icon variant="text" class="mx-2">
      <v-badge color="error" content="3" offset-x="-2" offset-y="2">
        <v-icon>mdi-bell-outline</v-icon>
      </v-badge>
    </v-btn>

    <!-- User Menu -->
    <v-menu offset-y>
      <template v-slot:activator="{ props }">
        <v-btn v-bind="props" variant="text" class="text-none">
          <v-avatar size="32" color="primary" class="mr-2">
            <span class="text-white text-caption">{{ userInitials }}</span>
          </v-avatar>
          <span class="d-none d-sm-inline">{{ userFullName }}</span>
          <v-icon right>mdi-chevron-down</v-icon>
        </v-btn>
      </template>

      <v-list>
        <v-list-item>
          <v-list-item-title class="font-weight-bold">{{ userFullName }}</v-list-item-title>
          <v-list-item-subtitle>{{ userInstitution?.name }}</v-list-item-subtitle>
        </v-list-item>

        <v-divider></v-divider>

        <v-list-item @click="goToProfile">
          <template v-slot:prepend>
            <v-icon>mdi-account</v-icon>
          </template>
          <v-list-item-title>Profile</v-list-item-title>
        </v-list-item>

        <v-list-item @click="goToSettings">
          <template v-slot:prepend>
            <v-icon>mdi-cog</v-icon>
          </template>
          <v-list-item-title>Settings</v-list-item-title>
        </v-list-item>

        <v-divider></v-divider>

        <v-list-item @click="handleLogout">
          <template v-slot:prepend>
            <v-icon color="error">mdi-logout</v-icon>
          </template>
          <v-list-item-title class="text-error">Logout</v-list-item-title>
        </v-list-item>
      </v-list>
    </v-menu>
  </v-app-bar>
</template>

<script setup>
import { computed } from 'vue'
import { useAuth } from '../../composables/useAuth'
import { useModules } from '../../composables/useModules'
import ModuleSwitcher from './ModuleSwitcher.vue'

defineEmits(['toggle-sidebar'])

const { userFullName, userInstitution, logout } = useAuth()
const { currentModuleName, currentModuleIcon, currentModuleColor } = useModules()

const userInitials = computed(() => {
  if (!userFullName.value) return 'U'
  const names = userFullName.value.split(' ')
  if (names.length >= 2) {
    return (names[0][0] + names[names.length - 1][0]).toUpperCase()
  }
  return userFullName.value.substring(0, 2).toUpperCase()
})

function goToProfile() {
  console.log('Navigate to profile')
}

function goToSettings() {
  console.log('Navigate to settings')
}

async function handleLogout() {
  await logout()
}
</script>

