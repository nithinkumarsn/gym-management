<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DietPlanItem extends Model {
    public $timestamps = false;
    protected $fillable = ['diet_plan_id','meal','item','quantity','calories','order_idx'];
}
