import { useQuery } from '@tanstack/react-query';
import api from '../../lib/api';

export default function PaymentsPage() {
  const { data } = useQuery({
    queryKey: ['payments'],
    queryFn: () => api.get('/payments?include=member&per_page=50').then(r => r.data),
  });
  return (
    <div className="space-y-6">
      <h2 className="text-4xl font-display font-bold">Payments</h2>
      <div className="card overflow-x-auto">
        <table className="w-full text-sm">
          <thead className="text-left text-xs text-zinc-500 uppercase"><tr><th className="py-3">When</th><th>Member</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
          <tbody>
            {(data?.data || []).map((p) => (
              <tr key={p.id} className="border-t border-ink-800 table-row-hover">
                <td className="py-3 text-zinc-400">{p.paid_at}</td>
                <td>{p.member_id}</td>
                <td>₹{Number(p.amount).toLocaleString()}</td>
                <td className="text-zinc-400">{p.method}</td>
                <td><span className="badge bg-ink-800 text-zinc-300">{p.status}</span></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
