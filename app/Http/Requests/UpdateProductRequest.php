<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $sizeStocks = $this->input('size_stocks');

        if (! is_array($sizeStocks)) {
            return;
        }

        foreach ($sizeStocks as $index => $sizeStock) {
            if (is_array($sizeStock) && isset($sizeStock['size']) && is_string($sizeStock['size'])) {
                $sizeStocks[$index]['size'] = trim($sizeStock['size']);
            }
        }

        $this->merge(['size_stocks' => $sizeStocks]);
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'brand' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price', 'max:9999999999'],
            'size_stocks' => ['required', 'array', 'min:1', 'max:20'],
            'size_stocks.*.size' => ['required', 'string', 'max:20', 'distinct:ignore_case'],
            'size_stocks.*.stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
