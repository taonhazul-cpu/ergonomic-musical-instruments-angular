@extends('layouts.app')

@section('title', 'Thanh Toán Đơn Hàng - Shop Nhạc Cụ Công Thái Học')

@section('content')
<style>
  body.theme-light .checkout-method-box {
    background-color: #ffffff !important;
    border-color: #cbd5e1 !important;
  }
  body.theme-light .checkout-method-box.is-selected {
    background-color: #fffbeb !important;
    border-color: #f59e0b !important;
  }
  body.theme-light .checkout-deposit-subbox {
    background-color: #f8fafc !important;
    border-color: #e2e8f0 !important;
  }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  
  <div class="space-y-2 mb-8">
    <h1 class="font-heading font-black text-3xl sm:text-4xl text-white">
      Thanh Toán <span class="gold-gradient-text">&amp; Yêu Cầu Setup Kỹ Thuật QC55</span>
    </h1>
    <p class="text-xs sm:text-sm text-slate-400">
      Điền thông tin nhận hàng và kích thước bàn tay để kỹ thuật viên Luthier tiến hành quy trình cân bằng ẩm 24H và căn chỉnh Action phím riêng cho bạn.
    </p>
  </div>

  <form action="/thanh-toan" method="POST" id="checkout-form">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      
      <!-- RECEIVER INFO & PAYMENT METHOD (7 cols) -->
      <div class="lg:col-span-7 space-y-6">
        
        <!-- Customer Info Card -->
        <div class="luxury-card rounded-3xl p-6 sm:p-8 space-y-6">
          <h3 class="font-heading font-black text-lg text-white border-b border-white/10 pb-3 flex items-center gap-2">
            <i class="fa-solid fa-address-card text-amber-500"></i>
            <span>Thông Tin Người Nhận &amp; Giao Hàng</span>
          </h3>

          <div class="space-y-4 text-xs">
            <div>
              <label class="block font-bold text-slate-300 uppercase mb-1">Họ và tên người nhận *</label>
              <input type="text" name="ho_ten" required value="{{ old('ho_ten', auth()->user()->ho_ten ?? auth()->user()->name ?? '') }}" 
                     placeholder="Ví dụ: Nguyễn Văn A" 
                     class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block font-bold text-slate-300 uppercase mb-1">Số điện thoại liên hệ *</label>
                <input type="tel" name="dien_thoai" required value="{{ old('dien_thoai', auth()->user()->dien_thoai ?? '') }}" 
                       placeholder="Ví dụ: 0901234567" 
                       class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
              </div>

              <div>
                <label class="block font-bold text-slate-300 uppercase mb-1">Email nhận chứng chỉ QC55 *</label>
                <input type="email" name="email" required value="{{ old('email', auth()->user()->email ?? '') }}" 
                       placeholder="name@example.com" 
                       class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
              </div>
            </div>

            <div>
              <label class="block font-bold text-slate-300 uppercase mb-1">Địa chỉ giao hàng chi tiết *</label>
              <input type="text" name="dia_chi" required value="{{ old('dia_chi', auth()->user()->dia_chi ?? '') }}" 
                     placeholder="Số nhà, tên đường, Phường/Xã, Quận/Huyện, Tỉnh/Thành phố" 
                     class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
            </div>

            <div>
              <label class="block font-bold text-slate-300 uppercase mb-1">Ghi chú yêu cầu kỹ thuật Luthier (Tùy chọn)</label>
              <textarea name="ghi_chu" rows="2" placeholder="Ví dụ: Tôi bấm tay trái hơi yếu do hội chứng ống cổ tay, nhờ Luthier setup Action thật thấp 1.2mm và thay dây cỡ 09..." 
                        class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs leading-relaxed"></textarea>
            </div>
          </div>
        </div>

        <!-- PAYMENT METHOD SELECTION CARD -->
        <div class="luxury-card rounded-3xl p-6 sm:p-8 space-y-4">
          <h3 class="font-heading font-black text-lg text-white border-b border-white/10 pb-3 flex items-center justify-between">
            <span class="flex items-center gap-2">
              <i class="fa-solid fa-credit-card text-amber-500"></i>
              <span>Phương Thức Thanh Toán</span>
            </span>
            <span class="text-xs text-amber-400 font-bold uppercase tracking-wider">QC55 Bảo Chứng</span>
          </h3>

          <div class="space-y-3">
            <!-- Option 1: Chuyển khoản VietQR 100% -->
            <label id="checkout-box-qr" class="checkout-method-box flex items-start gap-4 p-4 rounded-2xl border cursor-pointer transition {{ $selectedPaymentMethod === 'qr_banking' ? 'bg-amber-500/10 border-amber-500/60 is-selected' : 'bg-obsidian-950 border-slate-700 hover:border-slate-500' }}">
              <input type="radio" name="phuong_thuc_thanh_toan" value="qr_banking" {{ $selectedPaymentMethod === 'qr_banking' ? 'checked' : '' }}
                     onchange="updateCheckoutMethod('qr_banking')"
                     class="mt-1 text-amber-500 bg-obsidian-900 border-slate-700">
              <div class="space-y-1 flex-1">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <strong class="text-white text-xs font-bold">Chuyển Khoản Mã VietQR 24/7 (Toàn Bộ 100%)</strong>
                    <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 text-[10px] font-bold">Napas247</span>
                  </div>
                  <span class="text-xs text-amber-400 font-black font-mono">{{ number_format($total, 0, ',', '.') }} ₫</span>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed">
                  Không cần đặt cọc. Mã QR động được sinh tự động chuẩn NAPAS kèm số tài khoản MBBank và mã đơn hàng. Tiền vào tức thì, đơn hàng được ưu tiên xếp lịch kiểm định QC55 xuất kho ngay.
                </p>
              </div>
            </label>

            <!-- Option 2: Giao hàng trước trả sau (COD) - Có đặt cọc -->
            <label id="checkout-box-cod" class="checkout-method-box flex items-start gap-4 p-4 rounded-2xl border cursor-pointer transition {{ $selectedPaymentMethod === 'cod' ? 'bg-amber-500/10 border-amber-500/60 is-selected' : 'bg-obsidian-950 border-slate-700 hover:border-slate-500' }}">
              <input type="radio" name="phuong_thuc_thanh_toan" value="cod" {{ $selectedPaymentMethod === 'cod' ? 'checked' : '' }}
                     onchange="updateCheckoutMethod('cod')"
                     class="mt-1 text-amber-500 bg-obsidian-900 border-slate-700">
              <div class="space-y-1.5 flex-1">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <strong class="text-white text-xs font-bold">Giao Hàng Trước - Thanh Toán Sau (COD Có Đặt Cọc)</strong>
                    <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-400 text-[10px] font-bold">Đặt cọc theo đàn</span>
                  </div>
                  <span class="text-xs text-amber-400 font-black font-mono">Cọc: {{ number_format($depositAmount, 0, ',', '.') }} ₫</span>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed">
                  Vì đàn công thái học giá trị cao và qua quy trình 5 bước kiểm định QC55 cá nhân hóa (mài phím, setup action theo cỡ tay bạn), quý khách vui lòng quét mã VietQR đặt cọc trước: 
                  <strong class="text-amber-400">{{ number_format($depositPerItem, 0, ',', '.') }} ₫ / mỗi cây đàn</strong>.
                </p>

                <!-- Subbox breakdown -->
                <div class="checkout-deposit-subbox p-3 rounded-xl bg-black/40 border border-white/5 space-y-1 text-xs">
                  <div class="flex justify-between text-slate-300">
                    <span>Số tiền cần cọc ngay ({{ $totalQuantity }} sản phẩm):</span>
                    <strong class="text-amber-400 font-bold font-mono">{{ number_format($depositAmount, 0, ',', '.') }} ₫</strong>
                  </div>
                  <div class="flex justify-between text-slate-400 text-[11px]">
                    <span>Số tiền thanh toán cho bưu tá khi nhận đàn:</span>
                    <strong class="text-white font-mono">{{ number_format($remainingAmount, 0, ',', '.') }} ₫</strong>
                  </div>
                </div>
              </div>
            </label>
          </div>
        </div>

      </div>

      <!-- ORDER ITEMS SUMMARY & CONFIRM BUTTON (5 cols) -->
      <div class="lg:col-span-5 luxury-card rounded-3xl p-6 sm:p-8 space-y-6 border-amber-500/30 sticky top-28">
        <h3 class="font-heading font-black text-lg text-white border-b border-white/10 pb-3 flex items-center justify-between">
          <span>Đơn Hàng Của Bạn</span>
          <span class="text-xs text-slate-400 font-normal">({{ count($cart) }} loại - {{ $totalQuantity }} sản phẩm)</span>
        </h3>

        <!-- Items mini list -->
        <div class="max-h-60 overflow-y-auto custom-scrollbar divide-y divide-white/5 pr-1">
          @foreach($cart as $item)
            <div class="py-3 flex items-center justify-between gap-3 text-xs">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-obsidian-950 border border-white/10 p-1 flex-shrink-0 flex items-center justify-center overflow-hidden">
                  @if(!empty($item['hinh_anh']))
                    <img src="{{ asset($item['hinh_anh']) }}" alt="{{ $item['ten'] }}" class="w-full h-full object-contain">
                  @else
                    <i class="fa-solid fa-guitar text-slate-500"></i>
                  @endif
                </div>
                <div>
                  <h5 class="font-bold text-white line-clamp-1">{{ $item['ten'] }}</h5>
                  <span class="text-slate-400">{{ number_format($item['gia'], 0, ',', '.') }} ₫ x {{ $item['so_luong'] }}</span>
                </div>
              </div>
              <strong class="text-white text-right font-heading">
                {{ number_format($item['gia'] * $item['so_luong'], 0, ',', '.') }} ₫
              </strong>
            </div>
          @endforeach
        </div>

        <!-- Calculation details -->
        <div class="space-y-2.5 text-xs text-slate-300 pt-3 border-t border-white/10">
          <div class="flex justify-between">
            <span class="text-slate-400">Tạm tính giỏ hàng:</span>
            <span class="font-bold text-white">{{ number_format($subtotal, 0, ',', '.') }} ₫</span>
          </div>

          @if($discount > 0)
            <div class="flex justify-between text-emerald-400 font-bold">
              <span>Mã giảm giá ({{ $couponCode }}):</span>
              <span>-{{ number_format($discount, 0, ',', '.') }} ₫</span>
            </div>
          @endif

          <div class="flex justify-between">
            <span class="text-slate-400">Phí vận chuyển &amp; Bảo hiểm:</span>
            @if($shippingFee == 0)
              <span class="text-emerald-400 font-bold">Miễn phí (&ge; 5 triệu)</span>
            @else
              <span class="font-bold text-white">{{ number_format($shippingFee, 0, ',', '.') }} ₫</span>
            @endif
          </div>

          <div class="flex justify-between text-slate-400">
            <span>Chứng chỉ kiểm định QC55:</span>
            <span class="text-amber-400 font-bold">0 ₫ (Tặng kèm)</span>
          </div>
        </div>

        <!-- Total Price -->
        <div class="pt-3 border-t border-white/10 flex justify-between items-baseline">
          <span class="text-sm font-bold text-white">Tổng đơn hàng:</span>
          <span class="text-2xl font-black text-amber-400 font-heading">
            {{ number_format($total, 0, ',', '.') }} ₫
          </span>
        </div>

        <!-- COD DEPOSIT BREAKDOWN CALLOUT -->
        <div id="checkout-cod-breakdown" class="{{ $selectedPaymentMethod === 'cod' ? 'block' : 'hidden' }} p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 space-y-2 text-xs">
          <div class="flex items-center justify-between text-amber-300 font-bold">
            <span><i class="fa-solid fa-qrcode mr-1"></i> Số tiền cần quét mã đặt cọc:</span>
            <strong class="text-amber-400 text-sm font-black font-mono">{{ number_format($depositAmount, 0, ',', '.') }} ₫</strong>
          </div>
          <div class="flex items-center justify-between text-slate-400 text-[11px] pt-1 border-t border-amber-500/20">
            <span>Số tiền thanh toán khi nhận đàn:</span>
            <strong class="text-white font-mono font-bold">{{ number_format($remainingAmount, 0, ',', '.') }} ₫</strong>
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" id="btn-submit-order" class="w-full py-4 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-black text-sm tracking-wider shadow-xl shadow-amber-500/25 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2 cursor-pointer">
          <i class="fa-solid fa-qrcode text-base"></i>
          <span id="btn-submit-text">
            {{ $selectedPaymentMethod === 'cod' ? 'XÁC NHẬN ĐẶT HÀNG & QUÉT MÃ CỌC (' . number_format($depositAmount, 0, ',', '.') . ' ₫)' : 'XÁC NHẬN ĐẶT HÀNG & QUÉT MÃ QR (' . number_format($total, 0, ',', '.') . ' ₫)' }}
          </span>
        </button>

        <p class="text-[11px] text-center text-slate-400">
          <i class="fa-solid fa-lock text-emerald-400 mr-1"></i> Bấm xác nhận để mở màn hình quét mã VietQR Napas 24/7 và nhận mã đơn hàng ngay.
        </p>

      </div>

    </div>
  </form>

