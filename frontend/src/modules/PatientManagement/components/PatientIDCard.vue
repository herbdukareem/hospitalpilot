<script setup>
import { ref, computed, onMounted } from 'vue'
import { getGenderLabel, getBloodTypeLabel } from '../../../constants/enums'
import QRCode from 'qrcode'
import html2canvas from 'html2canvas'
import { jsPDF } from 'jspdf'

const props = defineProps({
  patient: {
    type: Object,
    required: true,
  },
})

// State
const showPrintPreview = ref(false)
const qrCodeUrl = ref('')
const downloading = ref(false)
const downloadError = ref(null)
const cardFrontRef = ref(null)
const cardBackRef = ref(null)

// Computed
const patientPhoto = computed(() => {
  return props.patient.passport_photo_url || null
})

const issueDate = computed(() => {
  return new Date().toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
})

// Helper functions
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

// QR Code generation
const generateQRCode = async () => {
  try {
    // Fetch verification code from backend
    const response = await fetch(`/api/patients/${props.patient.id}/verification-code`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
        'Accept': 'application/json',
      },
    })

    if (!response.ok) {
      throw new Error('Failed to generate verification code')
    }

    const data = await response.json()
    const verificationUrl = data.data.url

    // Generate QR code with verification URL
    qrCodeUrl.value = await QRCode.toDataURL(verificationUrl, {
      errorCorrectionLevel: 'H',
      type: 'image/png',
      quality: 1.0,
      margin: 1,
      width: 300,
    })
  } catch (error) {
    console.error('Error generating QR code:', error)
    downloadError.value = 'Failed to generate QR code'
  }
}

// Print functionality
const handlePrint = () => {
  window.print()
}

// Download as PNG (300 DPI)
const downloadAsPNG = async () => {
  downloading.value = true
  downloadError.value = null

  try {
    // Capture front of card
    const frontCanvas = await html2canvas(cardFrontRef.value, {
      scale: 3, // 3x scale for high resolution (approximately 300 DPI)
      useCORS: true,
      allowTaint: true,
      backgroundColor: null,
      logging: false,
    })

    // Capture back of card
    const backCanvas = await html2canvas(cardBackRef.value, {
      scale: 3,
      useCORS: true,
      allowTaint: true,
      backgroundColor: null,
      logging: false,
    })

    // Create combined canvas
    const combinedCanvas = document.createElement('canvas')
    const ctx = combinedCanvas.getContext('2d')

    // Set canvas size (front + back side by side)
    combinedCanvas.width = frontCanvas.width + backCanvas.width + 60 // Add spacing
    combinedCanvas.height = Math.max(frontCanvas.height, backCanvas.height)

    // Fill background
    ctx.fillStyle = '#f9fafb'
    ctx.fillRect(0, 0, combinedCanvas.width, combinedCanvas.height)

    // Draw front card
    ctx.drawImage(frontCanvas, 0, 0)

    // Draw back card
    ctx.drawImage(backCanvas, frontCanvas.width + 60, 0)

    // Download
    const link = document.createElement('a')
    link.download = `${props.patient.name.replace(/\s+/g, '_')}_ID_Card_${props.patient.mrn}.png`
    link.href = combinedCanvas.toDataURL('image/png', 1.0)
    link.click()
  } catch (error) {
    console.error('Error downloading PNG:', error)
    downloadError.value = 'Failed to download PNG. Please try again.'
  } finally {
    downloading.value = false
  }
}

