<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutPlanItem extends Model
{
    public $timestamps = false;
    protected $fillable = ['workout_plan_id','day_of_week','exercise','sets','reps','weight','rest_seconds','order_idx'];
}
