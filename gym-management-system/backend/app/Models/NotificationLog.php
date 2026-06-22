<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class NotificationLog extends Model {
    protected $table = 'notifications_log';
    protected $fillable = ['gym_id','branch_id','channel','recipient_type','recipient_id','template_key','payload','provider','provider_message_id','status','error','sent_at','delivered_at'];
    protected $casts = ['payload' => 'array', 'sent_at' => 'datetime', 'delivered_at' => 'datetime'];
}
