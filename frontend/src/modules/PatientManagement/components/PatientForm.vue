<script setup>
import { ref, computed, watch, onBeforeMount } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const props = defineProps({
  patient: {
    type: Object,
    default: null,
  },
  loading: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['submit', 'cancel'])

function resetForm() {
  form.value = {
    name: '',
    mrn: '',
    email: '',
    phone: '',
    date_of_birth: '',
    gender: 'male',
    blood_type: 'O+',
    address: '',
    city: '',
    state: '',
    postal_code: '',
    country: '',
    emergency_contact_name: '',
    emergency_contact_phone: '',
    allergies: '',
    medical_history: '',
    status: 'active',
  }
}

const form = ref({
  name: '',
  mrn: '',
  email: '',
  phone: '',
  date_of_birth: '',
  gender: 'male',
  blood_type: 'O+',
  address: '',
  city: '',
  state: '',
  postal_code: '',
  country: '',
  emergency_contact_name: '',
  emergency_contact_phone: '',
  allergies: '',
  medical_history: '',
  status: 'active',
})

const errors = ref({})
const photoFile = ref(null)
const photoPreview = ref(null)
const fileInputRef = ref(null)

// Webcam capture refs
const showWebcam = ref(false)
const videoRef = ref(null)
const canvasRef = ref(null)
const mediaStream = ref(null)
const webcamError = ref(null)
const capturedPhoto = ref(null)

const isEditing = computed(() => !!props.patient?.id && route.name !== 'PatientCreate')

onBeforeMount(() => {
  if (route.name === 'PatientCreate') {
    resetForm()
    photoPreview.value = null
    capturedPhoto.value = null
    photoFile.value = null
    
    
  }
})


// Optional: if this component stays mounted while the route changes
watch(() => route.name, (name) => {
  if (name === 'PatientCreate') resetForm()
})


// Watch for patient prop changes and update form
watch(() => props.patient, (newPatient) => {
  if (newPatient) {
    form.value = {
      name: newPatient.name || '',
      mrn: newPatient.mrn || '',
      email: newPatient.email || '',
      phone: newPatient.phone || '',
      date_of_birth: newPatient.date_of_birth || '',
      gender: newPatient.gender || 'male',
      blood_type: newPatient.blood_type || 'O+',
      address: newPatient.address || '',
      city: newPatient.city || '',
      state: newPatient.state || '',
      postal_code: newPatient.postal_code || '',
      country: newPatient.country || '',
      emergency_contact_name: newPatient.emergency_contact_name || '',
      emergency_contact_phone: newPatient.emergency_contact_phone || '',
      allergies: newPatient.allergies || '',
      medical_history: newPatient.medical_history || '',
      status: newPatient.status || 'active',
    }
    // Update photo preview if patient has a photo
    photoPreview.value = newPatient.passport_photo_url || null
  }
}, { immediate: true })

const validateForm = () => {
  errors.value = {}

  if (!form.value.name?.trim()) {
    errors.value.name = 'Name is required'
  }
  // Email is now optional, but if provided, must be valid
  if (form.value.email?.trim() && !form.value.email.includes('@')) {
    errors.value.email = 'Invalid email format'
  }
  if (!form.value.phone?.trim()) {
    errors.value.phone = 'Phone is required'
  }
  if (!form.value.date_of_birth) {
    errors.value.date_of_birth = 'Date of birth is required'
  }

  return Object.keys(errors.value).length === 0
}

const handlePhotoChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    // Validate file type
    if (!file.type.startsWith('image/')) {
      errors.value.photo = 'Please select an image file'
      return
    }

    // Validate file size (2MB max)
    if (file.size > 2 * 1024 * 1024) {
      errors.value.photo = 'Image size must be less than 2MB'
      return
    }

    photoFile.value = file

    // Create preview
    const reader = new FileReader()
    reader.onload = (e) => {
      photoPreview.value = e.target.result
    }
    reader.readAsDataURL(file)

    // Clear error
    delete errors.value.photo
  }
}

const removePhoto = () => {
  photoFile.value = null
  photoPreview.value = null
  capturedPhoto.value = null
  if (fileInputRef.value) {
    fileInputRef.value.value = ''
  }
}

