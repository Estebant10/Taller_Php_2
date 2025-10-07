<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
                    // product_name es varchar y debe ser único [cite: 17, 18]
        'product_name' => ['required', 'string', 'max:255', 'unique:products,product_name'], 
        // product_description es text y puede ser nulo [cite: 24, 25]
        'product_description' => ['nullable', 'string'],
        // product_price es double [cite: 28, 29]
        'product_price' => ['required', 'numeric', 'min:0'],
        // product_stock es integer [cite: 32, 33]
        'product_stock' => ['required', 'integer', 'min:0'],
        // product_status es boolean [cite: 36, 37]
        'product_status' => ['required', 'boolean'],
        ];
    }
}
