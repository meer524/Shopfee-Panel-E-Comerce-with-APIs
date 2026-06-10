<?php 

namespace App\Http\Requests\Order;
use App\Http\Requests\BaseRequest;

class PlaceOrderRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'items'                    => 'required|array|min:1',       # items is array
            'items.*.product_id'       => 'required|integer|exists:products,id',
            'items.*.quantity'         => 'required|integer|min:1',
            'shipping_address'         => 'required|array',         # shipping_address is array which have name,phone... fields
            'shipping_address.name'    => 'required|string',
            'shipping_address.phone'   => 'required|string',
            'shipping_address.address' => 'required|string',
            'shipping_address.city'    => 'required|string',
            'shipping_address.zip'     => 'nullable|string',
            'payment_method'           => 'required|string|in:cash_on_delivery,card,bank_transfer',
            'notes'                    => 'nullable|string|max:500',
        ];
    }


    public function messages(): array
    {
        return [
            'items.required'                    => 'Order items are required.',
            'items.array'                       => 'Items must be submitted as an array.',
            'items.min'                         => 'At least one item is required.',
            
            'items.*.product_id.required'       => 'Product ID is required for each item.',
            'items.*.product_id.integer'        => 'Product ID must be a valid number.',
            'items.*.product_id.exists'         => 'Selected product does not exist.',
            
            'items.*.quantity.required'         => 'Quantity is required for each item.',
            'items.*.quantity.integer'          => 'Quantity must be a valid number.',
            'items.*.quantity.min'              => 'Quantity must be at least 1.',
            
            'shipping_address.required'         => 'Shipping address is required.',
            'shipping_address.array'            => 'Shipping address must be submitted as an array.',
            'shipping_address.name.required'    => 'Recipient name is required.',
            'shipping_address.name.string'      => 'Recipient name must be a valid text.',
            'shipping_address.phone.required'   => 'Phone number is required.',
            'shipping_address.phone.string'     => 'Phone number must be a valid text.',
            'shipping_address.address.required' => 'Shipping address is required.',
            'shipping_address.address.string'   => 'Address must be a valid text.',
            'shipping_address.city.required'    => 'City is required.',
            'shipping_address.city.string'      => 'City must be a valid text.',
            'shipping_address.zip.string'       => 'ZIP code must be a valid text.',
            
            'payment_method.required'           => 'Payment method is required.',
            'payment_method.string'              => 'Payment method must be a valid text.',
            'payment_method.in'                 => 'Payment method must be one of: cash on delivery, card, or bank transfer.',
            
            'notes.string'                      => 'Notes must be a valid text.',
            'notes.max'                         => 'Notes cannot exceed 500 characters.',
        ];
    }
}