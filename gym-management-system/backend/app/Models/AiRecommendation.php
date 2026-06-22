<?php
namespace App\Models;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
class AiRecommendation extends Model {
    use BelongsToTenant;
    protected $fillable = ['gym_id','branch_id','member_id','type','prompt_context','response','model','tokens_in','tokens_out','status','created_by_user_id'];
    protected $casts = ['prompt_context' => 'array', 'response' => 'array'];
}
