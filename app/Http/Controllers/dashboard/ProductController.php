<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\Product\CreateProductRequest;
use App\Http\Requests\AdminPanel\Product\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductController extends Controller
{
    /**
     ***** index  ******************************************
     */
    public function index(Request $request)
    {
        $query = Product::with('images')->latest();

        # search by name
        if (!empty($request->get('keyword'))) {

            $query = $query->where('name', 'like', '%'.$request->get('keyword').'%');
        }

        # Filter by category
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $activeProducts = Product::where('status','active')->count();
        $inactiveProducts = Product::where('status','inactive')->count();
        $lowStkProducts = Product::where('stock', '<=', 10)->count();
        $categories = Product::distinct()->pluck('category');
        $products = $query->paginate(20);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html'    => view('admin.products.partials.grid', compact('products'))->render(),
            ]);
        }

        return view('admin.products.index', compact('products','activeProducts','inactiveProducts','lowStkProducts','categories'));
    }

    /**
     ***** index  ******************************************
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     ***** store  ******************************************
     */
    public function store(CreateProductRequest $request)
    {
        $product = Product::create($request->validated());

        # Link uploaded images to the created product
        if ($request->image_id) {

            $imageIds = explode(',', $request->image_id);      # "1,2,3" → [1, 2, 3]

            ProductImage::whereIn('id', $imageIds)->update([   # link all images to product
                'product_id' => $product->id,
                'is_primary'  => 0,
            ]);
            // Set first image as primary
            ProductImage::where('id', $imageIds[0])->update(['is_primary' => 1]);
        }

        return redirect()->route('product.index')->with('success', 'Product Created Successfully');
    }

    /**
     ***** uploadImage  ******************************************
     */

    public function uploadImage(Request $request)
    {
         $image = $request->image;
         $productId = $request->product_id;

        if (!empty($image)) {

            $ext = $image->getClientOriginalExtension();
            $newName = time().'.'.$ext;

            $tempImage = new ProductImage();
            $tempImage->image_url = $newName;
            $tempImage->product_id = $productId;
            $tempImage->save();
           
            // Save original image to storage/app/public/temp/
            $image->storeAs('products', $newName, 'public');

            $sourcePath = storage_path('app/public/products/' . $newName);

            $destPath = storage_path('app/public/products/thumb/' . $newName);

            // // Generate thumbnail
            $imgManager = new ImageManager(new Driver());      # image intervention used
            $thumbImage = $imgManager->read($sourcePath);

            $thumbImage->cover(310,180);
            $thumbImage->save($destPath);

            return response()->json([
                'status' => true,
                'image_id' => $tempImage->id,
                'message' => 'image uploaded successfully'
            ]);
        }
    }

    /**
     ***** deleteImage  ******************************************
     */
    public function deleteImage(Request $request)
    {
        $image = ProductImage::find($request->image_id);

        if (!$image) {
            return response()->json(['status' => false, 'message' => 'Image not found'], 404);
        }

        $original = storage_path('app/public/products/' . $image->image_url);
        if (file_exists($original))    unlink($original);

        $thumb = storage_path('app/public/products/thumb/' . $image->image_url);
        if (file_exists($thumb))    unlink($thumb);

        $image->delete();

        return response()->json(['status' => true, 'message' => 'Image deleted successfully']);
    }

    /**
     ***** edit  ******************************************
     */
    public function edit(string $id)
    {
        $product = Product::with('images')->find($id);

        if (empty($product)) {
            return redirect()->route('product.index')->with('error', 'Product Not Found');
        }
        return view('admin.products.edit',compact('product')); 
    }

    /**
     ***** update  ******************************************
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::with('images')->find($id);

        if (empty($product)) {
            return redirect()->route('product.index')->with('error', 'Product Not Found');
        }
        $product->update($request->validated());
        return redirect()->route('product.index')->with('success', 'Product Updated Successfully');

    }

    /**
     ***** destroy  ******************************************
     */
    public function destroy(string $id)
    {
        $product = Product::with('images')->find($id);

        if (!$product) {
            return redirect()->route('product.index')->with('error', 'Product Not Found');
        }

        foreach ($product->images as $image) {

            $filename = basename($image->image_url);    //http::hegduf/1780910544.jpg  -> 1780910544.jpg
            
            $original = storage_path('app/public/products/'. $filename);
            $thumb = storage_path('app/public/products/thumb/'. $filename);

            if (file_exists($original)) unlink($original);
            if (file_exists($thumb))    unlink($thumb);

            $image->delete();
        }

        $product->delete(); // soft delete
        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }
}
