<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Coupon;
use App\Models\Inspection;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Giỏ hàng của bạn đang trống! Vui lòng chọn sản phẩm trước khi thanh toán.');
        }

        $subtotal = 0;
        $totalQuantity = 0;
        foreach ($cart as $item) {
            $subtotal += $item['gia'] * $item['so_luong'];
            $totalQuantity += $item['so_luong'];
        }

        $couponCode = session()->get('coupon_code');
        $discount = 0;
        $coupon = null;
        if ($couponCode) {
            $coupon = Coupon::where('ma_phieu', $couponCode)->first();
            if ($coupon && $coupon->isValidForAmount($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $shippingFee = ($subtotal >= 5000000) ? 0 : 50000;
        $total = max(0, $subtotal - $discount + $shippingFee);

        // Chính sách đặt cọc khi giao hàng trước trả tiền sau (COD)
        $depositPerItem = 500000; // 500.000 ₫ / sản phẩm
        $depositAmount = min($total, $totalQuantity * $depositPerItem);
        $remainingAmount = max(0, $total - $depositAmount);

        $selectedPaymentMethod = session()->get('checkout_payment_method', 'qr_banking');

        return view('thanh-toan', compact(
            'cart', 
            'subtotal', 
            'discount', 
            'shippingFee', 
            'total', 
            'couponCode',
            'totalQuantity',
            'depositPerItem',
            'depositAmount',
            'remainingAmount',
            'selectedPaymentMethod'
        ));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'dien_thoai' => 'required|string|max:20',
            'dia_chi' => 'required|string',
            'email' => 'nullable|email',
            'phuong_thuc_thanh_toan' => 'required|in:cod,qr_banking',
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ và tên người nhận hàng.',
            'dien_thoai.required' => 'Vui lòng nhập số điện thoại giao hàng.',
            'dia_chi.required' => 'Vui lòng nhập địa chỉ nhận hàng chi tiết.',
        ]);

        $subtotal = 0;
        $totalQuantity = 0;
        foreach ($cart as $item) {
            $subtotal += $item['gia'] * $item['so_luong'];
            $totalQuantity += $item['so_luong'];
        }

        $couponCode = session()->get('coupon_code');
        $discount = 0;
        $couponId = null;
        if ($couponCode) {
            $coupon = Coupon::where('ma_phieu', $couponCode)->first();
            if ($coupon && $coupon->isValidForAmount($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
                $couponId = $coupon->id;
            }
        }

        $shippingFee = ($subtotal >= 5000000) ? 0 : 50000;
        $finalTotal = max(0, $subtotal - $discount + $shippingFee);
        $orderCode = 'MS' . date('Ymd') . '-' . strtoupper(Str::random(4));

        // Tính cọc COD nếu khách chọn giao hàng trước trả tiền sau
        $depositPerItem = 500000;
        $isCod = ($request->phuong_thuc_thanh_toan === 'cod');
        $depositAmount = $isCod ? min($finalTotal, $totalQuantity * $depositPerItem) : 0;
        $remainingAmount = $isCod ? max(0, $finalTotal - $depositAmount) : 0;
        $upfrontPayAmount = $isCod ? $depositAmount : $finalTotal;

        DB::transaction(function () use ($request, $cart, $orderCode, $subtotal, $discount, $shippingFee, $finalTotal, $couponId, $couponCode, $isCod, $depositAmount, $remainingAmount, $upfrontPayAmount) {
            $order = Order::create([
                'ma_don_hang' => $orderCode,
                'id_user' => auth()->id() ?? null,
                'trang_thai' => 'pending',
                'thoi_diem_dat_hang' => now(),
                'phuong_thuc_thanh_toan' => $request->phuong_thuc_thanh_toan,
                'trang_thai_thanh_toan' => $isCod ? 'pending_deposit' : 'pending',
                'so_tien_thanh_toan' => $upfrontPayAmount,
                'tien_dat_coc' => $depositAmount,
                'tien_con_lai' => $remainingAmount,
                'ten_nguoi_nhan' => $request->ho_ten,
                'dien_thoai_nguoi_nhan' => $request->dien_thoai,
                'dia_chi_nguoi_nhan' => $request->dia_chi,
                'phi_giao_hang' => $shippingFee,
                'id_phieu_giam_gia' => $couponId,
                'ma_giam_gia' => $couponCode,
                'tong_tien_cuoi_cung' => $finalTotal,
                'ma_kiem_dinh' => 'QC55-' . $orderCode,
                'ghi_chu' => $request->ghi_chu ? $request->ghi_chu : null,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'id_don_hang' => $order->id,
                    'id_san_pham' => $item['id'],
                    'gia' => $item['gia'],
                    'so_luong' => $item['so_luong'],
                ]);
            }

            // Tự động khởi tạo phiếu kiểm định QC55 cho đơn hàng
            $firstItem = reset($cart);
            Inspection::create([
                'ma_kiem_dinh' => 'QC55-' . $orderCode,
                'id_don_hang' => $order->id,
                'id_san_pham' => $firstItem['id'],
                'ky_thuat_vien' => 'Nguyễn Hoàng Luthier',
                'ngay_kiem_dinh' => now(),
                'ket_qua_kiem_dinh' => [
                    'ngoai_quan_son' => 'Chờ kiểm định trước xuất kho',
                    'can_dan_relief' => 'Tiêu chuẩn 0.28mm',
                    'action_phim_1' => 'Tiêu chuẩn 0.4mm',
                    'action_phim_12' => 'Tiêu chuẩn 1.5mm',
                    'dien_tu_pickup' => 'Alnico chuẩn tần số',
                ],
                'action_phim_1' => '0.4mm',
                'action_phim_12' => '1.5mm',
                'relief' => '0.28mm',
                'trang_thai' => 'dat_chuan',
                'ghi_chu' => 'Nhạc cụ chuẩn bị đưa vào phòng cân bằng ẩm 24h trước khi đóng gói 3 lớp.',
            ]);

            // Cập nhật số lượt dùng mã giảm giá
            if ($couponId) {
                Coupon::where('id', $couponId)->increment('da_su_dung');
            }
        });

        // Xóa giỏ hàng & session phương thức sau khi đặt hàng thành công
        session()->forget(['cart', 'coupon_code', 'coupon_discount', 'checkout_payment_method']);

        return redirect()->route('checkout.success', ['orderCode' => $orderCode]);
    }

    public function success($orderCode)
    {
        $order = Order::with('items.product', 'inspection')->where('ma_don_hang', $orderCode)->firstOrFail();
        
        // Tạo link mã QR chuyển khoản VietQR tự động
        $bankId = 'MB'; // Ngân hàng Quân Đội
        $accountNo = '0901000001';
        $isCod = ($order->phuong_thuc_thanh_toan === 'cod');

        // Số tiền cần quét mã: nếu là COD thì quét tiền cọc, nếu QR 100% thì quét toàn bộ
        if ($isCod) {
            $amount = (int)($order->tien_dat_coc > 0 ? $order->tien_dat_coc : 500000);
            $addInfo = urlencode("COC " . $order->ma_don_hang);
        } else {
            $amount = (int)$order->tong_tien_cuoi_cung;
            $addInfo = urlencode("TT " . $order->ma_don_hang);
        }

        $vietQrUrl = "https://img.vietqr.io/image/{$bankId}-{$accountNo}-compact2.png?amount={$amount}&addInfo={$addInfo}&accountName=HARMONIA%20MUSIC%20STORE";

        return view('thanh-toan-thanh-cong', compact('order', 'vietQrUrl', 'amount', 'isCod'));
    }

    /**
     * Endpoint API mô phỏng / giả lập quét mã QR chuyển khoản ngân hàng thành công
     */
    public function simulateQrPayment(Request $request)
    {
        $orderCode = $request->input('order_code');
        $order = Order::where('ma_don_hang', $orderCode)->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy đơn hàng!'], 404);
        }

        $txnId = 'FT' . date('YmdHis') . strtoupper(Str::random(4));
        $now = now();
        $isCod = ($order->phuong_thuc_thanh_toan === 'cod');

        if ($isCod) {
            $order->trang_thai_thanh_toan = 'deposit_paid';
            $paidAmount = (int)($order->tien_dat_coc > 0 ? $order->tien_dat_coc : min($order->tong_tien_cuoi_cung, 500000));
            $remaining = (int)($order->tien_con_lai > 0 ? $order->tien_con_lai : max(0, $order->tong_tien_cuoi_cung - $paidAmount));
            $order->tien_dat_coc = $paidAmount;
            $order->tien_con_lai = $remaining;
            $statusText = 'Đã nhận tiền đặt cọc thành công (COD)';
        } else {
            $order->trang_thai_thanh_toan = 'paid';
            $paidAmount = (int)$order->tong_tien_cuoi_cung;
            $remaining = 0;
            $statusText = 'Đã thanh toán 100% qua VietQR';
        }

        $order->thoi_diem_thanh_toan = $now;
        $order->ma_giao_dich = $txnId;
        $order->trang_thai = 'inspecting'; // Tự động đưa vào phòng QC55
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Xác nhận thanh toán Napas 24/7 thành công!',
            'transaction_id' => $txnId,
            'is_cod' => $isCod,
            'paid_amount' => $paidAmount,
            'paid_amount_formatted' => number_format($paidAmount, 0, ',', '.') . ' ₫',
            'remaining_amount' => (int)$order->tien_con_lai,
            'remaining_amount_formatted' => number_format((int)$order->tien_con_lai, 0, ',', '.') . ' ₫',
            'payment_status' => $order->trang_thai_thanh_toan,
            'order_status' => $order->trang_thai,
            'status_text' => $statusText,
            'paid_at' => $now->format('d/m/Y H:i:s'),
        ]);
    }

    /**
     * Hủy đơn hàng (kể cả sau khi đã thanh toán 100% hoặc đã cọc COD)
     */
    public function cancelOrder(Request $request, $orderCode)
    {
        $order = Order::where('ma_don_hang', $orderCode)->first();

        if (!$order) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy đơn hàng!'], 404);
            }
            return back()->with('error', 'Không tìm thấy đơn hàng!');
        }

        // Kiểm tra quyền hạn nếu user đang đăng nhập
        if (auth()->check()) {
            if ($order->id_user && $order->id_user !== auth()->id() && auth()->user()->dien_thoai !== $order->dien_thoai_nguoi_nhan) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Bạn không có quyền thao tác trên đơn hàng này!'], 403);
                }
                return back()->with('error', 'Bạn không có quyền thao tác trên đơn hàng này!');
            }
        }

        // Kiểm tra xem đơn hàng có được phép hủy không
        if (!$order->canBeCancelled()) {
            $msg = 'Đơn hàng không thể hủy do đã chuyển sang giai đoạn vận chuyển hoặc đã hoàn tất!';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 400);
            }
            return back()->with('error', $msg);
        }

        $reason = $request->input('ly_do_huy', 'Khách hàng yêu cầu hủy đơn');
        $note = $request->input('ghi_chu_huy');
        if (!empty($note)) {
            $reason .= ' - Chi tiết: ' . $note;
        }
        $refundAccount = $request->input('tai_khoan_hoan_tien');

        $isPaid = in_array($order->trang_thai_thanh_toan, ['paid', 'deposit_paid']);

        $order->trang_thai = 'cancelled';
        $order->thoi_diem_huy = now();
        $order->ly_do_huy = $reason;

        if ($isPaid) {
            $order->trang_thai_thanh_toan = 'refund_pending';
            if ($refundAccount) {
                $order->tai_khoan_hoan_tien = $refundAccount;
            }
        } else {
            $order->trang_thai_thanh_toan = 'cancelled';
        }

        $order->save();

        $successMsg = $isPaid 
            ? 'Đã tiếp nhận yêu cầu hủy đơn hàng ' . $order->ma_don_hang . '. Bộ phận tài vụ của chúng tôi sẽ xử lý hoàn tiền vào tài khoản ngân hàng của bạn trong vòng 24 giờ.'
            : 'Đơn hàng ' . $order->ma_don_hang . ' đã được hủy thành công.';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'order_code' => $order->ma_don_hang,
                'order_status' => $order->trang_thai,
                'payment_status' => $order->trang_thai_thanh_toan,
                'is_paid' => $isPaid,
            ]);
        }

        return back()->with('success', $successMsg);
    }
}
