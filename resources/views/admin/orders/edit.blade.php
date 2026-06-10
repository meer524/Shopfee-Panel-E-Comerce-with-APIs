@extends('admin.layouts.app')
@section('title', 'Order-Details')
    

@section('content')

<section class="content-header">                    
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Order Details</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('order.index') }}" class="btn reset-btn">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        @include('admin.message')
        

        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header pt-3">
                        <div class="row invoice-info">
                         <div class="col-sm-4 invoice-col">
                            <h6 class="fw-bold text-uppercase text-muted mb-3" style="letter-spacing:.05em; font-size:0.9rem;">Shipping Address</h6>
                            <address class="mb-0" style="font-size:0.9rem; line-height:1.8;">
                                <strong class="text-dark">{{ $order->user->name ?? 'N/A' }}</strong><br>
                                {{ $order->shipping_address['address'] ?? 'N/A' }},
                                {{ $order->shipping_address['city'] ?? '' }}
                                {{ $order->shipping_address['zip'] ?? '' }}<br>
                                <span class="text-muted"><i class="fas fa-phone-alt me-1" style="font-size:0.75rem;"></i>{{ $order->user->phone ?? 'N/A' }}</span><br>
                                <span class="text-muted"><i class="fas fa-envelope me-1" style="font-size:0.75rem;"></i>{{ $order->user->email ?? 'N/A' }}</span>
                            </address>
                        </div>

                        <div class="col-sm-4 invoice-col">
                            <h6 class="fw-bold text-uppercase text-muted mb-3" style="letter-spacing:.05em; font-size:0.9rem;">Order Info</h6>
                            <div style="font-size:0.9rem; line-height:2;">
                                <div>
                                    <span class="text-muted">Order #:</span> <strong>{{ $order->order_number }}</strong>
                                </div>
                                <div>
                                    <span class="text-muted">Total:</span> <strong class="text-dark">${{ $order->total_amount }}</strong></div>
                                <div>
                                    <span class="text-muted">Status:</span>
                                    @php
                                        $colors = ['pending'=>'warning','confirmed'=>'info','processing'=>'primary','shipped'=>'secondary','delivered'=>'success','cancelled'=>'danger'];
                                        $color = $colors[$order->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($order->status) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-3">                                
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th width="100">Price</th>
                                    <th width="100">Qty</th>                                        
                                    <th width="100">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>${{ $item->price }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ $item->price * $item->quantity }}</td>
                                </tr>
                                @endforeach

                                <tr>
                                    <th colspan="3" class="text-right">Subtotal:</th>
                                    <td>${{ $order->subtotal }}</td>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-right">Shipping:</th>
                                    <td>${{ $order->shipping_fee }}</td>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-right">Tax:</th>
                                    <td>${{ $order->tax }}</td>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-right">Grand Total:</th>
                                    <td><strong>${{ $order->total_amount }}</strong></td>
                                </tr>
                            </tbody>
                        </table>                                
                    </div>                            
                </div>
            </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <form action="{{ route('order.update', $order->id) }}" method="post">
                    @csrf
                    @Method('PUT')
                    <div class="card-body">
                        <h2 class="h4 mb-3">Order Status</h2>
                        <div class="mb-3">
                            <select name="status" id="status" class="form-control" 
                                style="appearance: auto; -webkit-appearance: auto;">
                                <option {{ $order->status == 'pending' ? 'selected' : '' }} value="pending">Pending</option>
                                <option {{ $order->status == 'confirmed' ? 'selected' : '' }} value="confirmed">Confirmed</option>
                                <option {{ $order->status == 'processing' ? 'selected' : '' }} value="processing">Processing</option>
                                <option {{ $order->status == 'shipped' ? 'selected' : '' }} value="shipped">Shipped</option>
                                <option {{ $order->status == 'delivered' ? 'selected' : '' }} value="delivered">Delivered</option>
                                <option {{ $order->status == 'cancelled' ? 'selected' : '' }} value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Payment & Delivery</h2>
                        <div class="mb-3">
                            <div style="font-size:0.9rem; line-height:2;">
                                <div>
                                    <span class="text-muted">Pay Method:</span> <strong>
                                    {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</strong></div>
                                <div>
                                    <span class="text-muted">Payment Status:</span> 
                                        <strong>{{ ucfirst($order->payment_status) }}</strong>
                                </div>
                                <div>
                                    <span class="text-muted">Confirmed Date:</span> 
                                        <small><strong>{{ $order->confirmed_at ? $order->confirmed_at->format('d M Y, h:i A') : 'N/A'}}</strong></small>
                                </div>
                                <div>
                                    <span class="text-muted">Dispatched Date:</span> 
                                        <small><strong>{{ $order->packed_at ? $order->packed_at->format('d M Y, h:i A') : 'N/A'}}</strong></small>
                                </div>
                                <div>
                                    <span class="text-muted">Shipped Date:</span> 
                                        <small><strong>{{ $order->shipped_at ? $order->shipped_at->format('d M Y, h:i A') : 'N/A'}}</strong></small>
                                </div>
                                <div>
                                    <span class="text-muted">Delivered Date:</span> 
                                        <small><strong>{{ $order->delivered_at ? $order->delivered_at->format('d M Y, h:i A') : 'N/A'}}</strong></small>
                                </div>
                                <div>
                                    <span class="text-muted">Cancelled Date:</span> 
                                        <small><strong>{{ $order->cancelled_at ? $order->cancelled_at->format('d M Y, h:i A') : 'N/A'}}</strong></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection

@section('customJs')
<script>


</script>
@endsection
