<script setup>
import { computed } from 'vue'
import { getStatusLabel, getStatusColor, GENDER_LABELS, BLOOD_TYPE_LABELS } from '../../../constants/enums'

const props = defineProps({
  patient: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['view', 'edit', 'delete'])

const statusColor = computed(() => {
  return getStatusColor(props.patient.status)
})

const statusLabel = computed(() => {
  return getStatusLabel(props.patient.status)
})

const age = computed(() => {
  if (!props.patient.date_of_birth) return 'N/A'
  const today = new Date()
  const birthDate = new Date(props.patient.date_of_birth)
  let age = today.getFullYear() - birthDate.getFullYear()
  const monthDiff = today.getMonth() - birthDate.getMonth()
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
    age--
  }
  return age
})

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}
</script>

<template>
  <div class="patient-card">
    <div class="patient-card__header">
      <div class="patient-card__avatar">
        <img
          v-if="patient.passport_photo_url"
          :src="patient.passport_photo_url"
          :alt="patient.name"
          class="patient-card__avatar-image"
        />
        <v-icon v-else size="32">mdi-account-circle</v-icon>
      </div>
      <div class="patient-card__title-section">
        <h3 class="patient-card__name">{{ patient.name || 'Unknown' }}</h3>
        <p class="patient-card__mrn">MRN: {{ patient.mrn || 'N/A' }}</p>
      </div>
      <div class="patient-card__status" :style="{ backgroundColor: statusColor + '15', color: statusColor }">
        <span class="patient-card__status-dot" :style="{ backgroundColor: statusColor }"></span>
        {{ statusLabel }}
      </div>
    </div>

    <div class="patient-card__body">
      <div class="patient-card__info-grid">
        <div class="patient-card__info-item">
          <span class="patient-card__label">Age</span>
          <span class="patient-card__value">{{ age }} years</span>
        </div>
        <div class="patient-card__info-item">
          <span class="patient-card__label">Gender</span>
          <span class="patient-card__value">{{ GENDER_LABELS[patient.gender] || 'N/A' }}</span>
        </div>
        <div class="patient-card__info-item">
          <span class="patient-card__label">Phone</span>
          <span class="patient-card__value">{{ patient.phone || 'N/A' }}</span>
        </div>
        <div class="patient-card__info-item">
          <span class="patient-card__label">Email</span>
          <span class="patient-card__value">{{ patient.email || 'N/A' }}</span>
        </div>
      </div>

      <div class="patient-card__divider"></div>

      <div class="patient-card__meta">
        <div class="patient-card__meta-item">
          <span class="patient-card__meta-label">Registered</span>
          <span class="patient-card__meta-value">{{ formatDate(patient.created_at) }}</span>
        </div>
        <div class="patient-card__meta-item">
          <span class="patient-card__meta-label">Last Visit</span>
          <span class="patient-card__meta-value">{{ formatDate(patient.last_visit) || 'Never' }}</span>
        </div>
      </div>
    </div>

    <div class="patient-card__footer">
      <button class="patient-card__btn patient-card__btn--primary" @click="emit('view')">
        <v-icon size="18">mdi-eye</v-icon>
        View
      </button>
      <button class="patient-card__btn patient-card__btn--secondary" @click="emit('edit')">
        <v-icon size="18">mdi-pencil</v-icon>
        Edit
      </button>
      <button class="patient-card__btn patient-card__btn--danger" @click="emit('delete')">
        <v-icon size="18">mdi-trash-can</v-icon>
        Delete
      </button>
    </div>
  </div>
</template>

<style scoped>
.patient-card {
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  overflow: hidden;
  transition: all var(--transition-base);
  animation: slideInUp var(--transition-base);
}

.patient-card:hover {
  border-color: var(--color-primary);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.1);
  transform: translateY(-2px);
}

.patient-card__header {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px;
  border-bottom: 1px solid var(--color-border);
  background-color: var(--color-off-white);
}

.patient-card__avatar {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background-color: var(--color-primary);
  color: var(--color-white);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  overflow: hidden;
}

.patient-card__avatar-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.patient-card__title-section {
  flex: 1;
}

.patient-card__name {
  font-size: 16px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0;
}

.patient-card__mrn {
  font-size: 12px;
  color: var(--color-text-secondary);
  margin: 4px 0 0 0;
}

.patient-card__status {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
}

.patient-card__status-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
}

.patient-card__body {
  padding: 20px;
}

.patient-card__info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
  margin-bottom: 16px;
}

.patient-card__info-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.patient-card__label {
  font-size: 12px;
  color: var(--color-text-secondary);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.patient-card__value {
  font-size: 14px;
  color: var(--color-text-primary);
  font-weight: 500;
}

.patient-card__divider {
  height: 1px;
  background-color: var(--color-border);
  margin: 16px 0;
}

.patient-card__meta {
  display: flex;
  justify-content: space-between;
  gap: 16px;
}

.patient-card__meta-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.patient-card__meta-label {
  font-size: 11px;
  color: var(--color-text-tertiary);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.patient-card__meta-value {
  font-size: 13px;
  color: var(--color-text-secondary);
}

.patient-card__footer {
  display: flex;
  gap: 8px;
  padding: 16px 20px;
  border-top: 1px solid var(--color-border);
  background-color: var(--color-off-white);
}

.patient-card__btn {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 10px 12px;
  border: 1px solid var(--color-border);
  border-radius: 8px;
  background-color: var(--color-white);
  color: var(--color-text-primary);
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-fast);
}

.patient-card__btn:hover {
  transform: translateY(-1px);
}

.patient-card__btn--primary {
  background-color: var(--color-primary);
  color: var(--color-white);
  border-color: var(--color-primary);
}

.patient-card__btn--primary:hover {
  background-color: var(--color-primary-light);
  border-color: var(--color-primary-light);
}

.patient-card__btn--secondary {
  background-color: var(--color-light-gray);
  border-color: var(--color-border);
}

.patient-card__btn--secondary:hover {
  background-color: var(--color-gray);
}

.patient-card__btn--danger {
  background-color: rgba(239, 68, 68, 0.1);
  color: #EF4444;
  border-color: #EF4444;
}

.patient-card__btn--danger:hover {
  background-color: #EF4444;
  color: var(--color-white);
}

@media (max-width: 768px) {
  .patient-card__info-grid {
    grid-template-columns: 1fr;
  }

  .patient-card__footer {
    flex-direction: column;
  }

  .patient-card__btn {
    width: 100%;
  }
}
</style>

