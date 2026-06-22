<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'gym_id', 'branch_id', 'membership_id', 'member_id',
        'amount', 'method', 'reference', 'status',
        'paid_at', 'received_by_user_id', 'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function membership() { return $this->belongsTo(Membership::class); }
    public function receivedBy() { return $this->belongsTo(User::class, 'received_by_user_id'); }
}
