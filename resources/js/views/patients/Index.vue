<template>
  <div>
    <!-- Page Header -->
    <div class="tw-flex tw-justify-between tw-items-center tw-mb-6">
      <div>
        <h1 class="tw-text-3xl tw-font-bold tw-text-gray-900">Patients</h1>
        <p class="tw-text-gray-600 tw-mt-2">Search and manage patient records</p>
      </div>
      <v-btn
        color="primary"
        prepend-icon="mdi-account-plus"
        to="/patients/create"
      >
        Register New Patient
      </v-btn>
    </div>

    <!-- Search and Filters -->
    <v-card class="tw-mb-6">
      <v-card-text>
        <v-row>
          <v-col cols="12" md="4">
            <v-text-field
              v-model="search.query"
              label="Search patients..."
              prepend-inner-icon="mdi-magnify"
              variant="outlined"
              density="compact"
              @input="debouncedSearch"
              clearable
            />
          </v-col>
          <v-col cols="12" md="2">
            <v-select
              v-model="search.gender"
              label="Gender"
              :items="genderOptions"
              variant="outlined"
              density="compact"
              clearable
            />
          </v-col>
          <v-col cols="12" md="2">
            <v-select
              v-model="search.ageRange"
              label="Age Range"
              :items="ageRangeOptions"
              variant="outlined"
              density="compact"
              clearable
            />
          </v-col>
          <v-col cols="12" md="2">
            <v-text-field
              v-model="search.mrn"
              label="MRN"
              variant="outlined"
              density="compact"
              clearable
            />
          </v-col>
          <v-col cols="12" md="2">
            <v-btn
              color="primary"
              block
              @click="searchPatients"
              :loading="loading"
            >
              Search
            </v-btn>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>

    <!-- Patients Table -->
    <v-card>
      <v-card-title>
        <span>Patient Records</span>
        <v-spacer />
        <span class="tw-text-sm tw-text-gray-600">
          {{ patients.length }} patients found
        </span>
      </v-card-title>
      
      <v-data-table
        :headers="headers"
        :items="patients"
        :loading="loading"
        :search="search.query"
        class="tw-min-h-96"
        item-value="id"
      >
        <!-- MRN Column -->
        <template v-slot:item.mrn="{ item }">
          <span class="tw-font-mono tw-text-sm tw-bg-gray-100 tw-px-2 tw-py-1 tw-rounded">
            {{ item.mrn }}
          </span>
        </template>

        <!-- Name Column -->
        <template v-slot:item.name="{ item }">
          <div>
            <div class="tw-font-medium">{{ item.first_name }} {{ item.last_name }}</div>
            <div class="tw-text-sm tw-text-gray-600">{{ item.phone }}</div>
          </div>
        </template>

        <!-- Age/Gender Column -->
        <template v-slot:item.demographics="{ item }">
          <div>
            <div>{{ calculateAge(item.date_of_birth) }} years</div>
            <div class="tw-text-sm tw-text-gray-600">{{ item.gender }}</div>
          </div>
        </template>

        <!-- Last Visit Column -->
        <template v-slot:item.last_visit="{ item }">
          <div v-if="item.last_visit">
            <div>{{ formatDate(item.last_visit.date) }}</div>
            <div class="tw-text-sm tw-text-gray-600">{{ item.last_visit.type }}</div>
          </div>
          <span v-else class="tw-text-gray-400">No visits</span>
        </template>

        <!-- Status Column -->
        <template v-slot:item.status="{ item }">
          <v-chip
            :color="getStatusColor(item.status)"
            size="small"
            variant="flat"
          >
            {{ item.status }}
          </v-chip>
        </template>

        <!-- Actions Column -->
        <template v-slot:item.actions="{ item }">
          <div class="tw-flex tw-gap-2">
            <v-btn
              icon="mdi-eye"
              size="small"
              variant="text"
              @click="viewPatient(item)"
            />
            <v-btn
              icon="mdi-pencil"
              size="small"
              variant="text"
              @click="editPatient(item)"
            />
            <v-btn
              icon="mdi-stethoscope"
              size="small"
              variant="text"
              color="primary"
              @click="startEncounter(item)"
            />
          </div>
        </template>

        <!-- No data slot -->
        <template v-slot:no-data>
          <div class="tw-text-center tw-py-8">
            <v-icon size="64" color="grey-lighten-2">mdi-account-search</v-icon>
            <div class="tw-mt-4 tw-text-gray-600">
              No patients found. Try adjusting your search criteria.
            </div>
          </div>
        </template>
      </v-data-table>
    </v-card>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { debounce } from 'lodash-es';

