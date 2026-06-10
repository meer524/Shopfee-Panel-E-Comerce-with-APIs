<div class="row">
@if($products->isNotEmpty())
@foreach ($products as $product)
    
<div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
    <div class="product-card">
        <div class="img-wrapper">
            @if($product->images->isNotEmpty())
                <img src="{{ asset('storage/products/thumb/' . $product->images->first()->image_url) }}" alt="ProductImage" style="width:100%; height:180px; object-fit:cover;">
            @else
                <img src="{{ asset('images/no-image.png') }}" alt="No Image" style="width:100%; height:180px; object-fit:cover;">
            @endif
            <span class="badge-category">{{ $product->category }}</span>
            <span class="badge badge-{{ $product->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($product->status) }}</span>
        </div>
        <div class="card-body">
            <div class="product-name" title="Dummy Product">{{ $product->name }}</div>
            <div class="product-price">${{ number_format($product->price, 2) }}</div>
            <div class="product-stock">
                <span class="badge badge-{{ $product->stock <= 10 ? 'warning' : 'success' }}">
                    {{ $product->stock }} in stock</span></div>
            <small class="text-muted my-3" style="font-size:11px;line-height:1.4;display:block;width: 85%;">{{ $product->description }}</small>
        </div>
        <div class="card-actions">
            <a href="{{ route('product.edit', $product->id) }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-edit mr-1"></i>Edit
            </a>
            <button class="btn btn-outline-danger btn-sm"
                    data-bs-toggle="modal" 
                    data-bs-target="#staticBackdrop"
                    data-user-id="{{ $product->id }}">
                <i class="fas fa-trash mr-1"></i>Delete
            </button>
        </div>
    </div>
</div>
@endforeach

@else
    <div class="col-12">
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
            <h5 class="text-muted fw-semibold">No Products Found</h5>
            <p class="text-muted small">Try adjusting your filters or add a new product.</p>
        </div>
    </div>
@endif

</div>