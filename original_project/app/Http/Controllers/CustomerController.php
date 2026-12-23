<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;

class CustomerController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Lấy danh sách đơn hàng của khách hàng (theo id_user hoặc theo số điện thoại)
        $orders = Order::with(['items.product', 'inspection'])
            ->where(function ($q) use ($user) {
                $q->where('id_user', $user->id);
                if (!empty($user->dien_thoai)) {
                    $q->orWhere('dien_thoai_nguoi_nhan', $user->dien_thoai);
                }
            })
            ->latest()
            ->get();

        $totalSpent = $orders->whereIn('trang_thai', ['delivered', 'shipping', 'inspecting', 'pending'])
            ->sum('tong_tien_cuoi_cung');

        $orderCount = $orders->count();
        $inspectionCount = $orders->whereNotNull('ma_kiem_dinh')->count();

        return view('khach-hang', compact('user', 'orders', 'totalSpent', 'orderCount', 'inspectionCount'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'dien_thoai' => 'nullable|string|max:20',
            'dia_chi' => 'nullable|string|max:500',
            'gioi_tinh' => 'nullable|string|in:Nam,Nữ,Khác',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên của bạn.',
        ]);

        $user->name = $request->name;
        $user->ho_ten = $request->name;
        $user->dien_thoai = $request->dien_thoai;
        $user->dia_chi = $request->dia_chi;
        $user->gioi_tinh = $request->gioi_tinh;
        $user->save();

        return redirect()->route('customer.index')->with('success', 'Thông tin hồ sơ khách hàng đã được cập nhật thành công!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('customer.index')->with('success', 'Đổi mật khẩu tài khoản thành công!');
    }
}
