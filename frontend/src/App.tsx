import { Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider, useAuth } from './lib/AuthContext';
import { AppShellLayout } from './layouts/AppShellLayout';
import LoginPage from './features/auth/LoginPage';
import DashboardPage from './features/dashboard/DashboardPage';
import UsersListPage from './features/admin/users/UsersListPage';
import UserFormPage from './features/admin/users/UserFormPage';
import UserPositionsPage from './features/admin/users/UserPositionsPage';
import SettingsLayout from './features/admin/settings/SettingsLayout';
import LookupTablesPage from './features/admin/settings/LookupTablesPage';
import TranslationsPage from './features/admin/settings/TranslationsPage';

function ProtectedRoute({ children }: { children: React.ReactNode }) {
  const { user } = useAuth();
  return user ? <>{children}</> : <Navigate to="/login" replace />;
}

function AppRoutes() {
  return (
    <Routes>
      <Route path="/login" element={<LoginPage />} />

      <Route
        element={
          <ProtectedRoute>
            <AppShellLayout />
          </ProtectedRoute>
        }
      >
        <Route path="/dashboard" element={<DashboardPage />} />

        {/* M01: Identity & Access */}
        <Route path="/admin/users" element={<UsersListPage />} />
        <Route path="/admin/users/new" element={<UserFormPage />} />
        <Route path="/admin/users/:id/edit" element={<UserFormPage />} />
        <Route path="/admin/users/:id/positions" element={<UserPositionsPage />} />

        {/* M39: System Settings */}
        <Route path="/admin/settings" element={<SettingsLayout />}>
          <Route index element={<Navigate to="lookups" replace />} />
          <Route path="lookups" element={<LookupTablesPage />} />
          <Route path="translations" element={<TranslationsPage />} />
        </Route>

        {/* Further module routes are appended here as each bundle ships,
            e.g. <Route path="/governance/members" element={<MembersListPage />} /> */}
      </Route>

      <Route path="*" element={<Navigate to="/dashboard" replace />} />
    </Routes>
  );
}

export default function App() {
  return (
    <AuthProvider>
      <AppRoutes />
    </AuthProvider>
  );
}
