import axios from 'axios'

const API = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/',
  withCredentials: true,
  headers: {
    Accept: 'application/json',
  },
})

let logoutTimer

const startSessionTimer = (expiresAtTimestamp) => {
  // Clear any existing timers
  if (logoutTimer) clearTimeout(logoutTimer)

  // If no timestamp is provided, do nothing
  if (!expiresAtTimestamp) return

  const expiresAt = expiresAtTimestamp * 1000 // Convert to milliseconds
  const warningBuffer = 5 * 60 * 1000 // Warn 5 minutes before expiration
  const now = Date.now()

  const timeUntilWarning = expiresAt - now - warningBuffer

  if (timeUntilWarning > 0) {
    logoutTimer = setTimeout(() => {
      showExpiryModal()
    }, timeUntilWarning)
  }
}

const showExpiryModal = () => {
  // TODO: Consider replacing window.confirm with a custom Vue Modal component
  // since window.confirm blocks the entire browser UI thread.
  const renew = window.confirm('Your session is about to expire. Click OK to stay logged in.')

  if (renew) {
    handleRefresh()
  } else {
    // User chose not to renew, clear timer and redirect to home/login
    if (logoutTimer) clearTimeout(logoutTimer)
    window.location.href = '/'
  }
}

const handleRefresh = async () => {
  try {
    const response = await API.post('/refresh')

    // Restart timer with the new expiry time from backend
    if (response.data && response.data.expires_at) {
      startSessionTimer(response.data.expires_at)
    }
  } catch (err) {
    // If the refresh fails (e.g., refresh token also expired), force logout
    window.location.href = '/'
    return Promise.reject(err)
  }
}

API.interceptors.response.use(
  (response) => {
    // If the backend sent a new expiry timestamp in the response, update the timer
    if (response.data && response.data.expires_at) {
      startSessionTimer(response.data.expires_at)
    }
    return response
  },
  async (error) => {
    if (error.response && error.response.status === 401) {
      const requestUrl = error.config?.url
      if (
        requestUrl &&
        !requestUrl.includes('customer') &&
        !requestUrl.includes('login') &&
        !requestUrl.includes('register')
      ) {
        try {
          const authModule = await import('@/customer/stores/auth')
          const authStore = authModule.useAuthStore()
          authStore.user = null
          authStore.isLogin = false

          const routerModule = await import('@/router')
          const router = routerModule.default
          router.push('/login')
        } catch (err) {
          console.error('Error in 401 interceptor redirection:', err)
        }
      }
    }
    // Reject 401 errors without forcing a full-page reload.
    // The app can decide how to handle protected routes and unauthenticated actions.
    return Promise.reject(error)
  },
)

export default API
