// vite.config.js
import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'
import { fileURLToPath, URL } from 'node:url'

export default defineConfig(({ mode }) => {
  // Load .env, .env.development, etc.
  const env = loadEnv(mode, process.cwd(), '')

  // MUST include protocol; no trailing slash
  const apiTarget = env.VITE_API_URL || 'http://secretary-pa-system.test'

  return {
    server: {
      port: 5175,
      strictPort: true,
      host: true, // expose to LAN if you want
      proxy: {
        '/api': {
          target: apiTarget,
          changeOrigin: true,
          secure: false,
        },
      },
    },
    plugins: [vue()],
    resolve: {
      alias: {
        '@': fileURLToPath(new URL('./src', import.meta.url)),
      },
    },
  }
})
