<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('M01.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone', 'regex:/^\+?[0-9]{9,15}$/'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'national_id' => ['nullable', 'string', 'max:30', 'unique:users,national_id'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender_id' => ['nullable', 'exists:genders,id'],
            'base_role_id' => ['required', 'exists:base_roles,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'sector' => ['nullable', 'string', 'max:100'],
            'cell' => ['nullable', 'string', 'max:100'],
            'village' => ['nullable', 'string', 'max:100'],
            'preferred_language_id' => ['nullable', 'exists:languages,id'],
        ];
    }
}
