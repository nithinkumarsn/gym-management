<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('members.create'); }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:80',
            'last_name'  => 'nullable|string|max:80',
            'phone'      => 'required|string|max:20',
            'email'      => 'nullable|email|max:180',
            'dob'        => 'nullable|date|before:today',
            'gender'     => 'nullable|in:male,female,other',
            'address'    => 'nullable|string|max:500',
            'emergency_contact_name'  => 'nullable|string|max:120',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'joining_date' => 'required|date',
            'medical_notes' => 'nullable|string|max:2000',
            'source'  => 'required|in:walk_in,referral,lead,online',
            'branch_id' => 'required|exists:branches,id',
            'referrer_member_id' => 'nullable|exists:members,id',
        ];
    }
}
