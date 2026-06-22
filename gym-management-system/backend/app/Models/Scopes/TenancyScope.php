<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global scope to enforce gym_id (+ branch_id where applicable) row-level scoping.
 * Super admins bypass. Branch-scoped roles further restrict to their branch.
 */
class TenancyScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }
        if ($user->hasRole('super_admin')) {
            return;
        }

        $table = $model->getTable();

        if ($user->gym_id && in_array('gym_id', $model->getFillable(), true)) {
            $builder->where("$table.gym_id", $user->gym_id);
        }

        // Branch-scoped roles: reception, branch_manager, trainer
        $branchScoped = $user->hasAnyRole(['reception_staff', 'branch_manager', 'trainer']);
        if ($branchScoped && $user->branch_id && in_array('branch_id', $model->getFillable(), true)) {
            $builder->where("$table.branch_id", $user->branch_id);
        }
    }
}
