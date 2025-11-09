<script setup>
import { ref, computed, onMounted } from 'vue'
import { jsPDF } from 'jspdf'
import client from '../../../api/client'

const props = defineProps({
  patientId: {
    type: [String, Number],
    required: true,
  },
})

const emit = defineEmits(['uploaded', 'deleted'])

// State
const documents = ref([])
const loading = ref(false)
const uploading = ref(false)
const error = ref(null)
const showUploadModal = ref(false)

// File upload refs
const fileInputRef = ref(null)
const selectedFile = ref(null)
const category = ref('')
const description = ref('')

// Webcam refs
const showWebcam = ref(false)
const videoRef = ref(null)
const canvasRef = ref(null)
const mediaStream = ref(null)
const webcamError = ref(null)
const snapshots = ref([])
const currentSnapshot = ref(null)
const generatingPDF = ref(false)

// Document categories
const categories = [
  'Lab Results',
  'Prescription',
  'Insurance',
  'Medical Report',
  'X-Ray',
  'Scan',
  'Other',
]

// Fetch documents on mount
onMounted(async () => {
  await fetchDocuments()
})

// Fetch all documents for the patient
const fetchDocuments = async () => {
  loading.value = true
  error.value = null
  try {
    const response = await client.get(`/patients/${props.patientId}/documents`)
    documents.value = response.data.data || []
  } catch (err) {
    console.error('Error fetching documents:', err)
    error.value = 'Failed to load documents'
  } finally {
    loading.value = false
  }
}

// File upload functions
const triggerFileInput = () => {
  fileInputRef.value?.click()
}

const handleFileSelect = (event) => {
  const file = event.target.files?.[0]
  if (file) {
    // Validate file size (10MB max)
    if (file.size > 10 * 1024 * 1024) {
      error.value = 'File size must be less than 10MB'
      return
    }
    selectedFile.value = file
    error.value = null
  }
}

// Modal functions
const openUploadModal = () => {
  showUploadModal.value = true
  error.value = null
}

const closeUploadModal = () => {
  showUploadModal.value = false
  // Reset form
  selectedFile.value = null
  category.value = ''
  description.value = ''
  error.value = null
  if (fileInputRef.value) fileInputRef.value.value = ''
  // Stop webcam if active
  if (showWebcam.value) {
    stopWebcam()
  }
}

const uploadDocument = async () => {
  if (!selectedFile.value) return

  uploading.value = true
  error.value = null

  try {
    const formData = new FormData()
    formData.append('document', selectedFile.value)
    if (category.value) formData.append('category', category.value)
    if (description.value) formData.append('description', description.value)

    const response = await client.post(
      `/patients/${props.patientId}/documents`,
      formData,
      {
        headers: { 'Content-Type': 'multipart/form-data' },
      }
    )

    // Add new document to list
    documents.value.unshift(response.data.data)

    emit('uploaded', response.data.data)

    // Close modal on success
    closeUploadModal()
  } catch (err) {
    console.error('Error uploading document:', err)
    error.value = err.response?.data?.message || 'Failed to upload document'
  } finally {
    uploading.value = false
  }
}

// Webcam functions
const startWebcam = async () => {
  webcamError.value = null
  showWebcam.value = true
  snapshots.value = []
  currentSnapshot.value = null

  try {
    const stream = await navigator.mediaDevices.getUserMedia({
      video: {
        width: { ideal: 1280 },
        height: { ideal: 720 },
        facingMode: 'user',
      },
    })

    mediaStream.value = stream

    await new Promise((resolve) => setTimeout(resolve, 100))

    if (videoRef.value) {
      videoRef.value.srcObject = stream
      await videoRef.value.play()
    }
  } catch (err) {
    console.error('Error accessing webcam:', err)
    if (err.name === 'NotAllowedError') {
      webcamError.value = 'Camera access denied. Please allow camera access.'
    } else if (err.name === 'NotFoundError') {
      webcamError.value = 'No camera found on this device.'
    } else {
      webcamError.value = 'Unable to access camera.'
    }
    showWebcam.value = false
  }
}

