<?php 

namespace App\Http\Requests\Auth;
use App\Http\Requests\BaseRequest;

class RegisterRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'phone'    => 'nullable|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Name is required.',
            'name.string'       => 'Name must be a valid text.',
            'name.max'          => 'Name cannot exceed 255 characters.',
            
            'email.required'    => 'Email address is required.',
            'email.email'       => 'Please enter a valid email address.',
            'email.unique'      => 'This email is already registered.',
            
            'password.required' => 'Password is required.',
            'password.min'      => 'Password must be at least 8 characters.',
            
            'phone.string'      => 'Phone number must be a valid text.',
            'phone.max'         => 'Phone number cannot exceed 20 characters.',
        ];
    }
}