</div>

<script>
  function updateCheckoutMethod(method) {
    const boxQr = document.getElementById('checkout-box-qr');
    const boxCod = document.getElementById('checkout-box-cod');
    const codBreakdown = document.getElementById('checkout-cod-breakdown');
    const submitText = document.getElementById('btn-submit-text');

    const totalFormatted = '{{ number_format($total, 0, ',', '.') }} ₫';
    const depositFormatted = '{{ number_format($depositAmount, 0, ',', '.') }} ₫';

    if (method === 'cod') {
      if (boxCod) {
        boxCod.classList.add('bg-amber-500/10', 'border-amber-500/60', 'is-selected');
        boxCod.classList.remove('bg-obsidian-950', 'border-slate-700');
      }
      if (boxQr) {
        boxQr.classList.remove('bg-amber-500/10', 'border-amber-500/60', 'is-selected');
        boxQr.classList.add('bg-obsidian-950', 'border-slate-700');
      }
      if (codBreakdown) codBreakdown.classList.remove('hidden');
      if (submitText) submitText.innerText = 'XÁC NHẬN ĐẶT HÀNG & QUÉT MÃ CỌC (' + depositFormatted + ')';
    } else {
      if (boxQr) {
        boxQr.classList.add('bg-amber-500/10', 'border-amber-500/60', 'is-selected');
        boxQr.classList.remove('bg-obsidian-950', 'border-slate-700');
      }
      if (boxCod) {
        boxCod.classList.remove('bg-amber-500/10', 'border-amber-500/60', 'is-selected');
        boxCod.classList.add('bg-obsidian-950', 'border-slate-700');
      }
      if (codBreakdown) codBreakdown.classList.add('hidden');
      if (submitText) submitText.innerText = 'XÁC NHẬN ĐẶT HÀNG & QUÉT MÃ QR (' + totalFormatted + ')';
    }
  }
</script>
@endsection