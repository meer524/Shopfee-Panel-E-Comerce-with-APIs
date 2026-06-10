<?php 

namespace App\Http\Requests\Product;
use App\Http\Requests\BaseRequest;

class CreateProductRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'compare_at_price' => 'nullable|numeric|min:0',
            'category'         => 'required|string|max:100',
            'stock'            => 'required|integer|min:0',
            'sku'              => 'required|string|unique:products,sku',
            'tags'             => 'nullable|array',
            'is_featured'      => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'              => 'Product name is required.',
            'name.string'                => 'Product name must be a valid text.',
            'name.max'                   => 'Product name cannot exceed 255 characters.',
            
            'description.string'         => 'Description must be a valid text.',
            
            'price.required'             => 'Product price is required.',
            'price.numeric'              => 'Price must be a valid number.',
            'price.min'                  => 'Price cannot be negative.',
            
            'compare_at_price.numeric'   => 'Compare at price must be a valid number.',
            'compare_at_price.min'       => 'Compare at price cannot be negative.',
            
            'category.required'          => 'Category is required.',
            'category.string'            => 'Category must be a valid text.',
            'category.max'               => 'Category cannot exceed 100 characters.',
            
            'stock.required'             => 'Stock quantity is required.',
            'stock.integer'              => 'Stock must be a valid number.',
            'stock.min'                  => 'Stock cannot be negative.',
            
            'sku.required'               => 'SKU is required.',
            'sku.string'                 => 'SKU must be a valid text.',
            'sku.unique'                 => 'This SKU is already used by another product.',
            
            'tags.array'                 => 'Tags must be submitted as an array.',
            
            'is_featured.boolean'        => 'Featured status must be true or false.',
        ];
    }
}