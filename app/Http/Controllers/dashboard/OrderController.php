<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     ***** index  ******************************************
     */
    public function index(Request $request)
    {
        $query = Order::with('user')->with('items');

        # Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        #sort order asc/desc   
        $order = $request->input('order', 'desc');
        $query->orderBy('created_at', $order);

        $orders = $query->paginate(20);

        // Decode shipping address for each order
        $orders->each(function ($order) {
            if (is_string($order->shipping_address)) {
                $order->shipping_address = json_decode($order->shipping_address);
            }
        });

         // ✅ Return JSON for AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html'    => view('admin.orders.partials.table', compact('orders'))->render(),
            ]);
        }

        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        return view('admin.orders.index',compact('orders','deliveredOrders','cancelledOrders'));
    }

    /**
     ***** edit  ******************************************
     */
    public function edit(Request $request, string $id)
    {
        $order = Order::find($id);
        if (!$order) {
            $request->session()->flash('error', 'Order Not Found');
            return redirect()->route('order.index');
        }
        return view('admin.orders.edit',compact('order'));

    }

    /**
     ***** updateStatus (strict flow)  ******************************************
     */
    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:confirmed,processing,shipped,delivered,cancelled'
        ]);
        $order = Order::findOrFail($id);

         # Status flow: pending→confirmed→processing→shipped→delivered (no skipping)
        if (!$order->canTransitionTo($request->status)) {             # canTransitionTo is helper
            
            $request->session()->flash('error', "Cannot change status 
                                       from '{$order->status}' to '{$request->status}'. Follow the correct order flow.");
            return redirect()->route('order.edit', $id);
        }

        $updateData = ['status' => $request->status];

        # Set timestamps for terminal states
        if ($request->status === 'confirmed')  $updateData['confirmed_at'] = now();
        if ($request->status === 'processing')  $updateData['packed_at'] = now();
        if ($request->status === 'shipped')  $updateData['shipped_at'] = now();
        if ($request->status === 'delivered')  $updateData['delivered_at'] = now();
        if ($request->status === 'cancelled')  $updateData['cancelled_at'] = now();

        $order->update($updateData);

        $request->session()->flash('success', "Order status updated to {$request->status}");
        return redirect()->route('order.edit', $id);
    }
}
