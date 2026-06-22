import { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { Link } from 'react-router-dom';
import { Search, Plus } from 'lucide-react';
import api from '../../lib/api';

const StatusBadge = ({ s }) => {
  const map = { active: 'bg-emerald-500/15 text-emerald-400',
                expired: 'bg-rose-500/15 text-rose-400',
                frozen: 'bg-sky-500/15 text-sky-400',
                inactive: 'bg-zinc-500/15 text-zinc-400' };
  return <span className={`badge ${map[s] || ''}`}>{s}</span>;
};

export default function MembersPage() {
  const [search, setSearch] = useState('');
  const { data, isLoading } = useQuery({
    queryKey: ['members', search],
    queryFn: () => api.get('/members', { params: { 'filter[search]': search, per_page: 25, include: 'branch,activeMembership.package' } })
                       .then(r => r.data),
  });

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <h2 className="text-4xl font-display font-bold">Members</h2>
          <p className="text-zinc-500 mt-1">{data?.meta?.total ?? 0} total</p>
        </div>
        <button data-testid="add-member-btn" className="btn-primary"><Plus size={16} className="mr-1" /> Add Member</button>
      </div>

      <div className="card">
        <div className="relative mb-4">
          <Search size={16} className="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500" />
          <input data-testid="member-search"
                 className="input pl-10" placeholder="Search by name, phone, email, code…"
                 value={search} onChange={(e) => setSearch(e.target.value)} />
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead className="text-left text-xs text-zinc-500 uppercase tracking-wider">
              <tr><th className="py-3">Code</th><th>Name</th><th>Phone</th><th>Branch</th><th>Package</th><th>Status</th><th>Joined</th></tr>
            </thead>
            <tbody>
              {isLoading && <tr><td colSpan={7} className="py-8 text-center text-zinc-500">Loading…</td></tr>}
              {(data?.data || []).map((m) => (
                <tr key={m.id} className="table-row-hover border-t border-ink-800" data-testid={`member-row-${m.id}`}>
                  <td className="py-3 font-mono text-xs text-zinc-400">{m.member_code}</td>
                  <td><Link to={`/members/${m.id}`} className="hover:text-accent">{m.full_name}</Link></td>
                  <td className="text-zinc-400">{m.phone}</td>
                  <td className="text-zinc-400">{m.branch?.name}</td>
                  <td className="text-zinc-400">{m.active_membership?.package?.name || '—'}</td>
                  <td><StatusBadge s={m.status} /></td>
                  <td className="text-zinc-500">{m.joining_date}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
