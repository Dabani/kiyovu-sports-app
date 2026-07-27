import { createContext, useContext, useState, useCallback, type ReactNode } from 'react';
import { apiClient } from './apiClient';

export interface CurrentUser {
  id: number;
  full_name: string;
  phone: string;
  email: string | null;
  base_role: string;
  permissions: string[];
  preferred_language?: string;
}

interface AuthContextValue {
  user: CurrentUser | null;
  login: (identifier: string, password: string) => Promise<void>;
  logout: () => Promise<void>;
  can: (permissionCode: string) => boolean;
}

const AuthContext = createContext<AuthContextValue | undefined>(undefined);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<CurrentUser | null>(() => {
    const stored = localStorage.getItem('kiyovu_user');
    return stored ? (JSON.parse(stored) as CurrentUser) : null;
  });

  const login = useCallback(async (identifier: string, password: string) => {
    const { data } = await apiClient.post('/auth/login', { identifier, password });
    localStorage.setItem('kiyovu_token', data.token);
    localStorage.setItem('kiyovu_user', JSON.stringify(data.user));
    setUser(data.user);
  }, []);

  const logout = useCallback(async () => {
    await apiClient.post('/auth/logout').catch(() => undefined);
    localStorage.removeItem('kiyovu_token');
    localStorage.removeItem('kiyovu_user');
    setUser(null);
  }, []);

  const can = useCallback(
    (permissionCode: string) => user?.permissions?.includes(permissionCode) ?? false,
    [user]
  );

  return (
    <AuthContext.Provider value={{ user, login, logout, can }}>{children}</AuthContext.Provider>
  );
}

export function useAuth(): AuthContextValue {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth must be used within AuthProvider');
  return ctx;
}
