<?php 

namespace App\Http\Requests\Auth;
use App\Http\Requests\BaseRequest;

class UpdateStatusRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'status' => 'required|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status is required.',
            'status.in'       => 'Status must be either active or inactive.',
        ];
    }
}