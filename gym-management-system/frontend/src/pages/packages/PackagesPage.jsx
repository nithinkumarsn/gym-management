import { useQuery } from '@tanstack/react-query';
import api from '../../lib/api';

export default function PackagesPage() {
  const { data } = useQuery({ queryKey: ['pkgs'], queryFn: () => api.get('/packages').then(r => r.data) });
  return (
    <div className="space-y-6">
      <h2 className="text-4xl font-display font-bold">Packages</h2>
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        {(data?.data || []).map((p) => (
          <div key={p.id} className="card" data-testid={`pkg-${p.id}`}>
            <div className="flex items-start justify-between">
              <h3 className="text-lg font-display font-bold">{p.name}</h3>
              <span className="badge bg-accent/15 text-accent">{p.category}</span>
            </div>
            <div className="mt-4 flex items-end gap-2">
              <span className="text-4xl font-display font-bold">₹{Number(p.price).toLocaleString()}</span>
              <span className="text-zinc-500 text-sm pb-1">/ {p.duration_days}d</span>
            </div>
            <p className="text-sm text-zinc-400 mt-3">{p.description || 'Standard membership package.'}</p>
          </div>
        ))}
      </div>
    </div>
  );
}
