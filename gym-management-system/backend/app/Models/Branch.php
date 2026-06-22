<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'gym_id', 'name', 'code', 'address', 'city', 'state', 'country',
        'pincode', 'phone', 'email', 'manager_user_id',
        'opening_time', 'closing_time', 'status',
    ];

    public function gym() { return $this->belongsTo(Gym::class); }
    public function manager() { return $this->belongsTo(User::class, 'manager_user_id'); }
    public function members() { return $this->hasMany(Member::class); }
    public function memberships() { return $this->hasMany(Membership::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
