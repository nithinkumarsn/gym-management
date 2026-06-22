# Main Screens & Navigation

## Global Shell
```
┌────────────────────────────────────────────────────────────┐
│  TopBar:  GymSwitcher · BranchSwitcher · Search · 🔔 · 👤  │
├──────────┬─────────────────────────────────────────────────┤
│ Sidebar  │                                                 │
│ (role-   │           Page Content                          │
│  aware)  │                                                 │
└──────────┴─────────────────────────────────────────────────┘
```
Tenant context (`gym_id`, `branch_id`) is stored in Zustand `useTenantStore`. All API calls include `X-Branch-Id` header when set.

## Sidebar by Role

### Super Admin / Gym Owner
- Dashboard
- Gyms (super_admin only)
- Branches
- Members
- Staff
- Packages
- Memberships
- Payments & Invoices
- Attendance
- Workout & Diet
- PT Sessions
- Leads
- Notifications
- AI Insights
- Biometric Devices
- Reports
- Settings

### Branch Manager
Dashboard · Members · Staff · Memberships · Payments · Attendance · PT Sessions · Leads · Notifications · Reports

### Reception Staff
Dashboard · Members · Memberships · Payments · Attendance (Check-in) · Leads

### Trainer
Dashboard · My Members · Workout Plans · Diet Plans · Progress · PT Sessions

### Accountant
Dashboard · Payments · Invoices · Dues · Reports (Financial)

### Member
Dashboard · My Memberships · My Attendance · My Plans · My Progress · Payments

## Key Screens

### Dashboards (role-specific widgets)
- **Owner/Manager:** Active members, today's check-ins, MTD revenue, expiring next 7d, new leads, top packages, attendance trend chart.
- **Reception:** Quick check-in box, today's expiries, recent payments, lead followups.
- **Trainer:** Today's PT sessions, assigned members, progress alerts.
- **Accountant:** Revenue chart, dues list, refund queue.
- **Member:** Membership card, next renewal, attendance streak, today's workout, weight chart.

### Members List
- Filters: branch, status, package, joined-between, search by name/phone/code
- Bulk actions: Send WhatsApp, Export CSV, Freeze
- Row actions: View, Edit, Renew, Add Payment, Check-in
- Stats strip: Active · Expiring soon · Expired · New this month

### Member Detail (tabs)
Profile · Memberships · Payments · Attendance · Workout · Diet · Progress · PT Sessions · Notifications · Notes

### Membership Wizard (modal)
Step 1: Select member (or create new)
Step 2: Pick package → auto-fills duration, price
Step 3: Discount, tax, start date
Step 4: Payment (full / partial / later) → Pay method
Step 5: Confirm → emits `MembershipCreated` + `PaymentReceived` → WhatsApp receipt

### Payments
- List with filters (date, method, status, branch)
- Quick "Collect due" action from member row
- Invoice preview & download (PDF)

### Attendance
- "Now" view: live check-ins, capacity gauge
- Manual entry (Reception): pick member → check-in
- Biometric stream tab (events resolving in real time)
- Member calendar heatmap

### Leads Kanban
Columns: New · Contacted · Qualified · Trial · Converted · Lost
Drag to move; right panel: followup timeline, "Convert to member" CTA

### Workout / Diet Builder
- Plan header (member, goal, dates)
- Day-of-week grid; drag exercises/meals from library
- Save as template

### Progress
- Timeline chart (weight, BF%, measurements)
- Photo grid (front/side/back) with before/after compare

### AI Insights Panel
- "Suggest workout plan" / "Suggest diet" / "Re-engagement message" buttons
- Inline streaming response (Claude Sonnet 4.5)
- Save → creates editable draft

### Notifications Center
- Templates (variables `{{member.first_name}}`, `{{membership.end_date}}`)
- Send broadcast (filter audience)
- Delivery log table

### Settings
- Gym profile, branding, timezone, currency
- Roles & permissions viewer
- Templates editor
- Biometric devices
- API tokens
- Audit log

## Navigation Map
```
/login
/dashboard
/gyms        /gyms/:id
/branches    /branches/:id
/members     /members/:id   (tabs)
/staff       /staff/:id
/packages
/memberships /memberships/:id
/payments    /payments/:id
/attendance
/workout-plans /workout-plans/:id
/diet-plans    /diet-plans/:id
/progress
/pt-sessions
/leads
/notifications
/ai
/biometric
/reports/*
/settings/*
/me/*  (member portal)
```
