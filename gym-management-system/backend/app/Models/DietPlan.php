<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class DietPlan extends Model
{
    use BelongsToTenant;
    protected $fillable = ['gym_id','branch_id','member_id','trainer_id','title','calories_target','protein_g','carbs_g','fats_g','start_date','end_date','status','notes'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];
    public function member() { return $this->belongsTo(Member::class); }
    public function trainer() { return $this->belongsTo(User::class, 'trainer_id'); }
    public function items() { return $this->hasMany(DietPlanItem::class)->orderBy('meal')->orderBy('order_idx'); }
}
