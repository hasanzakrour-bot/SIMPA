import { apiClient, apiData } from './apiClient'

export const authService = {
  async register(payload) {
    return apiData(await apiClient.post('/auth/register', payload))
  },
  async login(payload) {
    return apiData(await apiClient.post('/auth/login', payload))
  },
  async me() {
    return apiData(await apiClient.get('/auth/me'))
  },
  async logout() {
    return apiData(await apiClient.post('/auth/logout'))
  },
  async logoutAll() {
    return apiData(await apiClient.post('/auth/logout-all'))
  },
}
