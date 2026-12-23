<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inspection;
use App\Models\Product;
use App\Models\Order;

class AdminInspectionController extends Controller
{
    public function index()
    {
        $inspections = Inspection::with('product', 'order')->latest()->paginate(10);
        return view('admin.inspections.index', compact('inspections'));
    }

    public function create()
    {
        $products = Product::all();
        $orders = Order::latest()->limit(20)->get();
        return view('admin.inspections.create', compact('products', 'orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_san_pham' => 'required|exists:products,id',
            'ky_thuat_vien' => 'required|string|max:255',
            'action_phim_1' => 'required|string',
            'action_phim_12' => 'required|string',
            'relief' => 'required|string',
            'trang_thai' => 'required|in:dat_chuan,can_can_chinh',
        ]);

        $code = 'QC55-' . strtoupper(\Illuminate\Support\Str::random(6));

        Inspection::create([
            'ma_kiem_dinh' => $code,
            'id_don_hang' => $request->id_don_hang,
            'id_san_pham' => $request->id_san_pham,
            'ky_thuat_vien' => $request->ky_thuat_vien,
            'ngay_kiem_dinh' => now(),
            'action_phim_1' => $request->action_phim_1,
            'action_phim_12' => $request->action_phim_12,
            'relief' => $request->relief,
            'trang_thai' => $request->trang_thai,
            'ghi_chu' => $request->ghi_chu,
            'ket_qua_kiem_dinh' => [
                'ngoai_quan_son' => 'Đạt chuẩn kiểm định',
                'dien_tu_pickup' => 'Alnico chuẩn tần số âm thanh',
                'phim_dan_fret_ends' => 'Vát cạnh 45 độ bo tròn êm tay',
            ],
        ]);

        return redirect()->route('admin.inspections.index')->with('success', "Đã tạo biên bản kiểm định QC55 mới: {$code}");
    }
}