const router = useRouter();

// Reactive data
const patients = ref([]);
const loading = ref(false);

const search = reactive({
  query: '',
  gender: null,
  ageRange: null,
  mrn: ''
});

// Table headers
const headers = [
  { title: 'MRN', key: 'mrn', sortable: true },
  { title: 'Patient Name', key: 'name', sortable: false },
  { title: 'Age/Gender', key: 'demographics', sortable: false },
  { title: 'Last Visit', key: 'last_visit', sortable: true },
  { title: 'Status', key: 'status', sortable: true },
  { title: 'Actions', key: 'actions', sortable: false, width: '120px' }
];

// Filter options
const genderOptions = [
  { title: 'Male', value: 'male' },
  { title: 'Female', value: 'female' },
  { title: 'Other', value: 'other' }
];

const ageRangeOptions = [
  { title: '0-18 years', value: '0-18' },
  { title: '19-35 years', value: '19-35' },
  { title: '36-50 years', value: '36-50' },
  { title: '51-65 years', value: '51-65' },
  { title: '65+ years', value: '65+' }
];

// Sample data (replace with API call)
const samplePatients = [
  {
    id: 1,
    mrn: 'HP001234',
    first_name: 'John',
    last_name: 'Doe',
    phone: '+234 801 234 5678',
    date_of_birth: '1985-06-15',
    gender: 'Male',
    status: 'Active',
    last_visit: {
      date: '2025-01-10',
      type: 'OPD Consultation'
    }
  },
  {
    id: 2,
    mrn: 'HP001235',
    first_name: 'Jane',
    last_name: 'Smith',
    phone: '+234 802 345 6789',
    date_of_birth: '1990-03-22',
    gender: 'Female',
    status: 'Active',
    last_visit: {
      date: '2025-01-08',
      type: 'Follow-up'
    }
  }
];

// Methods
const searchPatients = async () => {
  loading.value = true;
  try {
    // TODO: Replace with actual API call
    // const response = await axios.get('/api/patients', { params: search });
    // patients.value = response.data.data;
    
    // For now, use sample data
    patients.value = samplePatients;
  } catch (error) {
    console.error('Failed to search patients:', error);
  } finally {
    loading.value = false;
  }
};

const debouncedSearch = debounce(searchPatients, 300);

const calculateAge = (dateOfBirth) => {
  const today = new Date();
  const birthDate = new Date(dateOfBirth);
  let age = today.getFullYear() - birthDate.getFullYear();
  const monthDiff = today.getMonth() - birthDate.getMonth();
  
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
    age--;
  }
  
  return age;
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-GB');
};

const getStatusColor = (status) => {
  switch (status.toLowerCase()) {
    case 'active': return 'success';
    case 'inactive': return 'warning';
    case 'deceased': return 'error';
    default: return 'grey';
  }
};

const viewPatient = (patient) => {
  router.push(`/patients/${patient.id}`);
};

const editPatient = (patient) => {
  router.push(`/patients/${patient.id}/edit`);
};

const startEncounter = (patient) => {
  router.push(`/encounters/create?patient_id=${patient.id}`);
};

onMounted(() => {
  searchPatients();
});
</script>
