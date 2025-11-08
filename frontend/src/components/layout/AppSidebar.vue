<template>
  <v-navigation-drawer
    :model-value="modelValue"
    @update:model-value="$emit('update:modelValue', $event)"
    :rail="rail"
    @update:rail="$emit('update:rail', $event)"
    permanent
    color="grey-lighten-5"
  >
    <!-- Logo Section -->
    <div class="pa-4 d-flex align-center justify-center" :class="{ 'px-2': rail }">
      <v-icon v-if="rail" color="primary" size="32">mdi-hospital-building</v-icon>
      <div v-else class="d-flex align-center">
        <v-icon color="primary" size="32" class="mr-2">mdi-hospital-building</v-icon>
        <span class="text-h6 font-weight-bold primary--text">HospitalPilot</span>
      </div>
    </div>

    <v-divider></v-divider>

    <!-- Navigation Menu -->
    <v-list nav density="compact">
      <!-- Dashboard -->
      <v-list-item
        v-if="hasModuleAccess('dashboard')"
        :to="{ name: 'Dashboard' }"
        :active="currentRoute === 'Dashboard'"
        color="primary"
      >
        <template v-slot:prepend>
          <v-icon>mdi-view-dashboard</v-icon>
        </template>
        <v-list-item-title>Dashboard</v-list-item-title>
      </v-list-item>

      <!-- Patient Module -->
      <v-list-group v-if="hasModuleAccess('patient')" value="patient">
        <template v-slot:activator="{ props }">
          <v-list-item v-bind="props" color="primary">
            <template v-slot:prepend>
              <v-icon>mdi-account-multiple</v-icon>
            </template>
            <v-list-item-title>Patients</v-list-item-title>
          </v-list-item>
        </template>

        <v-list-item
          v-if="canView('patient')"
          :to="{ name: 'PatientManagement' }"
          color="primary"
        >
          <template v-slot:prepend>
            <v-icon size="small">mdi-format-list-bulleted</v-icon>
          </template>
          <v-list-item-title>Patient List</v-list-item-title>
        </v-list-item>

        <v-list-item
          v-if="canCreate('patient')"
          :to="{ name: 'PatientCreate' }"
          color="primary"
        >
          <template v-slot:prepend>
            <v-icon size="small">mdi-plus</v-icon>
          </template>
          <v-list-item-title>New Patient</v-list-item-title>
        </v-list-item>
      </v-list-group>

      <!-- Billing Module -->
      <v-list-item
        v-if="hasModuleAccess('billing')"
        :to="{ name: 'Billing' }"
        color="primary"
      >
        <template v-slot:prepend>
          <v-icon>mdi-cash-register</v-icon>
        </template>
        <v-list-item-title>Billing</v-list-item-title>
      </v-list-item>

      <!-- Claims Module -->
      <v-list-item
        v-if="hasModuleAccess('claims')"
        :to="{ name: 'Claims' }"
        color="primary"
      >
        <template v-slot:prepend>
          <v-icon>mdi-file-document-multiple</v-icon>
        </template>
        <v-list-item-title>Claims</v-list-item-title>
      </v-list-item>

      <!-- Inventory Module -->
      <v-list-item
        v-if="hasModuleAccess('inventory')"
        :to="{ name: 'Inventory' }"
        color="primary"
      >
        <template v-slot:prepend>
          <v-icon>mdi-package-variant</v-icon>
        </template>
        <v-list-item-title>Inventory</v-list-item-title>
      </v-list-item>
    </v-list>

    <template v-slot:append>
      <div class="pa-2">
        <v-btn
          block
          variant="text"
          @click="$emit('update:rail', !rail)"
          :icon="rail"
        >
          <v-icon>{{ rail ? 'mdi-chevron-right' : 'mdi-chevron-left' }}</v-icon>
          <span v-if="!rail" class="ml-2">Collapse</span>
        </v-btn>
      </div>
    </template>
  </v-navigation-drawer>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useModules } from '../../composables/useModules'
import { usePermissions } from '../../composables/usePermissions'

defineProps({
  modelValue: {
    type: Boolean,
    default: true,
  },
  rail: {
    type: Boolean,
    default: false,
  },
})

defineEmits(['update:modelValue', 'update:rail'])

const route = useRoute()
const { hasModuleAccess } = useModules()
const { canView, canCreate } = usePermissions()

const currentRoute = computed(() => route.name)
</script>

<style scoped>
.v-navigation-drawer {
  border-right: 1px solid rgba(0, 0, 0, 0.12);
}
</style>

