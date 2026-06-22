# Database Schema & Relationships

MySQL 8 / InnoDB / utf8mb4. All tables include `created_at`, `updated_at`, and (where applicable) `deleted_at` (soft-deletes).

## Tenancy
- A **Gym** owns many **Branches**.
- All operational records (members, packages, payments, attendance) are scoped by `gym_id` + `branch_id`.
- `Super Admin` sees across all gyms. All other roles are scoped to a gym (and often a branch).

## ER Overview
```
gyms ─< branches ─< members
                 ├< staff (trainers/reception/manager/accountant)
                 ├< packages ─< memberships >─ members
                 ├< memberships ─< payments
                 ├< attendance >─ members
                 ├< workout_plans >─ members
                 ├< diet_plans >─ members
                 ├< progress_logs >─ members
                 ├< pt_sessions >─ members, trainers
                 ├< leads
                 ├< notifications_log
                 └< biometric_devices ─< biometric_events
users ─< role_user (Spatie) ─ roles
```

## Tables (MVP scope marked ★)

### ★ users
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(150) | |
| email | varchar(180) UNIQUE | |
| phone | varchar(20) INDEX | |
| password | varchar(255) | bcrypt |
| avatar_path | varchar(255) NULL | |
| gym_id | bigint NULL FK→gyms | NULL for super admin |
| branch_id | bigint NULL FK→branches | scoped staff |
| status | enum(active,inactive,suspended) | default active |
| last_login_at | timestamp NULL | |
| timestamps + soft deletes | | |

### Spatie tables (auto)
`roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`.

### ★ gyms
| id | name | slug | owner_user_id FK→users | logo_path | timezone | currency(3) | status | settings JSON | timestamps |

### ★ branches
| id | gym_id FK | name | code | address | city | state | country | pincode | phone | email | manager_user_id FK→users NULL | opening_time | closing_time | status | timestamps |
- Unique (gym_id, code)

### ★ members
| id | gym_id FK | branch_id FK | member_code UNIQUE | user_id FK→users NULL (created when member logs in) | first_name | last_name | dob | gender enum | phone | email | address | emergency_contact_name | emergency_contact_phone | photo_path | joining_date | status enum(active,inactive,frozen,expired) | medical_notes TEXT | source enum(walk_in,referral,lead,online) | referrer_member_id FK→members NULL | timestamps + soft deletes |
- Index (gym_id, branch_id, status)
- Unique (gym_id, member_code)

### ★ staff (extends user via role)
Reuses `users` table. `users.gym_id` + `users.branch_id` + Spatie roles classify them. A `staff_profiles` table holds optional details:
| id | user_id FK | designation | specialization | hire_date | salary decimal(10,2) | shift_start | shift_end | bio | timestamps |

### ★ packages
| id | gym_id FK | branch_id FK NULL (NULL = applies to all branches) | name | description | duration_days INT | price decimal(10,2) | currency(3) | tax_percent decimal(5,2) | features JSON | category enum(gym,cardio,personal_training,group_class,combo) | is_active bool | timestamps |

### ★ memberships
| id | gym_id FK | branch_id FK | member_id FK | package_id FK | start_date | end_date | price decimal(10,2) | discount decimal(10,2) | tax decimal(10,2) | total decimal(10,2) | status enum(active,expired,cancelled,frozen) | freeze_days_used INT | sold_by_user_id FK→users | invoice_number UNIQUE | notes | timestamps |
- Index (gym_id, branch_id, status, end_date)

### ★ payments
| id | gym_id FK | branch_id FK | membership_id FK NULL | member_id FK | amount decimal(10,2) | method enum(cash,upi,card,bank_transfer,online,wallet) | reference | status enum(paid,pending,refunded,failed) | paid_at | received_by_user_id FK | notes | timestamps |

### invoices (issued per membership)
| id | gym_id | branch_id | membership_id | invoice_number UNIQUE | issued_to_member_id | subtotal | discount | tax | total | due_amount | due_date | status enum(paid,partial,unpaid,overdue) | pdf_path | timestamps |

