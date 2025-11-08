import axios from 'axios'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api'

/**
 * Axios client configured for Laravel Sanctum API Token authentication
 *
 * This uses stateless Bearer token authentication:
 * - No CSRF tokens required
 * - No cookies needed
 * - Tokens stored in localStorage
 * - Simple and scalable
 */
const client = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  // withCredentials removed - not needed for stateless API token auth
})

// Add request interceptor to attach Bearer token
client.interceptors.request.use(
  (config) => {
    // Add Bearer token if available
    const token = localStorage.getItem('auth_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Add response interceptor to handle 401 errors
client.interceptors.response.use(
  (response) => response,
  (error) => {
    // If unauthorized, clear token and redirect to login
    if (error.response?.status === 401) {
      localStorage.removeItem('auth_token')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

export default client

