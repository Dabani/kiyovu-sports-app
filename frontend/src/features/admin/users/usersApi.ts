import { apiClient } from '../../../lib/apiClient';

export interface BaseRoleRef { id: number; code: string; name: string }
export interface AccountStatusRef { id: number; code: string; name: string }

export interface KiyovuUser {
  id: number;
  full_name: string;
  first_name: string;
  last_name: string;
  phone: string;
  email: string | null;
  base_role?: BaseRoleRef;
  account_status?: AccountStatusRef;
  district?: string;
  created_at: string;
}

export interface UserPositionRecord {
  id: number;
  position_id: number;
  title: string;
  unit: string;
  start_date: string;
  end_date: string | null;
}

export interface ListParams {
  q?: string;
  page?: number;
  per_page?: number;
  sort?: string;
  direction?: 'asc' | 'desc';
  filter?: Record<string, unknown>;
}

export const usersApi = {
  list: (params: ListParams) => apiClient.get('/admin/users', { params }),
  get: (id: number) => apiClient.get(`/admin/users/${id}`),
  create: (payload: Record<string, unknown>) => apiClient.post('/admin/users', payload),
  update: (id: number, payload: Record<string, unknown>) => apiClient.put(`/admin/users/${id}`, payload),
  remove: (id: number) => apiClient.delete(`/admin/users/${id}`),
  positions: (userId: number) => apiClient.get(`/admin/users/${userId}/positions`),
  assignPosition: (userId: number, payload: Record<string, unknown>) =>
    apiClient.post(`/admin/users/${userId}/positions`, payload),
  revokePosition: (userId: number, userPositionId: number) =>
    apiClient.delete(`/admin/users/${userId}/positions/${userPositionId}`),
  renewPosition: (userId: number, userPositionId: number) =>
    apiClient.post(`/admin/users/${userId}/positions/${userPositionId}/renew`),
};
