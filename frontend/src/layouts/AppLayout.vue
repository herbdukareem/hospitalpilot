<template>
  <v-app>
    <AppNavbar @toggle-sidebar="toggleSidebar" />
    
    <AppSidebar 
      v-model="sidebarOpen" 
      :rail="sidebarRail"
      @update:rail="sidebarRail = $event"
    />

    <v-main>
      <v-container fluid class="pa-6">
        <router-view />
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { ref } from 'vue'
import AppNavbar from '../components/layout/AppNavbar.vue'
import AppSidebar from '../components/layout/AppSidebar.vue'

const sidebarOpen = ref(true)
const sidebarRail = ref(false)

function toggleSidebar() {
  sidebarOpen.value = !sidebarOpen.value
}
</script>

