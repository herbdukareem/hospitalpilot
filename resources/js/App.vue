<template>
  <v-app>
    <!-- Navigation Drawer -->
    <v-navigation-drawer
      v-model="drawer"
      app
      clipped
      :width="280"
      class="tw-border-r"
    >
      <v-list nav dense>
        <v-list-item
          prepend-icon="mdi-view-dashboard"
          title="Dashboard"
          to="/dashboard"
        />
        
        <v-divider class="tw-my-2" />
        
        <!-- Patient Management -->
        <v-list-group value="patients">
          <template v-slot:activator="{ props }">
            <v-list-item
              v-bind="props"
              prepend-icon="mdi-account-multiple"
              title="Patient Management"
            />
          </template>
          <v-list-item
            prepend-icon="mdi-account-plus"
            title="Register Patient"
            to="/patients/create"
          />
          <v-list-item
            prepend-icon="mdi-account-search"
            title="Search Patients"
            to="/patients"
          />
        </v-list-group>

        <!-- Clinical -->
        <v-list-group value="clinical">
          <template v-slot:activator="{ props }">
            <v-list-item
              v-bind="props"
              prepend-icon="mdi-stethoscope"
              title="Clinical"
            />
          </template>
          <v-list-item
            prepend-icon="mdi-clipboard-list"
            title="Triage Queue"
            to="/triage"
          />
          <v-list-item
            prepend-icon="mdi-doctor"
            title="Consultations"
            to="/encounters"
          />
        </v-list-group>

        <!-- Pharmacy -->
        <v-list-group value="pharmacy">
          <template v-slot:activator="{ props }">
            <v-list-item
              v-bind="props"
              prepend-icon="mdi-pill"
              title="Pharmacy"
            />
          </template>
          <v-list-item
            prepend-icon="mdi-clipboard-check"
            title="Dispensing Queue"
            to="/pharmacy/queue"
          />
          <v-list-item
            prepend-icon="mdi-package-variant"
            title="Stock Management"
            to="/pharmacy/stock"
          />
        </v-list-group>

        <!-- Laboratory -->
        <v-list-group value="laboratory">
          <template v-slot:activator="{ props }">
            <v-list-item
              v-bind="props"
              prepend-icon="mdi-test-tube"
              title="Laboratory"
            />
          </template>
          <v-list-item
            prepend-icon="mdi-clipboard-text"
            title="Lab Orders"
            to="/lab/orders"
          />
          <v-list-item
            prepend-icon="mdi-file-document"
            title="Results Entry"
            to="/lab/results"
          />
        </v-list-group>

        <!-- Billing -->
        <v-list-group value="billing">
          <template v-slot:activator="{ props }">
            <v-list-item
              v-bind="props"
              prepend-icon="mdi-currency-usd"
              title="Billing"
            />
          </template>
          <v-list-item
            prepend-icon="mdi-receipt"
            title="Invoices"
            to="/billing/invoices"
          />
          <v-list-item
            prepend-icon="mdi-credit-card"
            title="Payments"
            to="/billing/payments"
          />
        </v-list-group>

        <!-- Claims -->
        <v-list-group value="claims">
          <template v-slot:activator="{ props }">
            <v-list-item
              v-bind="props"
              prepend-icon="mdi-file-check"
              title="Claims"
            />
          </template>
          <v-list-item
            prepend-icon="mdi-clipboard-list-outline"
            title="Claims Worklist"
            to="/claims"
          />
          <v-list-item
            prepend-icon="mdi-account-check"
            title="Review Claims"
            to="/claims/review"
          />
        </v-list-group>

        <v-divider class="tw-my-2" />

        <!-- Reports -->
        <v-list-item
          prepend-icon="mdi-chart-bar"
          title="Reports"
          to="/reports"
        />

        <!-- Administration -->
        <v-list-group value="admin">
          <template v-slot:activator="{ props }">
            <v-list-item
              v-bind="props"
              prepend-icon="mdi-cog"
              title="Administration"
            />
          </template>
          <v-list-item
            prepend-icon="mdi-account-group"
            title="Users & Roles"
            to="/admin/users"
          />
          <v-list-item
            prepend-icon="mdi-hospital-building"
            title="Facilities"
            to="/admin/facilities"
          />
          <v-list-item
            prepend-icon="mdi-format-list-bulleted"
            title="Services"
            to="/admin/services"
          />
        </v-list-group>
      </v-list>
    </v-navigation-drawer>

    <!-- App Bar -->
    <v-app-bar app clipped-left color="primary" dark>
      <v-app-bar-nav-icon @click="drawer = !drawer" />
      
      <v-toolbar-title class="tw-font-bold">
        🏥 HospitalPilot
      </v-toolbar-title>

      <v-spacer />

      <!-- User Menu -->
      <v-menu>
        <template v-slot:activator="{ props }">
          <v-btn
            v-bind="props"
            icon="mdi-account-circle"
            size="large"
          />
        </template>
        <v-list>
          <v-list-item>
            <v-list-item-title>{{ user?.name || 'User' }}</v-list-item-title>
            <v-list-item-subtitle>{{ user?.email || 'user@example.com' }}</v-list-item-subtitle>
          </v-list-item>
          <v-divider />
          <v-list-item @click="logout">
            <v-list-item-title>Logout</v-list-item-title>
          </v-list-item>
        </v-list>
      </v-menu>
    </v-app-bar>

    <!-- Main Content -->
    <v-main>
      <v-container fluid class="tw-p-6">
        <router-view />
      </v-container>
    </v-main>

    <!-- Footer -->
    <v-footer app class="tw-bg-gray-100 tw-text-center tw-py-4">
      <span class="tw-text-sm tw-text-gray-600">
        © 2025 HospitalPilot - Hospital Management System
      </span>
    </v-footer>
  </v-app>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useAuthStore } from '@/stores/auth';

const drawer = ref(true);
const authStore = useAuthStore();

const user = computed(() => authStore.user);

const logout = () => {
  authStore.logout();
};
</script>

<style scoped>
/* Custom styles can be added here */
</style>
