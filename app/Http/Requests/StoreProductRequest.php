<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:available,unavailable'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['url'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'دسته‌بندی الزامی است',
            'name.required' => 'نام محصول الزامی است',
            'price.required' => 'قیمت الزامی است',
            'price.min' => 'قیمت نمی‌تواند منفی باشد',
            'stock.required' => 'موجودی الزامی است',
            'status.required' => 'وضعیت الزامی است',
        ];
    }
}