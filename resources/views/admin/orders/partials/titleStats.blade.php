<section class="content-header">                    
    <div class="container-fluid" >
        <div class="page-header-card">
            <div>
                <h4><i class="nav-icon mt-2 fas fa-shopping-bag mr-2"></i>Orders</h4>
                <p>Track, manage and update all customer orders in one place</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Row -->
<div class="row mb-3 mx-2" style="margin-top: -7px;">
    <div class="col-6 col-md-4 mb-3">
        <div class="stat-mini">
            <div class="stat-num" id="statTotal">{{ $orders->count() }}</div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>
    <div class="col-6 col-md-4 mb-3">
        <div class="stat-mini">
            <div class="stat-num text-success" id="statLow">{{ $deliveredOrders }}</div>
            <div class="stat-label">Delivered Orders</div>
        </div>
    </div>
    <div class="col-6 col-md-4 mb-3">
        <div class="stat-mini">
            <div class="stat-num text-danger" id="statInactive">{{ $cancelledOrders }}</div>
            <div class="stat-label">Cancelled Orders</div>
        </div>
    </div>
</div>