import { apiClient } from '../../../lib/apiClient';

export const meetingsApi = {
  list: (params: Record<string, unknown>) => apiClient.get('/governance/meetings', { params }),
  get: (id: number) => apiClient.get(`/governance/meetings/${id}`),
  create: (payload: Record<string, unknown>) => apiClient.post('/governance/meetings', payload),
  update: (id: number, payload: Record<string, unknown>) => apiClient.put(`/governance/meetings/${id}`, payload),
  remove: (id: number) => apiClient.delete(`/governance/meetings/${id}`),
  setAttendance: (id: number, attendees: Record<string, unknown>[]) =>
    apiClient.post(`/governance/meetings/${id}/attendance`, { attendees }),
  addResolution: (id: number, payload: Record<string, unknown>) =>
    apiClient.post(`/governance/meetings/${id}/resolutions`, payload),
};
