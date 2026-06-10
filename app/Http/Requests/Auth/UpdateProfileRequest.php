<?php 

namespace App\Http\Requests\Auth;
use App\Http\Requests\BaseRequest;

class UpdateProfileRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name'     => 'sometimes|string|max:255',
            'phone'    => 'sometimes|string|max:20',
            'password' => 'sometimes|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string'       => 'Name must be a valid text.',
            'name.max'          => 'Name cannot exceed 255 characters.',
            
            'phone.string'      => 'Phone number must be a valid text.',
            'phone.max'         => 'Phone number cannot exceed 20 characters.',
            
            'password.min'      => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}