// Download as PDF (CR80 size)
const downloadAsPDF = async () => {
  downloading.value = true
  downloadError.value = null

  try {
    // CR80 dimensions in mm: 85.6 x 53.98
    const cardWidth = 85.6
    const cardHeight = 53.98

    // Create PDF with custom page size
    const pdf = new jsPDF({
      orientation: 'landscape',
      unit: 'mm',
      format: [cardHeight, cardWidth],
    })

    // Capture front of card
    const frontCanvas = await html2canvas(cardFrontRef.value, {
      scale: 3,
      useCORS: true,
      allowTaint: true,
      backgroundColor: null,
      logging: false,
    })

    // Add front card to PDF
    const frontImgData = frontCanvas.toDataURL('image/png', 1.0)
    pdf.addImage(frontImgData, 'PNG', 0, 0, cardWidth, cardHeight, '', 'FAST')

    // Add new page for back
    pdf.addPage([cardHeight, cardWidth], 'landscape')

    // Capture back of card
    const backCanvas = await html2canvas(cardBackRef.value, {
      scale: 3,
      useCORS: true,
      allowTaint: true,
      backgroundColor: null,
      logging: false,
    })

    // Add back card to PDF
    const backImgData = backCanvas.toDataURL('image/png', 1.0)
    pdf.addImage(backImgData, 'PNG', 0, 0, cardWidth, cardHeight, '', 'FAST')

    // Download PDF
    pdf.save(`${props.patient.name.replace(/\s+/g, '_')}_ID_Card_${props.patient.mrn}.pdf`)
  } catch (error) {
    console.error('Error downloading PDF:', error)
    downloadError.value = 'Failed to download PDF. Please try again.'
  } finally {
    downloading.value = false
  }
}

// Toggle preview and generate QR code
const togglePrintPreview = async () => {
  showPrintPreview.value = !showPrintPreview.value
  if (showPrintPreview.value && !qrCodeUrl.value) {
    await generateQRCode()
  }
}

// Generate QR code on mount
onMounted(async () => {
  await generateQRCode()
})
</script>