### ★ attendance
| id | gym_id FK | branch_id FK | member_id FK | check_in_at timestamp | check_out_at timestamp NULL | duration_minutes INT generated | source enum(manual,biometric,qr,mobile) | device_id FK→biometric_devices NULL | recorded_by_user_id FK NULL | notes | timestamps |
- Index (gym_id, branch_id, member_id, check_in_at)

### workout_plans
| id | gym_id | branch_id | member_id FK | trainer_id FK→users | title | goal enum(weight_loss,muscle_gain,endurance,rehab,general) | start_date | end_date | status | notes | timestamps |

### workout_plan_items
| id | workout_plan_id FK | day_of_week tinyint(1-7) | exercise | sets | reps | weight | rest_seconds | order_idx |

### diet_plans
| id | gym_id | branch_id | member_id | trainer_id FK | title | calories_target | protein_g | carbs_g | fats_g | start_date | end_date | status | notes |

### diet_plan_items
| id | diet_plan_id FK | meal enum(breakfast,mid_morning,lunch,evening,dinner,pre_workout,post_workout) | item | quantity | calories | order_idx |

### progress_logs
| id | gym_id | branch_id | member_id | logged_at date | weight_kg | height_cm | body_fat_percent | bmi generated | chest | waist | hip | bicep | thigh | notes | photo_front | photo_side | photo_back |

### pt_sessions (personal training)
| id | gym_id | branch_id | member_id | trainer_id FK→users | scheduled_at | duration_minutes | status enum(scheduled,completed,cancelled,no_show) | rate decimal(10,2) | notes | timestamps |

### leads
| id | gym_id | branch_id | name | phone INDEX | email | source enum(walk_in,referral,facebook,instagram,google,website,whatsapp,other) | interest | status enum(new,contacted,qualified,trial,converted,lost) | assigned_to_user_id FK | next_followup_at | notes | converted_member_id FK→members NULL | timestamps |

### lead_followups
| id | lead_id FK | followup_at | type enum(call,whatsapp,email,visit) | outcome | notes | created_by_user_id |

### notifications_log
| id | gym_id | branch_id | channel enum(whatsapp,sms,email,push) | recipient_type enum(member,lead,staff) | recipient_id | template_key | payload JSON | provider | provider_message_id | status enum(queued,sent,delivered,read,failed) | error | sent_at | delivered_at |

### biometric_devices
| id | gym_id | branch_id | name | vendor enum(zkteco,essl,mantra,suprema,other) | serial UNIQUE | ip | port | api_key | last_sync_at | status enum(online,offline,error) | settings JSON |

### biometric_events (raw, before resolution)
| id | device_id FK | external_user_id | event_at | event_type enum(check_in,check_out,unknown) | raw_payload JSON | processed_at NULL | matched_member_id FK NULL |

### ai_recommendations
| id | gym_id | branch_id | member_id NULL | type enum(workout,diet,reengagement,upsell) | prompt_context JSON | response JSON | model | tokens_in | tokens_out | status enum(pending,success,failed) | created_by_user_id | timestamps |

### audit_logs
| id | gym_id NULL | user_id NULL | action | model_type | model_id | changes JSON | ip | user_agent | created_at |

## Key Relationships
- `Gym hasMany Branch, User(staff), Member, Package, Membership, Payment, Attendance`
- `Branch belongsTo Gym; hasMany Member, Membership, Payment, Attendance, BiometricDevice`
- `Member belongsTo Gym, Branch, User?; hasMany Membership, Payment, Attendance, WorkoutPlan, DietPlan, ProgressLog, PtSession`
- `Membership belongsTo Member, Package; hasMany Payment; hasOne Invoice`
- `Lead belongsTo Gym, Branch, User(assigned); hasMany LeadFollowup; converted → Member`

## Indexes & Performance
- Composite indexes on `(gym_id, branch_id, status)` for hot tables.
- Index `attendance(check_in_at)` and `memberships(end_date)` for daily expiry & dashboard queries.
- Full-text indexes optional on `members(first_name, last_name, phone, email)` for search.

## Constraints
- All FKs `ON DELETE RESTRICT` or `ON DELETE SET NULL` for nullable refs.
- Soft deletes on `members`, `staff users`, `memberships`, `packages`, `leads`.
