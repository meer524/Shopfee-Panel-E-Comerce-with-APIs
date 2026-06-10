<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\{CreateProductRequest,StoreReviewRequest,UpdateImagesRequest,UpdateProductRequest};
use App\Models\{Product,ProductImage,Review};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;  # trait

    // ✅ Private helper — find user or return 404
    private function findProductOrFail(string $id)
    {
        $user = Product::find($id);

        if (!$user) {
            return $this->error('NOT_FOUND', 'Product not found', 404);
        }

        return $user;
    }

    // ✅ GET /products with filters & pagination 
    public function index(Request $request)
    {
       $query = Product::with('images')->where('status', 'active');
       
       # Search by name
       if ($request->filled('search')) {
            $query->where('name','like', '%'.$request->search.'%');
       }

       #  Filter by category
       if ($request->filled('category')) {
            $query->where('category', $request->category);
       }

       # Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        # Filter featured
        if ($request->filled('is_featured')) {
            $query->where('is_featured', $request->boolean('is_featured'));
        }

        # Sorting
        $sortBy  = in_array($request->sortBy, ['price', 'name', 'created_at']) ? $request->sortBy : 'created_at';
        $order   = $request->get('order', 'desc') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $order);

        # Pagination
        $limit    = min($request->get('limit', 20), 100);
        $products = $query->paginate($limit);

         return response()->json([
            'success' => true,
            'data'    => [
                'products'   => $products->items(),
                'pagination' => [
                    'total'       => $products->total(),
                    'perPage'     => $products->perPage(),
                    'currentPage' => $products->currentPage(),
                    'lastPage'    => $products->lastPage(),
                ]
            ]
        ]);
    }

    // ✅ GET /products/:id — public 
    public function show(string $id)
    {
        $product = Product::with(['images','reviews.users'])->find($id);

        if (!$product) {
            return $this->error('NOT_FOUND', 'Product not found', 404);
        }

        return response()->json([
            'success' => true,
            'data'    => array_merge($product->toArray(), [
                'averageRating' => round($product->averageRating(), 1),  # averageRating() helper maked in model
                'totalReviews'  => $product->reviews->count(),
            ])
        ]);
    }

    // ✅ POST /products — (admin) 
    public function store(CreateProductRequest $request)
    {
        $product = Product::create($request->all());

        return $this->success('Product created successfully', $product, 201);
    }

    // ✅ PUT /products/:id — (admin) 
    public function update(UpdateProductRequest $request, string $id)
    {
        $product = $this->findProductOrFail($id);
        if ($product instanceof \Illuminate\Http\JsonResponse) return $product;

        $product->update($request->all());
        $product->refresh();

        return $this->success('Product updated successfully', $product);
    }

    // ✅ DELETE /products/:id — (admin) (soft delete) 
    public function destroy(string $id)
    {
        $product = $this->findProductOrFail($id);
        if ($product instanceof \Illuminate\Http\JsonResponse) return $product;

        $product->delete();

        return $this->success('Product deleted successfully');
    }

    // ✅ POST /products/:id/images — (admin) 
    public function uploadImages(UpdateImagesRequest $request, string $id)
    {
        $product = $this->findProductOrFail($id);
        if ($product instanceof \Illuminate\Http\JsonResponse) return $product;
        $uploaded = [];

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('products', 'public');
            $imageUrl = asset('storage/'. $path);

            $productImage = ProductImage::create([
                'product_id' => $product->id,
                'image_url'  => $imageUrl,
                'is_primary' => $index === 0 && $product->images()->count() === 0,
            ]);

            $uploaded[] = $productImage;
        }

        return $this->success(count($uploaded) . ' image(s) uploaded successfully', $uploaded, 201);
    }

    // ✅ GET /products/categories — public 
    public function categories()
    {
        $categories = Product::where('status', 'active')
                            ->distinct()
                            ->pluck('category')
                            ->filter()->values();

        return $this->success(null, $categories);
    }

    // ✅ GET /products/featured — public 
    public function featured()
    {
        $products = Product::with('images')
                           ->where('status', 'active')
                           ->where('is_featured', true)
                           ->latest()->take(10)->get();

        return $this->success(null, $products);
    }

    // ✅ GET /products/:id/reviews — public 
    public function reviews(string $id)
    {
        $product = $this->findProductOrFail($id);
        if ($product instanceof \Illuminate\Http\JsonResponse) return $product;

        $reviews = Review::with('user:id,name')
                        ->where('product_id',$id)
                        ->latest()->paginate('10');
        
        return response()->json([
            'success' => true,
            'data'    => [
                'reviews'       => $reviews->items(),
                'averageRating' => round($product->averageRating(), 1),
                'totalReviews'  => $reviews->total(),
                'pagination'    => [
                    'total'       => $reviews->total(),
                    'currentPage' => $reviews->currentPage(),
                    'lastPage'    => $reviews->lastPage(),
                ]
            ]
        ]);
    }

    // ✅ POST /products/:id/reviews — auth required 
    public function storeReview(StoreReviewRequest $request, string $id)
    {
        $product = $this->findProductOrFail($id);
        if ($product instanceof \Illuminate\Http\JsonResponse) return $product;

        # One review per user per product
        $existing = Review::where('product_id', $id)
                        ->where('user_id', auth('api')->id())
                        ->first();

        if ($existing) {
            return $this->error('CONFLICT', 'You have already reviewed this product', 409);
        }

        $review = Review::create([
            'product_id' => $product->id,
            'user_id'    => auth('api')->id(),
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        return $this->success('Review submitted successfully', $review->load('user:id,name'), 201);
    }
}
