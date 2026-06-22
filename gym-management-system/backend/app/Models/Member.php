<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'gym_id', 'branch_id', 'member_code', 'user_id',
        'first_name', 'last_name', 'dob', 'gender',
        'phone', 'email', 'address',
        'emergency_contact_name', 'emergency_contact_phone',
        'photo_path', 'joining_date', 'status',
        'medical_notes', 'source', 'referrer_member_id',
    ];

    protected $casts = [
        'dob' => 'date',
        'joining_date' => 'date',
    ];

    public function gym() { return $this->belongsTo(Gym::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function memberships() { return $this->hasMany(Membership::class); }
    public function activeMembership() {
        return $this->hasOne(Membership::class)->where('status', 'active')->latest('end_date');
    }
    public function payments() { return $this->hasMany(Payment::class); }
    public function attendance() { return $this->hasMany(Attendance::class); }
    public function workoutPlans() { return $this->hasMany(WorkoutPlan::class); }
    public function dietPlans() { return $this->hasMany(DietPlan::class); }
    public function progressLogs() { return $this->hasMany(ProgressLog::class); }
    public function ptSessions() { return $this->hasMany(PtSession::class); }

    public function getFullNameAttribute(): string {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
