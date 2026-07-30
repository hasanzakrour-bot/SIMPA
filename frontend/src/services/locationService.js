import { apiClient, apiData } from './apiClient'

export const locationService = {
  async countries() { return apiData(await apiClient.get('/locations/countries')) },
  async governorates(countryId) {
    if (!countryId) return []
    return apiData(await apiClient.get(`/locations/countries/${countryId}/governorates`))
  },
  async cities(governorateId) {
    if (!governorateId) return []
    return apiData(await apiClient.get(`/locations/governorates/${governorateId}/cities`))
  },
}
