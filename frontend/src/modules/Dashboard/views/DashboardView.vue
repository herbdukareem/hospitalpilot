<script setup>
import { ref, computed } from 'vue'
import { useAuth } from '../../../composables/useAuth'
import { useModules } from '../../../composables/useModules'

const { userFullName } = useAuth()
const { sortedModules, switchModule } = useModules()

const stats = [
  {
    title: 'Total Patients',
    value: '1,234',
    icon: 'mdi-hospital-box',
    color: '#255F42',
    trend: '+12%',
    trendUp: true,
  },
  {
    title: 'Pending Bills',
    value: '45',
    icon: 'mdi-receipt',
    color: '#3B82F6',
    trend: '-5%',
    trendUp: false,
  },
  {
    title: 'Active Claims',
    value: '28',
    icon: 'mdi-file-document',
    color: '#F59E0B',
    trend: '+8%',
    trendUp: true,
  },
  {
    title: 'Inventory Items',
    value: '567',
    icon: 'mdi-package-variant',
    color: '#10B981',
    trend: '+3%',
    trendUp: true,
  },
]

const recentActivities = [
  { id: 1, action: 'New patient registered', time: '2 hours ago', icon: 'mdi-plus-circle' },
  { id: 2, action: 'Bill #1234 created', time: '4 hours ago', icon: 'mdi-file-plus' },
  { id: 3, action: 'Claim #567 approved', time: '1 day ago', icon: 'mdi-check-circle' },
  { id: 4, action: 'Inventory updated', time: '2 days ago', icon: 'mdi-package-check' },
]

// Filter out dashboard module from the list
const availableModules = computed(() => {
  return sortedModules.value.filter(m => m.slug !== 'dashboard')
})

function handleModuleClick(moduleSlug) {
  switchModule(moduleSlug)
}
</script>

<template>
  <div class="dashboard">
    <!-- Header -->
    <div class="dashboard__header">
      <div>
        <h1 class="dashboard__title">Welcome back, {{ userFullName }}!</h1>
        <p class="dashboard__subtitle">Here's your hospital overview and accessible modules.</p>
      </div>
    </div>

    <!-- Available Modules -->
    <div class="section-header">
      <h2 class="section-title">Your Modules</h2>
      <p class="section-subtitle">Click on any module to access its features</p>
    </div>

    <div class="modules-grid">
      <div
        v-for="module in availableModules"
        :key="module.id"
        class="module-card"
        @click="handleModuleClick(module.slug)"
      >
        <div class="module-card__icon" :style="{ backgroundColor: module.color }">
          <v-icon size="32" color="white">{{ module.icon }}</v-icon>
        </div>
        <div class="module-card__content">
          <h3 class="module-card__title">{{ module.name }}</h3>
          <p class="module-card__description">{{ module.description }}</p>
        </div>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="section-header mt-8">
      <h2 class="section-title">Quick Stats</h2>
    </div>

    <div class="stats-grid">
      <div v-for="stat in stats" :key="stat.title" class="stat-card">
        <div class="stat-card__header">
          <div class="stat-card__icon" :style="{ backgroundColor: stat.color + '15', color: stat.color }">
            <v-icon size="24">{{ stat.icon }}</v-icon>
          </div>
          <div class="stat-card__trend" :class="{ 'stat-card__trend--up': stat.trendUp }">
            <v-icon size="16">{{ stat.trendUp ? 'mdi-trending-up' : 'mdi-trending-down' }}</v-icon>
            <span>{{ stat.trend }}</span>
          </div>
        </div>
        <div class="stat-card__content">
          <p class="stat-card__label">{{ stat.title }}</p>
          <p class="stat-card__value">{{ stat.value }}</p>
        </div>
      </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
      <!-- Recent Activities -->
      <div class="card">
        <div class="card__header">
          <h2 class="card__title">Recent Activities</h2>
          <a href="#" class="card__link">View All</a>
        </div>
        <div class="activity-list">
          <div v-for="activity in recentActivities" :key="activity.id" class="activity-item">
            <div class="activity-item__icon">
              <v-icon size="18">{{ activity.icon }}</v-icon>
            </div>
            <div class="activity-item__content">
              <p class="activity-item__action">{{ activity.action }}</p>
              <p class="activity-item__time">{{ activity.time }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card">
        <div class="card__header">
          <h2 class="card__title">Quick Actions</h2>
        </div>
        <div class="actions-grid">
          <button class="action-btn">
            <v-icon size="24">mdi-plus</v-icon>
            <span>New Patient</span>
          </button>
          <button class="action-btn">
            <v-icon size="24">mdi-file-plus</v-icon>
            <span>Create Bill</span>
          </button>
          <button class="action-btn">
            <v-icon size="24">mdi-file-document-plus</v-icon>
            <span>New Claim</span>
          </button>
          <button class="action-btn">
            <v-icon size="24">mdi-package-plus</v-icon>
            <span>Add Inventory</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.dashboard {
  animation: slideInUp 0.4s ease;
}

.dashboard__header {
  margin-bottom: 32px;
}

.dashboard__title {
  font-size: 32px;
  font-weight: 700;
  color: var(--color-text-primary);
  margin-bottom: 8px;
}

.dashboard__subtitle {
  font-size: 14px;
  color: var(--color-text-secondary);
}

/* ============ SECTION HEADER ============ */
.section-header {
  margin-bottom: 24px;
}

.section-title {
  font-size: 24px;
  font-weight: 700;
  color: var(--color-text-primary);
  margin-bottom: 4px;
}

.section-subtitle {
  font-size: 14px;
  color: var(--color-text-secondary);
}

/* ============ MODULES GRID ============ */
.modules-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 20px;
  margin-bottom: 32px;
}

