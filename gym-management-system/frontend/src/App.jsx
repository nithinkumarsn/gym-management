import { Navigate, Route, Routes } from 'react-router-dom';
import { useAuthStore } from './store/auth';
import AppShell from './components/layout/AppShell';
import LoginPage from './pages/auth/LoginPage';
import DashboardPage from './pages/dashboard/DashboardPage';
import MembersPage from './pages/members/MembersPage';
import MemberDetailPage from './pages/members/MemberDetailPage';
import PackagesPage from './pages/packages/PackagesPage';
import MembershipsPage from './pages/memberships/MembershipsPage';
import PaymentsPage from './pages/payments/PaymentsPage';
import AttendancePage from './pages/attendance/AttendancePage';
import BranchesPage from './pages/branches/BranchesPage';
import GymsPage from './pages/gyms/GymsPage';

function Private({ children }) {
  const token = useAuthStore((s) => s.token);
  return token ? children : <Navigate to="/login" replace />;
}

export default function App() {
  return (
    <Routes>
      <Route path="/login" element={<LoginPage />} />
      <Route element={<Private><AppShell /></Private>}>
        <Route path="/" element={<Navigate to="/dashboard" replace />} />
        <Route path="/dashboard" element={<DashboardPage />} />
        <Route path="/gyms" element={<GymsPage />} />
        <Route path="/branches" element={<BranchesPage />} />
        <Route path="/members" element={<MembersPage />} />
        <Route path="/members/:id" element={<MemberDetailPage />} />
        <Route path="/packages" element={<PackagesPage />} />
        <Route path="/memberships" element={<MembershipsPage />} />
        <Route path="/payments" element={<PaymentsPage />} />
        <Route path="/attendance" element={<AttendancePage />} />
      </Route>
      <Route path="*" element={<Navigate to="/dashboard" replace />} />
    </Routes>
  );
}
