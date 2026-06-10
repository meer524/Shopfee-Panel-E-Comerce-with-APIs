<?php 

namespace App\Http\Requests\Product;
use App\Http\Requests\BaseRequest;

class StoreReviewRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required'  => 'Rating is required.',
            'rating.integer'   => 'Rating must be a valid number.',
            'rating.min'       => 'Rating must be at least 1.',
            'rating.max'       => 'Rating cannot exceed 5.',
            
            'comment.string'   => 'Comment must be a valid text.',
            'comment.max'      => 'Comment cannot exceed 1000 characters.',
        ];
    }
}