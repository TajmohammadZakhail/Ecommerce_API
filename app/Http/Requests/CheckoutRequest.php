<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
            'payment_method' => ['required', 'in:credit_card,bank_transfer,wallet'],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_address.required' => 'آدرس ارسال الزامی است',
            'shipping_address.min' => 'آدرس ارسال باید حداقل ۱۰ کاراکتر باشد',
            'payment_method.required' => 'روش پرداخت الزامی است',
            'payment_method.in' => 'روش پرداخت نامعتبر است',
        ];
    }
}