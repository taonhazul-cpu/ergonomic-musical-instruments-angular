<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\TradeIn;
use App\Models\Inspection;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('trang_thai', '!=', 'cancelled')->sum('tong_tien_cuoi_cung');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalCustomers = User::where('vai_tro', 0)->count();

        $recentOrders = Order::with('items.product')->latest()->limit(5)->get();
        $pendingTradeIns = TradeIn::where('trang_thai', 'cho_tham_dinh')->count();
        $recentInspections = Inspection::with('product')->latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'totalCustomers',
            'recentOrders',
            'pendingTradeIns',
            'recentInspections'
        ));
    }
}
