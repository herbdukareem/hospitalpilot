<template>
  <div>
    <!-- Page Header -->
    <div class="tw-mb-6">
      <h1 class="tw-text-3xl tw-font-bold tw-text-gray-900">Dashboard</h1>
      <p class="tw-text-gray-600 tw-mt-2">Welcome to HospitalPilot - Your Hospital Management System</p>
    </div>

    <!-- Stats Cards -->
    <v-row class="tw-mb-6">
      <v-col cols="12" sm="6" md="3">
        <v-card class="tw-h-full">
          <v-card-text>
            <div class="tw-flex tw-items-center tw-justify-between">
              <div>
                <p class="tw-text-sm tw-text-gray-600">Today's Patients</p>
                <p class="tw-text-2xl tw-font-bold tw-text-blue-600">{{ stats.todayPatients }}</p>
              </div>
              <v-icon size="40" color="blue">mdi-account-multiple</v-icon>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" md="3">
        <v-card class="tw-h-full">
          <v-card-text>
            <div class="tw-flex tw-items-center tw-justify-between">
              <div>
                <p class="tw-text-sm tw-text-gray-600">Pending Consultations</p>
                <p class="tw-text-2xl tw-font-bold tw-text-orange-600">{{ stats.pendingConsultations }}</p>
              </div>
              <v-icon size="40" color="orange">mdi-stethoscope</v-icon>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" md="3">
        <v-card class="tw-h-full">
          <v-card-text>
            <div class="tw-flex tw-items-center tw-justify-between">
              <div>
                <p class="tw-text-sm tw-text-gray-600">Lab Orders</p>
                <p class="tw-text-2xl tw-font-bold tw-text-green-600">{{ stats.labOrders }}</p>
              </div>
              <v-icon size="40" color="green">mdi-test-tube</v-icon>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" md="3">
        <v-card class="tw-h-full">
          <v-card-text>
            <div class="tw-flex tw-items-center tw-justify-between">
              <div>
                <p class="tw-text-sm tw-text-gray-600">Revenue Today</p>
                <p class="tw-text-2xl tw-font-bold tw-text-purple-600">₦{{ stats.revenueToday.toLocaleString() }}</p>
              </div>
              <v-icon size="40" color="purple">mdi-currency-usd</v-icon>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <!-- Quick Actions -->
    <v-row class="tw-mb-6">
      <v-col cols="12">
        <v-card>
          <v-card-title>Quick Actions</v-card-title>
          <v-card-text>
            <v-row>
              <v-col cols="12" sm="6" md="3">
                <v-btn
                  block
                  color="primary"
                  size="large"
                  prepend-icon="mdi-account-plus"
                  to="/patients/create"
                >
                  Register Patient
                </v-btn>
              </v-col>
              <v-col cols="12" sm="6" md="3">
                <v-btn
                  block
                  color="secondary"
                  size="large"
                  prepend-icon="mdi-clipboard-list"
                  to="/triage"
                >
                  Triage Queue
                </v-btn>
              </v-col>
              <v-col cols="12" sm="6" md="3">
                <v-btn
                  block
                  color="success"
                  size="large"
                  prepend-icon="mdi-pill"
                  to="/pharmacy/queue"
                >
                  Pharmacy Queue
                </v-btn>
              </v-col>
              <v-col cols="12" sm="6" md="3">
                <v-btn
                  block
                  color="info"
                  size="large"
                  prepend-icon="mdi-test-tube"
                  to="/lab/orders"
                >
                  Lab Orders
                </v-btn>
              </v-col>
            </v-row>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <!-- Recent Activity & Alerts -->
    <v-row>
      <v-col cols="12" md="8">
        <v-card>
          <v-card-title>Recent Activity</v-card-title>
          <v-card-text>
            <v-list>
              <v-list-item
                v-for="activity in recentActivity"
                :key="activity.id"
                :prepend-icon="activity.icon"
              >
                <v-list-item-title>{{ activity.title }}</v-list-item-title>
                <v-list-item-subtitle>{{ activity.description }}</v-list-item-subtitle>
                <template v-slot:append>
                  <span class="tw-text-sm tw-text-gray-500">{{ activity.time }}</span>
                </template>
              </v-list-item>
            </v-list>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="4">
        <v-card>
          <v-card-title>System Alerts</v-card-title>
          <v-card-text>
            <v-alert
              v-for="alert in alerts"
              :key="alert.id"
              :type="alert.type"
              :icon="alert.icon"
              class="tw-mb-3"
              density="compact"
            >
              {{ alert.message }}
            </v-alert>
            
            <div v-if="!alerts.length" class="tw-text-center tw-text-gray-500 tw-py-4">
              No alerts at this time
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();

// Reactive data
const stats = ref({
  todayPatients: 45,
  pendingConsultations: 12,
  labOrders: 8,
  revenueToday: 125000
});

const recentActivity = ref([
  {
    id: 1,
    icon: 'mdi-account-plus',
    title: 'New Patient Registered',
    description: 'John Doe (MRN: HP001234) registered by Reception',
    time: '5 min ago'
  },
  {
    id: 2,
    icon: 'mdi-stethoscope',
    title: 'Consultation Completed',
    description: 'Dr. Smith completed consultation for Jane Smith',
    time: '15 min ago'
  },
  {
    id: 3,
    icon: 'mdi-pill',
    title: 'Medication Dispensed',
    description: 'Paracetamol 500mg dispensed to patient HP001230',
    time: '30 min ago'
  },
  {
    id: 4,
    icon: 'mdi-test-tube',
    title: 'Lab Result Available',
    description: 'Blood test results ready for patient HP001225',
    time: '1 hour ago'
  }
]);

const alerts = ref([
  {
    id: 1,
    type: 'warning',
    icon: 'mdi-alert',
    message: 'Low stock alert: Paracetamol 500mg (5 units remaining)'
  },
  {
    id: 2,
    type: 'info',
    icon: 'mdi-information',
    message: 'System maintenance scheduled for tonight at 11 PM'
  }
]);

// Methods
const loadDashboardData = async () => {
  try {
    // TODO: Implement API calls to fetch real dashboard data
    // const response = await axios.get('/api/dashboard');
    // stats.value = response.data.stats;
    // recentActivity.value = response.data.recentActivity;
    // alerts.value = response.data.alerts;
  } catch (error) {
    console.error('Failed to load dashboard data:', error);
  }
};

onMounted(() => {
  loadDashboardData();
});
</script>
