@extends('admin.layouts.app')
@section('title', 'Orders')

@section('content')

@include('admin.orders.partials.titleStats')

<section class="content">
    <div class="container-fluid">

        @include('admin.message')

        <div class="card">
            <form action="" method="get" id="filterForm">
                <div class="card-header d-flex align-items-center flex-wrap" style="gap: 10px;">

                {{-- Status Filter --}}
                <select name="status" class="form-control" style="width: 130px; appearance: auto; -webkit-appearance: auto;">
                    <option class="bg-secondary" value="all" {{ request('status') == 'all'      ? 'selected' : '' }}>
                        All Status</option>
                    <option class="bg-secondary" value="pending"   {{ request('status') == 'pending'   ? 'selected' : '' }}>
                        pending</option>
                    <option class="bg-secondary" value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                        confirmed</option>
                    <option class="bg-secondary" value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                        processing</option>
                    <option class="bg-secondary" value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>
                        shipped</option>
                    <option class="bg-secondary" value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                        delivered</option>
                    <option class="bg-secondary" value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                        cancelled</option>
                </select>

                {{-- Sort Order --}}
                <select name="order" class="form-control" style="width: 130px; 
                        appearance: auto; -webkit-appearance: auto;">
                    <option class="bg-secondary" class="bg-secondary" value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Newest First</option>
                    <option class="bg-secondary" class="bg-secondary" value="asc"  {{ request('order') == 'asc'  ? 'selected' : '' }}>Oldest First</option>
                </select>

                {{-- Reset --}}
                <a href="javascript:void(0);" id="resetBtn" class="btn reset-btn">
                    <i class="fas fa-redo mr-1"></i> Reset
                </a>

            </div>
            </form>

            {{-- Table --}}
            <div class="card-body table-responsive p-0" id="ordersTableContainer">                                
                @include('admin.orders.partials.table')
            </div>
    </div>
</section>

@endsection

@section('customJs')
<script>

    // AJAX filter function

    function loadOrders() {        
        const status  = $('select[name="status"]').val();
        const order  = $('select[name="order"]').val();

        $.ajax({
            url: '{{ route("order.index") }}',
            method: 'GET',
            data: {
                status: status,
                order: order,
            },
            success: function(response) {
                if (response.success) {
                    $('#ordersTableContainer').html(response.html);
                }
            },
            error: function() {
                toastError('Failed to load users.');
            }
        });
    }

    // Trigger on filter change
    $('select[name="status"]').on('change', loadOrders);
    $('select[name="order"]').on('change', loadOrders);

    // Reset button
    $('#resetBtn').on('click', function() {
        $('select[name="status"]').val('all');
        $('select[name="order"]').val('desc');
        loadOrders();
    });

</script>
@endsection
