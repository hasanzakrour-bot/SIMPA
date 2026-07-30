import { apiClient, apiData } from './apiClient'

export const verificationService = {
  async get(type) { return apiData(await apiClient.get(`/verifications/${type}`)) },
  async upload(type, documentType, file) {
    const form = new FormData()
    form.append('document_type', documentType)
    form.append('file', file)
    return apiData(await apiClient.post(`/verifications/${type}/documents`, form, {
      headers: { 'Content-Type': 'multipart/form-data' },
    }))
  },
  async submit(type, metadata) {
    return apiData(await apiClient.post(`/verifications/${type}/submit`, { metadata }))
  },
  async removeDocument(documentId) {
    return apiData(await apiClient.delete(`/verifications/documents/${documentId}`))
  },
  async downloadDocument(documentId) {
    return apiClient.get(`/verifications/documents/${documentId}/download`, { responseType: 'blob' })
  },
  async adminList(params) {
    const response = await apiClient.get('/admin/verifications', { params })
    return { items: response.data?.data || [], meta: response.data?.meta || {} }
  },
  async adminShow(id) { return apiData(await apiClient.get(`/admin/verifications/${id}`)) },
  async review(id, payload) { return apiData(await apiClient.post(`/admin/verifications/${id}/review`, payload)) },
}
