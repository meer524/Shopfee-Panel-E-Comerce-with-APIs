<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\{PlaceOrderRequest,UpdateStatusRequest};
use App\Models\{Order,OrderItem,Product};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    use ApiResponse;   #trait 

    // ✅ POST /orders — place new order (customer)
    public function store(PlaceOrderRequest $request)
    {
        # Use DB transaction — all or nothing
        DB::beginTransaction();

        try {
            $subtotal = 0;
            $orderItems = [];

            # Validate stock and calculate totals
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {

                    DB::rollBack();
                    return $this->error('OUT_OF_STOCK', "Product '{$product->name}' only 
                                        has {$product->stock} items in stock", 422);
                }

                $itemSubtotal = $product->price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $orderItems[] = [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'price'        => $product->price,
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $itemSubtotal,
                ];

                # Deduct Stock 
                $product->decrement('stock', $item['quantity']);
            }

            # Calculate totals
            $tax         = round($subtotal * 0.05, 2);    # 5% tax
            $shippingFee = $subtotal >= 5000 ? 0 : 200;   # free shipping over 5000
            $totalAmount = $subtotal + $tax + $shippingFee;

            $order = Order::create([
                'user_id'          => auth('api')->id(),
                'order_number'     => Order::generateOrderNumber(),  #helper func
                'status'           => 'pending',
                'subtotal'         => $subtotal,
                'tax'              => $tax,
                'shipping_fee'     => $shippingFee,
                'total_amount'     => $totalAmount,
                'payment_method'   => $request->payment_method,
                'payment_status'   => 'unpaid',
                'shipping_address' => $request->shipping_address,
                'notes'            => $request->notes,
            ]);

            foreach ($orderItems as $item) {                                         # Create order items
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
            }

            DB::commit();

            return $this->success('Order placed successfully', $order->load('items'), 201);
        }
        catch (\Exception $e) {

            DB::rollBack();
            return $this->error('SERVER_ERROR','Failed to place order. Please try again.', 500);
        }
    }

    // ✅ GET /orders/my-orders — customer's own orders
    public function myOrders(Request $request)
    {
        $orders = Order::with('items')                      #items is orderItem helper
                        ->where('user_id', auth('api')->user()->id)
                        ->orderBy('created_at', 'desc')
                       ->paginate($request->get('limit', 10));

        return response()->json([
            'success' => true,
            'data'    => [
                'orders'     => $orders->items(),
                'pagination' => [
                    'total'       => $orders->total(),
                    'perPage'     => $orders->perPage(),
                    'currentPage' => $orders->currentPage(),
                    'lastPage'    => $orders->lastPage(),
                ]
            ]
        ]);
    }

    // ✅ GET /orders/:id — single order detail
    public function show(string $id)
    {
        $order    = Order::with(['items', 'user:id,name,email'])->findOrFail($id);
        if (!$order) {
            return response()->json([
                'message' => 'order not found',
            ]);
        }
        $authUser = auth('api')->user();

        # Customer can only see their own order
        if ($authUser->role !== 'admin' && $order->user_id !== $authUser->id) {

            return $this->error('FORBIDDEN','Access denied', 403);
        }
        return $this->success(null, $order);
    }

    // ✅ GET /orders — all orders (admin)
    public function index(Request $request)
    {
        $query = Order::with(['items', 'user:id,name,email']);

        # FIlter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        #Filter by date range
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        # Search by order number
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        # Sort 
        $query->orderBy('created_at', 'desc');

        $limit  = min($request->get('limit', 20), 100);
        $orders = $query->paginate($limit);

        return response()->json([
            'success' => true,
            'data'    => [
                'orders'     => $orders->items(),
                'pagination' => [
                    'total'       => $orders->total(),
                    'perPage'     => $orders->perPage(),
                    'currentPage' => $orders->currentPage(),
                    'lastPage'    => $orders->lastPage(),
                ]
            ]
        ]);
    }

    // ✅ PATCH /orders/:id/status — admin only
    public function updateStatus(UpdateStatusRequest $request, string $id)
    {
        $order = Order::findOrFail($id);

        # Status flow: pending→confirmed→processing→shipped→delivered (no skipping)
        if (!$order->canTransitionTo($request->status)) {             # canTransitionTo is helper
            return response()->json([
                'success' => false,
                'error'   => [
                    'code'    => 'INVALID_TRANSITION',
                    'message' => "Cannot change status from '{$order->status}' to '{$request->status}'. Follow the correct order flow."
                ]
            ], 422);
        }

        $updateData = ['status' => $request->status];

        # Set timestamps for terminal states
        if ($request->status === 'confirmed')  $updateData['confirmed_at'] = now();
        if ($request->status === 'processing')  $updateData['packed_at'] = now();
        if ($request->status === 'shipped')  $updateData['shipped_at'] = now();
        if ($request->status === 'delivered')  $updateData['delivered_at'] = now();
        if ($request->status === 'cancelled')  $updateData['cancelled_at'] = now();

        # Restore stock when cancelled
        foreach($order->items as $item) {           #items is orderItem helper
            Product::where('id', $item->product_id)
                    ->increment('stock', $item->quantity);
        }
        $order->update($updateData);
        $order->refresh();

        return $this->success('Order status updated to ' . $request->status, $order);
    }
    
    // ✅ POST /orders/:id/cancel — customer or admin
    public function cancel(string $id)
    {
        $order = Order::with("items")->findOrFail($id);
        $authUser = auth('api')->user();

        # Customer can only cancel their own order
        if ($authUser->role !== 'admin' && $order->user_id !== $authUser->id) {

            return $this->error('FORBIDDEN','Access denied', 403);
        }

        # Cannot cancel delivered orders
        if ($order->status === 'delivered') {

            return $this->error('INVALID_TRANSITION','Delivered orders cannot be cancelled', 422);
        }

        # Already cancelled
        if ($order->status === 'cancelled') {

            return $this->error('CONFLICT','Order is already cancelled', 409);
        }

        // Restore stock
        foreach ($order->items as $item) {
            Product::where('id', $item->product_id)
                    ->increment('stock', $item->quantity);
        }

        $order->update([
            'status'       => 'cancelled',
            'cancelled_at' => now()
        ]);
        return $this->success('Order cancelled successfully', $order->refresh());
    }

    // ✅ GET /orders/stats/summary — admin dashboard
    public function statsSummary()
    {
        $now = now();
        $startOfMonth   = $now->copy()->startOfMonth();
        $startLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endLastMonth   = $now->copy()->subMonth()->endOfMonth();

        $totalOrders      = Order::count();
        $pendingOrders    = Order::where('status', 'pending')->count();
        $thisMonthOrders  = Order::where('created_at', '>=', $startOfMonth)->count();
        $lastMonthOrders  = Order::whereBetween('created_at', [$startLastMonth, $endLastMonth])->count();

        # % change in orders vs last month
        $change = $lastMonthOrders > 0
            ? round((($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100, 1)
            : 0;

        return response()->json([
            'success' => true,
            'data'    => [
                'totalOrders'   => ['value' => $totalOrders,   'change' => $change . '%'],
                'pendingOrders' => ['value' => $pendingOrders, 'change' => ''],
                'thisMonth'     => $thisMonthOrders,
                'lastMonth'     => $lastMonthOrders,
                'period'        => 'last_30_days'
            ]
        ]);
    }

    // ✅ GET /orders/stats/revenue — admin, by date range
    public function statsRevenue(Request $request)
    {
        $from = $request->get('from', now()->subDays(30)->toDateString());
        $to   = $request->get('to',   now()->toDateString());

        $revenue = Order::where('status', 'delivered')
                        ->whereDate('created_at', '>=', $from)
                        ->whereDate('created_at', '<=', $to)
                        ->selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as orders')
                        ->groupBy('date')
                        ->orderBy('date', 'asc')
                        ->get();

        $totalRevenue = $revenue->sum('revenue');
        $totalOrders  = $revenue->sum('orders');

        return response()->json([
            'success' => true,
            'data'    => [
                'totalRevenue' => $totalRevenue,
                'totalOrders'  => $totalOrders,
                'from'         => $from,
                'to'           => $to,
                'breakdown'    => $revenue
            ]
        ]);
    }
}
