# Gym Management System (Multi-Gym, Multi-Branch)

Production-grade full-stack Gym Management System.

- **Backend:** Laravel 11 (PHP 8.2+), MySQL 8, Sanctum JWT, Spatie Permissions, Laravel Queues
- **Frontend:** React 18 + Vite, TailwindCSS, shadcn-style components, React Query, Zustand, React Router v6
- **AI:** Claude Sonnet 4.5 abstraction (pluggable provider)
- **WhatsApp:** Provider-agnostic abstraction (Meta Cloud API / Twilio / 360dialog)
- **Biometric:** Device adapter pattern (ZKTeco / ESSL / Mantra) with webhook ingestion
- **Background Jobs:** Laravel Horizon + Redis queues for notifications, reminders, AI tasks

## Repository Layout
```
gym-management-system/
├── backend/                Laravel 11 API
├── frontend/               React 18 SPA
└── docs/                   Architecture & schema docs
```

## Quick Start

### Backend (Laravel)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
# Configure MySQL credentials in .env, then:
php artisan migrate --seed
php artisan queue:work        # OR: php artisan horizon
php artisan serve             # http://localhost:8000
```

### Frontend (React)
```bash
cd frontend
yarn install
cp .env.example .env          # set VITE_API_URL=http://localhost:8000/api
yarn dev                      # http://localhost:5173
```

### Default Seeded Accounts
| Role            | Email                          | Password    |
|-----------------|--------------------------------|-------------|
| Super Admin     | superadmin@gym.test            | password    |
| Gym Owner       | owner@gym.test                 | password    |
| Branch Manager  | manager@gym.test               | password    |
| Reception       | reception@gym.test             | password    |
| Trainer         | trainer@gym.test               | password    |
| Accountant      | accountant@gym.test            | password    |
| Member          | member@gym.test                | password    |

## Documentation Index
- [Database Schema](docs/DATABASE_SCHEMA.md)
- [Roles & Permission Matrix](docs/ROLES_PERMISSIONS.md)
- [API & Module Architecture](docs/API_ARCHITECTURE.md)
- [Main Screens & Navigation](docs/SCREENS_NAVIGATION.md)
- [Phased Implementation Plan](docs/IMPLEMENTATION_PLAN.md)
- [Integration Abstraction Layers](docs/INTEGRATIONS.md)

## Architecture Highlights
- **Multi-tenancy by `gym_id` + `branch_id`** scoping (global scopes on Eloquent models)
- **Service Layer** for business logic; controllers stay thin
- **Repository Pattern** for complex queries
- **Form Request Validation** on every endpoint
- **API Resources** for consistent JSON shaping
- **Event-driven notifications** (PaymentReceived, MembershipExpiringSoon, etc.)
- **Queued Jobs** for WhatsApp, email, AI inference
- **Policies + Spatie Permissions** for fine-grained RBAC
