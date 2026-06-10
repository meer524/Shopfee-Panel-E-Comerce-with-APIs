<table class="table table-hover text-nowrap">
    <thead>
        <tr>
            <th >Order #</th>
            <th>Customer Name</th>
            <th>Total Amount</th>
            <th >Payment Status</th>
            <th >Order Status</th>
            <th >Date</th>
            <th >Actions</th>
        </tr>
    </thead>
    <tbody>
        @if($orders->isNotEmpty())
            @foreach ($orders as $order)
            
            <tr>
                <td> {{ $order->order_number }}</td>
                
                <td> {{ $order->user->name ?? 'N/A' }}</td>
                
                <td> ${{ $order->total_amount }}</td>

                <td>{{ $order->payment_status }}</td>
                <td>
                    @php
                        $statusColors = [
                            'pending'    => 'warning',
                            'confirmed'  => 'info',
                            'processing' => 'primary',
                            'shipped'    => 'secondary',
                            'delivered'  => 'success',
                            'cancelled'  => 'danger',
                        ];
                        $color = $statusColors[$order->status] ?? 'secondary';
                    @endphp
                    <span class="badge rounded-2 bg-{{ $color }}">{{ ucfirst($order->status) }}</span>
                </td>
                
                <td> {{ $order->created_at->format('d M Y') }} </td>
                <td class="align-middle text-left">

                    <a href="{{ route('order.edit', $order->id) }}">
                        <button type="button" 
                            style="font-size: 0.75rem;" class="btn btn-sm btn-outline-primary order-view"> 
                            <i class="fas fa-eye"><span style="font-family: 'Source Sans Pro';"> View Details</span></i>
                        </button>
                    </a>
                </td>
            </tr>
            @endforeach
        @else
            <tr>
                <td colspan="6" class="text-center">No orders found</td>
            </tr>
        @endif
    </tbody>
</table>


{{-- Pagination --}} 
<div class="px-3 py-2 d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        Showing {{ $orders->firstItem() }} - {{ $orders->lastItem() }} 
        of {{ $orders->total() }} Orders
        @if(request('keyword'))
            for <strong>"{{ request('keyword') }}"</strong>
        @endif
        @if(request('status') && request('status') != 'all')
            — Status: <strong>{{ request('status') }}</strong>
        @endif
    </div>
    {{ $orders->links() }}  {{-- For fix pagination we add Paginator class in AppServiceProvider--}}
</div>