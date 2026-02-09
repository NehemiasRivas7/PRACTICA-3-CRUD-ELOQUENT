<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'unique:users,email'],
            'hiring_date' => ['required', Rule::date()->format('d-m-Y')],
            'dui' => ['required', 'regex:/^\d{8}-\d{1}$/'],
            'phone_number' => ['sometimes', 'regex:/^\d{8}$/'],
            'birth_date' => ['required', Rule::date()->format('d-m-Y')->before(today())]
           
        ];
    }
}
