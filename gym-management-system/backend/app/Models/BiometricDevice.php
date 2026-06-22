<?php
namespace App\Models;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
class BiometricDevice extends Model {
    use BelongsToTenant;
    protected $fillable = ['gym_id','branch_id','name','vendor','serial','ip','port','api_key','last_sync_at','status','settings'];
    protected $casts = ['settings' => 'array', 'last_sync_at' => 'datetime'];
    public function events() { return $this->hasMany(BiometricEvent::class, 'device_id'); }
}
