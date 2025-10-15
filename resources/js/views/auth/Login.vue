<template>
  <v-app>
    <v-main>
      <v-container fluid class="tw-h-screen tw-flex tw-items-center tw-justify-center tw-bg-gradient-to-br tw-from-blue-50 tw-to-indigo-100">
        <v-row justify="center">
          <v-col cols="12" sm="8" md="6" lg="4">
            <v-card class="tw-shadow-2xl" elevation="12">
              <v-card-text class="tw-p-8">
                <!-- Logo and Title -->
                <div class="tw-text-center tw-mb-8">
                  <div class="tw-text-4xl tw-mb-4">🏥</div>
                  <h1 class="tw-text-2xl tw-font-bold tw-text-gray-800">HospitalPilot</h1>
                  <p class="tw-text-gray-600 tw-mt-2">Hospital Management System</p>
                </div>

                <!-- Login Form -->
                <v-form @submit.prevent="handleLogin" ref="loginForm">
                  <v-text-field
                    v-model="form.email"
                    label="Email Address"
                    type="email"
                    prepend-inner-icon="mdi-email"
                    variant="outlined"
                    :rules="emailRules"
                    :error-messages="errors.email"
                    class="tw-mb-4"
                    required
                  />

                  <v-text-field
                    v-model="form.password"
                    label="Password"
                    :type="showPassword ? 'text' : 'password'"
                    prepend-inner-icon="mdi-lock"
                    :append-inner-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                    @click:append-inner="showPassword = !showPassword"
                    variant="outlined"
                    :rules="passwordRules"
                    :error-messages="errors.password"
                    class="tw-mb-4"
                    required
                  />

                  <v-checkbox
                    v-model="form.remember"
                    label="Remember me"
                    class="tw-mb-4"
                  />

                  <!-- Error Alert -->
                  <v-alert
                    v-if="loginError"
                    type="error"
                    class="tw-mb-4"
                    density="compact"
                  >
                    {{ loginError }}
                  </v-alert>

                  <!-- Login Button -->
                  <v-btn
                    type="submit"
                    color="primary"
                    size="large"
                    block
                    :loading="isLoading"
                    class="tw-mb-4"
                  >
                    Sign In
                  </v-btn>

                  <!-- Forgot Password Link -->
                  <div class="tw-text-center">
                    <a href="#" class="tw-text-blue-600 tw-text-sm hover:tw-underline">
                      Forgot your password?
                    </a>
                  </div>
                </v-form>
              </v-card-text>
            </v-card>

            <!-- Demo Credentials -->
            <v-card class="tw-mt-4 tw-shadow-lg" elevation="4">
              <v-card-title class="tw-text-sm">Demo Credentials</v-card-title>
              <v-card-text class="tw-py-2">
                <div class="tw-grid tw-grid-cols-1 sm:tw-grid-cols-2 tw-gap-2 tw-text-xs">
                  <div>
                    <strong>Admin:</strong> admin@hospital.com / password
                  </div>
                  <div>
                    <strong>Doctor:</strong> doctor@hospital.com / password
                  </div>
                  <div>
                    <strong>Nurse:</strong> nurse@hospital.com / password
                  </div>
                  <div>
                    <strong>Pharmacist:</strong> pharmacist@hospital.com / password
                  </div>
                </div>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const authStore = useAuthStore();

// Form data
const form = reactive({
  email: '',
  password: '',
  remember: false
});

// UI state
const showPassword = ref(false);
const isLoading = ref(false);
const loginError = ref('');
const errors = reactive({
  email: [],
  password: []
});

// Form validation rules
const emailRules = [
  v => !!v || 'Email is required',
  v => /.+@.+\..+/.test(v) || 'Email must be valid'
];

const passwordRules = [
  v => !!v || 'Password is required',
  v => v.length >= 6 || 'Password must be at least 6 characters'
];

// Form reference
const loginForm = ref(null);

// Methods
const handleLogin = async () => {
  // Validate form
  const { valid } = await loginForm.value.validate();
  if (!valid) return;

  isLoading.value = true;
  loginError.value = '';
  errors.email = [];
  errors.password = [];

  try {
    await authStore.login({
      email: form.email,
      password: form.password,
      remember: form.remember
    });

    // Redirect to dashboard on successful login
    router.push('/dashboard');
  } catch (error) {
    console.error('Login error:', error);
    
    if (error.response?.status === 422) {
      // Validation errors
      const validationErrors = error.response.data.errors;
      if (validationErrors.email) {
        errors.email = validationErrors.email;
      }
      if (validationErrors.password) {
        errors.password = validationErrors.password;
      }
    } else if (error.response?.status === 401) {
      loginError.value = 'Invalid email or password';
    } else {
      loginError.value = 'An error occurred. Please try again.';
    }
  } finally {
    isLoading.value = false;
  }
};

// Quick login for demo
const quickLogin = (email, password) => {
  form.email = email;
  form.password = password;
  handleLogin();
};
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