const stopWebcam = () => {
  if (mediaStream.value) {
    mediaStream.value.getTracks().forEach((track) => track.stop())
    mediaStream.value = null
  }
  if (videoRef.value) {
    videoRef.value.srcObject = null
  }
  showWebcam.value = false
  snapshots.value = []
  currentSnapshot.value = null
  webcamError.value = null
}

const captureSnapshot = () => {
  if (!videoRef.value || !canvasRef.value) return

  const video = videoRef.value
  const canvas = canvasRef.value

  canvas.width = video.videoWidth
  canvas.height = video.videoHeight

  const context = canvas.getContext('2d')
  context.drawImage(video, 0, 0, canvas.width, canvas.height)

  const imageDataUrl = canvas.toDataURL('image/jpeg', 0.9)
  
  snapshots.value.push({
    id: Date.now(),
    dataUrl: imageDataUrl,
  })
}

const removeSnapshot = (id) => {
  snapshots.value = snapshots.value.filter((s) => s.id !== id)
}

const moveSnapshotUp = (index) => {
  if (index > 0) {
    const temp = snapshots.value[index]
    snapshots.value[index] = snapshots.value[index - 1]
    snapshots.value[index - 1] = temp
  }
}

const moveSnapshotDown = (index) => {
  if (index < snapshots.value.length - 1) {
    const temp = snapshots.value[index]
    snapshots.value[index] = snapshots.value[index + 1]
    snapshots.value[index + 1] = temp
  }
}

const createPDFFromSnapshots = async () => {
  if (snapshots.value.length === 0) return

  generatingPDF.value = true
  error.value = null

  try {
    const pdf = new jsPDF({
      orientation: 'portrait',
      unit: 'mm',
      format: 'a4',
    })

    for (let i = 0; i < snapshots.value.length; i++) {
      const snapshot = snapshots.value[i]
      
      if (i > 0) {
        pdf.addPage()
      }

      // Add image to PDF (fit to page with margins)
      const imgWidth = 190 // A4 width minus margins
      const imgHeight = 277 // A4 height minus margins
      
      pdf.addImage(snapshot.dataUrl, 'JPEG', 10, 10, imgWidth, imgHeight)
    }

    // Convert PDF to blob
    const pdfBlob = pdf.output('blob')
    
    // Create file from blob
    const pdfFile = new File(
      [pdfBlob],
      `document-${Date.now()}.pdf`,
      { type: 'application/pdf' }
    )

    // Upload the PDF
    selectedFile.value = pdfFile
    await uploadDocument()

    // Stop webcam and reset
    stopWebcam()
  } catch (err) {
    console.error('Error creating PDF:', err)
    error.value = 'Failed to create PDF from snapshots'
  } finally {
    generatingPDF.value = false
  }
}

// Delete document
const deleteDocument = async (documentId) => {
  if (!confirm('Are you sure you want to delete this document?')) return

  try {
    await client.delete(`/patients/${props.patientId}/documents/${documentId}`)
    documents.value = documents.value.filter((d) => d.id !== documentId)
    emit('deleted', documentId)
  } catch (err) {
    console.error('Error deleting document:', err)
    error.value = 'Failed to delete document'
  }
}

// Download document
const downloadDocument = (document) => {
  window.open(document.file_url, '_blank')
}

// Get file icon based on type
const getFileIcon = (fileType) => {
  if (fileType.includes('pdf')) return 'mdi-file-pdf-box'
  if (fileType.includes('image')) return 'mdi-file-image'
  if (fileType.includes('word') || fileType.includes('document')) return 'mdi-file-word'
  return 'mdi-file-document'
}

// Format date
const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
</script>

