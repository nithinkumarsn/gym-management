<?php

namespace App\Policies;

use App\Models\Member;
use App\Models\User;

class MemberPolicy
{
    public function viewAny(User $user): bool { return $user->can('members.view_any'); }
    public function view(User $user, Member $m): bool {
        return $user->can('members.view_any') && $this->sameTenant($user, $m);
    }
    public function create(User $user): bool { return $user->can('members.create'); }
    public function update(User $user, Member $m): bool {
        return $user->can('members.update') && $this->sameTenant($user, $m);
    }
    public function delete(User $user, Member $m): bool {
        return $user->can('members.delete') && $this->sameTenant($user, $m);
    }
    private function sameTenant(User $u, Member $m): bool {
        if ($u->hasRole('super_admin')) return true;
        return $u->gym_id === $m->gym_id
            && (!$u->hasRole('branch_manager') || $u->branch_id === $m->branch_id);
    }
}
