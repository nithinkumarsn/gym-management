# Roles & Permission Matrix

Implemented via **spatie/laravel-permission**. Permissions are guard-aware (`api`).

## Roles
1. **super_admin** — Platform owner, sees all gyms.
2. **gym_owner** — Owns a gym, sees all its branches.
3. **branch_manager** — Manages one branch (or several via assignment).
4. **reception_staff** — Front desk; check-ins, member/lead/payment entry.
5. **trainer** — Assigned to members; manages workout/diet/PT/progress.
6. **accountant** — Read all financials; create/refund payments; reports.
7. **member** — Sees own profile, attendance, plans, invoices.

## Permission Naming Convention
`{resource}.{action}[.{scope}]`
- Actions: `view`, `view_any`, `create`, `update`, `delete`, `restore`, `force_delete`, `export`
- Scope (optional): `own`, `branch`, `gym`, `all`

## Permission Matrix (✓ = granted)

| Permission | super_admin | gym_owner | branch_manager | reception | trainer | accountant | member |
|---|:-:|:-:|:-:|:-:|:-:|:-:|:-:|
| gyms.view_any | ✓ | own | – | – | – | – | – |
| gyms.create | ✓ | – | – | – | – | – | – |
| gyms.update | ✓ | own | – | – | – | – | – |
| gyms.delete | ✓ | – | – | – | – | – | – |
| branches.view_any | all | gym | own | own | own | gym | – |
| branches.create | ✓ | ✓ | – | – | – | – | – |
| branches.update | ✓ | ✓ | own | – | – | – | – |
| branches.delete | ✓ | ✓ | – | – | – | – | – |
| members.view_any | all | gym | branch | branch | assigned | gym | self |
| members.create | ✓ | ✓ | ✓ | ✓ | – | – | – |
| members.update | ✓ | ✓ | ✓ | ✓ | assigned | – | self (limited) |
| members.delete | ✓ | ✓ | ✓ | – | – | – | – |
| members.export | ✓ | ✓ | ✓ | – | – | ✓ | – |
| staff.view_any | all | gym | branch | – | – | – | – |
| staff.create | ✓ | ✓ | branch | – | – | – | – |
| staff.update | ✓ | ✓ | branch | – | – | – | – |
| staff.delete | ✓ | ✓ | branch | – | – | – | – |
| packages.view_any | all | gym | branch | branch | – | gym | – |
| packages.create | ✓ | ✓ | – | – | – | – | – |
| packages.update | ✓ | ✓ | – | – | – | – | – |
| packages.delete | ✓ | ✓ | – | – | – | – | – |
| memberships.view_any | all | gym | branch | branch | assigned | gym | self |
| memberships.create | ✓ | ✓ | ✓ | ✓ | – | – | – |
| memberships.update | ✓ | ✓ | ✓ | ✓ | – | – | – |
| memberships.delete | ✓ | ✓ | ✓ | – | – | – | – |
| memberships.renew | ✓ | ✓ | ✓ | ✓ | – | – | self |
| memberships.freeze | ✓ | ✓ | ✓ | ✓ | – | – | – |
| payments.view_any | all | gym | branch | branch | – | gym | self |
| payments.create | ✓ | ✓ | ✓ | ✓ | – | ✓ | – |
| payments.refund | ✓ | ✓ | ✓ | – | – | ✓ | – |
| payments.export | ✓ | ✓ | ✓ | – | – | ✓ | – |
| attendance.view_any | all | gym | branch | branch | assigned | gym | self |
| attendance.create | ✓ | ✓ | ✓ | ✓ | – | – | self (check-in) |
| attendance.update | ✓ | ✓ | ✓ | ✓ | – | – | – |
| attendance.delete | ✓ | ✓ | ✓ | – | – | – | – |
| workout_plans.* | all | gym | branch | – | assigned | – | self (read) |
| diet_plans.* | all | gym | branch | – | assigned | – | self (read) |
| progress.* | all | gym | branch | – | assigned | – | self |
| pt_sessions.* | all | gym | branch | branch | own | – | self |
| leads.view_any | all | gym | branch | branch | – | – | – |
| leads.create | ✓ | ✓ | ✓ | ✓ | – | – | – |
| leads.convert | ✓ | ✓ | ✓ | ✓ | – | – | – |
| notifications.send | ✓ | ✓ | ✓ | ✓ | – | – | – |
| ai.recommend | ✓ | ✓ | ✓ | – | ✓ | – | self |
| biometric.manage | ✓ | ✓ | ✓ | – | – | – | – |
| reports.financial | ✓ | ✓ | ✓ | – | – | ✓ | – |
| reports.operational | ✓ | ✓ | ✓ | – | – | – | – |
| settings.manage | ✓ | ✓ | – | – | – | – | – |
| audit_logs.view | ✓ | ✓ | – | – | – | – | – |

## Scoping Rules
- `own` → record where `created_by_user_id` or `owner_user_id` matches auth user.
- `branch` → record `branch_id` ∈ user's assigned branches.
- `gym` → record `gym_id` = user.gym_id.
- `all` → unrestricted.
- `self` → record belongs to this member account.
- `assigned` → trainer is explicitly assigned (workout/diet/PT).

Enforced via **Laravel Policies** (one per model) + a **global TenancyScope** that auto-filters by `gym_id`/`branch_id`.

## Auth Endpoints
- `POST /api/auth/login` → returns JWT
- `POST /api/auth/register` (super_admin only)
- `POST /api/auth/refresh`
- `POST /api/auth/logout`
- `GET /api/auth/me`
- `POST /api/auth/forgot-password`
- `POST /api/auth/reset-password`
