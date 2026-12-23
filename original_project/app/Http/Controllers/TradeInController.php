<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TradeIn;
use App\Models\Product;

class TradeInController extends Controller
{
    public function index()
    {
        $products = Product::where('con_hang', true)->get();
        return view('thu-cu-doi-moi', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'dien_thoai' => 'required|string|max:20',
            'loai_nhac_cu' => 'required|string',
            'thuong_hieu_cu' => 'required|string',
            'tinh_trang' => 'required|string',
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ tên của bạn.',
            'dien_thoai.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'loai_nhac_cu.required' => 'Vui lòng chọn loại nhạc cụ cũ.',
            'thuong_hieu_cu.required' => 'Vui lòng nhập thương hiệu đàn cũ.',
            'tinh_trang.required' => 'Vui lòng mô tả tình trạng đàn cũ.',
        ]);

        $tradeIn = TradeIn::create([
            'id_user' => auth()->id() ?? null,
            'ho_ten' => $request->ho_ten,
            'dien_thoai' => $request->dien_thoai,
            'email' => $request->email,
            'loai_nhac_cu' => $request->loai_nhac_cu,
            'thuong_hieu_cu' => $request->thuong_hieu_cu,
            'tinh_trang' => $request->tinh_trang,
            'nam_mua' => $request->nam_mua,
            'id_san_pham_muon_doi' => $request->id_san_pham_muon_doi,
            'trang_thai' => 'cho_tham_dinh',
        ]);

        return redirect()->back()->with('success', 'Đã gửi hồ sơ thu cũ đổi mới thành công! Chuyên viên kỹ thuật sẽ liên hệ định giá trong vòng 24 giờ.');
    }
}
