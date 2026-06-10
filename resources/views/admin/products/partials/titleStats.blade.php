<section class="content-header">                    
    <div class="container-fluid" style="margin-top: -4px;">
        <div class="page-header-card">
            <div>
                <h4><i class="fas fa-tag mr-2"></i>Products Management</h4>
                <p>Manage your store's product catalog</p>
            </div>
            <a href="{{ route('product.create') }}"><button class="btn btn-light btn-sm font-weight-600" onclick="openAddModal()">
            <i class="fas fa-plus mr-1"></i> Add Product
        </button></a>
        </div>
    </div>
</section>

<!-- Stats Row -->
<div class="row mb-3 mx-2" style="margin-top: -7px;">
    <div class="col-6 col-md-3 mb-3">
        <div class="stat-mini">
            <div class="stat-num" id="statTotal">{{ $products->count() }}</div>
            <div class="stat-label">Total Products</div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="stat-mini">
            <div class="stat-num text-success" id="statActive">{{ $activeProducts }}</div>
            <div class="stat-label">Active</div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="stat-mini">
            <div class="stat-num text-warning" id="statLow">{{$lowStkProducts}}</div>
            <div class="stat-label">Low Stock</div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="stat-mini">
            <div class="stat-num text-danger" id="statInactive">{{ $inactiveProducts }}</div>
            <div class="stat-label">Inactive</div>
        </div>
    </div>
</div>