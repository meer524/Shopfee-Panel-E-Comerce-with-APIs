<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Order,User,OrderItem};
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    // ✅ Private helper — calculate % change between two periods
    private function calcChange($last, $current): string
    {
        if ($last == 0) {
            return $current > 0 ? '+100%' : '0%';
        }

        $change = (($current - $last) / $last) * 100;
        $sign   = $change >= 0 ? '+' : '';

        return $sign . round($change, 1) . '%';
    }

    // ✅ GET /analytics/dashboard — revenue, orders, users, pending with month-over-month change
    public function dashboard()
    {
        $now = now();
        $startThisMonth = $now->copy()->startOfMonth();
        $startLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endLastMonth   = $now->copy()->subMonth()->endOfMonth();

        # Total Revenue
        $revenueThisMonth = Order::where('status', 'delivered')
                                 ->where('created_at', '>=', $startThisMonth)
                                 ->sum('total_amount');

        $revenueLastMonth = Order::where('status', 'delivered')
                                 ->whereBetween('created_at', [$startLastMonth, $endLastMonth])
                                 ->sum('total_amount');

        $totalRevenue     = Order::where('status', 'delivered')->sum('total_amount');
        $revenueChange    = $this->calcChange($revenueLastMonth, $revenueThisMonth);

        # Total Orders 
        $ordersThisMonth  = Order::where('created_at', '>=', $startThisMonth)->count();
        $ordersLastMonth  = Order::whereBetween('created_at', [$startLastMonth, $endLastMonth])->count();
        $totalOrders      = Order::count();
        $ordersChange     = $this->calcChange($ordersLastMonth, $ordersThisMonth);

        # Total Users
        $usersThisMonth   = User::where('created_at', '>=', $startThisMonth)->count();
        $usersLastMonth   = User::whereBetween('created_at', [$startLastMonth, $endLastMonth])->count();
        $totalUsers       = User::count();
        $usersChange      = $this->calcChange($usersLastMonth, $usersThisMonth);

        # Pending Orders
        $pendingThisMonth = Order::where('status', 'pending')
                                 ->where('created_at', '>=', $startThisMonth)
                                 ->count();
        $pendingLastMonth = Order::where('status', 'pending')
                                 ->whereBetween('created_at', [$startLastMonth, $endLastMonth])
                                 ->count();
        $totalPending     = Order::where('status', 'pending')->count();
        $pendingChange    = $this->calcChange($pendingLastMonth, $pendingThisMonth);

        return response()->json([
            'success' => true,
            'data'    => [
                'totalRevenue'  => [
                    'value'  => $totalRevenue,
                    'change' => $revenueChange
                ],
                'totalOrders'   => [
                    'value'  => $totalOrders,
                    'change' => $ordersChange
                ],
                'totalUsers'    => [
                    'value'  => $totalUsers,
                    'change' => $usersChange
                ],
                'pendingOrders' => [
                    'value'  => $totalPending,
                    'change' => $pendingChange
                ],
                'period'        => 'last_30_days'
            ]
        ]);
    }

    // ✅ GET /analytics/revenue — Revenue & orders over time (daily/weekly/monthly)
    public function revenue(Request $request)
    {
        $period = $request->get('period', 'daily'); // daily | weekly | monthly
        $from   = $request->get('from', now()->subDays(30)->toDateString());
        $to     = $request->get('to',   now()->toDateString());

        switch ($period) {
            case 'weekly':
                $groupBy   = "YEARWEEK(created_at)";
                $selectRaw = "YEARWEEK(created_at) as period, SUM(total_amount) as revenue, COUNT(*) as orders";
                break;
            case 'monthly':
                $groupBy   = "DATE_FORMAT(created_at, '%Y-%m')";
                $selectRaw = "DATE_FORMAT(created_at, '%Y-%m') as period, SUM(total_amount) as revenue, COUNT(*) as orders";
                break;
            default: // daily
                $groupBy   = "DATE(created_at)";
                $selectRaw = "DATE(created_at) as period, SUM(total_amount) as revenue, COUNT(*) as orders";
        }

        $data = Order::where('status', 'delivered')
                     ->whereDate('created_at', '>=', $from)
                     ->whereDate('created_at', '<=', $to)
                     ->selectRaw($selectRaw)
                     ->groupByRaw($groupBy)
                     ->orderBy('period', 'asc')
                     ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'period'       => $period,
                'from'         => $from,
                'to'           => $to,
                'totalRevenue' => $data->sum('revenue'),
                'breakdown'    => $data
            ]
        ]);
    }

    // ✅ GET /analytics/orders-count — Daily orders breakdown by status
    public function ordersCount(Request $request)
    {
        $from = $request->get('from', now()->subDays(30)->toDateString());
        $to   = $request->get('to',   now()->toDateString());

        # Daily orders grouped by status
        $data = Order::whereDate('created_at', '>=', $from)
                     ->whereDate('created_at', '<=', $to)
                     ->selectRaw('DATE(created_at) as date, status, COUNT(*) as count')
                     ->groupBy('date', 'status')
                     ->orderBy('date', 'asc')
                     ->get();

        # Reformat: group by date with status breakdown
        $formatted = $data->groupBy('date')->map(function ($rows, $date) {
            $breakdown = $rows->pluck('count', 'status')->toArray();
            return [
                'date'       => $date,
                'total'      => array_sum($breakdown),
                'pending'    => $breakdown['pending']    ?? 0,
                'confirmed'  => $breakdown['confirmed']  ?? 0,
                'processing' => $breakdown['processing'] ?? 0,
                'shipped'    => $breakdown['shipped']    ?? 0,
                'delivered'  => $breakdown['delivered']  ?? 0,
                'cancelled'  => $breakdown['cancelled']  ?? 0,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data'    => [
                'from'      => $from,
                'to'        => $to,
                'breakdown' => $formatted
            ]
        ]);
    }

    // ✅ GET /analytics/top-products — Top selling products by quantity & revenue
    public function topProducts(Request $request)
    {
        $limit = $request->get('limit', 10);
        $from  = $request->get('from', now()->subDays(30)->toDateString());
        $to    = $request->get('to',   now()->toDateString());

        $products = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
                             ->join('products', 'order_items.product_id', '=', 'products.id')
                             ->where('orders.status', 'delivered')
                             ->whereDate('orders.created_at', '>=', $from)
                             ->whereDate('orders.created_at', '<=', $to)
                             ->selectRaw('
                                 products.id,
                                 products.name,
                                 products.category,
                                 products.price,
                                 SUM(order_items.quantity) as total_quantity,
                                 SUM(order_items.subtotal) as total_revenue
                             ')
                             ->groupBy('products.id', 'products.name', 'products.category', 'products.price')
                             ->orderBy('total_quantity', 'desc')
                             ->limit($limit)
                             ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'from'     => $from,
                'to'       => $to,
                'products' => $products
            ]
        ]);
    }

    // ✅ GET /analytics/users-growth — New user registrations over time
    public function usersGrowth(Request $request)
    {
        $period = $request->get('period', 'daily'); // daily | monthly
        $from   = $request->get('from', now()->subDays(30)->toDateString());
        $to     = $request->get('to',   now()->toDateString());

        if ($period === 'monthly') {
            $selectRaw = "DATE_FORMAT(created_at, '%Y-%m') as period, COUNT(*) as new_users";
            $groupBy   = "DATE_FORMAT(created_at, '%Y-%m')";
        } else {
            $selectRaw = "DATE(created_at) as period, COUNT(*) as new_users";
            $groupBy   = "DATE(created_at)";
        }

        $data = User::whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to)
                    ->selectRaw($selectRaw)
                    ->groupByRaw($groupBy)
                    ->orderBy('period', 'asc')
                    ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'from'       => $from,
                'to'         => $to,
                'totalNew'   => $data->sum('new_users'),
                'breakdown'  => $data
            ]
        ]);
    }

    // ✅ GET /analytics/sales-by-category — Revenue by product category
    public function salesByCategory(Request $request)
    {
        $from = $request->get('from', now()->subDays(30)->toDateString());
        $to   = $request->get('to',   now()->toDateString());

        $data = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
                         ->join('products', 'order_items.product_id', '=', 'products.id')
                         ->where('orders.status', 'delivered')
                         ->whereDate('orders.created_at', '>=', $from)
                         ->whereDate('orders.created_at', '<=', $to)
                         ->selectRaw('
                             products.category,
                             SUM(order_items.subtotal) as revenue,
                             SUM(order_items.quantity) as quantity,
                             COUNT(DISTINCT orders.id) as orders
                         ')
                         ->groupBy('products.category')
                         ->orderBy('revenue', 'desc')
                         ->get();

        $totalRevenue = $data->sum('revenue');

        // Add percentage for pie chart
        $formatted = $data->map(function ($row) use ($totalRevenue) {
            return [
                'category'   => $row->category,
                'revenue'    => $row->revenue,
                'quantity'   => $row->quantity,
                'orders'     => $row->orders,
                'percentage' => $totalRevenue > 0
                    ? round(($row->revenue / $totalRevenue) * 100, 1)
                    : 0
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => [
                'from'         => $from,
                'to'           => $to,
                'totalRevenue' => $totalRevenue,
                'categories'   => $formatted
            ]
        ]);
    }
}
