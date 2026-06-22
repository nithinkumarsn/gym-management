<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LeadFollowup extends Model {
    protected $fillable = ['lead_id','followup_at','type','outcome','notes','created_by_user_id'];
    protected $casts = ['followup_at' => 'datetime'];
}
