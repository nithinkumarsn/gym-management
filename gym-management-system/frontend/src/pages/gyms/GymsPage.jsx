import { useQuery } from '@tanstack/react-query';
import api from '../../lib/api';

export default function GymsPage() {
  const { data } = useQuery({ queryKey: ['gyms'], queryFn: () => api.get('/gyms').then(r => r.data) });
  return (
    <div className="space-y-6">
      <h2 className="text-4xl font-display font-bold">Gyms</h2>
      <div className="grid md:grid-cols-2 gap-4">
        {(data?.data || []).map((g) => (
          <div key={g.id} className="card">
            <h3 className="text-xl font-display font-bold">{g.name}</h3>
            <p className="text-zinc-500 text-sm mt-1">{g.slug} · {g.currency}</p>
            <p className="text-zinc-400 text-sm mt-3">{g.branches?.length || 0} branches</p>
          </div>
        ))}
      </div>
    </div>
  );
}
