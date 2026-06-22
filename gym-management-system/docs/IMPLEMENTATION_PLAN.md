# Phased Implementation Plan

Total estimate: ~10–12 weeks for a 2-person team.

## Phase 0 — Foundations (Week 1) ★ DELIVERED IN THIS REPO
- Laravel 11 scaffold + Sanctum/JWT, Spatie Permissions
- React 18 + Vite scaffold, Tailwind, shadcn components
- Database migrations for **all** core tables (full schema)
- Multi-tenancy global scope (`gym_id`, `branch_id`)
- Auth (login/refresh/me/logout) with role-aware payload
- App shell: sidebar, topbar, gym/branch switcher
- Seeders: 1 gym, 2 branches, 7 role accounts, 5 packages, 20 members

## Phase 1 — Core MVP (Weeks 2–3) ★ DELIVERED
- Gyms / Branches CRUD
- Members CRUD + search/filter/export
- Packages CRUD
- Memberships CRUD + renew/freeze/cancel + expiry list
- Payments CRUD + refund + invoice number generation
- Attendance manual check-in/out + today view
- Role-based dashboards (basic KPI tiles)
- Form validation + API resources for all of the above

## Phase 2 — Plans & Progress (Week 4)
- Workout Plans (header + items CRUD, weekly grid UI)
- Diet Plans (meals, macros)
- Progress logs + chart endpoint
- PT Sessions (schedule, complete, no-show)

## Phase 3 — Leads & Conversion (Week 5)
- Leads CRUD + Kanban board UI
- Lead followups timeline
- Convert lead → member (+ optional membership)
- Round-robin assignment (event listener)

## Phase 4 — Notifications & Background Jobs (Week 6)
- WhatsApp provider abstraction (Meta Cloud API default + Twilio adapter)
- Notification templates (DB-backed, Blade-rendered)
- Events → listeners → queued jobs
- Schedules: expiring soon (7d / 1d), expired, inactivity
- Notification log + retry endpoint
- Horizon dashboard

## Phase 5 — AI Recommendations (Week 7)
- `AIProvider` interface + `ClaudeSonnetProvider` (Claude 4.5)
- Prompt builders for: workout, diet, re-engagement, upsell
- Streaming endpoint (SSE) + non-streaming fallback
- `ai_recommendations` log + cost tracking
- UI: AI panel on member detail

## Phase 6 — Biometric Integration (Week 8)
- `BiometricAdapter` interface (`fetch`, `push`, `verifyWebhook`)
- Adapters: ZKTeco (TCP/HTTP), ESSL, Mantra
- Public webhook endpoint with HMAC verification
- `IngestBiometricEvent` job resolves to `Attendance`
- Device management UI + manual sync

## Phase 7 — Reports & Polish (Week 9)
- Revenue / churn / attendance / trainer-performance reports
- CSV / XLSX / PDF export
- Audit log viewer
- Settings polish, timezone-aware datetimes
- Performance: query indexes review, N+1 audits, caching dashboards

## Phase 8 — Hardening (Weeks 10–11)
- E2E tests (Pest + Cypress)
- Load testing (k6) — target 200 req/s on members list
- Security audit: OWASP top 10, rate limits, CSRF for web flows
- CI/CD (GitHub Actions): test → build → deploy
- Docker compose for prod-like staging
- Backup strategy & disaster recovery playbook

## Phase 9 — Mobile / Member Portal (Week 12+, optional)
- React Native member app (check-in via QR/biometric pairing)
- Push notifications
- Trainer mobile workflow

## Trade-offs & Abstraction Notes
- **WhatsApp:** Started with abstraction to avoid lock-in. Meta Cloud API is cheapest but requires Facebook Business verification (~3–7 days). Twilio is instant-on but ~2× cost. Adapter switch is a 1-line config change.
- **Biometric:** Vendors expose wildly different protocols (TCP push, HTTP poll, USB SDK). We standardize on **events landing in `biometric_events`**; each vendor adapter is responsible only for translation. Trade-off: real-time devices push instantly; polling devices have ~5-min latency.
- **AI:** Claude Sonnet 4.5 chosen for best instruction-following on structured JSON. Cost-controlled via `ai_recommendations` log + per-gym monthly cap. Adapter allows swapping to GPT/Gemini without touching prompt builders.
- **Multi-tenancy:** Single DB, row-level `gym_id` scoping (simpler ops). At ~100 gyms or hard-isolation requirements, migrate to schema-per-tenant via `stancl/tenancy`.
