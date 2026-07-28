<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('M01.edit') ?? false;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'first_name' => ['sometimes', 'required', 'string', 'max:100'],
            'last_name' => ['sometimes', 'required', 'string', 'max:100'],
            'phone' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($userId), 'regex:/^\+?[0-9]{9,15}$/'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'national_id' => ['nullable', 'string', 'max:30', Rule::unique('users', 'national_id')->ignore($userId)],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender_id' => ['nullable', 'exists:genders,id'],
            'base_role_id' => ['sometimes', 'required', 'exists:base_roles,id'],
            'account_status_id' => ['sometimes', 'required', 'exists:account_statuses,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'sector' => ['nullable', 'string', 'max:100'],
            'cell' => ['nullable', 'string', 'max:100'],
            'village' => ['nullable', 'string', 'max:100'],
            'preferred_language_id' => ['nullable', 'exists:languages,id'],
        ];
    }
}
