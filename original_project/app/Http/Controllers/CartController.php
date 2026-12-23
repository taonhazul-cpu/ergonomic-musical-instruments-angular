<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Coupon;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['gia'] * $item['so_luong'];
        }

        // Kiểm tra mã giảm giá
        $couponCode = session()->get('coupon_code');
        $discount = 0;
        $coupon = null;

        if ($couponCode) {
            $coupon = Coupon::where('ma_phieu', $couponCode)->first();
            if ($coupon && $coupon->isValidForAmount($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
            } else {
                session()->forget(['coupon_code', 'coupon_discount']);
                $couponCode = null;
            }
        }

        $shippingFee = ($subtotal >= 5000000 || empty($cart)) ? 0 : 50000;
        $total = max(0, $subtotal - $discount + $shippingFee);

        // Tính toán số lượng sản phẩm & chính sách đặt cọc khi giao hàng trước trả tiền sau (COD)
        $totalQuantity = 0;
        foreach ($cart as $item) {
            $totalQuantity += $item['so_luong'];
        }
        $depositPerItem = 500000; // 500.000 ₫ / sản phẩm
        $depositAmount = min($total, $totalQuantity * $depositPerItem);
        $remainingAmount = max(0, $total - $depositAmount);

        $selectedPaymentMethod = session()->get('checkout_payment_method', 'qr_banking');

        return view('gio-hang', compact(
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

    public function selectPaymentMethod(Request $request)
    {
        $method = $request->input('payment_method', 'qr_banking');
        if (in_array($method, ['qr_banking', 'cod'])) {
            session()->put('checkout_payment_method', $method);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'payment_method' => session()->get('checkout_payment_method'),
            ]);
        }

        return redirect()->back();
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = (int)$request->input('quantity', 1);

        if (isset($cart[$id])) {
            $cart[$id]['so_luong'] += $quantity;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'ten' => $product->ten,
                'slug' => $product->slug,
                'danh_muc' => $product->danh_muc,
                'gia' => $product->gia,
                'hinh_anh' => $product->hinh_anh,
                'so_luong' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm nhạc cụ vào giỏ hàng!',
                'cart_count' => count($cart),
            ]);
        }

        return redirect()->back()->with('success', 'Đã thêm ' . $product->ten . ' vào giỏ hàng!');
    }

    public function update(Request $request)
    {
        $id = $request->id;
        $quantity = (int)$request->so_luong;
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($quantity > 0) {
                $cart[$id]['so_luong'] = $quantity;
            } else {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật giỏ hàng!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    public function clear()
    {
        session()->forget(['cart', 'coupon_code', 'coupon_discount']);
        return redirect()->route('cart.index')->with('success', 'Đã làm trống giỏ hàng!');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['ma_phieu' => 'required|string']);
        $code = strtoupper(trim($request->ma_phieu));

        $coupon = Coupon::where('ma_phieu', $code)->first();
        if (!$coupon) {
            return redirect()->back()->with('error', 'Mã giảm giá không tồn tại!');
        }

        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['gia'] * $item['so_luong'];
        }

        if (!$coupon->isValidForAmount($subtotal)) {
            return redirect()->back()->with('error', 'Đơn hàng chưa đạt giá trị tối thiểu ' . number_format($coupon->min_order_amount, 0, ',', '.') . 'đ để áp dụng mã này!');
        }

        $discount = $coupon->calculateDiscount($subtotal);
        session()->put('coupon_code', $coupon->ma_phieu);
        session()->put('coupon_discount', $discount);

        return redirect()->back()->with('success', "Áp dụng thành công mã {$coupon->ma_phieu}! Giảm " . number_format($discount, 0, ',', '.') . 'đ');
    }

    public function removeCoupon()
    {
        session()->forget(['coupon_code', 'coupon_discount']);
        return redirect()->back()->with('success', 'Đã hủy áp dụng mã giảm giá!');
    }
}
