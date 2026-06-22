<?php
namespace App\Models;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
class PtSession extends Model {
    use BelongsToTenant;
    protected $fillable = ['gym_id','branch_id','member_id','trainer_id','scheduled_at','duration_minutes','status','rate','notes'];
    protected $casts = ['scheduled_at' => 'datetime', 'rate' => 'decimal:2'];
    public function member() { return $this->belongsTo(Member::class); }
    public function trainer() { return $this->belongsTo(User::class, 'trainer_id'); }
}
