/**
 * Enum Constants for Patient Management
 * These values must match the backend enum values
 */

// Gender Enum (1-3)
export const GENDER = {
  MALE: 1,
  FEMALE: 2,
  OTHER: 3,
}

export const GENDER_LABELS = {
  1: 'Male',
  2: 'Female',
  3: 'Other',
}

export const GENDER_OPTIONS = [
  { value: 1, label: 'Male' },
  { value: 2, label: 'Female' },
  { value: 3, label: 'Other' },
]

// Blood Type Enum (1-8)
export const BLOOD_TYPE = {
  O_POSITIVE: 1,
  O_NEGATIVE: 2,
  A_POSITIVE: 3,
  A_NEGATIVE: 4,
  B_POSITIVE: 5,
  B_NEGATIVE: 6,
  AB_POSITIVE: 7,
  AB_NEGATIVE: 8,
}

export const BLOOD_TYPE_LABELS = {
  1: 'O Positive',
  2: 'O Negative',
  3: 'A Positive',
  4: 'A Negative',
  5: 'B Positive',
  6: 'B Negative',
  7: 'AB Positive',
  8: 'AB Negative',
}

export const BLOOD_TYPE_OPTIONS = [
  { value: 1, label: 'O Positive' },
  { value: 2, label: 'O Negative' },
  { value: 3, label: 'A Positive' },
  { value: 4, label: 'A Negative' },
  { value: 5, label: 'B Positive' },
  { value: 6, label: 'B Negative' },
  { value: 7, label: 'AB Positive' },
  { value: 8, label: 'AB Negative' },
]

// Status Enum (1-3)
export const STATUS = {
  ACTIVE: 1,
  INACTIVE: 2,
  ARCHIVED: 3,
}

export const STATUS_LABELS = {
  1: 'Active',
  2: 'Inactive',
  3: 'Archived',
}

export const STATUS_OPTIONS = [
  { value: 1, label: 'Active' },
  { value: 2, label: 'Inactive' },
  { value: 3, label: 'Archived' },
]

export const STATUS_COLORS = {
  1: '#10B981', // Green for Active
  2: '#F59E0B', // Amber for Inactive
  3: '#EF4444', // Red for Archived
}

export const STATUS_COLORS_VUETIFY = {
  1: 'success', // Green for Active
  2: 'warning', // Amber for Inactive
  3: 'error',   // Red for Archived
}

/**
 * Helper functions to get labels and colors
 */

export const getGenderLabel = (value) => {
  return GENDER_LABELS[value] || 'Unknown'
}

export const getBloodTypeLabel = (value) => {
  return BLOOD_TYPE_LABELS[value] || 'Unknown'
}

export const getStatusLabel = (value) => {
  return STATUS_LABELS[value] || 'Unknown'
}

export const getStatusColor = (value) => {
  return STATUS_COLORS[value] || '#6B7280'
}

export const getStatusColorVuetify = (value) => {
  return STATUS_COLORS_VUETIFY[value] || 'default'
}

/**
 * Get all options for dropdowns
 */
export const getAllEnumOptions = () => {
  return {
    gender: GENDER_OPTIONS,
    bloodType: BLOOD_TYPE_OPTIONS,
    status: STATUS_OPTIONS,
  }
}

