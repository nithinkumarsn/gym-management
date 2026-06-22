<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gym extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'owner_user_id', 'logo_path',
        'timezone', 'currency', 'status', 'settings',
    ];

    protected $casts = ['settings' => 'array'];

    public function owner() { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function branches() { return $this->hasMany(Branch::class); }
    public function members() { return $this->hasMany(Member::class); }
    public function packages() { return $this->hasMany(Package::class); }
}
