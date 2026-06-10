@extends('admin.layouts.app')
@section('title', 'Analytics')

@section('content')

<section class="content-header">                    
    <div class="container-fluid" >
        <div class="page-header-card">
            <div>
                <h4><i class="nav-icon mt-2 fa fa-percent mr-2"></i></i>Analytics</h4>
                <p>Track, manage and analyse all your analytics.</p>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        {{-- ✅ Row 1 — Revenue + Orders --}}
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Revenue Over Time</h3>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary revenue-filter active-filter" data-range="30">30 Days</button>
                            <button class="btn btn-sm btn-outline-secondary revenue-filter" data-range="60">60 Days</button>
                            <button class="btn btn-sm btn-outline-secondary revenue-filter" data-range="90">90 Days</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="120"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Sales by Category</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="categoryChart" height="230"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- ✅ Row 2 — Orders Count + User Growth --}}
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Orders Count by Status</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="ordersChart" height="160"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">User Growth</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="userGrowthChart" height="160"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- ✅ Row 3 — Top Products Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Top Selling Products</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topProducts as $index => $product)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->total_orders }}</td>
                                        <td>${{ number_format($product->total_revenue, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection

@section('customJs')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

    // ✅ Revenue Line Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueLabels) !!},
            datasets: [{
                label: 'Revenue ($)',
                data: {!! json_encode($revenueData) !!},
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.1)',
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // ✅ Sales by Category Donut
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryLabels) !!},
            datasets: [{
                data: {!! json_encode($categoryData) !!},
                backgroundColor: ['#007bff','#28a745','#ffc107','#dc3545','#17a2b8','#6f42c1'],
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // ✅ Orders Bar Chart
    new Chart(document.getElementById('ordersChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($orderLabels) !!},
            datasets: [
                {
                    label: 'Pending',
                    data: {!! json_encode($orderPending) !!},
                    backgroundColor: '#ffc107'
                },
                {
                    label: 'Delivered',
                    data: {!! json_encode($orderDelivered) !!},
                    backgroundColor: '#28a745'
                },
                {
                    label: 'Cancelled',
                    data: {!! json_encode($orderCancelled) !!},
                    backgroundColor: '#dc3545'
                }
            ]
        },
        options: {
            responsive: true,
            scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
        }
    });

    // ✅ User Growth Line Chart
    new Chart(document.getElementById('userGrowthChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($userLabels) !!},
            datasets: [{
                label: 'New Users',
                data: {!! json_encode($userData) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.1)',
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // ✅ Revenue filter buttons
    document.querySelectorAll('.revenue-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.revenue-filter').forEach(b => b.classList.remove('active-filter', 'btn-secondary'));
            this.classList.add('active-filter');
            const range = this.dataset.range;
            // call ajax to reload chart data by range
            fetch(`/admin/analytics/revenue?range=${range}`)
                .then(r => r.json())
                .then(data => {
                    revenueChart.data.labels = data.labels;
                    revenueChart.data.datasets[0].data = data.values;
                    revenueChart.update();
                });
        });
    });

</script>

<style>
    .active-filter {
        background-color: #343a40 !important;
        color: #fff !important;
    }
</style>
@endsection