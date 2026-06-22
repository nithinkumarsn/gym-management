import { useQuery } from '@tanstack/react-query';
import api from '../../lib/api';

export default function BranchesPage() {
  const { data } = useQuery({ queryKey: ['branches'], queryFn: () => api.get('/branches').then(r => r.data) });
  return (
    <div className="space-y-6">
      <h2 className="text-4xl font-display font-bold">Branches</h2>
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        {(data?.data?.data || data?.data || []).map((b) => (
          <div key={b.id} className="card">
            <h3 className="text-xl font-display font-bold">{b.name}</h3>
            <p className="text-zinc-500 text-sm mt-1 font-mono">{b.code}</p>
            <p className="text-zinc-400 text-sm mt-3">{b.city || '—'} · {b.phone || '—'}</p>
          </div>
        ))}
      </div>
    </div>
  );
}
