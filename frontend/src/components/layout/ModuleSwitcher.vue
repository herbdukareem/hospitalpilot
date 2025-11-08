<template>
  <v-menu offset-y max-width="400">
    <template v-slot:activator="{ props }">
      <v-btn
        v-bind="props"
        variant="outlined"
        class="text-none mr-4"
        prepend-icon="mdi-apps"
      >
        Switch Module
      </v-btn>
    </template>

    <v-card>
      <v-card-title class="d-flex align-center pa-4">
        <v-icon class="mr-2">mdi-apps</v-icon>
        <span>Available Modules</span>
      </v-card-title>

      <v-divider></v-divider>

      <v-card-text class="pa-0">
        <v-list>
          <v-list-item
            v-for="module in sortedModules"
            :key="module.id"
            @click="handleModuleSwitch(module.slug)"
            :active="module.slug === currentModuleSlug"
            :class="{ 'bg-grey-lighten-4': module.slug === currentModuleSlug }"
          >
            <template v-slot:prepend>
              <v-avatar :color="module.color" size="40">
                <v-icon color="white">{{ module.icon }}</v-icon>
              </v-avatar>
            </template>

            <v-list-item-title class="font-weight-medium">
              {{ module.name }}
            </v-list-item-title>

            <v-list-item-subtitle>
              {{ module.description }}
            </v-list-item-subtitle>

            <template v-slot:append>
              <v-icon v-if="module.slug === currentModuleSlug" color="primary">
                mdi-check-circle
              </v-icon>
            </template>
          </v-list-item>
        </v-list>
      </v-card-text>

      <!-- Recent Modules -->
      <template v-if="recentModules.length > 0">
        <v-divider></v-divider>

        <v-card-text class="pa-4">
          <div class="text-caption text-grey-darken-1 mb-2">RECENT MODULES</div>
          <div class="d-flex flex-wrap gap-2">
            <v-chip
              v-for="module in recentModules"
              :key="module.slug"
              :color="module.color"
              variant="outlined"
              size="small"
              @click="handleModuleSwitch(module.slug)"
              class="cursor-pointer"
            >
              <v-icon start size="small">{{ module.icon }}</v-icon>
              {{ module.name }}
            </v-chip>
          </div>
        </v-card-text>
      </template>
    </v-card>
  </v-menu>
</template>

<script setup>
import { computed } from 'vue'
import { useModules } from '../../composables/useModules'

const { 
  sortedModules, 
  currentModuleSlug, 
  switchModule, 
  getRecentModules 
} = useModules()

const recentModules = computed(() => getRecentModules(5))

function handleModuleSwitch(moduleSlug) {
  if (moduleSlug !== currentModuleSlug.value) {
    switchModule(moduleSlug)
  }
}
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}

.gap-2 {
  gap: 8px;
}
</style>

