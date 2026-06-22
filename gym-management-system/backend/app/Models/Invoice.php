<?php
namespace App\Models;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model {
    use BelongsToTenant;
    protected $fillable = ['gym_id','branch_id','membership_id','invoice_number','issued_to_member_id','subtotal','discount','tax','total','due_amount','due_date','status','pdf_path'];
    protected $casts = ['due_date' => 'date'];
}