// Webcam functions
const startWebcam = async () => {
  webcamError.value = null
  showWebcam.value = true

  try {
    // Request camera access
    const stream = await navigator.mediaDevices.getUserMedia({
      video: {
        width: { ideal: 1280 },
        height: { ideal: 720 },
        facingMode: 'user'
      }
    })

    mediaStream.value = stream

    // Wait for next tick to ensure video element is rendered
    await new Promise(resolve => setTimeout(resolve, 100))

    if (videoRef.value) {
      videoRef.value.srcObject = stream
      await videoRef.value.play()
    }
  } catch (err) {
    console.error('Error accessing webcam:', err)
    if (err.name === 'NotAllowedError') {
      webcamError.value = 'Camera access denied. Please allow camera access in your browser settings.'
    } else if (err.name === 'NotFoundError') {
      webcamError.value = 'No camera found on this device.'
    } else {
      webcamError.value = 'Unable to access camera. Please check your browser settings.'
    }
    showWebcam.value = false
  }
}

const stopWebcam = () => {
  if (mediaStream.value) {
    mediaStream.value.getTracks().forEach(track => track.stop())
    mediaStream.value = null
  }
  if (videoRef.value) {
    videoRef.value.srcObject = null
  }
  showWebcam.value = false
  capturedPhoto.value = null
  webcamError.value = null
}

const capturePhoto = () => {
  if (!videoRef.value || !canvasRef.value) return

  const video = videoRef.value
  const canvas = canvasRef.value

  // Set canvas dimensions to match video
  canvas.width = video.videoWidth
  canvas.height = video.videoHeight

  // Draw video frame to canvas
  const context = canvas.getContext('2d')
  context.drawImage(video, 0, 0, canvas.width, canvas.height)

  // Get image data URL
  const imageDataUrl = canvas.toDataURL('image/jpeg', 0.9)
  capturedPhoto.value = imageDataUrl
}

const retakePhoto = () => {
  capturedPhoto.value = null
}

const confirmPhoto = () => {
  if (!capturedPhoto.value) return

  // Convert data URL to blob then to file
  fetch(capturedPhoto.value)
    .then(res => res.blob())
    .then(blob => {
      const file = new File([blob], `webcam-photo-${Date.now()}.jpg`, { type: 'image/jpeg' })

      // Validate file size (2MB max)
      if (file.size > 2 * 1024 * 1024) {
        errors.value.photo = 'Image size must be less than 2MB'
        return
      }

      photoFile.value = file
      photoPreview.value = capturedPhoto.value

      // Clear error
      delete errors.value.photo

      // Stop webcam and close
      stopWebcam()
    })
    .catch(err => {
      console.error('Error converting photo:', err)
      errors.value.photo = 'Failed to process captured photo'
    })
}

const handleSubmit = () => {
  if (validateForm()) {
    // Create FormData for file upload
    const formData = new FormData()

    // Append all form fields
    Object.keys(form.value).forEach(key => {
      if (form.value[key] !== null && form.value[key] !== '') {
        formData.append(key, form.value[key])
      }
    })

    // Append photo if selected
    if (photoFile.value) {
      formData.append('passport_photo', photoFile.value)
    }

    emit('submit', formData)
  }
}

const handleCancel = () => {
  emit('cancel')
}
</script>

