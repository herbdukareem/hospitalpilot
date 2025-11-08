<script setup>
import { ref, computed } from 'vue'
import { getStatusLabel, getStatusColor, GENDER_LABELS, BLOOD_TYPE_LABELS } from '../../../constants/enums'
import QRCode from 'qrcode'

const props = defineProps({
  patient: {
    type: Object,
    required: true,
  },
  documents: {
    type: Object,
    default: () => ({
      passport: null,
      id_card: null,
    }),
  },
})

const showPrintPreview = ref(false)
const qrCodeUrl = ref('')

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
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

const generateQRCode = async () => {
  try {
    const qrData = JSON.stringify({
      mrn: props.patient.mrn,
      name: props.patient.name,
      dob: props.patient.date_of_birth,
      status: props.patient.status,
    })
    qrCodeUrl.value = await QRCode.toDataURL(qrData, {
      errorCorrectionLevel: 'H',
      type: 'image/png',
      quality: 0.95,
      margin: 1,
      width: 200,
    })
  } catch (error) {
    console.error('Error generating QR code:', error)
  }
}

const handlePrint = () => {
  window.print()
}

const togglePrintPreview = async () => {
  showPrintPreview.value = !showPrintPreview.value
  if (showPrintPreview.value && !qrCodeUrl.value) {
    await generateQRCode()
  }
}
</script>

<template>
  <div class="id-card-container">
    <!-- Print Preview Toggle -->
    <div class="id-card__actions">
      <button class="id-card__btn id-card__btn--primary" @click="togglePrintPreview">
        <v-icon size="18">mdi-eye</v-icon>
        {{ showPrintPreview ? 'Hide Preview' : 'Show Preview' }}
      </button>
      <button class="id-card__btn id-card__btn--secondary" @click="handlePrint">
        <v-icon size="18">mdi-printer</v-icon>
        Print ID Card
      </button>
    </div>

    <!-- Print Preview -->
    <div v-if="showPrintPreview" class="id-card__preview-container">
      <!-- Front of Card -->
      <div class="id-card-front">
        <!-- Decorative Elements -->
        <div class="id-card-front__decorative id-card-front__decorative--top-left"></div>
        <div class="id-card-front__decorative id-card-front__decorative--top-right"></div>
        <div class="id-card-front__decorative id-card-front__decorative--bottom-right"></div>

        <!-- Header with Logo -->
        <div class="id-card-front__header">
          <div class="id-card-front__logo">
            <v-icon size="28">mdi-hospital-box</v-icon>
          </div>
          <div class="id-card-front__hospital-name">Hospital Pilot</div>
        </div>

        <!-- Main Content Grid -->
        <div class="id-card-front__content">
          <!-- Left Side: Photo -->
          <div class="id-card-front__photo-section">
            <div v-if="documents?.id_card" class="id-card-front__photo">
              <img :src="documents.id_card" :alt="patient.name" />
            </div>
            <div v-else class="id-card-front__photo-placeholder">
              <v-icon size="56">mdi-account-circle</v-icon>
            </div>
          </div>

          <!-- Right Side: Info and QR -->
          <div class="id-card-front__info-section">
            <!-- Patient Name -->
            <div class="id-card-front__name">{{ patient.name }}</div>

            <!-- Patient Details -->
            <div class="id-card-front__details">
              <div class="id-card-front__detail-row">
                <span class="id-card-front__detail-label">MRN:</span>
                <span class="id-card-front__detail-value">{{ patient.mrn }}</span>
              </div>
              <div class="id-card-front__detail-row">
                <span class="id-card-front__detail-label">DOB:</span>
                <span class="id-card-front__detail-value">{{ formatDate(patient.date_of_birth) }}</span>
              </div>
              <div class="id-card-front__detail-row">
                <span class="id-card-front__detail-label">Gender:</span>
                <span class="id-card-front__detail-value">{{ GENDER_LABELS[patient.gender] || 'N/A' }}</span>
              </div>
              <div class="id-card-front__detail-row">
                <span class="id-card-front__detail-label">Blood:</span>
                <span class="id-card-front__detail-value">{{ BLOOD_TYPE_LABELS[patient.blood_type] || 'N/A' }}</span>
              </div>
            </div>

            <!-- QR Code -->
            <div class="id-card-front__qr-section">
              <img v-if="qrCodeUrl" :src="qrCodeUrl" :alt="'QR Code'" class="id-card-front__qr" />
              <div v-else class="id-card-front__qr-placeholder">
                <v-icon size="32">mdi-qrcode</v-icon>
              </div>
            </div>
          </div>
        </div>

        <!-- Status Badge -->
        <div class="id-card-front__status-badge" :style="{ backgroundColor: getStatusColor(patient.status) }">
          {{ getStatusLabel(patient.status) }}
        </div>

        <!-- Footer -->
        <div class="id-card-front__footer">
          <div class="id-card-front__footer-item">
            <span class="id-card-front__footer-label">Phone:</span>
            <span class="id-card-front__footer-value">{{ patient.phone || 'N/A' }}</span>
          </div>
          <div class="id-card-front__footer-item">
            <span class="id-card-front__footer-label">Email:</span>
            <span class="id-card-front__footer-value">{{ patient.email || 'N/A' }}</span>
          </div>
        </div>
      </div>

      <!-- Back of Card -->
      <div class="id-card-back">
        <!-- Decorative Elements -->
        <div class="id-card-back__decorative id-card-back__decorative--top-left"></div>
        <div class="id-card-back__decorative id-card-back__decorative--bottom-right"></div>

        <!-- Header -->
        <div class="id-card-back__header">
          <v-icon size="24">mdi-alert-circle</v-icon>
          <h3>Emergency Contact</h3>
        </div>

        <!-- Emergency Contact Info -->
        <div class="id-card-back__content">
          <div class="id-card-back__info-block">
            <div class="id-card-back__info-row">
              <span class="id-card-back__label">Name:</span>
              <span class="id-card-back__value">{{ patient.emergency_contact_name || 'N/A' }}</span>
            </div>
            <div class="id-card-back__info-row">
              <span class="id-card-back__label">Phone:</span>
              <span class="id-card-back__value">{{ patient.emergency_contact_phone || 'N/A' }}</span>
            </div>
            <div class="id-card-back__info-row">
              <span class="id-card-back__label">Relationship:</span>
              <span class="id-card-back__value">{{ patient.emergency_contact_relationship || 'N/A' }}</span>
            </div>
          </div>

          <!-- Medical Info -->
          <div class="id-card-back__divider"></div>

          <div class="id-card-back__info-block">
            <h4 class="id-card-back__section-title">Medical Information</h4>
            <div class="id-card-back__info-row">
              <span class="id-card-back__label">Allergies:</span>
              <span class="id-card-back__value">{{ patient.allergies || 'None' }}</span>
            </div>
            <div class="id-card-back__info-row">
              <span class="id-card-back__label">Medical History:</span>
              <span class="id-card-back__value">{{ patient.medical_history || 'None' }}</span>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="id-card-back__footer">
          <div class="id-card-back__footer-item">
            <span>Issued: {{ formatDate(patient.created_at) }}</span>
          </div>
          <div class="id-card-back__footer-item">
            <span>Valid: Until Revoked</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.id-card-container {
  margin-top: 24px;
}

