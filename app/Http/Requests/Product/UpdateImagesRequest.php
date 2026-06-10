<?php 

namespace App\Http\Requests\Product;
use App\Http\Requests\BaseRequest;

class UpdateImagesRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'images'   => 'required|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB max
        ];
    }

    public function messages(): array
    {
        return [
            'images.required'    => 'At least one image is required.',
            'images.array'       => 'Images must be submitted as an array.',
            'images.max'         => 'You can upload a maximum of 5 images.',
            
            'images.*.image'     => 'Each file must be a valid image.',
            'images.*.mimes'     => 'Images must be of type: jpg, jpeg, png, or webp.',
            'images.*.max'       => 'Each image cannot exceed 5MB in size.',
        ];
    }
}