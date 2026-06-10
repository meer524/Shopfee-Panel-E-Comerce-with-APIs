@extends('admin.layouts.app')
@section('title', 'Products')


@section('content')

@if (session('success') || session('error'))

    <div class="mx-3 mt-2" style="margin-bottom: -14px;">
        @include('admin.message')
    </div>
@endif

@include('admin.products.partials.titleStats')

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Delete Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this product?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar mx-3">
    <span class="filter-title"><i class="fas fa-filter mr-1"></i> Category:</span>
    <button class="filter-btn active" data-category="all">All</button>
    
    @foreach ($categories as $category)
        <button class="filter-btn" data-category="{{ $category }}">{{ $category }}</button>
    @endforeach

    {{-- Search --}}
    <div class="ml-auto">
        <div class="input-group" style="width: 250px;">
            <input value="{{ Request::get('keyword') }}" type="text" name="keyword"
                class="form-control" autocomplete="off" placeholder="Search name or email...">
        </div>
    </div>
</div>

<!-- Product Grid -->

<section class="content">
    <div id="productsContainer">
        @include('admin.products.partials.grid', compact('products'))
    </div>
    <div class="d-flex justify-content-end mt-3 px-3">
        {{ $products->links() }}  {{-- For fix pagination we add Paginator class in AppServiceProvider--}}
    </div>
</section>

@endsection

@section('customJs')
<script>

$(document).on('click', '.filter-btn', function() {
    $('.filter-btn').removeClass('active');
    $(this).addClass('active');
    
    const category = $(this).data('category');

    // use category value for filtering
    loadProducts(category);
});

function loadProducts(category = 'all') {   //default is 'all' selected
    const keyword = $('input[name="keyword"]').val();
    $.ajax({
        url: '{{ route("product.index") }}',
        method: 'GET',
        data: { 
            category: category,
            keyword: keyword,
             },
        success: function(response) {
            if (response.success) {
                $('#productsContainer').html(response.html);
            }
        },
        error: function() {
            console.log('Failed to load products.');
        }
    });
}

// Trigger search on input (with debounce)
$(document).on('input', 'input[name="keyword"]', function() {
    clearTimeout(window.searchTimer);
    window.searchTimer = setTimeout(function() {
        const activeCategory = $('.filter-btn.active').data('category') || 'all';
        loadProducts(activeCategory);
    }, 200); // waits 200ms after user stops typing
});


// Delete modal
$(document).on('click', '[data-bs-target="#staticBackdrop"]', function () {
    const userId = $(this).data('user-id');
    $('#deleteForm').attr('action', `/admin/products/${userId}/delete`);
});

</script>
@endsection
