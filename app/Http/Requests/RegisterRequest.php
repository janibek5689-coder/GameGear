<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return ['name' => __('Аты-жөні')];
    }

    public function messages(): array
    {
        return [
            'email.unique' => __('Бұл email бұрын тіркелген.'),
            'password.confirmed' => __('Құпия сөздер сәйкес емес.'),
            'password.min' => __('Құпия сөз кемінде 8 таңба болуы керек.'),
        ];
    }
}
