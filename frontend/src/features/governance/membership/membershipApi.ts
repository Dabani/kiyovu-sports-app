import { apiClient } from '../../../lib/apiClient';

export const membershipApi = {
  listApplications: (params: Record<string, unknown>) => apiClient.get('/governance/membership-applications', { params }),
  getApplication: (id: number) => apiClient.get(`/governance/membership-applications/${id}`),
  createApplication: (payload: Record<string, unknown>) => apiClient.post('/governance/membership-applications', payload),
  approveApplication: (id: number, notes?: string) =>
    apiClient.post(`/governance/membership-applications/${id}/approve`, { decision_notes: notes }),
  rejectApplication: (id: number, notes: string) =>
    apiClient.post(`/governance/membership-applications/${id}/reject`, { decision_notes: notes }),

  listMembers: (params: Record<string, unknown>) => apiClient.get('/governance/members', { params }),
  updateMember: (id: number, payload: Record<string, unknown>) => apiClient.put(`/governance/members/${id}`, payload),
};
