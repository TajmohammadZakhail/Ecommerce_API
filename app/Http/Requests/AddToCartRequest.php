<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'محصول الزامی است',
            'product_id.exists' => 'محصول نامعتبر است',
            'quantity.min' => 'تعداد باید حداقل ۱ باشد',
            'quantity.max' => 'تعداد نمی‌تواند بیشتر از ۱۰۰ باشد',
        ];
    }
}