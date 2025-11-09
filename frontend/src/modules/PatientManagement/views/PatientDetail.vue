<script setup>
import { onMounted, ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { usePatientStore } from '../stores/patientStore'
import { getStatusLabel, getStatusColor, getGenderLabel, getBloodTypeLabel } from '../../../constants/enums'
import DocumentUpload from '../components/DocumentUpload.vue'
import PatientIDCard from '../components/PatientIDCard.vue'

const router = useRouter()
const route = useRoute()
const patientStore = usePatientStore()

onMounted(async () => {
  try {
    await patientStore.fetchPatient(route.params.id)
  } catch (err) {
    console.error('Error loading patient:', err)
  }
})

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}

const calculateAge = (dob) => {
  if (!dob) return 'N/A'
  const today = new Date()
  const birthDate = new Date(dob)
  let age = today.getFullYear() - birthDate.getFullYear()
  const monthDiff = today.getMonth() - birthDate.getMonth()
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
    age--
  }
  return age
}

const handleEdit = () => {
  router.push({ name: 'PatientEdit', params: { id: route.params.id } })
}

const handleBack = () => {
  router.push({ name: 'PatientManagement' })
}

const handleDocumentUploaded = (document) => {
  console.log('Document uploaded:', document)
}

const handleDocumentDeleted = (documentId) => {
  console.log('Document deleted:', documentId)
}
</script>

