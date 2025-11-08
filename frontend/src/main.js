import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { createVuetify } from 'vuetify'
import * as components from 'vuetify/components'
import * as directives from 'vuetify/directives'
import 'vuetify/styles'
import '@mdi/font/css/materialdesignicons.css'
import './style.css'
import App from './App.vue'
import router from './router'
import { colors } from './theme/colors'

const app = createApp(App)

// Create Pinia instance
const pinia = createPinia()

// Create Vuetify instance with professional theme
const vuetify = createVuetify({
  components,
  directives,
  theme: {
    defaultTheme: 'light',
    themes: {
      light: {
        colors: {
          primary: colors.primary.main,
          secondary: colors.neutral.darkGray,
          accent: colors.primary.light,
          error: colors.semantic.error,
          warning: colors.semantic.warning,
          info: colors.semantic.info,
          success: colors.semantic.success,
          background: colors.background.primary,
          surface: colors.background.secondary,
        },
      },
    },
  },
})

app.use(pinia)
app.use(vuetify)
app.use(router)
app.mount('#app')
