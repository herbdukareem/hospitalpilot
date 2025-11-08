<template>
  <div class="patient-list">
    <!-- Header -->
    <div class="patient-list__header">
      <div>
        <h1 class="patient-list__title">Patient Management</h1>
        <p class="patient-list__subtitle">Manage and view all patient records</p>
      </div>
      <button class="patient-list__btn-new" @click="handleNewPatient">
        <v-icon>mdi-plus</v-icon>
        New Patient
      </button>
    </div>

    <!-- Search and Filters -->
    <PatientSearchBar />

    <!-- Loading State -->
    <div v-if="patientStore.loading" class="patient-list__loading">
      <div class="patient-list__spinner">
        <v-icon size="48" class="patient-list__spinner-icon">mdi-loading</v-icon>
      </div>
      <p>Loading patients...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="patientStore.error" class="patient-list__error">
      <v-icon size="48">mdi-alert-circle</v-icon>
      <p>{{ patientStore.error }}</p>
      <button class="patient-list__btn-retry" @click="handleRetry">
        <v-icon>mdi-refresh</v-icon>
        Retry
      </button>
    </div>

    <!-- Empty State -->
    <div v-else-if="patientStore.filteredPatients.length === 0" class="patient-list__empty">
      <v-icon size="64">mdi-account-multiple-outline</v-icon>
      <h3>No Patients Found</h3>
      <p>{{ patientStore.searchQuery ? 'Try adjusting your search criteria' : 'Create a new patient to get started' }}</p>
      <button v-if="!patientStore.searchQuery" class="patient-list__btn-new" @click="handleNewPatient">
        <v-icon>mdi-plus</v-icon>
        Register First Patient
      </button>
    </div>

    <!-- Patients Grid -->
    <div v-else class="patient-list__grid">
      <PatientCard
        v-for="patient in patientStore.filteredPatients"
        :key="patient.id"
        :patient="patient"
        @view="handleViewPatient(patient)"
        @edit="handleEditPatient(patient)"
        @delete="handleDeletePatient(patient)"
      />
    </div>

    <!-- Stats Footer -->
    <div v-if="patientStore.filteredPatients.length > 0" class="patient-list__footer">
      <div class="patient-list__stat">
        <span class="patient-list__stat-label">Total Patients:</span>
        <span class="patient-list__stat-value">{{ patientStore.patientCount }}</span>
      </div>
      <div class="patient-list__stat">
        <span class="patient-list__stat-label">Showing:</span>
        <span class="patient-list__stat-value">{{ patientStore.filteredPatients.length }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { usePatientStore } from '../stores/patientStore'
import PatientSearchBar from '../components/PatientSearchBar.vue'
import PatientCard from '../components/PatientCard.vue'

const router = useRouter()
const patientStore = usePatientStore()

onMounted(() => {
  patientStore.fetchPatients()
})

const handleNewPatient = () => {
  router.push({ name: 'PatientCreate' })
}

const handleViewPatient = (patient) => {
  router.push({ name: 'PatientDetail', params: { id: patient.id } })
}

const handleEditPatient = (patient) => {
  router.push({ name: 'PatientEdit', params: { id: patient.id } })
}

const handleDeletePatient = async (patient) => {
  if (confirm(`Are you sure you want to delete ${patient.name}?`)) {
    try {
      await patientStore.deletePatient(patient.id)
    } catch (err) {
      console.error('Error deleting patient:', err)
    }
  }
}

const handleRetry = () => {
  patientStore.fetchPatients()
}
</script>

<style scoped>
.patient-list {
  animation: slideInUp var(--transition-base);
}

.patient-list__header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 32px;
  gap: 20px;
}

.patient-list__title {
  font-size: 32px;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 8px 0;
}

.patient-list__subtitle {
  font-size: 14px;
  color: var(--color-text-secondary);
  margin: 0;
}

.patient-list__btn-new {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
  background-color: var(--color-primary);
  color: var(--color-white);
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-fast);
  white-space: nowrap;
}

.patient-list__btn-new:hover {
  background-color: var(--color-primary-light);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.2);
}

.patient-list__loading,
.patient-list__error,
.patient-list__empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 16px;
  padding: 60px 20px;
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  text-align: center;
  color: var(--color-text-secondary);
}

.patient-list__spinner {
  display: flex;
  align-items: center;
  justify-content: center;
}

.patient-list__spinner-icon {
  animation: spin 1s linear infinite;
  color: var(--color-primary);
}

.patient-list__error {
  color: #EF4444;
}

.patient-list__empty h3 {
  font-size: 18px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0;
}

.patient-list__empty p {
  font-size: 14px;
  color: var(--color-text-secondary);
  margin: 0;
}

.patient-list__btn-retry {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  background-color: var(--color-primary);
  color: var(--color-white);
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-fast);
  margin-top: 8px;
}

.patient-list__btn-retry:hover {
  background-color: var(--color-primary-light);
}

.patient-list__grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 20px;
  margin-bottom: 32px;
}

.patient-list__footer {
  display: flex;
  justify-content: center;
  gap: 40px;
  padding: 20px;
  background-color: var(--color-off-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  text-align: center;
}

.patient-list__stat {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.patient-list__stat-label {
  font-size: 12px;
  color: var(--color-text-secondary);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.patient-list__stat-value {
  font-size: 24px;
  font-weight: 700;
  color: var(--color-primary);
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

@media (max-width: 768px) {
  .patient-list__header {
    flex-direction: column;
  }

  .patient-list__btn-new {
    width: 100%;
  }

  .patient-list__grid {
    grid-template-columns: 1fr;
  }

  .patient-list__footer {
    flex-direction: column;
    gap: 20px;
  }
}
</style>
