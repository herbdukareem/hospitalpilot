<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { usePatientStore } from '../stores/patientStore'
import PatientForm from '../components/PatientForm.vue'

const router = useRouter()
const route = useRoute()
const patientStore = usePatientStore()

const isEditing = computed(() => !!route.params.id)
const successMessage = ref('')
const showSuccess = ref(false)

onMounted(async () => {
  if (isEditing.value) {
    try {
      await patientStore.fetchPatient(route.params.id)
    } catch (err) {
      console.error('Error loading patient:', err)
    }
  }
})

const handleSubmit = async (formData) => {
  try {
    if (isEditing.value) {
      await patientStore.updatePatient(route.params.id, formData)
      successMessage.value = 'Patient updated successfully!'
    } else {
      await patientStore.createPatient(formData)
      successMessage.value = 'Patient registered successfully!'
    }

    showSuccess.value = true
    setTimeout(() => {
      router.push({ name: 'PatientManagement' })
    }, 1500)
  } catch (err) {
    console.error('Error saving patient:', err)
  }
}

const handleCancel = () => {
  router.push({ name: 'PatientManagement' })
}
</script>

<template>
  <div class="patient-create-edit">
    <!-- Header -->
    <div class="patient-create-edit__header">
      <div>
        <h1 class="patient-create-edit__title">
          {{ isEditing ? 'Edit Patient' : 'Register New Patient' }}
        </h1>
        <p class="patient-create-edit__subtitle">
          {{ isEditing ? 'Update patient information' : 'Enter patient details to create a new record' }}
        </p>
      </div>
    </div>

    <!-- Success Message -->
    <transition name="fade-slide">
      <div v-if="showSuccess" class="patient-create-edit__success">
        <v-icon>mdi-check-circle</v-icon>
        {{ successMessage }}
      </div>
    </transition>

    <!-- Form -->
    <div class="patient-create-edit__form-container">
      <PatientForm
        :patient="patientStore.currentPatient"
        :loading="patientStore.loading"
        @submit="handleSubmit"
        @cancel="handleCancel"
      />
    </div>

    <!-- Breadcrumb -->
    <div class="patient-create-edit__breadcrumb">
      <button @click="router.push({ name: 'PatientManagement' })" class="patient-create-edit__breadcrumb-link">
        <v-icon size="18">mdi-arrow-left</v-icon>
        Back to Patients
      </button>
    </div>
  </div>
</template>

<style scoped>
.patient-create-edit {
  animation: slideInUp var(--transition-base);
}

.patient-create-edit__header {
  margin-bottom: 32px;
}

.patient-create-edit__title {
  font-size: 32px;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 8px 0;
}

.patient-create-edit__subtitle {
  font-size: 14px;
  color: var(--color-text-secondary);
  margin: 0;
}

.patient-create-edit__success {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px 20px;
  background-color: rgba(16, 185, 129, 0.1);
  border: 1px solid #10B981;
  border-radius: 8px;
  color: #10B981;
  font-weight: 600;
  margin-bottom: 24px;
  animation: slideInDown var(--transition-base);
}

.patient-create-edit__form-container {
  margin-bottom: 32px;
}

.patient-create-edit__breadcrumb {
  display: flex;
  justify-content: flex-start;
  padding-top: 20px;
  border-top: 1px solid var(--color-border);
}

.patient-create-edit__breadcrumb-link {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 16px;
  background-color: var(--color-light-gray);
  border: 1px solid var(--color-border);
  border-radius: 8px;
  color: var(--color-text-primary);
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-fast);
}

.patient-create-edit__breadcrumb-link:hover {
  background-color: var(--color-gray);
  border-color: var(--color-primary);
}

.fade-slide-enter-active,
.fade-slide-leave-active {
  transition: all var(--transition-base);
}

.fade-slide-enter-from {
  opacity: 0;
  transform: translateY(-10px);
}

.fade-slide-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

@media (max-width: 768px) {
  .patient-create-edit__title {
    font-size: 24px;
  }
}
</style>