<template>
  <div class="patient-form">
    
    <form @submit.prevent="handleSubmit" class="patient-form__form">
      <!-- Personal Information Section -->
      <div class="patient-form__section">
        <h3 class="patient-form__section-title">
          <v-icon>mdi-account</v-icon>
          Personal Information
        </h3>

        <div class="patient-form__grid">
          <div class="patient-form__field">
            <label class="patient-form__label">Full Name *</label>
            <input
              v-model="form.name"
              type="text"
              class="patient-form__input"
              :class="{ 'patient-form__input--error': errors.name }"
              placeholder="Enter full name"
            />
            <span v-if="errors.name" class="patient-form__error">{{ errors.name }}</span>
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">MRN (Medical Record Number)</label>
            <input
              v-model="form.mrn"
              type="text"
              class="patient-form__input"
              placeholder="Auto-generated if empty"
              :disabled="isEditing"
            />
          </div>

          <!-- Passport Photo Upload -->
          <div class="patient-form__field patient-form__field--full">
            <label class="patient-form__label">Passport Photo</label>

            <!-- Webcam Error Message -->
            <div v-if="webcamError" class="patient-form__webcam-error">
              <v-icon>mdi-alert-circle</v-icon>
              {{ webcamError }}
            </div>

            <!-- Webcam Capture Mode -->
            <div v-if="showWebcam" class="patient-form__webcam-container">
              <div class="patient-form__webcam-preview">
                <!-- Live camera preview -->
                <video
                  v-if="!capturedPhoto"
                  ref="videoRef"
                  autoplay
                  playsinline
                  class="patient-form__webcam-video"
                ></video>

                <!-- Captured photo preview -->
                <img
                  v-else
                  :src="capturedPhoto"
                  alt="Captured photo"
                  class="patient-form__webcam-captured"
                />

                <!-- Hidden canvas for capturing -->
                <canvas ref="canvasRef" style="display: none;"></canvas>
              </div>

              <div class="patient-form__webcam-controls">
                <button
                  v-if="!capturedPhoto"
                  type="button"
                  @click="capturePhoto"
                  class="patient-form__photo-button"
                >
                  <v-icon>mdi-camera</v-icon>
                  Capture Photo
                </button>

                <template v-else>
                  <button
                    type="button"
                    @click="retakePhoto"
                    class="patient-form__photo-button patient-form__photo-button--secondary"
                  >
                    <v-icon>mdi-camera-retake</v-icon>
                    Retake
                  </button>
                  <button
                    type="button"
                    @click="confirmPhoto"
                    class="patient-form__photo-button"
                  >
                    <v-icon>mdi-check</v-icon>
                    Use This Photo
                  </button>
                </template>

                <button
                  type="button"
                  @click="stopWebcam"
                  class="patient-form__photo-button patient-form__photo-button--remove"
                >
                  <v-icon>mdi-close</v-icon>
                  Cancel
                </button>
              </div>
            </div>

            <!-- Normal Photo Upload Mode -->
            <div v-else class="patient-form__photo-upload">
              <div class="patient-form__photo-preview">
                <img
                  v-if="photoPreview"
                  :src="photoPreview"
                  alt="Patient photo"
                  class="patient-form__photo-image"
                />
                <div v-else class="patient-form__photo-placeholder">
                  <v-icon size="64" color="#ccc">mdi-account-circle</v-icon>
                  <p>No photo uploaded</p>
                </div>
              </div>
              <div class="patient-form__photo-actions">
                <input
                  ref="fileInputRef"
                  type="file"
                  accept="image/jpeg,image/png,image/jpg"
                  @change="handlePhotoChange"
                  class="patient-form__photo-input"
                  id="photo-upload"
                />
                <label for="photo-upload" class="patient-form__photo-button">
                  <v-icon>mdi-upload</v-icon>
                  {{ photoPreview ? 'Change Photo' : 'Upload from Computer' }}
                </label>
                <button
                  type="button"
                  @click="startWebcam"
                  class="patient-form__photo-button patient-form__photo-button--secondary"
                >
                  <v-icon>mdi-camera</v-icon>
                  Capture from Webcam
                </button>
                <button
                  v-if="photoPreview"
                  type="button"
                  @click="removePhoto"
                  class="patient-form__photo-button patient-form__photo-button--remove"
                >
                  <v-icon>mdi-delete</v-icon>
                  Remove
                </button>
                <p class="patient-form__photo-hint">
                  JPEG or PNG, max 2MB
                </p>
              </div>
            </div>
            <span v-if="errors.photo" class="patient-form__error">{{ errors.photo }}</span>
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Email</label>
            <input
              v-model="form.email"
              type="email"
              class="patient-form__input"
              :class="{ 'patient-form__input--error': errors.email }"
              placeholder="Enter email address (optional)"
            />
            <span v-if="errors.email" class="patient-form__error">{{ errors.email }}</span>
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Phone *</label>
            <input
              v-model="form.phone"
              type="tel"
              class="patient-form__input"
              :class="{ 'patient-form__input--error': errors.phone }"
              placeholder="Enter phone number"
            />
            <span v-if="errors.phone" class="patient-form__error">{{ errors.phone }}</span>
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Date of Birth *</label>
            <input
              v-model="form.date_of_birth"
              type="date"
              class="patient-form__input"
              :class="{ 'patient-form__input--error': errors.date_of_birth }"
            />
            <span v-if="errors.date_of_birth" class="patient-form__error">{{ errors.date_of_birth }}</span>
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Gender</label>
            <select v-model="form.gender" class="patient-form__input">
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Blood Type</label>
            <select v-model="form.blood_type" class="patient-form__input">
              <option value="O+">O+</option>
              <option value="O-">O-</option>
              <option value="A+">A+</option>
              <option value="A-">A-</option>
              <option value="B+">B+</option>
              <option value="B-">B-</option>
              <option value="AB+">AB+</option>
              <option value="AB-">AB-</option>
            </select>
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Status</label>
            <select v-model="form.status" class="patient-form__input">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Address Section -->
      <div class="patient-form__section">
        <h3 class="patient-form__section-title">
          <v-icon>mdi-map-marker</v-icon>
          Address
        </h3>

        <div class="patient-form__grid">
          <div class="patient-form__field patient-form__field--full">
            <label class="patient-form__label">Street Address</label>
            <input
              v-model="form.address"
              type="text"
              class="patient-form__input"
              placeholder="Enter street address"
            />
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">City</label>
            <input
              v-model="form.city"
              type="text"
              class="patient-form__input"
              placeholder="Enter city"
            />
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">State/Province</label>
            <input
              v-model="form.state"
              type="text"
              class="patient-form__input"
              placeholder="Enter state"
            />
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Postal Code</label>
            <input
              v-model="form.postal_code"
              type="text"
              class="patient-form__input"
              placeholder="Enter postal code"
            />
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Country</label>
            <input
              v-model="form.country"
              type="text"
              class="patient-form__input"
              placeholder="Enter country"
            />
          </div>
        </div>
      </div>

      <!-- Emergency Contact Section -->
      <div class="patient-form__section">
        <h3 class="patient-form__section-title">
          <v-icon>mdi-phone-alert</v-icon>
          Emergency Contact
        </h3>

        <div class="patient-form__grid">
          <div class="patient-form__field">
            <label class="patient-form__label">Contact Name</label>
            <input
              v-model="form.emergency_contact_name"
              type="text"
              class="patient-form__input"
              placeholder="Enter emergency contact name"
            />
          </div>

          <div class="patient-form__field">
            <label class="patient-form__label">Contact Phone</label>
            <input
              v-model="form.emergency_contact_phone"
              type="tel"
              class="patient-form__input"
              placeholder="Enter emergency contact phone"
            />
          </div>
        </div>
      </div>

      <!-- Medical Information Section -->
      <div class="patient-form__section">
        <h3 class="patient-form__section-title">
          <v-icon>mdi-hospital-box</v-icon>
          Medical Information
        </h3>

        <div class="patient-form__grid">
          <div class="patient-form__field patient-form__field--full">
            <label class="patient-form__label">Allergies</label>
            <textarea
              v-model="form.allergies"
              class="patient-form__textarea"
              placeholder="List any known allergies..."
              rows="3"
            ></textarea>
          </div>

          <div class="patient-form__field patient-form__field--full">
            <label class="patient-form__label">Medical History</label>
            <textarea
              v-model="form.medical_history"
              class="patient-form__textarea"
              placeholder="Enter relevant medical history..."
              rows="3"
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="patient-form__actions">
        <button
          type="button"
          class="patient-form__btn patient-form__btn--secondary"
          @click="handleCancel"
          :disabled="loading"
        >
          Cancel
        </button>
        <button
          type="submit"
          class="patient-form__btn patient-form__btn--primary"
          :disabled="loading"
        >
          <v-icon v-if="loading" class="patient-form__spinner">mdi-loading</v-icon>
          {{ isEditing ? 'Update Patient' : 'Register Patient' }}
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.patient-form {
  animation: slideInUp var(--transition-base);
}

