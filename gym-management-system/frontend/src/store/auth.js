import { create } from 'zustand';
import { persist } from 'zustand/middleware';

export const useAuthStore = create(
  persist(
    (set, get) => ({
      token: null,
      user: null,
      roles: [],
      permissions: [],
      setSession: (data) => set({ token: data.access_token, user: data.user, roles: data.roles, permissions: data.permissions }),
      logout: () => set({ token: null, user: null, roles: [], permissions: [] }),
      hasRole: (r) => get().roles.includes(r),
      can: (p) => get().permissions.includes(p),
    }),
    { name: 'gym-auth' }
  )
);
