<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  patientId: {
    type: [String, Number],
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

const emit = defineEmits(['upload', 'delete'])

const passportFile = ref(null)
const idCardFile = ref(null)
const passportPreview = ref(props.documents?.passport || null)
const idCardPreview = ref(props.documents?.id_card || null)
const uploading = ref(false)
const uploadProgress = ref({ passport: 0, id_card: 0 })

const passportInput = ref(null)
const idCardInput = ref(null)

const handlePassportSelect = (event) => {
  const file = event.target.files?.[0]
  if (file) {
    if (!file.type.startsWith('image/')) {
      alert('Please select an image file for passport')
      return
    }
    if (file.size > 5 * 1024 * 1024) {
      alert('File size must be less than 5MB')
      return
    }
    passportFile.value = file
    const reader = new FileReader()
    reader.onload = (e) => {
      passportPreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const handleIdCardSelect = (event) => {
  const file = event.target.files?.[0]
  if (file) {
    if (!file.type.startsWith('image/')) {
      alert('Please select an image file for ID card')
      return
    }
    if (file.size > 5 * 1024 * 1024) {
      alert('File size must be less than 5MB')
      return
    }
    idCardFile.value = file
    const reader = new FileReader()
    reader.onload = (e) => {
      idCardPreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const uploadPassport = async () => {
  if (!passportFile.value) return
  uploading.value = true
  try {
    const formData = new FormData()
    formData.append('document', passportFile.value)
    formData.append('type', 'passport')
    emit('upload', { type: 'passport', file: passportFile.value, preview: passportPreview.value })
    passportFile.value = null
  } catch (error) {
    console.error('Error uploading passport:', error)
  } finally {
    uploading.value = false
  }
}

const uploadIdCard = async () => {
  if (!idCardFile.value) return
  uploading.value = true
  try {
    const formData = new FormData()
    formData.append('document', idCardFile.value)
    formData.append('type', 'id_card')
    emit('upload', { type: 'id_card', file: idCardFile.value, preview: idCardPreview.value })
    idCardFile.value = null
  } catch (error) {
    console.error('Error uploading ID card:', error)
  } finally {
    uploading.value = false
  }
}

const deletePassport = () => {
  passportPreview.value = null
  passportFile.value = null
  emit('delete', 'passport')
}

const deleteIdCard = () => {
  idCardPreview.value = null
  idCardFile.value = null
  emit('delete', 'id_card')
}

const triggerPassportInput = () => {
  passportInput.value?.click()
}

const triggerIdCardInput = () => {
  idCardInput.value?.click()
}
</script>

<template>
  <div class="document-upload">
    <h3 class="document-upload__title">
      <v-icon>mdi-file-document</v-icon>
      Patient Documents
    </h3>

    <div class="document-upload__grid">
      <!-- Passport Upload -->
      <div class="document-upload__card">
        <div class="document-upload__header">
          <v-icon>mdi-passport</v-icon>
          <h4>Passport</h4>
        </div>

        <div v-if="passportPreview" class="document-upload__preview">
          <img :src="passportPreview" :alt="'Passport'" class="document-upload__image" />
          <div class="document-upload__preview-actions">
            <button
              type="button"
              class="document-upload__btn document-upload__btn--danger"
              @click="deletePassport"
              :disabled="uploading"
            >
              <v-icon size="18">mdi-trash-can</v-icon>
              Delete
            </button>
          </div>
        </div>

        <div v-else class="document-upload__empty">
          <v-icon size="48">mdi-image-plus</v-icon>
          <p>No passport uploaded</p>
        </div>

        <div class="document-upload__actions">
          <input
            ref="passportInput"
            type="file"
            accept="image/*"
            style="display: none"
            @change="handlePassportSelect"
          />
          <button
            type="button"
            class="document-upload__btn document-upload__btn--primary"
            @click="triggerPassportInput"
            :disabled="uploading"
          >
            <v-icon size="18">mdi-upload</v-icon>
            {{ passportFile ? 'Change' : 'Upload' }}
          </button>
          <button
            v-if="passportFile"
            type="button"
            class="document-upload__btn document-upload__btn--success"
            @click="uploadPassport"
            :disabled="uploading"
          >
            <v-icon size="18">mdi-check</v-icon>
            Save
          </button>
        </div>
      </div>

      <!-- ID Card Upload -->
      <div class="document-upload__card">
        <div class="document-upload__header">
          <v-icon>mdi-id-card</v-icon>
          <h4>ID Card</h4>
        </div>

        <div v-if="idCardPreview" class="document-upload__preview">
          <img :src="idCardPreview" :alt="'ID Card'" class="document-upload__image" />
          <div class="document-upload__preview-actions">
            <button
              type="button"
              class="document-upload__btn document-upload__btn--danger"
              @click="deleteIdCard"
              :disabled="uploading"
            >
              <v-icon size="18">mdi-trash-can</v-icon>
              Delete
            </button>
          </div>
        </div>

        <div v-else class="document-upload__empty">
          <v-icon size="48">mdi-image-plus</v-icon>
          <p>No ID card uploaded</p>
        </div>

        <div class="document-upload__actions">
          <input
            ref="idCardInput"
            type="file"
            accept="image/*"
            style="display: none"
            @change="handleIdCardSelect"
          />
          <button
            type="button"
            class="document-upload__btn document-upload__btn--primary"
            @click="triggerIdCardInput"
            :disabled="uploading"
          >
            <v-icon size="18">mdi-upload</v-icon>
            {{ idCardFile ? 'Change' : 'Upload' }}
          </button>
          <button
            v-if="idCardFile"
            type="button"
            class="document-upload__btn document-upload__btn--success"
            @click="uploadIdCard"
            :disabled="uploading"
          >
            <v-icon size="18">mdi-check</v-icon>
            Save
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.document-upload {
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  padding: 24px;
  margin-top: 24px;
}

.document-upload__title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 18px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0 0 20px 0;
}

.document-upload__grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}

.document-upload__card {
  border: 1px solid var(--color-border);
  border-radius: 8px;
  padding: 16px;
  background-color: var(--color-off-white);
  transition: all var(--transition-base);
}

.document-upload__card:hover {
  border-color: var(--color-primary);
  box-shadow: 0 2px 8px rgba(37, 95, 66, 0.08);
}

.document-upload__header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 16px;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--color-border);
}

.document-upload__header h4 {
  font-size: 14px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0;
}

.document-upload__preview {
  margin-bottom: 16px;
  border-radius: 8px;
  overflow: hidden;
  background-color: var(--color-white);
}

.document-upload__image {
  width: 100%;
  height: 200px;
  object-fit: cover;
  display: block;
}

.document-upload__preview-actions {
  padding: 12px;
  display: flex;
  gap: 8px;
  justify-content: flex-end;
  background-color: var(--color-off-white);
}

.document-upload__empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 32px 16px;
  color: var(--color-text-secondary);
  text-align: center;
}

.document-upload__empty p {
  font-size: 14px;
  margin: 0;
}

.document-upload__actions {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.document-upload__btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 8px 16px;
  border: 1px solid var(--color-border);
  border-radius: 6px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: all var(--transition-base);
  background-color: var(--color-white);
  color: var(--color-text-primary);
}

.document-upload__btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.document-upload__btn--primary {
  background-color: var(--color-primary);
  color: var(--color-white);
  border-color: var(--color-primary);
}

.document-upload__btn--primary:hover:not(:disabled) {
  background-color: #1e4d35;
  box-shadow: 0 2px 8px rgba(37, 95, 66, 0.2);
}

.document-upload__btn--success {
  background-color: #10B981;
  color: var(--color-white);
  border-color: #10B981;
}

.document-upload__btn--success:hover:not(:disabled) {
  background-color: #059669;
  box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
}

.document-upload__btn--danger {
  background-color: rgba(239, 68, 68, 0.1);
  color: #EF4444;
  border-color: #EF4444;
}

.document-upload__btn--danger:hover:not(:disabled) {
  background-color: #EF4444;
  color: var(--color-white);
}

@media (max-width: 768px) {
  .document-upload__grid {
    grid-template-columns: 1fr;
  }
}
</style>

