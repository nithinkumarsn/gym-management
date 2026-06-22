<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'attendance';

    protected $fillable = [
        'gym_id', 'branch_id', 'member_id',
        'check_in_at', 'check_out_at', 'duration_minutes',
        'source', 'device_id', 'recorded_by_user_id', 'notes',
    ];

    protected $casts = [
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
    ];

    public function member() { return $this->belongsTo(Member::class); }
}
