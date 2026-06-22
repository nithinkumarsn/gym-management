import { useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import api from '../../lib/api';

export default function MemberDetailPage() {
  const { id } = useParams();
  const { data } = useQuery({
    queryKey: ['member', id],
    queryFn: () => api.get(`/members/${id}?include=branch,memberships.package,activeMembership.package`).then(r => r.data.data),
  });

  if (!data) return <div className="text-zinc-500">Loading…</div>;

  return (
    <div className="space-y-6">
      <div>
        <p className="text-xs text-zinc-500 uppercase">{data.member_code}</p>
        <h2 className="text-4xl font-display font-bold">{data.full_name}</h2>
        <p className="text-zinc-500">{data.phone} · {data.email || 'no email'} · {data.branch?.name}</p>
      </div>

      <div className="grid lg:grid-cols-3 gap-6">
        <div className="card lg:col-span-2">
          <h3 className="text-lg font-display font-bold mb-3">Memberships</h3>
          <table className="w-full text-sm">
            <thead className="text-left text-xs text-zinc-500 uppercase"><tr><th>Invoice</th><th>Package</th><th>Period</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              {(data.memberships || []).map((m) => (
                <tr key={m.id} className="border-t border-ink-800">
                  <td className="py-2 font-mono text-xs">{m.invoice_number}</td>
                  <td>{m.package?.name}</td>
                  <td className="text-zinc-400">{m.start_date} → {m.end_date}</td>
                  <td>₹{Number(m.total).toLocaleString()}</td>
                  <td><span className="badge bg-ink-800 text-zinc-300">{m.status}</span></td>
                </tr>
              ))}
              {(!data.memberships || data.memberships.length === 0) && (
                <tr><td colSpan={5} className="py-6 text-center text-zinc-500">No memberships yet</td></tr>
              )}
            </tbody>
          </table>
        </div>

        <div className="card">
          <h3 className="text-lg font-display font-bold mb-3">Quick Info</h3>
          <dl className="text-sm space-y-2">
            <div className="flex justify-between"><dt className="text-zinc-500">Joining date</dt><dd>{data.joining_date}</dd></div>
            <div className="flex justify-between"><dt className="text-zinc-500">Gender</dt><dd>{data.gender || '—'}</dd></div>
            <div className="flex justify-between"><dt className="text-zinc-500">Status</dt><dd>{data.status}</dd></div>
            <div className="flex justify-between"><dt className="text-zinc-500">Source</dt><dd>{data.source}</dd></div>
          </dl>
        </div>
      </div>
    </div>
  );
}