.patient-form__form {
  display: flex;
  flex-direction: column;
  gap: 32px;
}

.patient-form__section {
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  padding: 24px;
  transition: all var(--transition-base);
}

.patient-form__section:hover {
  border-color: var(--color-primary);
  box-shadow: 0 2px 8px rgba(37, 95, 66, 0.05);
}

.patient-form__section-title {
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

.patient-form__grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
}

.patient-form__field {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.patient-form__field--full {
  grid-column: 1 / -1;
}

.patient-form__label {
  font-size: 14px;
  font-weight: 600;
  color: var(--color-text-primary);
}

.patient-form__input,
.patient-form__textarea {
  padding: 12px;
  border: 1px solid var(--color-border);
  border-radius: 8px;
  font-size: 14px;
  color: var(--color-text-primary);
  background-color: var(--color-white);
  transition: all var(--transition-fast);
  font-family: inherit;
}

.patient-form__input:focus,
.patient-form__textarea:focus {
  outline: none;
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(37, 95, 66, 0.1);
}

.patient-form__input--error {
  border-color: #EF4444;
}

.patient-form__input--error:focus {
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

.patient-form__input:disabled {
  background-color: var(--color-light-gray);
  color: var(--color-text-tertiary);
  cursor: not-allowed;
}

.patient-form__textarea {
  resize: vertical;
  min-height: 80px;
}

.patient-form__error {
  font-size: 12px;
  color: #EF4444;
  font-weight: 500;
}

/* Photo Upload Styles */
.patient-form__field--full {
  grid-column: 1 / -1;
}

.patient-form__photo-upload {
  display: flex;
  gap: 24px;
  align-items: flex-start;
  padding: 20px;
  background-color: #f9fafb;
  border-radius: 8px;
  border: 1px solid var(--color-border);
}

.patient-form__photo-preview {
  flex-shrink: 0;
  width: 150px;
  height: 150px;
  border-radius: 8px;
  overflow: hidden;
  background-color: var(--color-white);
  border: 2px solid var(--color-border);
  display: flex;
  align-items: center;
  justify-content: center;
}

.patient-form__photo-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.patient-form__photo-placeholder {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: var(--color-text-tertiary);
  text-align: center;
  padding: 16px;
}

.patient-form__photo-placeholder p {
  margin-top: 8px;
  font-size: 12px;
}

.patient-form__photo-actions {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.patient-form__photo-input {
  display: none;
}

.patient-form__photo-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px 20px;
  background-color: var(--color-primary);
  color: var(--color-white);
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-fast);
  width: fit-content;
}

.patient-form__photo-button:hover {
  background-color: var(--color-primary-light);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.2);
}

