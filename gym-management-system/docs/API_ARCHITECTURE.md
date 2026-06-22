# API & Module Architecture

## Base URL
`/api/v1`

All responses follow:
```json
{ "success": true, "data": {...}, "meta": {...}, "message": "..." }
```
Errors:
```json
{ "success": false, "message": "...", "errors": {"field": ["..."]} }
```

## Standard Conventions
- Pagination: `?page=1&per_page=15` → `meta.pagination`
- Search: `?search=keyword`
- Sort: `?sort=-created_at` (`-` = desc)
- Filters: `?status=active&branch_id=3`
- Includes: `?include=member,package` (eager-load whitelisted relations)
- All list endpoints support these uniformly via a `QueryBuilderService`.

## Module Endpoints (MVP ★)

### ★ Auth
| Method | Endpoint | Notes |
|---|---|---|
| POST | /auth/login | email, password |
| POST | /auth/logout | |
| POST | /auth/refresh | |
| GET  | /auth/me | current user + role + permissions |
| POST | /auth/forgot-password | |
| POST | /auth/reset-password | |

### ★ Gyms
`GET/POST /gyms` · `GET/PATCH/DELETE /gyms/{id}` · `GET /gyms/{id}/stats`

### ★ Branches
`GET/POST /branches` · `GET/PATCH/DELETE /branches/{id}` · `GET /branches/{id}/stats`

### ★ Members
`GET/POST /members` · `GET/PATCH/DELETE /members/{id}`
- `GET /members/{id}/memberships`
- `GET /members/{id}/payments`
- `GET /members/{id}/attendance`
- `POST /members/{id}/freeze`  `POST /members/{id}/unfreeze`
- `GET /members/export?format=csv|xlsx`

### Staff
`GET/POST /staff` · `GET/PATCH/DELETE /staff/{id}` · `POST /staff/{id}/assign-role`

### ★ Packages
`GET/POST /packages` · `GET/PATCH/DELETE /packages/{id}` · `POST /packages/{id}/toggle`

### ★ Memberships
`GET/POST /memberships` · `GET/PATCH/DELETE /memberships/{id}`
- `POST /memberships/{id}/renew`
- `POST /memberships/{id}/freeze`
- `POST /memberships/{id}/cancel`
- `GET /memberships/expiring?days=7`

### ★ Payments
`GET/POST /payments` · `GET/PATCH /payments/{id}`
- `POST /payments/{id}/refund`
- `GET /payments/dues`
- `GET /payments/{id}/invoice` (PDF)
- `GET /payments/reports?from=&to=&group_by=day|week|month`

### ★ Attendance
`GET/POST /attendance` · `GET /attendance/{id}` · `DELETE /attendance/{id}`
- `POST /attendance/check-in` (member_id or biometric_event_id)
- `POST /attendance/check-out`
- `GET /attendance/today`
- `GET /attendance/reports`

### Workout Plans
`GET/POST /workout-plans` · `GET/PATCH/DELETE /workout-plans/{id}`
- `POST /workout-plans/{id}/items` · `PATCH/DELETE /workout-plans/items/{id}`

### Diet Plans
`GET/POST /diet-plans` · `GET/PATCH/DELETE /diet-plans/{id}` · items CRUD

### Progress
`GET/POST /progress` · `GET/PATCH/DELETE /progress/{id}`
- `GET /members/{id}/progress/chart`

### PT Sessions
`GET/POST /pt-sessions` · `GET/PATCH/DELETE /pt-sessions/{id}`
- `POST /pt-sessions/{id}/complete` · `POST /pt-sessions/{id}/cancel`

### Leads
`GET/POST /leads` · `GET/PATCH/DELETE /leads/{id}`
- `POST /leads/{id}/followup`
- `POST /leads/{id}/convert` → creates Member + (optional) Membership

### Notifications
`POST /notifications/send` (template_key + recipients)
`GET /notifications/log` · `GET /notifications/templates`

### AI
`POST /ai/workout-plan` · `POST /ai/diet-plan` · `POST /ai/reengagement` · `POST /ai/upsell`

### Biometric
`GET/POST /biometric/devices` · `PATCH/DELETE /biometric/devices/{id}`
`POST /biometric/webhook/{vendor}` (public, signed) → enqueues `IngestBiometricEvent` job

### Reports
- `GET /reports/dashboard` (role-aware widgets)
- `GET /reports/revenue?period=monthly`
- `GET /reports/membership-churn`
- `GET /reports/attendance-trends`
- `GET /reports/trainer-performance`

## Layered Architecture

```
HTTP Request
   │
   ▼
Route (routes/api.php, versioned)
   │
   ▼
Middleware  [auth:api, role, tenant-scope, throttle]
   │
   ▼
Controller (thin)
   │
   ├─ FormRequest (validation + authorize via Policy)
   │
   ▼
Service Class (business logic, DB::transaction)
   │
   ├─ Repository (complex queries)
   ├─ Event dispatch (PaymentReceived, MembershipExpiring, …)
   └─ Job dispatch (SendWhatsApp, GenerateAIRecommendation, …)
   │
   ▼
Eloquent Model (with global TenancyScope)
   │
   ▼
API Resource (response shaping)
```

## Cross-Cutting Concerns
- **Tenancy:** `TenancyScope` global scope auto-injects `gym_id` (and `branch_id` where applicable) from authenticated user. Bypassed for `super_admin`.
- **Authorization:** Policies enforce per-record rules; Spatie permissions gate routes.
- **Validation:** One FormRequest per write action.
- **Resources:** `MemberResource`, `MembershipResource`, etc. with conditional includes.
- **Auditing:** `AuditableTrait` writes to `audit_logs` on create/update/delete.
- **Rate limiting:** Login `5/min`, generic `60/min`, exports `10/hour`.
- **Idempotency:** Payment & check-in endpoints accept `Idempotency-Key` header.

## Queues & Events
| Event | Listeners/Jobs |
|---|---|
| `PaymentReceived` | `GenerateInvoicePdf`, `SendWhatsAppReceipt`, `UpdateMemberStatus` |
| `MembershipCreated` | `SendWelcomeWhatsApp` |
| `MembershipExpiringSoon` (scheduled daily) | `SendRenewalReminder` |
| `MembershipExpired` | `MarkMemberInactive`, `SendReengagementWhatsApp` |
| `LeadCreated` | `AssignLeadRoundRobin`, `SendLeadIntroWhatsApp` |
| `AttendanceRecorded` | `EvaluateInactivity` |
| `BiometricEventReceived` | `ResolveBiometricEvent` → creates `Attendance` |

## Scheduling (`app/Console/Kernel.php`)
- `daily 06:00` → dispatch `ScanExpiringMemberships` (7-day + 1-day reminders)
- `daily 06:30` → dispatch `MarkExpiredMemberships`
- `daily 07:00` → dispatch `DetectInactiveMembers` (no check-in for N days)
- `every 5 min` → `PollBiometricDevices` (for vendors without push)
- `hourly` → `RetryFailedNotifications`
