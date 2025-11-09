import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import client from '../../../api/client'
import { STATUS } from '../../../constants/enums'

export const usePatientStore = defineStore('patient', () => {
  // State
  const patients = ref([])
  const currentPatient = ref(null)
  const loading = ref(false)
  const error = ref(null)
  const searchQuery = ref('')
  const filterStatus = ref('all') // all, 1 (active), 2 (inactive), 3 (archived)
  const sortBy = ref('name') // name, mrn, date

  // Fetch all patients
  const fetchPatients = async () => {
    loading.value = true
    error.value = null
    try {
      const response = await client.get('/patients')
      patients.value = response.data.data || response.data || []
    } catch (err) {
      error.value = err.message
      console.error('Error fetching patients:', err)
    } finally {
      loading.value = false
    }
  }

  // Fetch single patient
  const fetchPatient = async (id) => {
    loading.value = true
    error.value = null
    try {
      const response = await client.get(`/patients/${id}`)
      currentPatient.value = response.data.data || response.data
      return currentPatient.value
    } catch (err) {
      error.value = err.message
      console.error('Error fetching patient:', err)
      throw err
    } finally {
      loading.value = false
    }
  }

  // Create patient
  const createPatient = async (patientData) => {
    loading.value = true
    error.value = null
    try {
      // Set proper headers for FormData
      const config = patientData instanceof FormData
        ? { headers: { 'Content-Type': 'multipart/form-data' } }
        : {}

      const response = await client.post('/patients', patientData, config)
      const newPatient = response.data.data || response.data
      patients.value.push(newPatient)
      currentPatient.value = newPatient
      return newPatient
    } catch (err) {
      error.value = err.message
      console.error('Error creating patient:', err)
      throw err
    } finally {
      loading.value = false
    }
  }

  // Update patient
  const updatePatient = async (id, patientData) => {
    loading.value = true
    error.value = null
    try {
      // For FormData, we need to use POST with _method override since PUT doesn't support multipart
      let response
      if (patientData instanceof FormData) {
        patientData.append('_method', 'PUT')
        response = await client.post(`/patients/${id}`, patientData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
      } else {
        response = await client.put(`/patients/${id}`, patientData)
      }

      const updatedPatient = response.data.data || response.data
      const index = patients.value.findIndex(p => p.id === id)
      if (index !== -1) {
        patients.value[index] = updatedPatient
      }
      if (currentPatient.value?.id === id) {
        currentPatient.value = updatedPatient
      }
      return updatedPatient
    } catch (err) {
      error.value = err.message
      console.error('Error updating patient:', err)
      throw err
    } finally {
      loading.value = false
    }
  }

  // Delete patient
  const deletePatient = async (id) => {
    loading.value = true
    error.value = null
    try {
      await client.delete(`/patients/${id}`)
      patients.value = patients.value.filter(p => p.id !== id)
      if (currentPatient.value?.id === id) {
        currentPatient.value = null
      }
    } catch (err) {
      error.value = err.message
      console.error('Error deleting patient:', err)
      throw err
    } finally {
      loading.value = false
    }
  }

  // Computed properties
  const patientCount = computed(() => patients.value.length)

  const filteredPatients = computed(() => {
    let result = patients.value

    // Filter by search query
    if (searchQuery.value) {
      const query = searchQuery.value.toLowerCase()
      result = result.filter(p =>
        p.name?.toLowerCase().includes(query) ||
        p.mrn?.toLowerCase().includes(query) ||
        p.email?.toLowerCase().includes(query) ||
        p.phone?.includes(query)
      )
    }

    // Filter by status (filterStatus is now an integer: 1, 2, 3, or 'all')
    if (filterStatus.value !== 'all') {
      result = result.filter(p => p.status === parseInt(filterStatus.value))
    }

    // Sort
    result.sort((a, b) => {
      if (sortBy.value === 'name') {
        return (a.name || '').localeCompare(b.name || '')
      } else if (sortBy.value === 'mrn') {
        return (a.mrn || '').localeCompare(b.mrn || '')
      } else if (sortBy.value === 'date') {
        return new Date(b.created_at) - new Date(a.created_at)
      }
      return 0
    })

    return result
  })

  return {
    // State
    patients,
    currentPatient,
    loading,
    error,
    searchQuery,
    filterStatus,
    sortBy,
    // Actions
    fetchPatients,
    fetchPatient,
    createPatient,
    updatePatient,
    deletePatient,
    // Computed
    patientCount,
    filteredPatients,
  }
})

