<template>
  <div class="patient-verification">
    <div class="patient-verification__container">
      <!-- Header -->
      <div class="patient-verification__header">
        <v-icon size="48" color="#2563EB">mdi-shield-check</v-icon>
        <h1 class="patient-verification__title">Patient Verification</h1>
        <p class="patient-verification__subtitle">Verify patient identity using QR code</p>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="patient-verification__loading">
        <v-progress-circular indeterminate color="#2563EB" size="64"></v-progress-circular>
        <p class="patient-verification__loading-text">Verifying patient information...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="patient-verification__error">
        <v-icon size="64" color="#EF4444">mdi-alert-circle</v-icon>
        <h2 class="patient-verification__error-title">Verification Failed</h2>
        <p class="patient-verification__error-message">{{ error }}</p>
        <v-btn color="#2563EB" variant="flat" @click="$router.push('/')">
          Return to Home
        </v-btn>
      </div>

      <!-- Success State - Patient Information -->
      <div v-else-if="patient" class="patient-verification__content">
        <!-- Verification Success Badge -->
        <div class="patient-verification__success-badge">
          <v-icon size="32" color="#10B981">mdi-check-circle</v-icon>
          <span>Verified Patient</span>
        </div>

        <!-- Patient Card -->
        <div class="patient-verification__card">
          <!-- Patient Photo -->
          <div class="patient-verification__photo-section">
            <div v-if="patient.passport_photo_url" class="patient-verification__photo">
              <img :src="patient.passport_photo_url" :alt="patient.name" />
            </div>
            <div v-else class="patient-verification__photo-placeholder">
              <v-icon size="80" color="#9CA3AF">mdi-account-circle</v-icon>
            </div>
          </div>

          <!-- Patient Information -->
          <div class="patient-verification__info">
            <h2 class="patient-verification__name">{{ patient.name }}</h2>
            
            <div class="patient-verification__details">
              <div class="patient-verification__detail-row">
                <span class="patient-verification__detail-label">
                  <v-icon size="18" color="#6B7280">mdi-identifier</v-icon>
                  MRN:
                </span>
                <span class="patient-verification__detail-value">{{ patient.mrn }}</span>
              </div>

              <div class="patient-verification__detail-row">
                <span class="patient-verification__detail-label">
                  <v-icon size="18" color="#6B7280">mdi-calendar</v-icon>
                  Date of Birth:
                </span>
                <span class="patient-verification__detail-value">{{ formatDate(patient.date_of_birth) }}</span>
              </div>

              <div class="patient-verification__detail-row">
                <span class="patient-verification__detail-label">
                  <v-icon size="18" color="#6B7280">mdi-human-male-female</v-icon>
                  Gender:
                </span>
                <span class="patient-verification__detail-value">{{ getGenderLabel(patient.gender) }}</span>
              </div>

              <div class="patient-verification__detail-row">
                <span class="patient-verification__detail-label">
                  <v-icon size="18" color="#6B7280">mdi-water</v-icon>
                  Blood Type:
                </span>
                <span class="patient-verification__detail-value">{{ getBloodTypeLabel(patient.blood_type) }}</span>
              </div>

              <div class="patient-verification__detail-row">
                <span class="patient-verification__detail-label">
                  <v-icon size="18" color="#6B7280">mdi-information</v-icon>
                  Status:
                </span>
                <span 
                  class="patient-verification__status-badge"
                  :style="{ backgroundColor: getStatusColor(patient.status) }"
                >
                  {{ getStatusLabel(patient.status) }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Verification Info -->
        <div class="patient-verification__footer">
          <v-icon size="16" color="#6B7280">mdi-information-outline</v-icon>
          <p class="patient-verification__footer-text">
            This information has been verified and is accurate as of {{ new Date().toLocaleDateString() }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getGenderLabel, getBloodTypeLabel, getStatusLabel, getStatusColor } from '../../../constants/enums'

const route = useRoute()
const router = useRouter()

const loading = ref(true)
const error = ref(null)
const patient = ref(null)

// Format date helper
const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}

