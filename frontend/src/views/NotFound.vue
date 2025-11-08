<template>
  <v-app>
    <v-main class="d-flex align-center justify-center">
      <v-container>
        <v-row justify="center">
          <v-col cols="12" md="6" class="text-center">
            <v-icon size="120" color="grey-lighten-1">mdi-alert-circle-outline</v-icon>
            <h1 class="text-h2 font-weight-bold mt-4">404</h1>
            <p class="text-h5 text-grey-darken-1 mt-2">Page Not Found</p>
            <p class="text-body-1 text-grey mt-4">
              The page you are looking for doesn't exist or has been moved.
            </p>
            <v-btn
              color="primary"
              size="large"
              class="mt-6"
              @click="goHome"
            >
              Go to Dashboard
            </v-btn>
          </v-col>
        </v-row>
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

function goHome() {
  router.push({ name: 'Dashboard' })
}
</script>

