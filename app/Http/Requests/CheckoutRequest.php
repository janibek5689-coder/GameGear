<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Зертхана 13: Checkout формасын тексеру
class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{10,30}$/'],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'payment' => ['required', Rule::in(['cash', 'card'])],
        ];
    }

    public function messages(): array
    {
        return [
            'user_name.required' => __('Аты-жөніңізді енгізіңіз.'),
            'phone.required' => __('Телефон нөмірін енгізіңіз.'),
            'phone.regex' => __('Телефон нөмірі дұрыс емес.'),
            'address.required' => __('Жеткізу мекенжайын енгізіңіз.'),
            'address.min' => __('Мекенжай тым қысқа.'),
            'payment.in' => __('Төлем әдісі: тек қолма-қол немесе карта.'),
        ];
    }
}