<template>
  <div class="id-card-container">
    <!-- Header -->
    <div class="id-card__header">
      <h3 class="id-card__title">
        <v-icon>mdi-card-account-details</v-icon>
        Patient ID Card
      </h3>
    </div>

    <!-- Error Message -->
    <div v-if="downloadError" class="id-card__error">
      <v-icon>mdi-alert-circle</v-icon>
      {{ downloadError }}
      <button @click="downloadError = null" class="id-card__error-close">
        <v-icon size="18">mdi-close</v-icon>
      </button>
    </div>

    <!-- Action Buttons -->
    <div class="id-card__actions">
      <button
        class="id-card__btn id-card__btn--primary"
        @click="togglePrintPreview"
      >
        <v-icon size="18">{{ showPrintPreview ? 'mdi-eye-off' : 'mdi-eye' }}</v-icon>
        {{ showPrintPreview ? 'Hide Preview' : 'Show Preview' }}
      </button>

    

      <div class="id-card__download-group">
        <button
          class="id-card__btn id-card__btn--success"
          @click="downloadAsPNG"
          :disabled="!showPrintPreview || downloading"
        >
          <v-icon size="18">{{ downloading ? 'mdi-loading mdi-spin' : 'mdi-download' }}</v-icon>
          Download PNG
        </button>

        <button
          class="id-card__btn id-card__btn--success"
          @click="downloadAsPDF"
          :disabled="!showPrintPreview || downloading"
        >
          <v-icon size="18">{{ downloading ? 'mdi-loading mdi-spin' : 'mdi-file-pdf-box' }}</v-icon>
          Download PDF
        </button>
      </div>
    </div>

    <!-- Print Preview -->
    <div v-if="showPrintPreview" class="id-card__preview-container">
      <!-- Front of Card -->
      <div ref="cardFrontRef" class="id-card-front">
        <!-- Header Bar -->
        <div class="id-card-front__header-bar"></div>

        <!-- Header with Logo -->
        <div class="id-card-front__header">
          <div class="id-card-front__logo">
            <v-icon size="32" color="#2563EB">mdi-hospital-box</v-icon>
          </div>
          <div class="id-card-front__hospital-info">
            <div class="id-card-front__hospital-name">HospitalPilot</div>
            <div class="id-card-front__hospital-subtitle">Medical Center</div>
          </div>
        </div>

        <!-- Main Content Grid -->
        <div class="id-card-front__content">
          <!-- Left Side: Photo -->
          <div class="id-card-front__photo-section">
            <div v-if="patientPhoto" class="id-card-front__photo">
              <img :src="patientPhoto" :alt="patient.name" crossorigin="anonymous" />
            </div>
            <div v-else class="id-card-front__photo-placeholder">
              <v-icon size="56" color="#9CA3AF">mdi-account-circle</v-icon>
            </div>
          </div>

          <!-- Right Side: Info and QR -->
          <div class="id-card-front__info-section">
            <!-- Patient Name -->
            <div class="id-card-front__name">{{ patient.name }}</div>
            <div class="id-card-front__age">Age: {{ calculateAge(patient.date_of_birth) }} years</div>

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
                <span class="id-card-front__detail-value">{{ getGenderLabel(patient.gender) }}</span>
              </div>
              <div class="id-card-front__detail-row">
                <span class="id-card-front__detail-label">Blood Type:</span>
                <span class="id-card-front__detail-value">{{ getBloodTypeLabel(patient.blood_type) }}</span>
              </div>
            </div>

            <!-- QR Code -->
            <div class="id-card-front__qr-section">
              <img v-if="qrCodeUrl" :src="qrCodeUrl" alt="Patient QR Code" class="id-card-front__qr" crossorigin="anonymous" />
              <div v-else class="id-card-front__qr-placeholder">
                <v-icon size="32" color="#9CA3AF">mdi-qrcode</v-icon>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="id-card-front__footer">
          <div class="id-card-front__footer-item">
            <span class="id-card-front__footer-label">Issued:</span>
            <span class="id-card-front__footer-value">{{ issueDate }}</span>
          </div>
          <div class="id-card-front__footer-item">
            <span class="id-card-front__footer-label">Card ID:</span>
            <span class="id-card-front__footer-value">#{{ patient.id }}</span>
          </div>
        </div>
      </div>

      <!-- Back of Card -->
      <div ref="cardBackRef" class="id-card-back">
        <!-- Header Bar -->
        <div class="id-card-back__header-bar"></div>

        <!-- Emergency Contact Section -->
        <div class="id-card-back__section">
          <div class="id-card-back__section-header">
            <v-icon size="20" color="#EF4444">mdi-alert-circle</v-icon>
            <h3>Emergency Contact</h3>
          </div>
          <div class="id-card-back__info-block">
            <div class="id-card-back__info-row">
              <span class="id-card-back__label">Name:</span>
              <span class="id-card-back__value">{{ patient.emergency_contact_name || 'Not Provided' }}</span>
            </div>
            <div class="id-card-back__info-row">
              <span class="id-card-back__label">Phone:</span>
              <span class="id-card-back__value">{{ patient.emergency_contact_phone || 'Not Provided' }}</span>
            </div>
            <div v-if="patient.emergency_contact_relationship" class="id-card-back__info-row">
              <span class="id-card-back__label">Relationship:</span>
              <span class="id-card-back__value">{{ patient.emergency_contact_relationship }}</span>
            </div>
          </div>
        </div>

        <!-- Divider -->
        <div class="id-card-back__divider"></div>

        <!-- Contact Information Section -->
        <div class="id-card-back__section">
          <div class="id-card-back__section-header">
            <v-icon size="20" color="#2563EB">mdi-phone</v-icon>
            <h3>Contact Information</h3>
          </div>
          <div class="id-card-back__info-block">
            <div class="id-card-back__info-row">
              <span class="id-card-back__label">Phone:</span>
              <span class="id-card-back__value">{{ patient.phone || 'N/A' }}</span>
            </div>
            <div v-if="patient.email" class="id-card-back__info-row">
              <span class="id-card-back__label">Email:</span>
              <span class="id-card-back__value">{{ patient.email }}</span>
            </div>
            <div v-if="patient.address" class="id-card-back__info-row">
              <span class="id-card-back__label">Address:</span>
              <span class="id-card-back__value">{{ patient.address }}<span v-if="patient.city">, {{ patient.city }}</span></span>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="id-card-back__footer">
          <div class="id-card-back__footer-item">
            <span class="id-card-back__footer-label">Issued:</span>
            <span class="id-card-back__footer-value">{{ issueDate }}</span>
          </div>
          <div class="id-card-back__footer-item">
            <span class="id-card-back__footer-label">Valid:</span>
            <span class="id-card-back__footer-value">Until Revoked</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.id-card-container {
  background-color: var(--color-white);
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.id-card__header {
  margin-bottom: 20px;
}

.id-card__title {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 20px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0;
}

/* Error Message */
.id-card__error {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 12px 16px;
  background-color: rgba(239, 68, 68, 0.1);
  border: 1px solid #EF4444;
  border-radius: 6px;
  color: #EF4444;
  font-size: 14px;
  margin-bottom: 16px;
}

.id-card__error-close {
  margin-left: auto;
  background: none;
  border: none;
  cursor: pointer;
  color: #EF4444;
  padding: 4px;
  display: flex;
  align-items: center;
}

/* Action Buttons */
.id-card__actions {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 24px;
}

.id-card__download-group {
  display: flex;
  gap: 12px;
  margin-left: auto;
}

.id-card__btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}

