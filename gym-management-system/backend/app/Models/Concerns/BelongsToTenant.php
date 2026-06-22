<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenancyScope;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenancyScope);

        static::creating(function ($model) {
            $user = auth()->user();
            if ($user && !$user->hasRole('super_admin')) {
                if (empty($model->gym_id) && $user->gym_id) {
                    $model->gym_id = $user->gym_id;
                }
                if (empty($model->branch_id) && $user->branch_id && in_array('branch_id', $model->getFillable(), true)) {
                    $model->branch_id = $user->branch_id;
                }
            }
        });
    }
}
