<?php

namespace App\Http\Requests\AdminPanel\Product;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'       => 'required|string|min:2|max:255',
            'description' => 'required|string|min:10|max:2000',
            'price'       => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'sku'         => 'required|string|min:3|max:50|unique:products,sku',
            'status'      => 'required|in:0,1',
            'is_featured'      => 'required|in:0,1',
            'category'    => 'required|string|max:100',
        ];
    }

    public function messages()
{
    return [
        'title.required'       => 'Product title is required.',
        'title.min'            => 'Title must be at least 2 characters.',
        'title.max'            => 'Title may not exceed 255 characters.',

        'description.required' => 'Product description is required.',
        'description.min'      => 'Description must be at least 10 characters.',
        'description.max'      => 'Description may not exceed 2000 characters.',

        'price.required'       => 'Price is required.',
        'price.numeric'        => 'Price must be a valid number.',
        'price.min'            => 'Price must be at least 0.',

        'qty.required'         => 'Quantity is required.',
        'qty.integer'          => 'Quantity must be a whole number.',
        'qty.min'              => 'Quantity cannot be negative.',

        'sku.required'         => 'SKU is required.',
        'sku.min'              => 'SKU must be at least 3 characters.',
        'sku.max'              => 'SKU may not exceed 50 characters.',
        'sku.unique'           => 'This SKU already exists.',

        'status.required'      => 'Status is required.',
        'status.in'            => 'Status must be either active or inactive.',

        'is_featured.required'      => 'Featured field is required.',
        'is_featured.in'            => 'Status must be either Yes or No.',

        'category.required'    => 'Category is required.',
        'category.max'         => 'Category name may not exceed 100 characters.',
    ];
}
}
