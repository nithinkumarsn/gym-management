<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $guard_name = 'api';

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'avatar_path',
        'gym_id', 'branch_id', 'status', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getJWTIdentifier(): mixed { return $this->getKey(); }
    public function getJWTCustomClaims(): array {
        return [
            'gym_id' => $this->gym_id,
            'branch_id' => $this->branch_id,
            'roles' => $this->getRoleNames()->toArray(),
        ];
    }

    public function gym() { return $this->belongsTo(Gym::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function staffProfile() { return $this->hasOne(StaffProfile::class); }
    public function assignedLeads(): HasMany { return $this->hasMany(Lead::class, 'assigned_to_user_id'); }
}
