<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $days = 30;

        // ✅ Revenue Last 30 Days
        [$revenueLabels, $revenueData] = $this->getRevenueData($days);

        // ✅ Sales by Category
        $categorySales  = Order::join('order_items', 'orders.id', '=', 'order_items.order_id')
                               ->join('products', 'order_items.product_id', '=', 'products.id')
                               ->where('orders.status', 'delivered')
                               ->select('products.category', DB::raw('SUM(order_items.price * order_items.quantity) as total'))
                               ->groupBy('products.category')
                               ->get();

        $categoryLabels = $categorySales->pluck('category')->toArray();
        $categoryData   = $categorySales->pluck('total')->toArray();

        // ✅ Orders per day (last 30 days) grouped by status
        $orderLabels    = [];
        $orderPending   = [];
        $orderDelivered = [];
        $orderCancelled = [];

        for ($i = 29; $i >= 0; $i--) {
            $date           = now()->subDays($i)->format('Y-m-d');
            $orderLabels[]  = now()->subDays($i)->format('M d');
            $orderPending[]   = Order::where('status', 'pending')->whereDate('created_at', $date)->count();
            $orderDelivered[] = Order::where('status', 'delivered')->whereDate('created_at', $date)->count();
            $orderCancelled[] = Order::where('status', 'cancelled')->whereDate('created_at', $date)->count();
        }

        // ✅ User Growth Last 30 Days
        $userLabels = [];
        $userData   = [];

        for ($i = 29; $i >= 0; $i--) {
            $date         = now()->subDays($i)->format('Y-m-d');
            $userLabels[] = now()->subDays($i)->format('M d');
            $userData[]   = User::whereDate('created_at', $date)->count();
        }

        // ✅ Top Selling Products
        $topProducts = DB::table('order_items')
                        ->join('orders', 'order_items.order_id', '=', 'orders.id')
                        ->where('orders.status', 'delivered')
                        ->select(
                            'order_items.product_id',
                            'order_items.product_name as name',  // ✅ use product_name from order_items
                            DB::raw('SUM(order_items.quantity) as total_orders'),
                            DB::raw('SUM(order_items.subtotal) as total_revenue')  // ✅ use subtotal
                        )
                        ->groupBy('order_items.product_id', 'order_items.product_name')
                        ->orderByDesc('total_revenue')
                        ->take(10)
                        ->get();

        return view('admin.analytics.index', compact(
            'revenueLabels', 'revenueData',
            'categoryLabels', 'categoryData',
            'orderLabels', 'orderPending', 'orderDelivered', 'orderCancelled',
            'userLabels', 'userData',
            'topProducts'
        ));
    }

    // ✅ AJAX endpoint for revenue filter buttons (30/60/90 days)
    public function revenue(Request $request)
    {
        $days = in_array($request->range, [30, 60, 90]) ? (int)$request->range : 30;
        [$labels, $values] = $this->getRevenueData($days);

        return response()->json(['labels' => $labels, 'values' => $values]);
    }

    // ✅ Reusable revenue helper
    private function getRevenueData(int $days): array
    {
        $labels = [];
        $values = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date     = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('M d');
            $values[] = Order::where('status', 'delivered')
                             ->whereDate('created_at', $date)
                             ->sum('total_amount');
        }

        return [$labels, $values];
    }
}