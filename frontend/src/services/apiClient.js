import axios from 'axios'

const TOKEN_KEY = 'simpa_access_token'
const LOCALE_KEY = 'simpa_locale'

export const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api/v1',
  headers: { Accept: 'application/json' },
  timeout: 30_000,
})

apiClient.interceptors.request.use((config) => {
  const token = localStorage.getItem(TOKEN_KEY)
  const locale = localStorage.getItem(LOCALE_KEY) === 'en' ? 'en' : 'ar'

  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }

  config.headers['Accept-Language'] = locale
  return config
})

apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem(TOKEN_KEY)
      window.dispatchEvent(new CustomEvent('simpa:unauthorized'))
    }

    return Promise.reject(error)
  },
)

export const tokenStorage = {
  get: () => localStorage.getItem(TOKEN_KEY),
  set: (token) => localStorage.setItem(TOKEN_KEY, token),
  clear: () => localStorage.removeItem(TOKEN_KEY),
}

export function apiData(response) {
  return response.data?.data ?? response.data
}

// Kept as a compatibility alias for components that use the newer name.
export const unwrap = apiData

function fallbackMessage() {
  return localStorage.getItem(LOCALE_KEY) === 'en'
    ? 'An unexpected error occurred. Please try again.'
    : 'حدث خطأ غير متوقع. حاول مرة أخرى.'
}

export function getApiError(error, fallback = fallbackMessage()) {
  const payload = error?.response?.data

  if (payload?.errors) {
    const firstValidationMessage = Object.values(payload.errors).flat().find(Boolean)
    if (firstValidationMessage) {
      return firstValidationMessage
    }
  }

  return payload?.message || error?.message || fallback
}

export function getValidationErrors(error) {
  return error?.response?.data?.errors || {}
}