.id-card__btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.id-card__btn--primary {
  background-color: var(--color-primary);
  color: white;
}

.id-card__btn--primary:hover:not(:disabled) {
  background-color: var(--color-primary-dark);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.2);
}

.id-card__btn--secondary {
  background-color: #F3F4F6;
  color: var(--color-text-primary);
  border: 1px solid var(--color-border);
}

.id-card__btn--secondary:hover:not(:disabled) {
  background-color: #E5E7EB;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.id-card__btn--success {
  background-color: #10B981;
  color: white;
}

.id-card__btn--success:hover:not(:disabled) {
  background-color: #059669;
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
}

/* Preview Container */
.id-card__preview-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
  gap: 32px;
  padding: 32px;
  background-color: #F9FAFB;
  border-radius: 12px;
}

/* ===== FRONT OF CARD ===== */
.id-card-front {
  position: relative;
  width: 100%;
  /* CR80 aspect ratio: 85.6mm x 53.98mm = 1.586:1 */
  aspect-ratio: 1.586 / 1;
  background: #FFFFFF;
  border-radius: 0;
  padding: 0;
  color: #1F2937;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06);
  border: 1px solid #E5E7EB;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

/* Header Bar - Blue Accent */
.id-card-front__header-bar {
  width: 100%;
  height: 6px;
  background: linear-gradient(90deg, #2563EB 0%, #3B82F6 100%);
}

.id-card-front__header {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px 20px 12px 20px;
  margin-bottom: 12px;
  border-bottom: 1px solid #E5E7EB;
}

.id-card-front__logo {
  width: 40px;
  height: 40px;
  background-color: #EFF6FF;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.id-card-front__hospital-info {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.id-card-front__hospital-name {
  font-size: 16px;
  font-weight: 700;
  letter-spacing: 0.3px;
  line-height: 1;
  color: #1F2937;
}

.id-card-front__hospital-subtitle {
  font-size: 11px;
  font-weight: 500;
  color: #6B7280;
  letter-spacing: 0.2px;
}

.id-card-front__content {
  display: grid;
  grid-template-columns: 95px 1fr;
  gap: 16px;
  flex: 1;
  padding: 0 20px;
  margin-bottom: 12px;
}

.id-card-front__photo-section {
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

.id-card-front__photo {
  width: 95px;
  height: 115px;
  border-radius: 8px;
  overflow: hidden;
  border: 2px solid #E5E7EB;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.id-card-front__photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.id-card-front__photo-placeholder {
  width: 95px;
  height: 115px;
  border-radius: 8px;
  border: 2px solid #E5E7EB;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #F9FAFB;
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
  color: #111827;
  margin-bottom: 2px;
}

.id-card-front__age {
  font-size: 11px;
  font-weight: 500;
  color: #6B7280;
  margin-bottom: 4px;
}

.id-card-front__details {
  display: flex;
  flex-direction: column;
  gap: 5px;
  font-size: 11px;
}

.id-card-front__detail-row {
  display: flex;
  gap: 8px;
  align-items: baseline;
}

.id-card-front__detail-label {
  font-weight: 600;
  color: #6B7280;
  min-width: 65px;
}

.id-card-front__detail-value {
  font-weight: 500;
  color: #1F2937;
}

.id-card-front__qr-section {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 8px;
  padding: 8px;
  background-color: #F9FAFB;
  border-radius: 8px;
  border: 1px solid #E5E7EB;
}

.id-card-front__qr {
  width: 75px;
  height: 75px;
  background-color: white;
  padding: 4px;
  border-radius: 4px;
}

.id-card-front__qr-placeholder {
  width: 75px;
  height: 75px;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #E5E7EB;
  border-radius: 4px;
}

.id-card-front__footer {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding: 10px 20px 12px 20px;
  border-top: 1px solid #E5E7EB;
  font-size: 10px;
  background-color: #F9FAFB;
}

.id-card-front__footer-item {
  display: flex;
  gap: 4px;
}

.id-card-front__footer-label {
  color: #6B7280;
  font-weight: 600;
}

.id-card-front__footer-value {
  color: #1F2937;
  font-weight: 500;
}

/* ===== BACK OF CARD ===== */
.id-card-back {
  position: relative;
  width: 100%;
  /* CR80 aspect ratio: 85.6mm x 53.98mm = 1.586:1 */
  aspect-ratio: 1.586 / 1;
  background: #FFFFFF;
  border-radius: 0;
  padding: 0;
  color: #1F2937;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06);
  border: 1px solid #E5E7EB;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

/* Header Bar - Blue Accent */
.id-card-back__header-bar {
  width: 100%;
  height: 6px;
  background: linear-gradient(90deg, #2563EB 0%, #3B82F6 100%);
}

.id-card-back__section {
  padding: 16px 20px;
}

.id-card-back__section-header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 12px;
}

.id-card-back__section-header h3 {
  font-size: 13px;
  font-weight: 700;
  margin: 0;
  color: #1F2937;
  letter-spacing: 0.3px;
}

.id-card-back__info-block {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.id-card-back__info-row {
  display: flex;
  gap: 12px;
  font-size: 11px;
  align-items: baseline;
}

.id-card-back__label {
  font-weight: 600;
  color: #6B7280;
  min-width: 85px;
  flex-shrink: 0;
}

.id-card-back__value {
  flex: 1;
  color: #1F2937;
  font-weight: 500;
  word-break: break-word;
}

.id-card-back__divider {
  height: 1px;
  background: #E5E7EB;
  margin: 0;
}

.id-card-back__footer {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding: 10px 20px 12px 20px;
  border-top: 1px solid #E5E7EB;
  font-size: 10px;
  background-color: #F9FAFB;
  margin-top: auto;
}

.id-card-back__footer-item {
  display: flex;
  gap: 4px;
}

.id-card-back__footer-label {
  color: #6B7280;
  font-weight: 600;
}

.id-card-back__footer-value {
  color: #1F2937;
  font-weight: 500;
}

/* Print Styles */
@media print {
  body * {
    visibility: hidden;
  }

  .id-card-container,
  .id-card-container * {
    visibility: visible;
  }

  .id-card-container {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    padding: 0;
    margin: 0;
    box-shadow: none;
    background: transparent;
  }

  .id-card__header,
  .id-card__actions,
  .id-card__error {
    display: none !important;
  }

  .id-card__preview-container {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20mm;
    padding: 0;
    background-color: transparent;
  }

  .id-card-front,
  .id-card-back {
    /* CR80 standard size: 85.6mm x 53.98mm */
    width: 85.6mm;
    height: 53.98mm;
    page-break-inside: avoid;
    page-break-after: always;
    box-shadow: none;
    border-radius: 0;
    margin: 0 auto;
  }

  .id-card-back {
    page-break-after: auto;
  }

  /* Ensure high quality printing */
  .id-card-front__photo img,
  .id-card-front__qr {
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
  }
}

/* Responsive Styles */
@media (max-width: 1024px) {
  .id-card__preview-container {
    grid-template-columns: 1fr;
  }

  .id-card__download-group {
    margin-left: 0;
    width: 100%;
  }

  .id-card__actions {
    flex-direction: column;
  }

  .id-card__btn {
    width: 100%;
  }
}

@media (max-width: 768px) {
  .id-card__preview-container {
    padding: 20px;
  }

  .id-card-front,
  .id-card-back {
    aspect-ratio: auto;
    min-height: 350px;
  }

  .id-card-front__content {
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .id-card-front__photo-section {
    justify-content: flex-start;
  }
}

/* Animation */
@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.mdi-spin {
  animation: spin 1s linear infinite;
}
</style>

