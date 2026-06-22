<?php
namespace App\Models;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Lead extends Model {
    use SoftDeletes, BelongsToTenant;
    protected $fillable = ['gym_id','branch_id','name','phone','email','source','interest','status','assigned_to_user_id','next_followup_at','notes','converted_member_id'];
    protected $casts = ['next_followup_at' => 'datetime'];
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to_user_id'); }
    public function convertedMember() { return $this->belongsTo(Member::class, 'converted_member_id'); }
    public function followups() { return $this->hasMany(LeadFollowup::class)->latest('followup_at'); }
}