.module-card {
  background-color: var(--color-white);
  border: 2px solid var(--color-border);
  border-radius: 12px;
  padding: 24px;
  cursor: pointer;
  transition: all var(--transition-base);
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.module-card:hover {
  border-color: var(--color-primary);
  box-shadow: 0 8px 24px rgba(37, 95, 66, 0.15);
  transform: translateY(-4px);
}

.module-card__icon {
  width: 64px;
  height: 64px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all var(--transition-base);
}

.module-card:hover .module-card__icon {
  transform: scale(1.1) rotate(5deg);
}

.module-card__content {
  flex: 1;
}

.module-card__title {
  font-size: 18px;
  font-weight: 600;
  color: var(--color-text-primary);
  margin-bottom: 8px;
}

.module-card__description {
  font-size: 13px;
  color: var(--color-text-secondary);
  line-height: 1.5;
}

/* ============ STATS GRID ============ */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-bottom: 32px;
}

.stat-card {
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  padding: 20px;
  transition: all var(--transition-base);
  cursor: pointer;
}

.stat-card:hover {
  border-color: var(--color-primary);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.1);
  transform: translateY(-2px);
}

.stat-card__header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 16px;
}

.stat-card__icon {
  width: 48px;
  height: 48px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all var(--transition-base);
}

.stat-card:hover .stat-card__icon {
  transform: scale(1.1);
}

.stat-card__trend {
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 12px;
  font-weight: 600;
  color: #EF4444;
  padding: 4px 8px;
  background-color: rgba(239, 68, 68, 0.1);
  border-radius: 6px;
}

.stat-card__trend--up {
  color: #10B981;
  background-color: rgba(16, 185, 129, 0.1);
}

.stat-card__content {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.stat-card__label {
  font-size: 12px;
  color: var(--color-text-secondary);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.stat-card__value {
  font-size: 28px;
  font-weight: 700;
  color: var(--color-text-primary);
}

/* ============ CONTENT GRID ============ */
.content-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}

.card {
  background-color: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: 12px;
  padding: 24px;
  transition: all var(--transition-base);
}

.card:hover {
  border-color: var(--color-primary);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.1);
}

.card__header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--color-border);
}

.card__title {
  font-size: 18px;
  font-weight: 600;
  color: var(--color-text-primary);
}

.card__link {
  font-size: 12px;
  color: var(--color-primary);
  font-weight: 600;
  transition: all var(--transition-fast);
}

.card__link:hover {
  color: var(--color-primary-light);
  text-decoration: underline;
}

/* ============ ACTIVITY LIST ============ */
.activity-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.activity-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 12px;
  border-radius: 8px;
  transition: all var(--transition-fast);
}

.activity-item:hover {
  background-color: var(--color-light-gray);
}

.activity-item__icon {
  flex-shrink: 0;
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background-color: var(--color-light-gray);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--color-primary);
}

.activity-item__content {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.activity-item__action {
  font-size: 14px;
  font-weight: 500;
  color: var(--color-text-primary);
}

.activity-item__time {
  font-size: 12px;
  color: var(--color-text-tertiary);
}

/* ============ ACTIONS GRID ============ */
.actions-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}

.action-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 16px;
  background-color: var(--color-light-gray);
  border: 1px solid var(--color-border);
  border-radius: 10px;
  color: var(--color-text-primary);
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all var(--transition-base);
}

.action-btn:hover {
  background-color: var(--color-primary);
  color: var(--color-white);
  border-color: var(--color-primary);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(37, 95, 66, 0.2);
}

/* ============ ANIMATIONS ============ */
@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* ============ RESPONSIVE ============ */
@media (max-width: 768px) {
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }

  .content-grid {
    grid-template-columns: 1fr;
  }

  .actions-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .dashboard__title {
    font-size: 24px;
  }
}

@media (max-width: 480px) {
  .stats-grid {
    grid-template-columns: 1fr;
  }

  .actions-grid {
    grid-template-columns: 1fr;
  }
}
</style>