<template>
  <div class="document-upload">
    <!-- Header with Upload Button -->
    <div class="document-upload__header">
      <h3 class="document-upload__title">
        <v-icon>mdi-file-document-multiple</v-icon>
        Patient Documents
      </h3>
      <button
        @click="openUploadModal"
        class="document-upload__btn document-upload__btn--primary"
      >
        <v-icon size="18">mdi-plus</v-icon>
        Upload Document
      </button>
    </div>

    <!-- Upload Modal -->
    <v-dialog
      v-model="showUploadModal"
      max-width="800px"
      persistent
      scrollable
    >
      <v-card class="document-upload__modal">
        <!-- Modal Header -->
        <v-card-title class="document-upload__modal-header">
          <div class="document-upload__modal-title">
            <v-icon size="24">mdi-cloud-upload</v-icon>
            <span>Upload Document</span>
          </div>
          <button
            @click="closeUploadModal"
            class="document-upload__modal-close"
            :disabled="uploading || generatingPDF"
          >
            <v-icon size="20">mdi-close</v-icon>
          </button>
        </v-card-title>

        <!-- Modal Content -->
        <v-card-text class="document-upload__modal-content">
          <!-- Error Message -->
          <div v-if="error" class="document-upload__error">
            <v-icon>mdi-alert-circle</v-icon>
            {{ error }}
            <button @click="error = null" class="document-upload__error-close">
              <v-icon size="18">mdi-close</v-icon>
            </button>
          </div>

          <!-- Webcam Error -->
          <div v-if="webcamError" class="document-upload__webcam-error">
            <v-icon>mdi-alert-circle</v-icon>
            {{ webcamError }}
          </div>

          <!-- Webcam Mode -->
          <div v-if="showWebcam" class="document-upload__webcam-container">
            <div class="document-upload__webcam-header">
              <h4>Capture Document with Webcam</h4>
              <button @click="stopWebcam" class="document-upload__btn document-upload__btn--danger">
                <v-icon size="18">mdi-close</v-icon>
                Close Camera
              </button>
            </div>

            <div class="document-upload__webcam-content">
              <!-- Camera Preview -->
              <div class="document-upload__webcam-preview">
                <video ref="videoRef" autoplay playsinline class="document-upload__webcam-video"></video>
                <canvas ref="canvasRef" style="display: none"></canvas>

                <button
                  @click="captureSnapshot"
                  class="document-upload__capture-btn"
                  :disabled="generatingPDF"
                >
                  <v-icon size="32">mdi-camera</v-icon>
                </button>
              </div>

              <!-- Snapshots List -->
              <div v-if="snapshots.length > 0" class="document-upload__snapshots">
                <div class="document-upload__snapshots-header">
                  <h5>Captured Pages ({{ snapshots.length }})</h5>
                  <button
                    @click="createPDFFromSnapshots"
                    class="document-upload__btn document-upload__btn--success"
                    :disabled="generatingPDF"
                  >
                    <v-icon size="18">{{ generatingPDF ? 'mdi-loading mdi-spin' : 'mdi-file-pdf-box' }}</v-icon>
                    {{ generatingPDF ? 'Creating PDF...' : 'Create PDF & Upload' }}
                  </button>
                </div>

                <div class="document-upload__snapshots-grid">
                  <div
                    v-for="(snapshot, index) in snapshots"
                    :key="snapshot.id"
                    class="document-upload__snapshot-item"
                  >
                    <img :src="snapshot.dataUrl" :alt="`Page ${index + 1}`" />
                    <div class="document-upload__snapshot-overlay">
                      <span class="document-upload__snapshot-number">{{ index + 1 }}</span>
                      <div class="document-upload__snapshot-actions">
                        <button
                          v-if="index > 0"
                          @click="moveSnapshotUp(index)"
                          class="document-upload__snapshot-btn"
                          title="Move up"
                        >
                          <v-icon size="16">mdi-arrow-up</v-icon>
                        </button>
                        <button
                          v-if="index < snapshots.length - 1"
                          @click="moveSnapshotDown(index)"
                          class="document-upload__snapshot-btn"
                          title="Move down"
                        >
                          <v-icon size="16">mdi-arrow-down</v-icon>
                        </button>
                        <button
                          @click="removeSnapshot(snapshot.id)"
                          class="document-upload__snapshot-btn document-upload__snapshot-btn--danger"
                          title="Remove"
                        >
                          <v-icon size="16">mdi-delete</v-icon>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Upload Mode -->
          <div v-else class="document-upload__upload-section">
            <div class="document-upload__upload-form">
              <!-- File Selection -->
              <div class="document-upload__field">
                <label class="document-upload__label">Select File</label>
                <div class="document-upload__file-input-wrapper">
                  <input
                    ref="fileInputRef"
                    type="file"
                    accept="*/*"
                    @change="handleFileSelect"
                    style="display: none"
                  />
                  <button
                    @click="triggerFileInput"
                    class="document-upload__btn document-upload__btn--secondary"
                    :disabled="uploading"
                  >
                    <v-icon size="18">mdi-file-upload</v-icon>
                    {{ selectedFile ? selectedFile.name : 'Choose File' }}
                  </button>
                  <button
                    @click="startWebcam"
                    class="document-upload__btn document-upload__btn--secondary"
                    :disabled="uploading"
                  >
                    <v-icon size="18">mdi-camera</v-icon>
                    Capture with Webcam
                  </button>
                </div>
              </div>

              <!-- Category -->
              <div class="document-upload__field">
                <label class="document-upload__label">Category (Optional)</label>
                <select v-model="category" class="document-upload__select" :disabled="uploading">
                  <option value="">Select category...</option>
                  <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                </select>
              </div>

              <!-- Description -->
              <div class="document-upload__field">
                <label class="document-upload__label">Description (Optional)</label>
                <textarea
                  v-model="description"
                  class="document-upload__textarea"
                  placeholder="Add a description..."
                  rows="3"
                  :disabled="uploading"
                ></textarea>
              </div>
            </div>
          </div>
        </v-card-text>

        <!-- Modal Footer -->
        <v-card-actions class="document-upload__modal-footer">
          <button
            @click="closeUploadModal"
            class="document-upload__btn document-upload__btn--secondary"
            :disabled="uploading || generatingPDF"
          >
            Cancel
          </button>
          <button
            @click="uploadDocument"
            class="document-upload__btn document-upload__btn--primary"
            :disabled="!selectedFile || uploading"
          >
            <v-icon size="18">{{ uploading ? 'mdi-loading mdi-spin' : 'mdi-upload' }}</v-icon>
            {{ uploading ? 'Uploading...' : 'Upload Document' }}
          </button>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!-- Documents List -->
    <div class="document-upload__documents-section">
      <h4 class="document-upload__documents-title">
        <v-icon>mdi-file-document</v-icon>
        Uploaded Documents ({{ documents.length }})
      </h4>

      <div v-if="loading" class="document-upload__loading">
        <v-icon size="32" class="mdi-spin">mdi-loading</v-icon>
        <p>Loading documents...</p>
      </div>

      <div v-else-if="documents.length === 0" class="document-upload__empty">
        <v-icon size="64">mdi-file-document-outline</v-icon>
        <p>No documents uploaded yet</p>
      </div>

      <div v-else class="document-upload__documents-grid">
        <div
          v-for="document in documents"
          :key="document.id"
          class="document-upload__document-card"
        >
          <div class="document-upload__document-icon">
            <v-icon size="32">{{ getFileIcon(document.file_type) }}</v-icon>
          </div>

          <div class="document-upload__document-info">
            <h5 class="document-upload__document-name">{{ document.filename }}</h5>
            <p class="document-upload__document-meta">
              <span v-if="document.category" class="document-upload__document-category">
                {{ document.category }}
              </span>
              <span class="document-upload__document-size">{{ document.formatted_file_size }}</span>
              <span class="document-upload__document-date">{{ formatDate(document.created_at) }}</span>
            </p>
            <p v-if="document.description" class="document-upload__document-description">
              {{ document.description }}
            </p>
          </div>

          <div class="document-upload__document-actions">
            <button
              @click="downloadDocument(document)"
              class="document-upload__document-btn"
              title="Download"
            >
              <v-icon size="18">mdi-download</v-icon>
            </button>
            <button
              @click="deleteDocument(document.id)"
              class="document-upload__document-btn document-upload__document-btn--danger"
              title="Delete"
            >
              <v-icon size="18">mdi-delete</v-icon>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.document-upload {
  background-color: var(--color-white);
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.document-upload__header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.document-upload__title {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 20px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0;
}

/* Modal Styles */
.document-upload__modal {
  border-radius: 12px !important;
}

.document-upload__modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 24px !important;
  border-bottom: 1px solid var(--color-border);
  background-color: #f9fafb;
}

