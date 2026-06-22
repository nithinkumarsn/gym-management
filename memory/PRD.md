# PRD — Gym Management System (Multi-Gym, Multi-Branch)

## Original Problem Statement
Build a full-stack Gym Management System using **Laravel backend API + React frontend + MySQL**, supporting multi-gym and multi-branch operations with role-based access for Super Admin, Gym Owner, Branch Manager, Reception, Trainer, Accountant, and Member. 18 modules including biometric, WhatsApp, and AI recommendations.

## Decisions (from user clarification)
- **Stack:** Laravel 11 + React 18 (Vite) + MySQL — generated as static code (won't run in this FastAPI/Mongo pod).
- **Scope (Phase 1):** Auth/Roles, Gyms, Branches, Members, Packages, Memberships, Payments, Attendance.
- **Auth:** JWT (tymon/jwt-auth) + Spatie Permissions.
- **AI:** Claude Sonnet 4.5 via Emergent Universal Key (abstracted).
- **WhatsApp & Biometric:** Abstraction layers only with mock + real adapter (Meta Cloud, ZKTeco) skeletons.

## Architecture
- Multi-tenant via `gym_id` + `branch_id` row scoping (global Eloquent scope).
- Layered: Controller → FormRequest → Service → Repository/Eloquent → Resource.
- Event-driven notifications (`PaymentReceived`, `MembershipCreated`) → queued WhatsApp jobs.
- Scheduled scans: expiring-soon, expired, inactive members.
- Pluggable provider interfaces for WhatsApp, AI, Biometric (env-driven driver swap).

## User Personas
1. Super Admin · 2. Gym Owner · 3. Branch Manager · 4. Reception · 5. Trainer · 6. Accountant · 7. Member.

## Delivered (Feb 2026)
- ✅ Full documentation: schema, RBAC matrix, API architecture, screens, phased plan, integrations.
- ✅ MySQL schema (all 18 modules + audit infra) as migrations.
- ✅ Laravel backend MVP: Auth, Gyms, Branches, Members, Packages, Memberships, Payments, Attendance.
- ✅ Service classes (Membership, Attendance), policies, form requests, API resources.
- ✅ Events + listeners + queued WhatsApp job + biometric ingest job + scheduled scan.
- ✅ Abstraction layers: WhatsAppProvider (Mock, MetaCloud), BiometricAdapter (Mock), AIProvider (ClaudeSonnet) + PromptBuilders.
- ✅ Seeders: gym, 2 branches, 7 role accounts, 5 packages, 20 members + Spatie permissions.
- ✅ React frontend MVP: Login, role-aware AppShell, Dashboard, Members (list + detail), Packages, Memberships, Payments, Attendance, Branches, Gyms.
- ✅ Tailwind dark theme with Bricolage Grotesque + Geist fonts, lucide icons, data-testid attributes throughout.

## Backlog (P0/P1/P2)
### P0 — Phase 2
- Workout Plans builder (drag/drop weekly grid) + items CRUD.
- Diet Plans + items CRUD with macro targets.
- Progress logs + chart endpoint + photo compare.
- PT Sessions schedule/complete/no-show.

### P1 — Phase 3-5
- Leads Kanban + followups + convert-to-member flow.
- Notification templates UI + broadcast composer + delivery log.
- AI panel: streaming workout/diet/re-engagement generation; per-gym cost cap.

### P2 — Phase 6-9
- Biometric device management UI + real ZKTeco/ESSL adapters.
- Reports: revenue, churn, attendance heatmap, trainer performance.
- Member portal (self-serve renewals, QR check-in).
- Mobile app (React Native, offline-first check-in).
- E2E tests (Pest + Cypress), CI/CD, Docker compose.

## How to Run (target dev machine)
```
# Backend
cd backend && composer install && cp .env.example .env
php artisan key:generate && php artisan jwt:secret
php artisan migrate --seed && php artisan serve

# Frontend
cd frontend && yarn && cp .env.example .env && yarn dev
```
