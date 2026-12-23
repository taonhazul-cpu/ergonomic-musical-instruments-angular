<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TradeIn;

class AdminTradeInController extends Controller
{
    public function index()
    {
        $tradeIns = TradeIn::with('desiredProduct', 'user')->latest()->paginate(10);
        return view('admin.trade-ins.index', compact('tradeIns'));
    }

    public function updateStatus(Request $request, $id)
    {
        $tradeIn = TradeIn::findOrFail($id);
        $request->validate([
            'trang_thai' => 'required|in:cho_tham_dinh,da_dinh_gia,da_chap_nhan,tu_choi',
            'gia_de_xuat' => 'nullable|numeric|min:0',
            'ghi_chu' => 'nullable|string',
        ]);

        $tradeIn->trang_thai = $request->trang_thai;
        if ($request->filled('gia_de_xuat')) {
            $tradeIn->gia_de_xuat = $request->gia_de_xuat;
        }
        if ($request->filled('ghi_chu')) {
            $tradeIn->ghi_chu = $request->ghi_chu;
        }
        $tradeIn->save();

        return redirect()->back()->with('success', 'Đã cập nhật hồ sơ thẩm định Thu cũ đổi mới thành công!');
    }
}
