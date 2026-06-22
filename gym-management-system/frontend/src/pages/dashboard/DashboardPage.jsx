import { useQuery } from '@tanstack/react-query';
import api from '../../lib/api';
import { Users, BadgeIndianRupee, CalendarCheck2, AlertCircle } from 'lucide-react';

function Tile({ icon: Icon, label, value, accent }) {
  return (
    <div className="card flex items-center gap-4" data-testid={`tile-${label.toLowerCase().replace(/\s+/g,'-')}`}>
      <div className={`h-12 w-12 rounded-xl flex items-center justify-center ${accent}`}><Icon size={22} /></div>
      <div>
        <div className="text-xs text-zinc-500 uppercase tracking-wider">{label}</div>
        <div className="text-3xl font-display font-bold">{value}</div>
      </div>
    </div>
  );
}

export default function DashboardPage() {
  const members      = useQuery({ queryKey: ['m-count'], queryFn: () => api.get('/members?per_page=1').then(r => r.data.meta?.total ?? 0) });
  const todayCheckins= useQuery({ queryKey: ['att-today'], queryFn: () => api.get('/attendance-today').then(r => r.data.meta?.total ?? 0) });
  const expiring     = useQuery({ queryKey: ['m-exp'], queryFn: () => api.get('/memberships-expiring?days=7&per_page=1').then(r => r.data.meta?.total ?? 0) });
  const payments     = useQuery({ queryKey: ['pay-report'], queryFn: () => api.get('/payments-reports?group_by=day').then(r => r.data.data) });

  const mtdRevenue = (payments.data || []).reduce((s, r) => s + Number(r.total || 0), 0);

  return (
    <div className="space-y-8">
      <div>
        <h2 className="text-4xl font-display font-bold">Dashboard</h2>
        <p className="text-zinc-500 mt-1">Operational pulse across your gym network.</p>
      </div>

      <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
        <Tile icon={Users}            label="Active Members"    value={members.data ?? '—'}        accent="bg-accent/10 text-accent" />
        <Tile icon={CalendarCheck2}   label="Today's Check-ins" value={todayCheckins.data ?? '—'}  accent="bg-emerald-500/10 text-emerald-400" />
        <Tile icon={AlertCircle}      label="Expiring 7d"       value={expiring.data ?? '—'}       accent="bg-amber-500/10 text-amber-400" />
        <Tile icon={BadgeIndianRupee} label="Revenue (30d)"     value={`₹${mtdRevenue.toLocaleString()}`} accent="bg-sky-500/10 text-sky-400" />
      </div>

      <div className="card">
        <h3 className="text-xl font-display font-bold mb-4">Revenue (last 30 days)</h3>
        <div className="text-sm text-zinc-500">
          {payments.isLoading ? 'Loading…' : (payments.data?.length ? `${payments.data.length} days with collections` : 'No data')}
        </div>
      </div>
    </div>
  );
}
