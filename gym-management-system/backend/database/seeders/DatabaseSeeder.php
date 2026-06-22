<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Gym;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedRolesAndPermissions();
        $this->seedTenantsAndUsers();
        $this->seedPackagesAndMembers();
    }

    private function seedRolesAndPermissions(): void
    {
        $perms = [
            'gyms.view_any','gyms.create','gyms.update','gyms.delete',
            'branches.view_any','branches.create','branches.update','branches.delete',
            'members.view_any','members.create','members.update','members.delete','members.export',
            'staff.view_any','staff.create','staff.update','staff.delete',
            'packages.view_any','packages.create','packages.update','packages.delete',
            'memberships.view_any','memberships.create','memberships.update','memberships.delete','memberships.renew','memberships.freeze',
            'payments.view_any','payments.create','payments.refund','payments.export',
            'attendance.view_any','attendance.create','attendance.update','attendance.delete',
            'workout_plans.view_any','workout_plans.create','workout_plans.update','workout_plans.delete',
            'diet_plans.view_any','diet_plans.create','diet_plans.update','diet_plans.delete',
            'progress.view_any','progress.create','progress.update','progress.delete',
            'pt_sessions.view_any','pt_sessions.create','pt_sessions.update','pt_sessions.delete',
            'leads.view_any','leads.create','leads.update','leads.delete','leads.convert',
            'notifications.send','ai.recommend','biometric.manage',
            'reports.financial','reports.operational','settings.manage','audit_logs.view',
        ];
        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'api']);
        }

        $rolePerms = [
            'super_admin'     => $perms,
            'gym_owner'       => array_filter($perms, fn ($p) => !str_starts_with($p, 'gyms.delete')),
            'branch_manager'  => array_filter($perms, fn ($p) =>
                !preg_match('/^(gyms|settings)\./', $p) && !str_ends_with($p, '.delete') || str_starts_with($p, 'attendance')),
            'reception_staff' => [
                'members.view_any','members.create','members.update',
                'memberships.view_any','memberships.create','memberships.update','memberships.renew','memberships.freeze',
                'payments.view_any','payments.create',
                'attendance.view_any','attendance.create','attendance.update',
                'leads.view_any','leads.create','leads.update','leads.convert',
                'notifications.send','packages.view_any',
            ],
            'trainer' => [
                'members.view_any','members.update',
                'workout_plans.view_any','workout_plans.create','workout_plans.update','workout_plans.delete',
                'diet_plans.view_any','diet_plans.create','diet_plans.update','diet_plans.delete',
                'progress.view_any','progress.create','progress.update',
                'pt_sessions.view_any','pt_sessions.create','pt_sessions.update',
                'ai.recommend','attendance.view_any',
            ],
            'accountant' => [
                'members.view_any','members.export','payments.view_any','payments.create','payments.refund','payments.export',
                'memberships.view_any','packages.view_any','reports.financial',
            ],
            'member' => [],  // implicit "self" via policies
        ];

        foreach ($rolePerms as $name => $list) {
            $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'api']);
            $role->syncPermissions($list);
        }
    }

    private function seedTenantsAndUsers(): void
    {
        $gym = Gym::firstOrCreate(['slug' => 'flexfit-hq'], [
            'name' => 'FlexFit HQ', 'currency' => 'INR', 'timezone' => 'Asia/Kolkata',
        ]);

        $branch1 = Branch::firstOrCreate(
            ['gym_id' => $gym->id, 'code' => 'HQ'],
            ['name' => 'Headquarters', 'city' => 'Bengaluru', 'phone' => '9000000001']
        );
        $branch2 = Branch::firstOrCreate(
            ['gym_id' => $gym->id, 'code' => 'IND'],
            ['name' => 'Indiranagar', 'city' => 'Bengaluru', 'phone' => '9000000002']
        );

        $accounts = [
            ['super_admin',     'Super Admin',     'superadmin@gym.test', null,         null],
            ['gym_owner',       'Gym Owner',       'owner@gym.test',      $gym->id,     null],
            ['branch_manager',  'Branch Manager',  'manager@gym.test',    $gym->id,     $branch1->id],
            ['reception_staff', 'Reception',       'reception@gym.test',  $gym->id,     $branch1->id],
            ['trainer',         'Trainer',         'trainer@gym.test',    $gym->id,     $branch1->id],
            ['accountant',      'Accountant',      'accountant@gym.test', $gym->id,     null],
            ['member',          'Member User',     'member@gym.test',     $gym->id,     $branch1->id],
        ];

        foreach ($accounts as [$role, $name, $email, $gymId, $branchId]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password'),
                 'gym_id' => $gymId, 'branch_id' => $branchId, 'status' => 'active']
            );
            $user->syncRoles([$role]);
        }

        $gym->update(['owner_user_id' => User::where('email', 'owner@gym.test')->value('id')]);
        $branch1->update(['manager_user_id' => User::where('email', 'manager@gym.test')->value('id')]);
    }

    private function seedPackagesAndMembers(): void
    {
        $gym = Gym::first();
        $branch = $gym->branches()->first();

        $packages = [
            ['Monthly Gym', 30, 1500, 'gym'],
            ['Quarterly Gym', 90, 4000, 'gym'],
            ['Half-Yearly Gym', 180, 7500, 'gym'],
            ['Annual Gym', 365, 12000, 'gym'],
            ['1 Month PT', 30, 5000, 'personal_training'],
        ];
        foreach ($packages as [$name, $days, $price, $cat]) {
            Package::firstOrCreate(
                ['gym_id' => $gym->id, 'name' => $name],
                ['branch_id' => null, 'duration_days' => $days, 'price' => $price, 'category' => $cat, 'is_active' => true]
            );
        }

        for ($i = 1; $i <= 20; $i++) {
            Member::firstOrCreate(
                ['gym_id' => $gym->id, 'member_code' => 'M001' . str_pad((string) $i, 5, '0', STR_PAD_LEFT)],
                [
                    'branch_id' => $branch->id,
                    'first_name' => 'Member' . $i,
                    'last_name'  => 'Demo',
                    'phone'      => '90000' . str_pad((string) $i, 5, '0', STR_PAD_LEFT),
                    'gender'     => $i % 2 ? 'male' : 'female',
                    'joining_date' => now()->subDays(random_int(0, 200))->toDateString(),
                    'source'     => 'walk_in',
                    'status'     => 'active',
                ]
            );
        }
    }
}
