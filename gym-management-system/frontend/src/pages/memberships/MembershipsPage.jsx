import { useQuery } from '@tanstack/react-query';
import api from '../../lib/api';

export default function MembershipsPage() {
  const { data } = useQuery({
    queryKey: ['memberships'],
    queryFn: () => api.get('/memberships?include=member,package&per_page=50').then(r => r.data),
  });
  return (
    <div className="space-y-6">
      <h2 className="text-4xl font-display font-bold">Memberships</h2>
      <div className="card overflow-x-auto">
        <table className="w-full text-sm">
          <thead className="text-left text-xs text-zinc-500 uppercase"><tr><th className="py-3">Invoice</th><th>Member</th><th>Package</th><th>Period</th><th>Total</th><th>Status</th></tr></thead>
          <tbody>
            {(data?.data || []).map((m) => (
              <tr key={m.id} className="border-t border-ink-800 table-row-hover">
                <td className="py-3 font-mono text-xs">{m.invoice_number}</td>
                <td>{m.member?.full_name}</td>
                <td className="text-zinc-400">{m.package?.name}</td>
                <td className="text-zinc-400">{m.start_date} → {m.end_date}</td>
                <td>₹{Number(m.total).toLocaleString()}</td>
                <td><span className="badge bg-ink-800 text-zinc-300">{m.status}</span></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
