@extends('admin.layouts.app')
@section('title','Dashboard')
@section('content')
 

<section class="content mt-3">
    <div class="container-fluid">

        {{-- ✅ KPI Cards --}}
        <div class="row">
            <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $orders }}</h3>
                <p>Total Orders</p>
            </div>
            <div class="icon"><i class="ion ion-bag"></i></div>
            <a href="{{ route('order.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $users }}</h3>
                <p>Total Customers</p>
            </div>
            <div class="icon"><i class="ion ion-person"></i></div>
            <a href="{{ route('user.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box" style="background: orange;">
            <div class="inner">
                <h3>${{ number_format($totalRevenue, 2) }}</h3>
                <p>Total Revenue</p>
            </div>
            <div class="icon"><i class="ion ion-stats-bars"></i></div>
            <a href="{{ route('order.index') }}" class="small-box-footer text-light">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $pending }}</h3>
                <p>Pending Orders</p>
            </div>
            <div class="icon"><i class="ion ion-clock"></i></div>
            <a href="{{ route('order.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
        </div>

        {{-- ✅ Revenue Chart --}}
        <div class="row mt-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Revenue — Last 30 Days</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="120"></canvas>
                    </div>
                </div>
            </div>

            {{-- ✅ Orders by Status Chart --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Orders by Status</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="orderStatusChart" height="230"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- ✅ Recent Orders Table --}}
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, #343a40 0%, #495057 100%);color: white;">
        <h2 class="card-title fs-3 mb-0">Recent Orders</h2>
        <div class="card-tools">
            <a href="{{ route('order.index') }}" class="btn btn-sm btn-light text-dark">View All</a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td>#{{ $loop->iteration }}</td>
                        <td>{{ $order->user->name ?? 'N/A' }}</td>
                        <td>${{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            @php
                                $colors = [
                                    'pending'    => 'warning',
                                    'processing' => 'info',
                                    'shipped'    => 'primary',
                                    'delivered'  => 'success',
                                    'cancelled'  => 'danger',
                                ];
                                $color = $colors[$order->status] ?? 'secondary';
                            @endphp
                            <span class="badge badge-{{ $color }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">No orders yet</td>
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

// ✅ Revenue Line Chart — real data
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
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

// ✅ Orders by Status — real data
const orderCtx = document.getElementById('orderStatusChart').getContext('2d');
new Chart(orderCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'],
        datasets: [{
            data: [
                {{ $orderStatuses['pending'] }},
                {{ $orderStatuses['processing'] }},
                {{ $orderStatuses['shipped'] }},
                {{ $orderStatuses['delivered'] }},
                {{ $orderStatuses['cancelled'] }}
            ],
            backgroundColor: ['#ffc107','#17a2b8','#007bff','#28a745','#dc3545'],
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

</script>
@endsection