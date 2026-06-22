import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import toast from 'react-hot-toast';
import api from '../../lib/api';

export default function AttendancePage() {
  const qc = useQueryClient();
  const today = useQuery({ queryKey: ['att-today-list'], queryFn: () => api.get('/attendance-today').then(r => r.data) });

  const checkIn = useMutation({
    mutationFn: (member_id) => api.post('/attendance/check-in', { member_id }),
    onSuccess: () => { toast.success('Checked in'); qc.invalidateQueries({ queryKey: ['att-today-list'] }); },
    onError: (e) => toast.error(e.response?.data?.message || 'Failed'),
  });

  return (
    <div className="space-y-6">
      <h2 className="text-4xl font-display font-bold">Attendance — Today</h2>

      <form className="card flex gap-3" onSubmit={(e) => { e.preventDefault(); const id = e.target.elements.member_id.value; checkIn.mutate(Number(id)); }}>
        <input name="member_id" type="number" placeholder="Member ID" className="input max-w-xs" data-testid="checkin-member-id" />
        <button className="btn-primary" data-testid="checkin-submit">Check-in</button>
      </form>

      <div className="card overflow-x-auto">
        <table className="w-full text-sm">
          <thead className="text-left text-xs text-zinc-500 uppercase"><tr><th className="py-3">Member</th><th>Check-in</th><th>Check-out</th><th>Source</th></tr></thead>
          <tbody>
            {(today.data?.data || []).map((a) => (
              <tr key={a.id} className="border-t border-ink-800">
                <td className="py-3">{a.member?.full_name || a.member_id}</td>
                <td className="text-zinc-400">{a.check_in_at}</td>
                <td className="text-zinc-400">{a.check_out_at || '—'}</td>
                <td><span className="badge bg-ink-800">{a.source}</span></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
