<template>
  <v-app>
    <div class="login-container">
      <!-- Left Panel - Hero Image -->
      <div class="hero-panel" :style="{ backgroundImage: `url(${clinicalStaffImage})` }">
        <div class="hero-overlay">
          <div class="hero-content">
            <div class="logo-section">
              <v-icon size="56" color="white" class="mb-4">
                mdi-hospital-building
              </v-icon>
              <h1 class="hero-title">HospitalPilot</h1>
              <p class="hero-subtitle">Modern Healthcare Management</p>
            </div>

            <div class="hero-features">
              <div class="feature-item">
                <v-icon color="white" size="24" class="feature-icon">mdi-check-circle</v-icon>
                <span>Streamlined Patient Care</span>
              </div>
              <div class="feature-item">
                <v-icon color="white" size="24" class="feature-icon">mdi-check-circle</v-icon>
                <span>Efficient Workflow Management</span>
              </div>
              <div class="feature-item">
                <v-icon color="white" size="24" class="feature-icon">mdi-check-circle</v-icon>
                <span>Comprehensive Reporting</span>
              </div>
              <div class="feature-item">
                <v-icon color="white" size="24" class="feature-icon">mdi-check-circle</v-icon>
                <span>Secure & Compliant</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Panel - Login Form -->
      <div class="form-panel">
        <div class="form-container">
          <!-- Logo for mobile -->
          <div class="mobile-logo">
            <v-icon size="48" color="primary" class="mb-2">
              mdi-hospital-building
            </v-icon>
            <h2 class="text-h5 font-weight-bold text-primary">HospitalPilot</h2>
          </div>

          <!-- Welcome Text -->
          <div class="welcome-section">
            <h2 class="welcome-title">Welcome Back</h2>
            <p class="welcome-subtitle">Sign in to access your dashboard</p>
          </div>

          <!-- Login Form -->
          <v-form @submit.prevent="handleLogin" ref="formRef" class="login-form">
            <v-text-field
              v-model="credentials.email"
              label="Email"
              type="email"
              prepend-inner-icon="mdi-email"
              variant="outlined"
              :rules="[rules.required, rules.email]"
              :disabled="loading"
              density="comfortable"
              class="mb-3"
              color="primary"
            ></v-text-field>

            <v-text-field
              v-model="credentials.password"
              label="Password"
              :type="showPassword ? 'text' : 'password'"
              prepend-inner-icon="mdi-lock"
              :append-inner-icon="showPassword ? 'mdi-eye-off' : 'mdi-eye'"
              @click:append-inner="showPassword = !showPassword"
              variant="outlined"
              :rules="[rules.required]"
              :disabled="loading"
              density="comfortable"
              class="mb-2"
              color="primary"
            ></v-text-field>

            <div class="d-flex justify-space-between align-center mb-6">
              <v-checkbox
                v-model="rememberMe"
                label="Remember me"
                color="primary"
                hide-details
                density="compact"
              ></v-checkbox>

              <a href="#" class="forgot-link">
                Forgot password?
              </a>
            </div>

            <v-alert
              v-if="error"
              type="error"
              variant="tonal"
              closable
              @click:close="clearError"
              class="mb-4"
              density="compact"
            >
              {{ error }}
            </v-alert>

            <v-btn
              type="submit"
              color="primary"
              size="large"
              block
              :loading="loading"
              class="sign-in-btn mb-6"
              elevation="0"
            >
              <span class="font-weight-medium">Sign In</span>
            </v-btn>

            <!-- Demo Credentials -->
            <div class="demo-section">
              <div class="demo-header">
                <v-divider></v-divider>
                <span class="demo-label">Quick Demo Access</span>
                <v-divider></v-divider>
              </div>

              <div class="demo-chips">
                <v-chip
                  v-for="demo in demoCredentials"
                  :key="demo.email"
                  size="small"
                  variant="outlined"
                  color="primary"
                  @click="fillDemoCredentials(demo)"
                  class="demo-chip"
                  prepend-icon="mdi-account-circle"
                >
                  {{ demo.role }}
                </v-chip>
              </div>
            </div>
          </v-form>

          <!-- Footer -->
          <div class="form-footer">
            <p class="footer-text">
              &copy; {{ new Date().getFullYear() }} HospitalPilot. All rights reserved.
            </p>
          </div>
        </div>
      </div>
    </div>
  </v-app>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useAuth } from '../../composables/useAuth'
import clinicalStaffImage from '@/assets/img/clinical_staff.jpg'

const { login, loading, error, clearError } = useAuth()

const formRef = ref(null)
const showPassword = ref(false)
const rememberMe = ref(false)

const credentials = reactive({
  email: '',
  password: '',
})

const rules = {
  required: (value) => !!value || 'This field is required',
  email: (value) => {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return pattern.test(value) || 'Invalid email address'
  },
}

const demoCredentials = [
  { role: 'Super Admin', email: 'admin@hospitalpilot.com', password: 'password' },
  { role: 'Doctor', email: 'doctor@hospitalpilot.com', password: 'password' },
  { role: 'Nurse', email: 'nurse@hospitalpilot.com', password: 'password' },
  { role: 'Pharmacist', email: 'pharmacist@hospitalpilot.com', password: 'password' },
  { role: 'Receptionist', email: 'receptionist@hospitalpilot.com', password: 'password' },
]

