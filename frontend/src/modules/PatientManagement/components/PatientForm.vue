<script setup>
import { ref, computed } from 'vue'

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

const form = ref({
  name: props.patient?.name || '',
  mrn: props.patient?.mrn || '',
  email: props.patient?.email || '',
  phone: props.patient?.phone || '',
  date_of_birth: props.patient?.date_of_birth || '',
  gender: props.patient?.gender || 'male',
  blood_type: props.patient?.blood_type || 'O+',
  address: props.patient?.address || '',
  city: props.patient?.city || '',
  state: props.patient?.state || '',
  postal_code: props.patient?.postal_code || '',
  country: props.patient?.country || '',
  emergency_contact_name: props.patient?.emergency_contact_name || '',
  emergency_contact_phone: props.patient?.emergency_contact_phone || '',
  allergies: props.patient?.allergies || '',
  medical_history: props.patient?.medical_history || '',
  status: props.patient?.status || 'active',
})

const errors = ref({})

const isEditing = computed(() => !!props.patient?.id)

const validateForm = () => {
  errors.value = {}

  if (!form.value.name?.trim()) {
    errors.value.name = 'Name is required'
  }
  if (!form.value.email?.trim()) {
    errors.value.email = 'Email is required'
  } else if (!form.value.email.includes('@')) {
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

const handleSubmit = () => {
  if (validateForm()) {
    emit('submit', form.value)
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

          <div class="patient-form__field">
            <label class="patient-form__label">Email *</label>
            <input
              v-model="form.email"
              type="email"
              class="patient-form__input"
              :class="{ 'patient-form__input--error': errors.email }"
              placeholder="Enter email address"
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