.id-card__actions {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
}

.id-card__btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 10px 16px;
  border: 1px solid var(--color-border);
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all var(--transition-base);
  background-color: var(--color-white);
  color: var(--color-text-primary);
}

.id-card__btn:hover {
  border-color: var(--color-primary);
  box-shadow: 0 2px 8px rgba(37, 95, 66, 0.1);
}

.id-card__btn--primary {
  background-color: var(--color-primary);
  color: var(--color-white);
  border-color: var(--color-primary);
}

.id-card__btn--primary:hover {
  background-color: #1e4d35;
  box-shadow: 0 2px 8px rgba(37, 95, 66, 0.2);
}

.id-card__btn--secondary {
  background-color: #F3F4F6;
  border-color: var(--color-border);
}

.id-card__btn--secondary:hover {
  background-color: #E5E7EB;
}

.id-card__preview-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
  gap: 32px;
  margin-top: 20px;
  padding: 20px;
  background-color: #F9FAFB;
  border-radius: 12px;
}

/* ===== FRONT OF CARD ===== */
.id-card-front {
  position: relative;
  width: 100%;
  aspect-ratio: 1.586 / 1;
  background: linear-gradient(135deg, #255F42 0%, #1e4d35 100%);
  border-radius: 16px;
  padding: 24px;
  color: white;
  box-shadow: 0 12px 32px rgba(37, 95, 66, 0.25);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.id-card-front__decorative {
  position: absolute;
  opacity: 0.1;
  pointer-events: none;
}

.id-card-front__decorative--top-left {
  top: -20px;
  left: -20px;
  width: 120px;
  height: 120px;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
  border-radius: 50%;
}

.id-card-front__decorative--top-right {
  top: 10px;
  right: 20px;
  width: 80px;
  height: 80px;
  background: radial-gradient(circle, rgba(16, 185, 129, 0.3) 0%, transparent 70%);
  border-radius: 50%;
}

.id-card-front__decorative--bottom-right {
  bottom: -30px;
  right: -30px;
  width: 150px;
  height: 150px;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
  border-radius: 50%;
}

.id-card-front__header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 16px;
  padding-bottom: 12px;
  border-bottom: 2px solid rgba(255, 255, 255, 0.2);
}

.id-card-front__logo {
  width: 40px;
  height: 40px;
  background-color: rgba(16, 185, 129, 0.3);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.id-card-front__hospital-name {
  font-size: 16px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.id-card-front__content {
  display: grid;
  grid-template-columns: 100px 1fr;
  gap: 16px;
  flex: 1;
  margin-bottom: 12px;
}

.id-card-front__photo-section {
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

.id-card-front__photo {
  width: 100px;
  height: 120px;
  border-radius: 8px;
  overflow: hidden;
  border: 3px solid rgba(255, 255, 255, 0.4);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.id-card-front__photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.id-card-front__photo-placeholder {
  width: 100px;
  height: 120px;
  border-radius: 8px;
  border: 3px solid rgba(255, 255, 255, 0.4);
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: rgba(255, 255, 255, 0.1);
}

.id-card-front__info-section {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.id-card-front__name {
  font-size: 16px;
  font-weight: 700;
  line-height: 1.2;
  margin-bottom: 4px;
}

.id-card-front__details {
  display: flex;
  flex-direction: column;
  gap: 4px;
  font-size: 11px;
}

.id-card-front__detail-row {
  display: flex;
  justify-content: space-between;
  gap: 8px;
}

.id-card-front__detail-label {
  font-weight: 600;
  opacity: 0.85;
  min-width: 45px;
}

.id-card-front__detail-value {
  flex: 1;
  text-align: right;
  opacity: 0.95;
}

.id-card-front__qr-section {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 8px;
  padding: 8px;
  background-color: rgba(255, 255, 255, 0.1);
  border-radius: 8px;
}

.id-card-front__qr {
  width: 80px;
  height: 80px;
  background-color: white;
  padding: 4px;
  border-radius: 4px;
}

.id-card-front__qr-placeholder {
  width: 80px;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: rgba(255, 255, 255, 0.2);
  border-radius: 4px;
}

.id-card-front__status-badge {
  position: absolute;
  bottom: 24px;
  right: 24px;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: white;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.id-card-front__footer {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding-top: 12px;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  font-size: 10px;
}

.id-card-front__footer-item {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.id-card-front__footer-label {
  opacity: 0.7;
  font-weight: 600;
}

.id-card-front__footer-value {
  opacity: 0.95;
}

/* ===== BACK OF CARD ===== */
.id-card-back {
  position: relative;
  width: 100%;
  aspect-ratio: 1.586 / 1;
  background: linear-gradient(135deg, #1e4d35 0%, #153a28 100%);
  border-radius: 16px;
  padding: 24px;
  color: white;
  box-shadow: 0 12px 32px rgba(37, 95, 66, 0.25);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.id-card-back__decorative {
  position: absolute;
  opacity: 0.1;
  pointer-events: none;
}

.id-card-back__decorative--top-left {
  top: -20px;
  left: -20px;
  width: 100px;
  height: 100px;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
  border-radius: 50%;
}

.id-card-back__decorative--bottom-right {
  bottom: -30px;
  right: -30px;
  width: 130px;
  height: 130px;
  background: radial-gradient(circle, rgba(16, 185, 129, 0.2) 0%, transparent 70%);
  border-radius: 50%;
}

.id-card-back__header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 16px;
  padding-bottom: 12px;
  border-bottom: 2px solid rgba(255, 255, 255, 0.2);
}

.id-card-back__header h3 {
  font-size: 14px;
  font-weight: 700;
  margin: 0;
  letter-spacing: 0.5px;
}

.id-card-back__content {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 12px;
  font-size: 11px;
  overflow-y: auto;
}

.id-card-back__info-block {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.id-card-back__section-title {
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  opacity: 0.8;
  margin: 0;
}

.id-card-back__info-row {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.id-card-back__label {
  font-weight: 600;
  opacity: 0.8;
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: 0.3px;
}

.id-card-back__value {
  opacity: 0.95;
  word-break: break-word;
}

.id-card-back__divider {
  height: 1px;
  background-color: rgba(255, 255, 255, 0.2);
  margin: 4px 0;
}

.id-card-back__footer {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding-top: 12px;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  font-size: 9px;
  opacity: 0.8;
}

.id-card-back__footer-item {
  flex: 1;
}

@media print {
  .id-card__actions {
    display: none;
  }

  .id-card__preview-container {
    display: grid;
    grid-template-columns: 1fr;
    gap: 40px;
    page-break-inside: avoid;
    background-color: transparent;
    padding: 0;
  }

  .id-card-front,
  .id-card-back {
    page-break-inside: avoid;
    box-shadow: none;
  }
}

@media (max-width: 768px) {
  .id-card__preview-container {
    grid-template-columns: 1fr;
  }

  .id-card-front,
  .id-card-back {
    aspect-ratio: auto;
    min-height: 400px;
  }
}
</style>

