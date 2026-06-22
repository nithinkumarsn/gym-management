import { NavLink, Outlet, useNavigate } from 'react-router-dom';
import { useAuthStore } from '../../store/auth';
import {
  LayoutDashboard, Building2, Store, Users, Package, BadgeIndianRupee,
  CalendarCheck2, ScrollText, LogOut,
} from 'lucide-react';

const NAV = [
  { to: '/dashboard',   label: 'Dashboard',   icon: LayoutDashboard, roles: ['*'] },
  { to: '/gyms',        label: 'Gyms',        icon: Building2,       roles: ['super_admin'] },
  { to: '/branches',    label: 'Branches',    icon: Store,           roles: ['super_admin','gym_owner','branch_manager'] },
  { to: '/members',     label: 'Members',     icon: Users,           roles: ['*'] },
  { to: '/packages',    label: 'Packages',    icon: Package,         roles: ['super_admin','gym_owner','accountant'] },
  { to: '/memberships', label: 'Memberships', icon: ScrollText,      roles: ['*'] },
  { to: '/payments',    label: 'Payments',    icon: BadgeIndianRupee,roles: ['super_admin','gym_owner','branch_manager','reception_staff','accountant'] },
  { to: '/attendance',  label: 'Attendance',  icon: CalendarCheck2,  roles: ['*'] },
];

export default function AppShell() {
  const { user, roles, logout } = useAuthStore();
  const navigate = useNavigate();

  const visible = NAV.filter((n) =>
    n.roles.includes('*') || n.roles.some((r) => roles.includes(r))
  );

  return (
    <div className="min-h-screen flex">
      <aside className="w-64 shrink-0 border-r border-ink-800 bg-ink-900 flex flex-col">
        <div className="p-6 border-b border-ink-800">
          <h1 className="text-2xl font-display font-bold text-accent">FlexFit</h1>
          <p className="text-xs text-zinc-500 mt-1">Multi-Gym OS</p>
        </div>
        <nav className="flex-1 p-3 space-y-1">
          {visible.map(({ to, label, icon: Icon }) => (
            <NavLink
              key={to} to={to}
              data-testid={`nav-${label.toLowerCase()}`}
              className={({ isActive }) =>
                `flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                ${isActive ? 'bg-accent text-ink-950 font-medium' : 'text-zinc-400 hover:bg-ink-800 hover:text-zinc-100'}`
              }
            >
              <Icon size={18} /> {label}
            </NavLink>
          ))}
        </nav>
        <div className="p-3 border-t border-ink-800">
          <div className="px-3 py-2 text-xs text-zinc-500">
            {user?.name}<br /><span className="text-zinc-600">{roles.join(', ')}</span>
          </div>
          <button
            data-testid="logout-btn"
            onClick={() => { logout(); navigate('/login'); }}
            className="w-full flex items-center gap-2 px-3 py-2 text-sm text-zinc-400 hover:bg-ink-800 rounded-lg"
          >
            <LogOut size={16} /> Sign out
          </button>
        </div>
      </aside>

      <main className="flex-1 overflow-auto">
        <div className="max-w-7xl mx-auto p-8">
          <Outlet />
        </div>
      </main>
    </div>
  );
}