// Verify patient
const verifyPatient = async () => {
  try {
    loading.value = true
    error.value = null

    const code = route.params.code

    if (!code) {
      throw new Error('No verification code provided')
    }

    const response = await fetch(`/api/verify-patient/${encodeURIComponent(code)}`, {
      headers: {
        'Accept': 'application/json',
      },
    })

    const data = await response.json()

    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Verification failed')
    }

    patient.value = data.data
  } catch (err) {
    console.error('Verification error:', err)
    error.value = err.message || 'Invalid or expired verification code. Please try again.'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  verifyPatient()
})
</script>

<style scoped>
.patient-verification {
  min-height: 100vh;
  background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
  padding: 40px 20px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.patient-verification__container {
  max-width: 600px;
  width: 100%;
}

.patient-verification__header {
  text-align: center;
  margin-bottom: 32px;
}

.patient-verification__title {
  font-size: 32px;
  font-weight: 700;
  color: #1F2937;
  margin: 16px 0 8px 0;
}

.patient-verification__subtitle {
  font-size: 16px;
  color: #6B7280;
  margin: 0;
}

.patient-verification__loading {
  background: white;
  border-radius: 16px;
  padding: 60px 40px;
  text-align: center;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.patient-verification__loading-text {
  margin-top: 24px;
  font-size: 16px;
  color: #6B7280;
}

.patient-verification__error {
  background: white;
  border-radius: 16px;
  padding: 60px 40px;
  text-align: center;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.patient-verification__error-title {
  font-size: 24px;
  font-weight: 700;
  color: #1F2937;
  margin: 16px 0 8px 0;
}

.patient-verification__error-message {
  font-size: 16px;
  color: #6B7280;
  margin: 0 0 24px 0;
}

.patient-verification__content {
  background: white;
  border-radius: 16px;
  padding: 40px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.patient-verification__success-badge {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 12px 24px;
  background: #D1FAE5;
  border: 2px solid #10B981;
  border-radius: 8px;
  margin-bottom: 32px;
  font-size: 16px;
  font-weight: 600;
  color: #065F46;
}

.patient-verification__card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 24px;
}

.patient-verification__photo-section {
  display: flex;
  justify-content: center;
}

.patient-verification__photo {
  width: 160px;
  height: 200px;
  border-radius: 12px;
  overflow: hidden;
  border: 3px solid #E5E7EB;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.patient-verification__photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.patient-verification__photo-placeholder {
  width: 160px;
  height: 200px;
  border-radius: 12px;
  border: 3px solid #E5E7EB;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #F9FAFB;
}

.patient-verification__info {
  width: 100%;
}

.patient-verification__name {
  font-size: 28px;
  font-weight: 700;
  color: #111827;
  text-align: center;
  margin: 0 0 24px 0;
}

.patient-verification__details {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.patient-verification__detail-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  background: #F9FAFB;
  border-radius: 8px;
  border: 1px solid #E5E7EB;
}

.patient-verification__detail-label {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  font-weight: 600;
  color: #6B7280;
}

.patient-verification__detail-value {
  font-size: 14px;
  font-weight: 600;
  color: #1F2937;
}

.patient-verification__status-badge {
  padding: 4px 12px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 700;
  color: white;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.patient-verification__footer {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  margin-top: 32px;
  padding-top: 24px;
  border-top: 1px solid #E5E7EB;
}

.patient-verification__footer-text {
  font-size: 14px;
  color: #6B7280;
  margin: 0;
}

/* Responsive */
@media (max-width: 768px) {
  .patient-verification {
    padding: 20px 16px;
  }

  .patient-verification__content {
    padding: 24px;
  }

  .patient-verification__title {
    font-size: 24px;
  }

  .patient-verification__name {
    font-size: 22px;
  }

  .patient-verification__photo,
  .patient-verification__photo-placeholder {
    width: 120px;
    height: 150px;
  }
}
</style>

