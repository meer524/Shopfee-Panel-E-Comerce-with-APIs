<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::count();
        $pending = Order::where('status','pending')->count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $users = User::count();
        $recentOrders = Order::with('user')->latest()->take(10)->get();
        
        // Revenue last 30 days
        $revenueData = [];
        $revenueLabels = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $revenueLabels[] = now()->subDays($i)->format('M d');
            $revenueData[] = Order::where('status', 'delivered')
                                  ->whereDate('created_at', $date)
                                  ->sum('total_amount');
        }

        // Orders by status
        $orderStatuses = [
            'pending'    => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped'    => Order::where('status', 'shipped')->count(),
            'delivered'  => Order::where('status', 'delivered')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact(
            'orders', 'users', 'pending', 'totalRevenue',
            'revenueData', 'revenueLabels', 'orderStatuses','recentOrders'
        ));
    }

    public function logout(Request $request) 
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
