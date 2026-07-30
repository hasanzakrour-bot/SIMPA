import { apiClient, apiData } from './apiClient'

export const profileService = {
  async getCommon() { return apiData(await apiClient.get('/profile')) },
  async updateCommon(payload) { return apiData(await apiClient.patch('/profile', payload)) },
  async getStartupOwner() { return apiData(await apiClient.get('/profile/startup-owner')) },
  async updateStartupOwner(payload) { return apiData(await apiClient.patch('/profile/startup-owner', payload)) },
  async getInvestor() { return apiData(await apiClient.get('/profile/investor')) },
  async updateInvestor(payload) { return apiData(await apiClient.patch('/profile/investor', payload)) },
}
