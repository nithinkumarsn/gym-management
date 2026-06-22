<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'gym_id', 'branch_id', 'name', 'description', 'duration_days',
        'price', 'currency', 'tax_percent', 'features', 'category', 'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'tax_percent' => 'decimal:2',
    ];

    public function gym() { return $this->belongsTo(Gym::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function memberships() { return $this->hasMany(Membership::class); }
}
