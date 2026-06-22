<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Membership extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'gym_id', 'branch_id', 'member_id', 'package_id',
        'start_date', 'end_date', 'price', 'discount', 'tax', 'total',
        'status', 'freeze_days_used', 'sold_by_user_id', 'invoice_number', 'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function package() { return $this->belongsTo(Package::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function soldBy() { return $this->belongsTo(User::class, 'sold_by_user_id'); }

    public function totalPaid(): float {
        return (float) $this->payments()->where('status', 'paid')->sum('amount');
    }

    public function dueAmount(): float {
        return max(0, (float) $this->total - $this->totalPaid());
    }
}
