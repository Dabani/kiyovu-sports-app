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
import MembershipApplicationsPage from './features/governance/membership/MembershipApplicationsPage';
import MemberRegistryPage from './features/governance/membership/MemberRegistryPage';
import HonoraryMembershipPage from './features/governance/honorary/HonoraryMembershipPage';
import MeetingsListPage from './features/governance/meetings/MeetingsListPage';
import MeetingDetailPage from './features/governance/meetings/MeetingDetailPage';
import AuditPage from './features/governance/audit/AuditPage';
import CroCasesPage from './features/governance/cro/CroCasesPage';
import CommissionWorkPlansPage from './features/governance/commissions/CommissionWorkPlansPage';
import LegalCasesPage from './features/governance/legal/LegalCasesPage';
import ElectionsPage from './features/governance/elections/ElectionsPage';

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

        {/* M02: Membership Management */}
        <Route path="/governance/members" element={<MemberRegistryPage />} />
        <Route path="/governance/membership-applications" element={<MembershipApplicationsPage />} />

        {/* M03: Honorary Membership */}
        <Route path="/governance/honorary" element={<HonoraryMembershipPage />} />

        {/* M04/M05/M06: shared meeting engine, locked to each organ */}
        <Route path="/governance/general-assembly" element={<MeetingsListPage unitName="General Assembly" pageTitle="General Assembly" />} />
        <Route path="/governance/board" element={<MeetingsListPage unitName="Board of Directors" pageTitle="Board of Directors" />} />
        <Route path="/governance/executive" element={<MeetingsListPage unitName="Executive Organ" pageTitle="Executive Organ" />} />
        <Route path="/governance/meetings/:id" element={<MeetingDetailPage />} />

        {/* M07: Audit Organ */}
        <Route path="/governance/audit" element={<AuditPage />} />

        {/* M08: Conflict Resolution Organ */}
        <Route path="/governance/conflict-resolution" element={<CroCasesPage />} />

        {/* M09: Permanent Commissions (work plans; meetings via the shared
            meeting engine with the unit selector left open, i.e. no unitName) */}
        <Route path="/governance/commissions" element={<CommissionWorkPlansPage />} />
        <Route path="/governance/commissions/meetings" element={<MeetingsListPage pageTitle="Commission Meetings" />} />

        {/* M10: Legal Commission */}
        <Route path="/governance/legal" element={<LegalCasesPage />} />

        {/* M11: Electoral Commission */}
        <Route path="/governance/elections" element={<ElectionsPage />} />

        {/* Further module routes are appended here as each bundle ships. */}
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