async function handleLogin() {
  const { valid } = await formRef.value.validate()
  
  if (!valid) return

  await login(credentials)
}

function fillDemoCredentials(demo) {
  credentials.email = demo.email
  credentials.password = demo.password
}
</script>

<style scoped>
/* ============ MAIN CONTAINER ============ */
.login-container {
  display: flex;
  height: 100vh;
  overflow: hidden;
}

/* ============ HERO PANEL (LEFT) ============ */
.hero-panel {
  flex: 1;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  position: relative;
  display: none;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(
    135deg,
    rgba(37, 95, 66, 0.95) 0%,
    rgba(37, 95, 66, 0.85) 50%,
    rgba(58, 125, 95, 0.75) 100%
  );
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 60px;
}

.hero-content {
  max-width: 500px;
  color: white;
}

.logo-section {
  text-align: center;
  margin-bottom: 60px;
}

.hero-title {
  font-size: 48px;
  font-weight: 700;
  color: white;
  margin-bottom: 12px;
  letter-spacing: -0.5px;
}

.hero-subtitle {
  font-size: 20px;
  color: rgba(255, 255, 255, 0.95);
  font-weight: 400;
  letter-spacing: 0.3px;
}

.hero-features {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.feature-item {
  display: flex;
  align-items: center;
  gap: 16px;
  font-size: 18px;
  color: white;
  font-weight: 400;
}

.feature-icon {
  flex-shrink: 0;
}

/* ============ FORM PANEL (RIGHT) ============ */
.form-panel {
  flex: 1;
  background: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 20px;
  overflow-y: auto;
}

.form-container {
  width: 100%;
  max-width: 480px;
  padding: 20px;
}

/* Mobile Logo (hidden on desktop) */
.mobile-logo {
  display: none;
  text-align: center;
  margin-bottom: 32px;
}

/* Welcome Section */
.welcome-section {
  margin-bottom: 40px;
}

.welcome-title {
  font-size: 32px;
  font-weight: 700;
  color: #1F2937;
  margin-bottom: 8px;
  letter-spacing: -0.5px;
}

.welcome-subtitle {
  font-size: 16px;
  color: #6B7280;
  font-weight: 400;
}

/* Login Form */
.login-form {
  margin-bottom: 32px;
}

.forgot-link {
  color: #255F42;
  text-decoration: none;
  font-size: 14px;
  font-weight: 500;
  transition: color 0.2s ease;
}

.forgot-link:hover {
  color: #1A4430;
  text-decoration: underline;
}

.sign-in-btn {
  height: 48px !important;
  text-transform: none;
  font-size: 16px;
  letter-spacing: 0.3px;
  border-radius: 8px;
}

/* Demo Section */
.demo-section {
  margin-top: 32px;
}

.demo-header {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 20px;
}

.demo-label {
  font-size: 13px;
  color: #6B7280;
  font-weight: 500;
  white-space: nowrap;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.demo-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  justify-content: center;
}

.demo-chip {
  cursor: pointer;
  transition: all 0.2s ease;
  font-weight: 500;
}

.demo-chip:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(37, 95, 66, 0.15);
}

/* Footer */
.form-footer {
  text-align: center;
  margin-top: 40px;
  padding-top: 24px;
  border-top: 1px solid #E5E7EB;
}

.footer-text {
  font-size: 13px;
  color: #9CA3AF;
  margin: 0;
}

/* ============ RESPONSIVE DESIGN ============ */

/* Desktop (show hero panel) */
@media (min-width: 1024px) {
  .hero-panel {
    display: block;
  }

  .form-panel {
    max-width: 50%;
  }
}

/* Tablet */
@media (max-width: 1023px) {
  .form-panel {
    padding: 32px 24px;
  }

  .mobile-logo {
    display: block;
  }

  .welcome-title {
    font-size: 28px;
  }

  .form-container {
    max-width: 500px;
  }
}

/* Mobile */
@media (max-width: 640px) {
  .form-panel {
    padding: 24px 16px;
  }

  .form-container {
    padding: 12px;
  }

  .welcome-section {
    margin-bottom: 32px;
  }

  .welcome-title {
    font-size: 24px;
  }

  .welcome-subtitle {
    font-size: 14px;
  }

  .demo-chips {
    gap: 8px;
  }

  .demo-chip {
    font-size: 12px;
  }
}

/* ============ ANIMATIONS ============ */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.form-container {
  animation: fadeIn 0.6s ease-out;
}

/* ============ CUSTOM SCROLLBAR ============ */
.form-panel::-webkit-scrollbar {
  width: 8px;
}

.form-panel::-webkit-scrollbar-track {
  background: #F3F4F6;
}

.form-panel::-webkit-scrollbar-thumb {
  background: #D1D5DB;
  border-radius: 4px;
}

.form-panel::-webkit-scrollbar-thumb:hover {
  background: #9CA3AF;
}
</style>

