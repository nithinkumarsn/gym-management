import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import toast from 'react-hot-toast';
import api from '../../lib/api';
import { useAuthStore } from '../../store/auth';

export default function LoginPage() {
  const [email, setEmail] = useState('owner@gym.test');
  const [password, setPassword] = useState('password');
  const [loading, setLoading] = useState(false);
  const setSession = useAuthStore((s) => s.setSession);
  const navigate = useNavigate();

  const submit = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      const { data } = await api.post('/auth/login', { email, password });
      setSession(data.data);
      toast.success('Welcome back');
      navigate('/dashboard');
    } catch (err) {
      toast.error(err.response?.data?.message || 'Login failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen grid lg:grid-cols-2">
      <div className="hidden lg:flex flex-col justify-between p-12 bg-ink-900 border-r border-ink-800">
        <h1 className="text-3xl font-display font-bold text-accent">FlexFit</h1>
        <div>
          <h2 className="text-5xl font-display font-bold leading-tight">
            Run your gym<br />
            <span className="text-accent">like a system.</span>
          </h2>
          <p className="text-zinc-400 mt-6 max-w-md">
            Multi-branch members, memberships, payments, attendance, AI plans &amp; biometric — one operating layer.
          </p>
        </div>
        <p className="text-xs text-zinc-600">© FlexFit Operating System</p>
      </div>

      <div className="flex items-center justify-center p-8">
        <form onSubmit={submit} className="w-full max-w-sm card" data-testid="login-form">
          <h3 className="text-2xl font-display font-bold mb-1">Sign in</h3>
          <p className="text-sm text-zinc-500 mb-6">Use a seeded test account.</p>

          <label className="label">Email</label>
          <input data-testid="login-email" className="input mb-4" value={email} onChange={(e) => setEmail(e.target.value)} />

          <label className="label">Password</label>
          <input data-testid="login-password" type="password" className="input mb-6" value={password} onChange={(e) => setPassword(e.target.value)} />

          <button data-testid="login-submit" disabled={loading} className="btn-primary w-full">
            {loading ? 'Signing in…' : 'Sign in'}
          </button>

          <p className="text-xs text-zinc-600 mt-4">
            owner@gym.test · manager@gym.test · reception@gym.test · trainer@gym.test (password: password)
          </p>
        </form>
      </div>
    </div>
  );
}