.patient-form__photo-button--remove {
  background-color: #EF4444;
}

.patient-form__photo-button--remove:hover {
  background-color: #DC2626;
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
}

.patient-form__photo-hint {
  font-size: 12px;
  color: var(--color-text-tertiary);
  margin: 0;
}

.patient-form__photo-button--secondary {
  background-color: var(--color-light-gray);
  color: var(--color-text-primary);
  border: 1px solid var(--color-border);
}

.patient-form__photo-button--secondary:hover {
  background-color: var(--color-gray);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Webcam Styles */
.patient-form__webcam-error {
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

.patient-form__webcam-container {
  padding: 20px;
  background-color: #f9fafb;
  border-radius: 8px;
  border: 1px solid var(--color-border);
}

.patient-form__webcam-preview {
  width: 100%;
  max-width: 640px;
  margin: 0 auto 20px;
  border-radius: 8px;
  overflow: hidden;
  background-color: #000;
  aspect-ratio: 4 / 3;
  display: flex;
  align-items: center;
  justify-content: center;
}

.patient-form__webcam-video,
.patient-form__webcam-captured {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.patient-form__webcam-controls {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  justify-content: center;
}

.patient-form__webcam-controls .patient-form__photo-button {
  flex: 0 0 auto;
}

.patient-form__actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
  padding-top: 20px;
  border-top: 1px solid var(--color-border);
}

.patient-form__btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 24px;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-fast);
}

.patient-form__btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.patient-form__btn--primary {
  background-color: var(--color-primary);
  color: var(--color-white);
}

.patient-form__btn--primary:hover:not(:disabled) {
  background-color: var(--color-primary-light);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.2);
}

.patient-form__btn--secondary {
  background-color: var(--color-light-gray);
  color: var(--color-text-primary);
  border: 1px solid var(--color-border);
}

.patient-form__btn--secondary:hover:not(:disabled) {
  background-color: var(--color-gray);
}

.patient-form__spinner {
  animation: spin 1s linear infinite;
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
  .patient-form__grid {
    grid-template-columns: 1fr;
  }

  .patient-form__actions {
    flex-direction: column;
  }

  .patient-form__btn {
    width: 100%;
  }
}
</style>