<template>
  <div class="patient-detail">
    <!-- Loading State -->
    <div v-if="patientStore.loading" class="patient-detail__loading">
      <v-icon size="48" class="patient-detail__spinner">mdi-loading</v-icon>
      <p>Loading patient details...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="patientStore.error" class="patient-detail__error">
      <v-icon size="48">mdi-alert-circle</v-icon>
      <p>{{ patientStore.error }}</p>
      <button class="patient-detail__btn-back" @click="handleBack">
        <v-icon>mdi-arrow-left</v-icon>
        Back to Patients
      </button>
    </div>

    <!-- Patient Details -->
    <div v-else-if="patientStore.currentPatient" class="patient-detail__content">
      <!-- Header -->
      <div class="patient-detail__header">
        <div class="patient-detail__header-left">
          <div class="patient-detail__avatar">
            <img
              v-if="patientStore.currentPatient.passport_photo_url"
              :src="patientStore.currentPatient.passport_photo_url"
              :alt="patientStore.currentPatient.name"
              class="patient-detail__avatar-image"
            />
            <v-icon v-else size="64">mdi-account-circle</v-icon>
          </div>
          <div>
            <h1 class="patient-detail__name">{{ patientStore.currentPatient.name }}</h1>
            <p class="patient-detail__mrn">MRN: {{ patientStore.currentPatient.mrn }}</p>
            <div class="patient-detail__status" :style="{ color: getStatusColor(patientStore.currentPatient.status) }">
              <span class="patient-detail__status-dot" :style="{ backgroundColor: getStatusColor(patientStore.currentPatient.status) }"></span>
              {{ getStatusLabel(patientStore.currentPatient.status) }}
            </div>
          </div>
        </div>
        <div class="patient-detail__header-actions">
          <button class="patient-detail__btn patient-detail__btn--primary" @click="handleEdit">
            <v-icon>mdi-pencil</v-icon>
            Edit
          </button>
          <button class="patient-detail__btn patient-detail__btn--secondary" @click="handleBack">
            <v-icon>mdi-arrow-left</v-icon>
            Back
          </button>
        </div>
      </div>

      <!-- Tabs/Sections -->
      <div class="patient-detail__sections">
        <!-- Personal Information -->
        <div class="patient-detail__section">
          <h2 class="patient-detail__section-title">
            <v-icon>mdi-account</v-icon>
            Personal Information
          </h2>
          <div class="patient-detail__grid">
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Age</span>
              <span class="patient-detail__item-value">{{ calculateAge(patientStore.currentPatient.date_of_birth) }} years</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Date of Birth</span>
              <span class="patient-detail__item-value">{{ formatDate(patientStore.currentPatient.date_of_birth) }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Gender</span>
              <span class="patient-detail__item-value">{{ getGenderLabel(patientStore.currentPatient.gender) }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Blood Type</span>
              <span class="patient-detail__item-value">{{ getBloodTypeLabel(patientStore.currentPatient.blood_type) }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Email</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.email || 'N/A' }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Phone</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.phone || 'N/A' }}</span>
            </div>
          </div>
        </div>

        <!-- Address Information -->
        <div class="patient-detail__section">
          <h2 class="patient-detail__section-title">
            <v-icon>mdi-map-marker</v-icon>
            Address
          </h2>
          <div class="patient-detail__grid">
            <div class="patient-detail__item patient-detail__item--full">
              <span class="patient-detail__item-label">Street Address</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.address || 'N/A' }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">City</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.city || 'N/A' }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">State</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.state || 'N/A' }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Postal Code</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.postal_code || 'N/A' }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Country</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.country || 'N/A' }}</span>
            </div>
          </div>
        </div>

        <!-- Emergency Contact -->
        <div class="patient-detail__section">
          <h2 class="patient-detail__section-title">
            <v-icon>mdi-phone-alert</v-icon>
            Emergency Contact
          </h2>
          <div class="patient-detail__grid">
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Contact Name</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.emergency_contact_name || 'N/A' }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Contact Phone</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.emergency_contact_phone || 'N/A' }}</span>
            </div>
          </div>
        </div>

        <!-- Medical Information -->
        <div class="patient-detail__section">
          <h2 class="patient-detail__section-title">
            <v-icon>mdi-hospital-box</v-icon>
            Medical Information
          </h2>
          <div class="patient-detail__grid">
            <div class="patient-detail__item patient-detail__item--full">
              <span class="patient-detail__item-label">Allergies</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.allergies || 'None reported' }}</span>
            </div>
            <div class="patient-detail__item patient-detail__item--full">
              <span class="patient-detail__item-label">Medical History</span>
              <span class="patient-detail__item-value">{{ patientStore.currentPatient.medical_history || 'None reported' }}</span>
            </div>
          </div>
        </div>

        <!-- Registration Info -->
        <div class="patient-detail__section">
          <h2 class="patient-detail__section-title">
            <v-icon>mdi-calendar</v-icon>
            Registration Information
          </h2>
          <div class="patient-detail__grid">
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Registered On</span>
              <span class="patient-detail__item-value">{{ formatDate(patientStore.currentPatient.created_at) }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Last Updated</span>
              <span class="patient-detail__item-value">{{ formatDate(patientStore.currentPatient.updated_at) }}</span>
            </div>
            <div class="patient-detail__item">
              <span class="patient-detail__item-label">Last Visit</span>
              <span class="patient-detail__item-value">{{ formatDate(patientStore.currentPatient.last_visit) || 'Never' }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Document Upload Section -->
      <DocumentUpload
        :patient-id="patientStore.currentPatient.id"
        @uploaded="handleDocumentUploaded"
        @deleted="handleDocumentDeleted"
      />

      <!-- ID Card Section -->
      <PatientIDCard
        :patient="patientStore.currentPatient"
        :documents="patientStore.currentPatient.documents"
      />
    </div>

    <!-- Empty State -->
    <div v-else class="patient-detail__empty">
      <v-icon size="64">mdi-account-question</v-icon>
      <h3>Patient Not Found</h3>
      <p>The patient record could not be found.</p>
      <button class="patient-detail__btn-back" @click="handleBack">
        <v-icon>mdi-arrow-left</v-icon>
        Back to Patients
      </button>
    </div>
  </div>
</template>

<style scoped>
.patient-detail {
  animation: slideInUp var(--transition-base);
}

.patient-detail__loading,
.patient-detail__error,
.patient-detail__empty {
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

.patient-detail__spinner {
  animation: spin 1s linear infinite;
  color: var(--color-primary);
}

.patient-detail__error {
  color: #EF4444;
}

.patient-detail__header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 20px;
  padding: 32px;
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  margin-bottom: 32px;
}

.patient-detail__header-left {
  display: flex;
  align-items: center;
  gap: 20px;
}

.patient-detail__avatar {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background-color: var(--color-primary);
  color: var(--color-white);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  overflow: hidden;
  border: 3px solid var(--color-white);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.patient-detail__avatar-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.patient-detail__name {
  font-size: 28px;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0;
}

.patient-detail__mrn {
  font-size: 14px;
  color: var(--color-text-secondary);
  margin: 4px 0 8px 0;
}

.patient-detail__status {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
}

.patient-detail__status-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
}

.patient-detail__header-actions {
  display: flex;
  gap: 12px;
}

.patient-detail__btn {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  border: 1px solid var(--color-border);
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-fast);
}

.patient-detail__btn--primary {
  background-color: var(--color-primary);
  color: var(--color-white);
  border-color: var(--color-primary);
}

.patient-detail__btn--primary:hover {
  background-color: var(--color-primary-light);
}

.patient-detail__btn--secondary {
  background-color: var(--color-light-gray);
  color: var(--color-text-primary);
}

.patient-detail__btn--secondary:hover {
  background-color: var(--color-gray);
}

.patient-detail__btn-back {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  background-color: var(--color-light-gray);
  border: 1px solid var(--color-border);
  border-radius: 8px;
  color: var(--color-text-primary);
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-fast);
  margin-top: 8px;
}

.patient-detail__btn-back:hover {
  background-color: var(--color-gray);
}

.patient-detail__sections {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.patient-detail__section {
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  padding: 24px;
  transition: all var(--transition-base);
}

.patient-detail__section:hover {
  border-color: var(--color-primary);
  box-shadow: 0 2px 8px rgba(37, 95, 66, 0.05);
}

.patient-detail__section-title {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 16px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0 0 20px 0;
  padding-bottom: 16px;
  border-bottom: 2px solid var(--color-primary);
}

.patient-detail__grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
}

.patient-detail__item {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.patient-detail__item--full {
  grid-column: 1 / -1;
}

.patient-detail__item-label {
  font-size: 12px;
  color: var(--color-text-secondary);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.patient-detail__item-value {
  font-size: 14px;
  color: var(--color-text-primary);
  font-weight: 500;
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
  .patient-detail__header {
    flex-direction: column;
  }

  .patient-detail__header-actions {
    width: 100%;
    flex-direction: column;
  }

  .patient-detail__btn {
    width: 100%;
    justify-content: center;
  }

  .patient-detail__grid {
    grid-template-columns: 1fr;
  }
}
</style>

