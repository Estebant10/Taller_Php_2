<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
    $productId = $this->route('product'); 

    return [
        'product_name' => [
            'required', 
            'string', 
            'max:255', 
            // Ignora el registro actual para no tener error de unicidad al actualizar
            Rule::unique('products', 'product_name')->ignore($productId, 'id_product') 
        ], 
        'product_description' => ['nullable', 'string'],
        'product_price' => ['required', 'numeric', 'min:0'],
        'product_stock' => ['required', 'integer', 'min:0'],
        'product_status' => ['required', 'boolean'],
        ];
    }
}
