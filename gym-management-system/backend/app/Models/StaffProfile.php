<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StaffProfile extends Model {
    protected $fillable = ['user_id','designation','specialization','hire_date','salary','shift_start','shift_end','bio'];
    protected $casts = ['hire_date' => 'date', 'salary' => 'decimal:2'];
    public function user() { return $this->belongsTo(User::class); }
}