.document-upload__modal-title {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 20px;
  font-weight: 600;
  color: var(--color-text-primary);
}

.document-upload__modal-close {
  width: 32px;
  height: 32px;
  border-radius: 6px;
  background-color: transparent;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
  color: var(--color-text-secondary);
}

.document-upload__modal-close:hover:not(:disabled) {
  background-color: rgba(0, 0, 0, 0.05);
  color: var(--color-text-primary);
}

.document-upload__modal-close:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.document-upload__modal-content {
  padding: 24px !important;
  max-height: 70vh;
}

.document-upload__modal-footer {
  padding: 16px 24px !important;
  border-top: 1px solid var(--color-border);
  background-color: #f9fafb;
  gap: 12px;
  justify-content: flex-end;
}

/* Error Messages */
.document-upload__error,
.document-upload__webcam-error {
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

.document-upload__error-close {
  margin-left: auto;
  background: none;
  border: none;
  cursor: pointer;
  color: #EF4444;
  padding: 4px;
  display: flex;
  align-items: center;
}

/* Webcam Container */
.document-upload__webcam-container {
  background-color: #f9fafb;
  border-radius: 8px;
  padding: 20px;
  margin-bottom: 24px;
}

.document-upload__webcam-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.document-upload__webcam-header h4 {
  font-size: 18px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0;
}

.document-upload__webcam-content {
  display: flex;
  gap: 20px;
}

.document-upload__webcam-preview {
  flex: 1;
  position: relative;
  background-color: #000;
  border-radius: 8px;
  overflow: hidden;
  aspect-ratio: 4 / 3;
  max-width: 640px;
}

.document-upload__webcam-video {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.document-upload__capture-btn {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background-color: var(--color-primary);
  color: white;
  border: 4px solid white;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.document-upload__capture-btn:hover:not(:disabled) {
  transform: translateX(-50%) scale(1.1);
  background-color: var(--color-primary-dark);
}

.document-upload__capture-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* Snapshots */
.document-upload__snapshots {
  flex: 1;
  max-width: 400px;
}

.document-upload__snapshots-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.document-upload__snapshots-header h5 {
  font-size: 16px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0;
}

.document-upload__snapshots-grid {
  display: grid;
  gap: 12px;
  max-height: 500px;
  overflow-y: auto;
}

.document-upload__snapshot-item {
  position: relative;
  border-radius: 6px;
  overflow: hidden;
  border: 2px solid var(--color-border);
}

.document-upload__snapshot-item img {
  width: 100%;
  height: auto;
  display: block;
}

.document-upload__snapshot-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(to bottom, rgba(0,0,0,0.5) 0%, transparent 30%, transparent 70%, rgba(0,0,0,0.5) 100%);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 8px;
}

.document-upload__snapshot-number {
  background-color: var(--color-primary);
  color: white;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  font-weight: 600;
  align-self: flex-start;
}

.document-upload__snapshot-actions {
  display: flex;
  gap: 6px;
  justify-content: flex-end;
}

.document-upload__snapshot-btn {
  width: 32px;
  height: 32px;
  border-radius: 4px;
  background-color: rgba(255, 255, 255, 0.9);
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
}

.document-upload__snapshot-btn:hover {
  background-color: white;
  transform: scale(1.1);
}

.document-upload__snapshot-btn--danger {
  background-color: rgba(239, 68, 68, 0.9);
  color: white;
}

.document-upload__snapshot-btn--danger:hover {
  background-color: #EF4444;
}

/* Upload Section */
.document-upload__upload-section {
  margin-bottom: 0;
}

.document-upload__upload-form {
  width: 100%;
}

.document-upload__field {
  margin-bottom: 16px;
  text-align: left;
}

.document-upload__label {
  display: block;
  font-size: 14px;
  font-weight: 500;
  color: var(--color-text-primary);
  margin-bottom: 8px;
}

.document-upload__file-input-wrapper {
  display: flex;
  gap: 12px;
}

.document-upload__select,
.document-upload__textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid var(--color-border);
  border-radius: 6px;
  font-size: 14px;
  color: var(--color-text-primary);
  background-color: white;
  transition: all 0.2s;
}

.document-upload__select:focus,
.document-upload__textarea:focus {
  outline: none;
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(37, 95, 66, 0.1);
}

.document-upload__textarea {
  resize: vertical;
  font-family: inherit;
}

/* Buttons */
.document-upload__btn {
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

.document-upload__btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.document-upload__btn--primary {
  background-color: var(--color-primary);
  color: white;
}

.document-upload__modal-footer .document-upload__btn--primary {
  min-width: 150px;
}

.document-upload__btn--primary:hover:not(:disabled) {
  background-color: var(--color-primary-dark);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.2);
}

.document-upload__btn--secondary {
  background-color: var(--color-light-gray);
  color: var(--color-text-primary);
  border: 1px solid var(--color-border);
  flex: 1;
}

.document-upload__btn--secondary:hover:not(:disabled) {
  background-color: var(--color-gray);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.document-upload__btn--success {
  background-color: #10B981;
  color: white;
}

.document-upload__btn--success:hover:not(:disabled) {
  background-color: #059669;
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
}

.document-upload__btn--danger {
  background-color: #EF4444;
  color: white;
}

.document-upload__btn--danger:hover:not(:disabled) {
  background-color: #DC2626;
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
}

/* Documents Section */
.document-upload__documents-section {
  margin-top: 32px;
}

.document-upload__documents-title {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 18px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0 0 16px 0;
}

.document-upload__loading,
.document-upload__empty {
  text-align: center;
  padding: 48px 24px;
  color: var(--color-text-secondary);
}

.document-upload__loading p,
.document-upload__empty p {
  margin-top: 12px;
  font-size: 14px;
}

.document-upload__documents-grid {
  display: grid;
  gap: 12px;
}

.document-upload__document-card {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 16px;
  background-color: #f9fafb;
  border: 1px solid var(--color-border);
  border-radius: 8px;
  transition: all 0.2s;
}

.document-upload__document-card:hover {
  background-color: #f3f4f6;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.document-upload__document-icon {
  width: 48px;
  height: 48px;
  border-radius: 8px;
  background-color: var(--color-primary);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.document-upload__document-info {
  flex: 1;
  min-width: 0;
}

.document-upload__document-name {
  font-size: 15px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0 0 6px 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.document-upload__document-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  font-size: 13px;
  color: var(--color-text-secondary);
  margin: 0;
}

.document-upload__document-category {
  background-color: var(--color-primary);
  color: white;
  padding: 2px 8px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 500;
}

.document-upload__document-description {
  font-size: 13px;
  color: var(--color-text-secondary);
  margin: 6px 0 0 0;
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}

.document-upload__document-actions {
  display: flex;
  gap: 8px;
  flex-shrink: 0;
}

.document-upload__document-btn {
  width: 36px;
  height: 36px;
  border-radius: 6px;
  background-color: white;
  border: 1px solid var(--color-border);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
  color: var(--color-text-primary);
}

.document-upload__document-btn:hover {
  background-color: var(--color-light-gray);
  transform: scale(1.1);
}

.document-upload__document-btn--danger {
  color: #EF4444;
}

.document-upload__document-btn--danger:hover {
  background-color: rgba(239, 68, 68, 0.1);
  border-color: #EF4444;
}

/* Responsive */
@media (max-width: 768px) {
  .document-upload__webcam-content {
    flex-direction: column;
  }

  .document-upload__snapshots {
    max-width: 100%;
  }

  .document-upload__file-input-wrapper {
    flex-direction: column;
  }

  .document-upload__document-card {
    flex-wrap: wrap;
  }

  .document-upload__document-actions {
    width: 100%;
    justify-content: flex-end;
  }
}

/* Animations */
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



