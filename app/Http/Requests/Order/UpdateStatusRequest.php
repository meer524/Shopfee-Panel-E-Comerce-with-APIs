<?php 

namespace App\Http\Requests\Order;
use App\Http\Requests\BaseRequest;

class UpdateStatusRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'status' => 'required|in:confirmed,processing,shipped,delivered,cancelled',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Order status is required.',
            'status.in'       => 'Status must be one of: confirmed, processing, shipped, delivered, or cancelled.',
        ];
    }
}