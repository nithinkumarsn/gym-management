<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->can('members.update');
    }

    public function rules(): array
    {
        return [
            'first_name' => 'sometimes|string|max:80',
            'last_name'  => 'nullable|string|max:80',
            'phone'      => 'sometimes|string|max:20',
            'email'      => 'nullable|email|max:180',
            'dob'        => 'nullable|date|before:today',
            'gender'     => 'nullable|in:male,female,other',
            'address'    => 'nullable|string|max:500',
            'status'     => 'sometimes|in:active,inactive,frozen,expired',
            'medical_notes' => 'nullable|string',
            'branch_id'  => 'sometimes|exists:branches,id',
        ];
    }
}
