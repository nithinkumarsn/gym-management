<?php
namespace App\Models;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
class ProgressLog extends Model {
    use BelongsToTenant;
    protected $fillable = ['gym_id','branch_id','member_id','logged_at','weight_kg','height_cm','body_fat_percent','chest','waist','hip','bicep','thigh','photo_front','photo_side','photo_back','notes'];
    protected $casts = ['logged_at' => 'date'];
    public function member() { return $this->belongsTo(Member::class); }
}
