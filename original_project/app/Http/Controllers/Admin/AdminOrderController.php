<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items.product')->latest();

        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where('ma_don_hang', 'like', "%{$keyword}%")
                  ->orWhere('ten_nguoi_nhan', 'like', "%{$keyword}%")
                  ->orWhere('dien_thoai_nguoi_nhan', 'like', "%{$keyword}%");
        }

        $orders = $query->paginate(10)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items.product', 'inspection')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'trang_thai' => 'required|in:pending,inspecting,shipping,delivered,cancelled',
            'trang_thai_thanh_toan' => 'nullable|in:unpaid,paid,deposit_paid,pending_deposit,refund_pending,refunded,cancelled',
        ]);

        $order->trang_thai = $request->trang_thai;
        if ($request->filled('trang_thai_thanh_toan')) {
            $order->trang_thai_thanh_toan = $request->trang_thai_thanh_toan;
            if ($request->trang_thai_thanh_toan === 'paid' && !$order->thoi_diem_thanh_toan) {
                $order->thoi_diem_thanh_toan = now();
            }
        }
        $order->save();

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái đơn hàng thành công!');
    }
}
