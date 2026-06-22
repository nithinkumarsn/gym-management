<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BiometricEvent extends Model {
    protected $fillable = ['device_id','external_user_id','event_at','event_type','raw_payload','processed_at','matched_member_id'];
    protected $casts = ['event_at' => 'datetime', 'processed_at' => 'datetime', 'raw_payload' => 'array'];
    public function device() { return $this->belongsTo(BiometricDevice::class, 'device_id'); }
}
