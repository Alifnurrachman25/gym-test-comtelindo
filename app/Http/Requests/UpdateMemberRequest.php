<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'membership_id' => ['required', 'exists:memberships,id'],

            'name' => ['required', 'string', 'max:100'],

            'phone' => ['required', 'string', 'max:20'],

            'address' => ['required'],

            'join_date' => ['required', 'date'],

            'status' => ['required', 'in:active,suspend'],

        ];
    }
}
