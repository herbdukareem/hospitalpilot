<script setup>
import { computed } from 'vue'
import { usePatientStore } from '../stores/patientStore'

const patientStore = usePatientStore()

const searchInput = computed({
  get: () => patientStore.searchQuery,
  set: (value) => {
    patientStore.searchQuery = value
  },
})

const clearSearch = () => {
  patientStore.searchQuery = ''
}
</script>

<template>
  <div class="search-bar">
    <div class="search-bar__container">
      <div class="search-bar__input-wrapper">
        <v-icon class="search-bar__icon">mdi-magnify</v-icon>
        <input
          v-model="searchInput"
          type="text"
          class="search-bar__input"
          placeholder="Search by name, MRN, email, or phone..."
        />
        <button
          v-if="searchInput"
          class="search-bar__clear"
          @click="clearSearch"
          title="Clear search"
        >
          <v-icon size="18">mdi-close</v-icon>
        </button>
      </div>

      <div class="search-bar__filters">
        <select v-model="patientStore.filterStatus" class="search-bar__select">
          <option value="all">All Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>

        <select v-model="patientStore.sortBy" class="search-bar__select">
          <option value="name">Sort by Name</option>
          <option value="mrn">Sort by MRN</option>
          <option value="date">Sort by Date</option>
        </select>
      </div>
    </div>
  </div>
</template>

<style scoped>
.search-bar {
  margin-bottom: 24px;
  animation: slideInDown var(--transition-base);
}

.search-bar__container {
  display: flex;
  gap: 16px;
  flex-wrap: wrap;
  align-items: center;
}

.search-bar__input-wrapper {
  flex: 1;
  min-width: 250px;
  position: relative;
  display: flex;
  align-items: center;
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 10px;
  padding: 0 12px;
  transition: all var(--transition-fast);
}

.search-bar__input-wrapper:focus-within {
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(37, 95, 66, 0.1);
}

.search-bar__icon {
  color: var(--color-text-secondary);
  margin-right: 8px;
  flex-shrink: 0;
}

.search-bar__input {
  flex: 1;
  border: none;
  outline: none;
  padding: 12px 0;
  font-size: 14px;
  color: var(--color-text-primary);
  background: transparent;
}

.search-bar__input::placeholder {
  color: var(--color-text-tertiary);
}

.search-bar__clear {
  background: none;
  border: none;
  cursor: pointer;
  color: var(--color-text-secondary);
  padding: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all var(--transition-fast);
  flex-shrink: 0;
}

.search-bar__clear:hover {
  color: var(--color-text-primary);
}

.search-bar__filters {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.search-bar__select {
  padding: 10px 12px;
  border: 1px solid var(--color-border);
  border-radius: 8px;
  background-color: var(--color-white);
  color: var(--color-text-primary);
  font-size: 14px;
  cursor: pointer;
  transition: all var(--transition-fast);
}

.search-bar__select:hover {
  border-color: var(--color-primary);
}

.search-bar__select:focus {
  outline: none;
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(37, 95, 66, 0.1);
}

@media (max-width: 768px) {
  .search-bar__container {
    flex-direction: column;
  }

  .search-bar__input-wrapper {
    min-width: 100%;
  }

  .search-bar__filters {
    width: 100%;
  }

  .search-bar__select {
    flex: 1;
    min-width: 120px;
  }
}
</style>

