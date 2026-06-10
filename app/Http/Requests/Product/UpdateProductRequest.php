<?php 

namespace App\Http\Requests\Product;
use App\Http\Requests\BaseRequest;

class UpdateProductRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name'             => 'sometimes|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'sometimes|numeric|min:0',
            'compare_at_price' => 'nullable|numeric|min:0',
            'category'         => 'sometimes|string|max:100',
            'stock'            => 'sometimes|integer|min:0',
            'sku'              => 'sometimes|string|unique:products,sku,' . $this->route('product'),
            'tags'             => 'nullable|array',
            'is_featured'      => 'boolean',
            'status'           => 'sometimes|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string'                => 'Product name must be a valid text.',
            'name.max'                   => 'Product name cannot exceed 255 characters.',
            
            'description.string'         => 'Description must be a valid text.',
            
            'price.numeric'              => 'Price must be a valid number.',
            'price.min'                  => 'Price cannot be negative.',
            
            'compare_at_price.numeric'   => 'Compare at price must be a valid number.',
            'compare_at_price.min'       => 'Compare at price cannot be negative.',
            
            'category.string'            => 'Category must be a valid text.',
            'category.max'               => 'Category cannot exceed 100 characters.',
            
            'stock.integer'              => 'Stock must be a valid number.',
            'stock.min'                  => 'Stock cannot be negative.',
            
            'sku.string'                 => 'SKU must be a valid text.',
            'sku.unique'                 => 'This SKU is already used by another product.',
            
            'tags.array'                 => 'Tags must be submitted as an array.',
            
            'is_featured.boolean'        => 'Featured status must be true or false.',
            
            'status.in'                  => 'Status must be either active or inactive.',
        ];
    }
}