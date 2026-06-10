<section class="content-header">                    
    <div class="container-fluid" style="margin-top: -4px;">
        <div class="page-header-card">
            <div>
                <h4><i class="nav-icon mt-2 fas fa-users mr-2"></i>Users Management</h4>
                <p>Monitor, manage and control user accounts across your store</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Row -->
<div class="row mb-3 mx-2" style="margin-top: -7px;">
    <div class="col-6 col-md-4 mb-3">
        <div class="stat-mini">
            <div class="stat-num" id="statTotal">{{ $users->count() }}</div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>
    <div class="col-6 col-md-4 mb-3">
        <div class="stat-mini">
            <div class="stat-num text-success" id="statLow">{{ $activeUsers }}</div>
            <div class="stat-label">Active Users</div>
        </div>
    </div>
    <div class="col-6 col-md-4 mb-3">
        <div class="stat-mini">
            <div class="stat-num text-danger" id="statInactive">{{ $inActiveUsers }}</div>
            <div class="stat-label">Inactive Users</div>
        </div>
    </div>
</div>