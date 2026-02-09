<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
        $user = $this->route('user'); // ahora sí existe por {user}
        $userId = $user?->id;

        $base = [
            'name' => ['string', 'max:255'],
            'lastname' => ['string', 'max:255'],
            'username' => ['string', 'max:255', Rule::unique('users', 'username')->ignore($userId)],
            'email' => ['email', Rule::unique('users', 'email')->ignore($userId)],
            'hiring_date' => [Rule::date()->format('d-m-Y')],
            'dui' => ['regex:/^\d{8}-\d{1}$/', Rule::unique('users', 'dui')->ignore($userId)],
            'phone_number' => ['nullable', 'regex:/^\d{8}$/'],
            'birth_date' => [Rule::date()->format('d-m-Y')->before(today())]
        ];

        if ($this->isMethod('put')) {
            return [
                'name' => ['required', ...$base['name']],
                'lastname' => ['required', ...$base['lastname']],
                'username' => ['required', ...$base['username']],
                'email' => ['required', ...$base['email']],
                'hiring_date' =>['required', ...$base['hiring_date']],
                'dui' => ['required', ...$base['dui']],
                'phone_number' => $base['phone_number'],
                'birth_date' => ['required', ...$base['birth_date']]
            ];
        }

        return [
            'name' => ['sometimes', ...$base['name']],
            'lastname' => ['sometimes', ...$base['lastname']],
            'username' => ['sometimes', ...$base['username']],
            'email' => ['sometimes', ...$base['email']],
            'hiring_date' => ['sometimes', ...$base['hiring_date']],
            'dui' => ['sometimes', ...$base['dui']],
            'phone_number' => ['sometimes', ...$base['phone_number']],
            'birth_date' => ['sometimes', ...$base['birth_date']]
        ];
    }
}
