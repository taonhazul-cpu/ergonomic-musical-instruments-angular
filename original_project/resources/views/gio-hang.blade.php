@extends('layouts.app')

@section('title', 'Giỏ Hàng Công Thái Học - Shop Nhạc Cụ Công Thái Học')

@section('content')
<style>
  body.theme-light .cart-payment-card {
    background-color: #ffffff !important;
    border-color: #e2e8f0 !important;
  }
  body.theme-light .cart-payment-card.is-active {
    background-color: #fffbeb !important;
    border-color: #f59e0b !important;
  }
  body.theme-light .cart-deposit-box {
    background-color: #f8fafc !important;
    border-color: #e2e8f0 !important;
  }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

  <div class="space-y-2 mb-8">
    <h1 class="font-heading font-black text-3xl sm:text-4xl text-white">
      Giỏ Hàng <span class="gold-gradient-text">Công Thái Học</span>
    </h1>
    <p class="text-xs sm:text-sm text-slate-400">
      Kiểm tra nhạc cụ &amp; lựa chọn phương thức thanh toán trước khi chuyển sang bước setup kỹ thuật QC55.
    </p>
  </div>

  @if(!empty($cart) && count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      
      <!-- CART ITEMS TABLE (8 cols) -->
      <div class="lg:col-span-8 luxury-card rounded-3xl p-6 space-y-6">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
          <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Danh Sách Sản Phẩm ({{ count($cart) }} loại - {{ $totalQuantity }} cây)</span>
          <form action="/gio-hang/xoa-tat-ca" method="POST">
            @csrf
            <button type="submit" class="text-xs text-rose-400 hover:underline font-semibold cursor-pointer" onclick="return confirm('Bạn có chắc chắn muốn xóa toàn bộ giỏ hàng?');">
              <i class="fa-solid fa-trash-can mr-1"></i> Xóa tất cả
            </button>
          </form>
        </div>

        <div class="divide-y divide-white/5">
          @foreach($cart as $id => $item)
            <div class="py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
              
              <!-- Product Info -->
              <div class="flex items-center gap-4 flex-1">
                <div class="w-20 h-20 rounded-2xl bg-obsidian-950 overflow-hidden flex-shrink-0 border border-white/5 p-1">
                  @if(!empty($item['hinh_anh']))
                    <img src="{{ asset($item['hinh_anh']) }}" alt="{{ $item['ten'] }}" class="w-full h-full object-contain">
                  @else
                    <div class="w-full h-full flex items-center justify-center text-slate-500">
                      <i class="fa-solid fa-guitar text-2xl"></i>
                    </div>
                  @endif
                </div>
                <div class="space-y-1">
                  <span class="text-[10px] text-amber-400 font-bold uppercase tracking-wider">{{ $item['danh_muc'] ?? 'Công Thái Học' }}</span>
                  <h4 class="font-heading font-bold text-sm text-white hover:text-amber-400 transition">
                    <a href="/san-pham/{{ $item['slug'] }}">{{ $item['ten'] }}</a>
                  </h4>
                  <div class="text-xs text-amber-400 font-heading font-bold">
                    {{ number_format($item['gia'], 0, ',', '.') }} ₫
                  </div>
                </div>
              </div>

              <!-- Quantity & Total -->
              <div class="flex items-center justify-between w-full sm:w-auto gap-6">
                <!-- Quantity Update Form -->
                <form action="/gio-hang/cap-nhat" method="POST" class="flex items-center bg-obsidian-950 border border-slate-700 rounded-xl overflow-hidden p-1">
                  @csrf
                  <input type="hidden" name="id" value="{{ $id }}">
                  <input type="number" name="so_luong" value="{{ $item['so_luong'] }}" min="1" max="10" 
                         onchange="this.form.submit()"
                         class="w-12 bg-transparent text-center text-white font-bold text-xs focus:outline-none">
                </form>

                <div class="text-right min-w-[100px]">
                  <span class="text-[10px] text-slate-500 block">Thành tiền</span>
                  <span class="font-heading font-extrabold text-sm text-white">
                    {{ number_format($item['gia'] * $item['so_luong'], 0, ',', '.') }} ₫
                  </span>
                </div>

                <!-- Remove single item -->
                <form action="/gio-hang/xoa/{{ $id }}" method="POST">
                  @csrf
                  <button type="submit" class="p-2 text-slate-500 hover:text-rose-400 transition cursor-pointer" title="Xóa khỏi giỏ">
                    <i class="fa-solid fa-xmark"></i>
                  </button>
                </form>
              </div>

            </div>
          @endforeach
        </div>

        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
          <a href="/san-pham" class="hover:text-amber-400 transition flex items-center gap-1.5 font-bold">
            <i class="fa-solid fa-arrow-left"></i> Tiếp tục chọn thêm nhạc cụ
          </a>
          <span><i class="fa-solid fa-shield-check text-emerald-400 mr-1"></i> Miễn phí quy trình kiểm định QC55</span>
        </div>
      </div>

      <!-- ORDER SUMMARY & PAYMENT METHOD (4 cols) -->
      <div class="lg:col-span-4 space-y-6">
        
        <!-- PAYMENT METHOD SELECTION CARD (LỰA CHỌN PHƯƠNG THỨC THANH TOÁN TẠI GIỎ HÀNG) -->
        <div class="luxury-card rounded-2xl p-5 space-y-3.5 border-amber-500/30">
          <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
            <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-white flex items-center gap-2">
              <i class="fa-solid fa-credit-card text-amber-500"></i> Phương Thức Thanh Toán
            </h4>
            <span class="text-[10px] text-amber-400 font-bold uppercase tracking-wider">Bước quan trọng</span>
          </div>

          <div class="space-y-2.5">
            <!-- Lựa chọn 1: Chuyển khoản QR 100% -->
            <label id="card-method-qr" class="cart-payment-card flex items-start gap-3 p-3.5 rounded-2xl border cursor-pointer transition {{ $selectedPaymentMethod === 'qr_banking' ? 'bg-amber-500/10 border-amber-500/60 is-active shadow-md' : 'bg-obsidian-950 border-slate-700/80 hover:border-slate-500' }}">
              <input type="radio" name="cart_payment_method" value="qr_banking" {{ $selectedPaymentMethod === 'qr_banking' ? 'checked' : '' }}
                     onchange="selectPaymentMethod('qr_banking')"
                     class="mt-1 text-amber-500 bg-obsidian-900 border-slate-700">
              <div class="space-y-1 text-xs flex-1">
                <div class="flex items-center justify-between">
                  <strong class="text-white font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-qrcode text-amber-400"></i> Quét Mã VietQR (100%)
                  </strong>
                  <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-[9px] font-bold">Khuyên dùng</span>
                </div>
                <p class="text-[11px] text-slate-400 leading-relaxed">
                  Không cần đặt cọc. Đơn hàng ưu tiên xếp lịch vào phòng vi khí hậu 24H để cân chỉnh QC55 xuất kho ngay.
                </p>
                <div class="text-amber-400 font-bold text-xs pt-0.5">
                  Thanh toán toàn bộ: <span class="font-heading">{{ number_format($total, 0, ',', '.') }} ₫</span>
                </div>
              </div>
            </label>

            <!-- Lựa chọn 2: Giao hàng trước trả sau (COD) - Phải đặt cọc mỗi sản phẩm -->
            <label id="card-method-cod" class="cart-payment-card flex items-start gap-3 p-3.5 rounded-2xl border cursor-pointer transition {{ $selectedPaymentMethod === 'cod' ? 'bg-amber-500/10 border-amber-500/60 is-active shadow-md' : 'bg-obsidian-950 border-slate-700/80 hover:border-slate-500' }}">
              <input type="radio" name="cart_payment_method" value="cod" {{ $selectedPaymentMethod === 'cod' ? 'checked' : '' }}
                     onchange="selectPaymentMethod('cod')"
                     class="mt-1 text-amber-500 bg-obsidian-900 border-slate-700">
              <div class="space-y-1 text-xs flex-1">
                <div class="flex items-center justify-between">
                  <strong class="text-white font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-truck-ramp-box text-sky-400"></i> Giao Hàng Trước - Trả Sau (COD)
                  </strong>
                  <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400 text-[9px] font-bold">Có đặt cọc</span>
                </div>
                <p class="text-[11px] text-slate-400 leading-relaxed">
                  Vì đàn công thái học giá trị cao và được nghệ nhân Luthier setup theo thể trạng riêng, quý khách cần đặt cọc trước:
                  <strong class="text-amber-400">{{ number_format($depositPerItem, 0, ',', '.') }} ₫ / mỗi nhạc cụ</strong>.
                </p>

                <!-- Bảng chi tiết tiền cọc -->
                <div class="cart-deposit-box p-2.5 rounded-xl bg-black/40 border border-white/5 space-y-1 mt-1 text-[11px]">
                  <div class="flex justify-between text-slate-300">
                    <span>Tiền cọc trước ({{ $totalQuantity }} sản phẩm):</span>
                    <strong class="text-amber-400 font-bold font-mono">{{ number_format($depositAmount, 0, ',', '.') }} ₫</strong>
                  </div>
                  <div class="flex justify-between text-slate-400">
                    <span>Còn lại trả khi nhận (COD):</span>
                    <strong class="text-white font-mono">{{ number_format($remainingAmount, 0, ',', '.') }} ₫</strong>
                  </div>
                </div>
              </div>
            </label>
          </div>
        </div>

        <!-- Coupon Code Form -->
        <div class="luxury-card rounded-2xl p-5 space-y-3">
          <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-white flex items-center gap-2">
            <i class="fa-solid fa-ticket text-amber-500"></i> Mã Khuyến Mãi &amp; Giảm Giá
          </h4>
          
          @if($couponCode)
            <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-between">
              <div>
                <span class="text-xs font-black text-amber-400 tracking-wider font-heading">{{ $couponCode }}</span>
                <span class="text-[10px] text-emerald-400 block">-{{ number_format($discount, 0, ',', '.') }} ₫</span>
              </div>
              <form action="/gio-hang/huy-ma" method="POST">
                @csrf
                <button type="submit" class="text-xs text-rose-400 hover:underline font-bold cursor-pointer">Gỡ mã</button>
              </form>
            </div>
          @else
            <form action="/gio-hang/ap-dung-ma" method="POST" class="flex gap-2">
              @csrf
              <input type="text" name="ma_phieu" placeholder="Nhập SALE10, ERGO20..." required 
                     class="flex-1 bg-obsidian-950 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-white uppercase tracking-wider focus:outline-none focus:border-amber-500">
              <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs rounded-xl transition cursor-pointer">
                Áp dụng
              </button>
            </form>
          @endif
        </div>

        <!-- Summary Calculation Box -->
        <div class="luxury-card rounded-3xl p-6 space-y-4 border border-amber-500/30">
          <h3 class="font-heading font-black text-lg text-white border-b border-white/10 pb-3">
            Tóm Tắt Đơn Hàng
          </h3>

          <div class="space-y-2.5 text-xs text-slate-300">
            <div class="flex justify-between">
              <span class="text-slate-400">Tạm tính giỏ hàng:</span>
              <span class="font-bold text-white">{{ number_format($subtotal, 0, ',', '.') }} ₫</span>
            </div>

            @if($discount > 0)
              <div class="flex justify-between text-emerald-400 font-bold">
                <span>Chiết khấu mã giảm:</span>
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
              <span>Quy trình kiểm định QC55:</span>
              <span class="text-amber-400 font-bold">Tặng kèm trọn gói</span>
            </div>
          </div>

          <div class="pt-3 border-t border-white/10 flex justify-between items-baseline">
            <span class="text-sm font-bold text-white">Tổng giá trị đơn:</span>
            <span class="text-2xl font-black text-amber-400 font-heading">
              {{ number_format($total, 0, ',', '.') }} ₫
            </span>
          </div>

          <!-- HIỂN THỊ PHÂN RÃ CỌC NẾU CHỌN COD -->
          <div id="cod-deposit-alert" class="{{ $selectedPaymentMethod === 'cod' ? 'block' : 'hidden' }} p-3.5 rounded-2xl bg-amber-500/10 border border-amber-500/30 space-y-1.5 text-xs">
            <div class="flex items-center justify-between text-amber-300 font-bold">
              <span><i class="fa-solid fa-receipt mr-1"></i> Số tiền cần cọc trước:</span>
              <span class="text-amber-400 text-sm font-black font-mono">{{ number_format($depositAmount, 0, ',', '.') }} ₫</span>
            </div>
            <div class="flex items-center justify-between text-slate-400 text-[11px]">
              <span>Số tiền thanh toán khi nhận hàng:</span>
              <span class="text-white font-mono font-bold">{{ number_format($remainingAmount, 0, ',', '.') }} ₫</span>
            </div>
          </div>

          <a id="checkout-action-btn" href="/thanh-toan" class="w-full py-4 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-black text-sm tracking-wider shadow-xl shadow-amber-500/25 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2 cursor-pointer">
            <span>TIẾN HÀNH ĐẶT HÀNG</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
          </a>

          <div class="text-[10px] text-center text-slate-400 pt-1">
            <i class="fa-solid fa-lock text-amber-500 mr-1"></i> Bảo mật thanh toán theo tiêu chuẩn Napas 24/7 &amp; QC55
          </div>
        </div>

      </div>

    </div>
  @else
    <!-- Empty Cart State -->
    <div class="luxury-card rounded-3xl p-16 text-center space-y-6 max-w-xl mx-auto border-white/10">
      <div class="w-20 h-20 mx-auto rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center text-3xl">
        <i class="fa-solid fa-basket-shopping"></i>
      </div>
      <div class="space-y-2">
        <h2 class="font-heading font-black text-2xl text-white">Giỏ Hàng Đang Trống</h2>
        <p class="text-xs text-slate-400 max-w-md mx-auto leading-relaxed">
          Bạn chưa chọn nhạc cụ hoặc phụ kiện công thái học nào. Hãy khám phá ngay hệ sinh thái 100 sản phẩm được kiểm định chuyên sâu của chúng tôi!
        </p>
      </div>
      <a href="/san-pham" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-extrabold text-xs tracking-wider shadow-xl shadow-amber-500/20 transition">
        <span>Khám Phá 100 Nhạc Cụ Ngay</span>
        <i class="fa-solid fa-arrow-right text-xs"></i>
      </a>
    </div>
  @endif

</div>

<!-- JAVASCRIPT ĐỒNG BỘ PHƯƠNG THỨC THANH TOÁN -->
<script>
  function selectPaymentMethod(method) {
    const cardQr = document.getElementById('card-method-qr');
    const cardCod = document.getElementById('card-method-cod');
    const codAlert = document.getElementById('cod-deposit-alert');
    const checkoutBtn = document.getElementById('checkout-action-btn');

    if (method === 'cod') {
      if (cardCod) {
        cardCod.classList.add('bg-amber-500/10', 'border-amber-500/60', 'is-active', 'shadow-md');
        cardCod.classList.remove('bg-obsidian-950', 'border-slate-700/80');
      }
      if (cardQr) {
        cardQr.classList.remove('bg-amber-500/10', 'border-amber-500/60', 'is-active', 'shadow-md');
        cardQr.classList.add('bg-obsidian-950', 'border-slate-700/80');
      }
      if (codAlert) codAlert.classList.remove('hidden');
      if (checkoutBtn) {
        checkoutBtn.innerHTML = '<span>ĐẶT CỌC &amp; TIẾN HÀNH ĐẶT HÀNG</span> <i class="fa-solid fa-arrow-right text-xs"></i>';
      }
    } else {
      if (cardQr) {
        cardQr.classList.add('bg-amber-500/10', 'border-amber-500/60', 'is-active', 'shadow-md');
        cardQr.classList.remove('bg-obsidian-950', 'border-slate-700/80');
      }
      if (cardCod) {
        cardCod.classList.remove('bg-amber-500/10', 'border-amber-500/60', 'is-active', 'shadow-md');
        cardCod.classList.add('bg-obsidian-950', 'border-slate-700/80');
      }
      if (codAlert) codAlert.classList.add('hidden');
      if (checkoutBtn) {
        checkoutBtn.innerHTML = '<span>TIẾN HÀNH ĐẶT HÀNG</span> <i class="fa-solid fa-arrow-right text-xs"></i>';
      }
    }

    // Gửi AJAX lưu vào session
    fetch('/gio-hang/chon-thanh-toan', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ payment_method: method })
    }).catch(err => console.error(err));
  }

  // Khởi tạo trạng thái nút đặt hàng theo method ban đầu
  document.addEventListener('DOMContentLoaded', function() {
    const initialMethod = '{{ $selectedPaymentMethod ?? "qr_banking" }}';
    if (initialMethod === 'cod') {
      selectPaymentMethod('cod');
    }
  });
</script>
@endsection