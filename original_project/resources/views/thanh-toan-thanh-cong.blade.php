@extends('layouts.app')

@section('title', 'Xác Nhận Đơn Hàng ' . $order->ma_don_hang . ' - Shop Nhạc Cụ Công Thái Học')

@section('content')
<style>
  /* QR Scanning Laser Animation */
  .qr-scan-container {
    position: relative;
    overflow: hidden;
  }
  .qr-laser-line {
    position: absolute;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, #f59e0b, #10b981, transparent);
    box-shadow: 0 0 15px #f59e0b, 0 0 8px #10b981;
    animation: scanLaser 2.2s ease-in-out infinite alternate;
  }
  @keyframes scanLaser {
    0% { top: 4%; opacity: 0.8; }
    100% { top: 96%; opacity: 0.8; }
  }

  body.theme-light .qr-card-bg {
    background-color: #ffffff !important;
    border-color: #e2e8f0 !important;
  }
  body.theme-light .qr-info-box {
    background-color: #f8fafc !important;
    border-color: #e2e8f0 !important;
  }
</style>

<div class="max-w-4xl mx-auto px-4 py-12">
  
  <div class="luxury-card rounded-3xl p-6 sm:p-12 text-center space-y-8 border-amber-500/30 relative overflow-hidden">
    
    @if($order->trang_thai === 'cancelled')
      <!-- Cancelled Icon -->
      <div id="main-status-icon" class="w-20 h-20 mx-auto rounded-full bg-rose-500/15 border border-rose-500/40 text-rose-400 flex items-center justify-center text-4xl shadow-xl shadow-rose-500/10">
        <i class="fa-solid fa-ban"></i>
      </div>

      <!-- Title & Order Info -->
      <div class="space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-500/20 text-rose-400 text-xs font-black uppercase tracking-wider">
          <i class="fa-solid fa-ban"></i> Đơn Hàng Đã Hủy
        </div>
        <h1 class="font-heading font-black text-2xl sm:text-4xl text-white">
          Đơn Hàng <span class="text-rose-400">{{ $order->ma_don_hang }}</span> Đã Được Hủy
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-lg mx-auto leading-relaxed">
          Đơn hàng đã được xác nhận hủy vào {{ \Carbon\Carbon::parse($order->thoi_diem_huy ?? $order->updated_at)->format('d/m/Y H:i') }}.
          @if($order->ly_do_huy)
            <br><span class="text-slate-400">Lý do:</span> <strong class="text-white">{{ $order->ly_do_huy }}</strong>
          @endif
        </p>
      </div>
    @else
      <!-- Success Icon -->
      <div id="main-status-icon" class="w-20 h-20 mx-auto rounded-full bg-emerald-500/15 border border-emerald-500/40 text-emerald-400 flex items-center justify-center text-4xl shadow-xl shadow-emerald-500/10 animate-bounce" style="animation-duration: 2s;">
        <i class="fa-solid fa-circle-check"></i>
      </div>

      <!-- Title & Order Info -->
      <div class="space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-black uppercase tracking-wider">
          <i class="fa-solid fa-check"></i> Đơn Hàng Đã Được Tiếp Nhận
        </div>
        <h1 class="font-heading font-black text-2xl sm:text-4xl text-white">
          Cảm Ơn Bạn Đã Đặt Đàn Tại <span class="gold-gradient-text">Shop Nhạc Cụ Công Thái Học</span>
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-lg mx-auto leading-relaxed">
          Mã đơn hàng: <strong class="text-amber-400 font-heading text-base font-black">{{ $order->ma_don_hang }}</strong>.
          Nhạc cụ của bạn đang chuẩn bị đưa vào phòng cân bằng ẩm vi khí hậu 24H để Master Luthier tiến hành quy trình kiểm định 5 bước QC55.
        </p>
      </div>
    @if($order->trang_thai === 'cancelled')
      <!-- CANCELLED & REFUND NOTICE CARD -->
      <div class="qr-card-bg p-6 sm:p-8 rounded-3xl bg-obsidian-950 border border-rose-500/30 space-y-5 text-left max-w-xl mx-auto shadow-2xl relative">
        <div class="flex items-center gap-3 border-b border-white/10 pb-3">
          <div class="w-9 h-9 rounded-xl bg-rose-500/15 text-rose-400 flex items-center justify-center text-base">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <div>
            <h3 class="font-heading font-black text-sm text-white uppercase tracking-wider">
              Trạng Thái Hoàn Tiền Đơn Hàng
            </h3>
            <span class="text-[11px] text-slate-400">Chính sách bảo vệ người mua nhạc cụ chuẩn Thomann</span>
          </div>
        </div>

        @if($order->trang_thai_thanh_toan === 'refund_pending')
          <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 space-y-2.5 text-xs">
            <div class="flex items-center gap-2 text-amber-300 font-bold text-sm">
              <i class="fa-solid fa-clock-rotate-left text-amber-400"></i>
              <span>Đang Chờ Kế Toán Hoàn Tiền (Trong 24 Giờ)</span>
            </div>
            <p class="text-slate-300 leading-relaxed">
              Kế toán tài vụ của EMI Store đã nhận được yêu cầu hoàn tiền cho đơn hàng <strong class="text-white">{{ $order->ma_don_hang }}</strong>.
              Số tiền hoàn trả: <strong class="text-amber-300 font-mono text-sm">{{ number_format($order->so_tien_thanh_toan > 0 ? $order->so_tien_thanh_toan : $amount, 0, ',', '.') }} ₫</strong>.
            </p>
            @if($order->tai_khoan_hoan_tien)
              <div class="p-3 rounded-xl bg-obsidian-950 border border-amber-500/20 text-xs">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Tài khoản thụ hưởng:</span>
                <span class="font-mono text-amber-400 font-bold text-sm">{{ $order->tai_khoan_hoan_tien }}</span>
              </div>
            @endif
          </div>
        @elseif($order->trang_thai_thanh_toan === 'refunded')
          <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 space-y-1 text-xs text-emerald-300">
            <div class="flex items-center gap-2 font-bold text-sm">
              <i class="fa-solid fa-circle-check"></i>
              <span>Đã Hoàn Tiền Thành Công</span>
            </div>
            <p class="text-slate-300">Số tiền đã được chuyển trả về số tài khoản của bạn.</p>
          </div>
        @else
          <div class="p-4 rounded-2xl bg-white/5 border border-white/10 text-xs text-slate-300">
            Đơn hàng chưa phát sinh thanh toán nên không cần xử lý hoàn tiền.
          </div>
        @endif
      </div>
    @else

    <!-- VIETQR AUTOMATIC PAYMENT CARD KÈM BỘ GIẢ LẬP QUÉT MÃ -->
    <div id="qr-payment-wrapper" class="qr-card-bg p-6 sm:p-8 rounded-3xl bg-obsidian-950 border border-amber-500/40 space-y-6 text-left max-w-xl mx-auto shadow-2xl relative">
      
      <!-- Card Header -->
      <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-3">
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-qrcode text-amber-400 text-lg"></i>
          <h3 class="font-heading font-black text-sm text-white uppercase tracking-wider">
            {{ $isCod ? 'Quét Mã VietQR Đặt Cọc Vận Chuyển (COD)' : 'Quét Mã VietQR Thanh Toán 100%' }}
          </h3>
        </div>
        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-[10px] font-bold">
          Napas247 Tức Thì
        </span>
      </div>

      <!-- ĐÃ THANH TOÁN XONG (RECEIPT DISPLAY) -->
      <div id="payment-success-receipt" class="{{ in_array($order->trang_thai_thanh_toan, ['paid', 'deposit_paid']) ? 'block' : 'hidden' }} space-y-4">
        <div class="p-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/40 text-center space-y-2">
          <div class="w-14 h-14 mx-auto rounded-full bg-emerald-500 text-obsidian-950 flex items-center justify-center text-2xl shadow-lg shadow-emerald-500/30">
            <i class="fa-solid fa-check"></i>
          </div>
          <h4 class="font-heading font-black text-lg text-emerald-400">
            {{ $isCod ? 'ĐÃ NHẬN TIỀN ĐẶT CỌC THÀNH CÔNG!' : 'ĐÃ THANH TOÁN 100% THÀNH CÔNG!' }}
          </h4>
          <p class="text-xs text-slate-300 max-w-md mx-auto">
            Hệ thống ngân hàng Napas 24/7 đã tự động khớp lệnh thanh toán cho đơn hàng <strong>{{ $order->ma_don_hang }}</strong>.
          </p>
        </div>

        <!-- Receipt Details Box -->
        <div class="qr-info-box p-4 rounded-xl bg-white/5 border border-white/5 space-y-2 text-xs">
          <div class="flex justify-between">
            <span class="text-slate-400">Mã giao dịch ngân hàng:</span>
            <strong id="receipt-txn-id" class="text-amber-400 font-mono font-bold">{{ $order->ma_giao_dich ?? 'FT' . date('YmdHis') . 'OK' }}</strong>
          </div>
          <div class="flex justify-between">
            <span class="text-slate-400">Số tiền đã chuyển:</span>
            <strong id="receipt-paid-amount" class="text-emerald-400 font-bold font-mono text-sm">
              {{ number_format($amount, 0, ',', '.') }} ₫
            </strong>
          </div>
          @if($isCod)
            <div class="flex justify-between text-amber-300 font-bold border-t border-white/5 pt-1.5">
              <span>Còn lại thanh toán khi nhận đàn:</span>
              <strong id="receipt-remaining-amount" class="text-white font-mono">
                {{ number_format($order->tien_con_lai, 0, ',', '.') }} ₫
              </strong>
            </div>
          @endif
          <div class="flex justify-between">
            <span class="text-slate-400">Thời gian xác thực:</span>
            <span id="receipt-paid-time" class="text-white">{{ $order->thoi_diem_thanh_toan ? \Carbon\Carbon::parse($order->thoi_diem_thanh_toan)->format('d/m/Y H:i:s') : now()->format('d/m/Y H:i:s') }}</span>
          </div>
        </div>
      </div>

      <!-- CHƯA THANH TOÁN: HIỂN THỊ MÃ QR & KHUNG GIẢ LẬP QUÉT MÃ -->
      <div id="payment-pending-view" class="{{ in_array($order->trang_thai_thanh_toan, ['paid', 'deposit_paid']) ? 'hidden' : 'block' }} space-y-6">
        
        <div class="flex flex-col sm:flex-row items-center gap-6">
          <!-- QR Code Image with Laser Animation -->
          <div class="qr-scan-container p-3 bg-white rounded-2xl shadow-xl flex-shrink-0 relative">
            <div class="qr-laser-line" id="laser-beam"></div>
            <img id="qr-image" src="{{ $vietQrUrl }}" alt="Mã VietQR Đơn Hàng {{ $order->ma_don_hang }}" class="w-44 h-44 object-contain">
          </div>

          <!-- Transfer Details -->
          <div class="space-y-2.5 text-xs flex-1 w-full">
            <div>
              <span class="text-slate-400 block text-[10px]">Ngân hàng thụ hưởng:</span>
              <strong class="text-white text-sm">MBBank (Ngân hàng Quân Đội)</strong>
            </div>
            <div>
              <span class="text-slate-400 block text-[10px]">Số tài khoản nhận:</span>
              <strong class="text-amber-400 text-sm font-mono tracking-wider">0901000001</strong>
            </div>
            <div>
              <span class="text-slate-400 block text-[10px]">Tên chủ tài khoản:</span>
              <strong class="text-white">SHOP NHAC CU CONG THAI HOC</strong>
            </div>
            <div>
              <span class="text-slate-400 block text-[10px]">
                {{ $isCod ? 'Số tiền đặt cọc cần quét:' : 'Số tiền thanh toán cần quét:' }}
              </span>
              <strong class="text-emerald-400 text-lg font-heading font-black">
                {{ number_format($amount, 0, ',', '.') }} ₫
              </strong>
              @if($isCod)
                <span class="text-[10px] text-slate-400 block">
                  (Còn lại {{ number_format($order->tien_con_lai, 0, ',', '.') }} ₫ thu khi bưu tá giao đàn)
                </span>
              @endif
            </div>
            <div>
              <span class="text-slate-400 block text-[10px]">Nội dung chuyển khoản (bắt buộc):</span>
              <strong class="text-amber-300 font-mono bg-white/10 px-2.5 py-1 rounded inline-block text-xs font-bold">
                {{ $isCod ? 'COC ' : 'TT ' }}{{ $order->ma_don_hang }}
              </strong>
            </div>
          </div>
        </div>

        <!-- BỘ GIẢ LẬP QUÉT MÃ QR (QR PAYMENT SIMULATOR CONTROLS) -->
        <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 space-y-3">
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-amber-400 flex items-center gap-1.5">
              <i class="fa-solid fa-wand-magic-sparkles"></i> Bộ Giả Lập Quét Mã &amp; Xác Nhận Giao Dịch
            </span>
            <span class="text-[10px] text-slate-400">Sandbox Test Mode</span>
          </div>
          <p class="text-[11px] text-slate-300 leading-relaxed">
            Bạn có thể dùng ứng dụng ngân hàng thực tế để quét mã bên trên, hoặc bấm nút dưới đây để <strong>mô phỏng tức thì người dùng đã quét mã và chuyển tiền thành công</strong>.
          </p>

          <div class="flex flex-col sm:flex-row gap-2">
            <!-- Nút Giả lập ngay -->
            <button type="button" id="btn-simulate-pay" onclick="simulateQrPayment()" 
                    class="flex-1 py-3 px-4 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-black text-xs transition flex items-center justify-center gap-2 cursor-pointer shadow-lg shadow-amber-500/20">
              <i class="fa-solid fa-bolt text-sm"></i>
              <span>MÔ PHỎNG QUÉT MÃ &amp; XÁC NHẬN NGAY</span>
            </button>

            <!-- Nút Auto Countdown -->
            <button type="button" id="btn-auto-countdown" onclick="toggleAutoSimulate()" 
                    class="py-3 px-3 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white font-bold text-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
              <i class="fa-solid fa-stopwatch text-amber-400"></i>
              <span id="countdown-label">Tự động sau (5s)</span>
            </button>
          </div>

          <!-- Spinner khi đang xác thực giả lập -->
          <div id="simulating-spinner" class="hidden text-center py-2 text-xs text-amber-400 font-bold flex items-center justify-center gap-2">
            <i class="fa-solid fa-circle-notch fa-spin"></i>
            <span>Đang gửi thông điệp Napas 24/7 và xác thực tài khoản...</span>
          </div>
        </div>

      </div>

    </div>

    <!-- 55-POINT INSPECTION CERTIFICATE CALLOUT -->
    <div class="p-6 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-left max-w-xl mx-auto flex items-start gap-4">
      <div class="w-12 h-12 rounded-xl bg-amber-500 text-obsidian-950 flex items-center justify-center text-xl font-bold flex-shrink-0">
        <i class="fa-solid fa-certificate"></i>
      </div>
      <div class="space-y-1 text-xs">
        <h4 class="font-heading font-black text-sm text-white">Mã Chứng Chỉ Kiểm Định: {{ $order->ma_kiem_dinh }}</h4>
        <p class="text-slate-300 leading-relaxed">
          Đơn hàng của bạn đã được gắn mã kiểm định QC55. Sau khi nghệ nhân Luthier đo đạc Action, Relief và hoàn tất 55 tiêu chuẩn, bạn có thể tra cứu biên bản bất cứ lúc nào.
        </p>
        <a href="/kiem-dinh?code={{ $order->ma_kiem_dinh }}" class="inline-block mt-1 text-amber-400 font-bold hover:underline">
          Tra cứu tiến trình chứng chỉ QC55 ngay &gt;
        </a>
      </div>
    </div>
    @endif

    <!-- ACTION BUTTONS -->
    <div class="flex flex-wrap items-center justify-center gap-4 pt-4 border-t border-white/10">
      <a href="/" class="px-7 py-3.5 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition shadow-lg shadow-amber-500/20">
        Về Trang Chủ
      </a>
      <a href="/khach-hang#orders" class="px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-white font-bold text-xs transition">
        Xem Trong Lịch Sử Đơn Hàng
      </a>
      <a href="/san-pham" class="px-7 py-3.5 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white font-bold text-xs transition">
        Xem Thêm Nhạc Cụ
      </a>
      @if($order->canBeCancelled())
        @php
          $isPaidNow = in_array($order->trang_thai_thanh_toan, ['paid', 'deposit_paid']);
          $paidAmountText = number_format($order->so_tien_thanh_toan > 0 ? $order->so_tien_thanh_toan : $amount, 0, ',', '.') . ' ₫';
        @endphp
        <button type="button" id="btn-cancel-this-order"
                onclick="openCancelModal('{{ $order->ma_don_hang }}', {{ $isPaidNow ? 'true' : 'false' }}, '{{ $paidAmountText }}')"
                class="px-7 py-3.5 rounded-full bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-rose-400 hover:text-rose-300 font-bold text-xs transition flex items-center gap-2 cursor-pointer">
          <i class="fa-solid fa-ban"></i>
          <span>Hủy Đơn Hàng Này</span>
        </button>
      @endif
    </div>

  </div>

</div>

<!-- MODAL HỦY ĐƠN HÀNG (KỂ CẢ SAU KHI ĐÃ THANH TOÁN / ĐẶT CỌC) -->
<div id="cancel-order-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-obsidian-950/85 backdrop-blur-sm hidden" style="z-index: 9999;">
  <div class="luxury-card w-full max-w-lg rounded-3xl p-6 sm:p-8 bg-obsidian-900 border border-slate-700/80 space-y-6 shadow-2xl relative text-left">
    
    <!-- Modal Header -->
    <div class="flex items-center justify-between border-b border-white/10 pb-4">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center text-lg flex-shrink-0">
          <i class="fa-solid fa-ban"></i>
        </div>
        <div>
          <h3 class="font-heading font-black text-base text-white">Yêu Cầu Hủy Đơn Hàng</h3>
          <span class="text-xs text-amber-400 font-mono font-bold" id="cancel-modal-order-code-display">{{ $order->ma_don_hang }}</span>
        </div>
      </div>
      <button type="button" onclick="closeCancelModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white flex items-center justify-center transition cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <!-- Modal Form -->
    <form id="cancel-order-form" method="POST" action="/don-hang/{{ $order->ma_don_hang }}/huy" class="space-y-4">
      @csrf

      <!-- Hộp thông báo hoàn tiền nếu đơn hàng đã được thanh toán / đặt cọc -->
      <div id="cancel-modal-refund-notice" class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 space-y-2.5 hidden">
        <div class="flex items-center gap-2 text-amber-400 font-bold text-xs">
          <i class="fa-solid fa-shield-halved"></i>
          <span>Chính Sách Hoàn Tiền Bảo Đảm (Trong 24h)</span>
        </div>
        <p class="text-xs text-slate-300 leading-relaxed">
          Đơn hàng này của bạn đã ghi nhận số tiền thanh toán/đặt cọc là <strong id="cancel-modal-paid-amount" class="text-amber-300 font-mono font-bold">0 ₫</strong>. 
          Sau khi hủy, hệ thống chuyển sang trạng thái <strong>Chờ hoàn tiền</strong> và tài vụ sẽ hoàn trả 100% trong vòng <strong>24 giờ làm việc</strong>.
        </p>

        <div class="space-y-1.5 pt-2 border-t border-amber-500/20">
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-200">
            Tài khoản ngân hàng nhận lại tiền hoàn <span class="text-rose-400">*</span>
          </label>
          <input type="text" name="tai_khoan_hoan_tien" id="cancel-modal-bank-input"
                 placeholder="VD: MB Bank - STK: 0901000001 - NGUYEN VAN A"
                 class="w-full px-3.5 py-2.5 bg-obsidian-950 border border-amber-500/40 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 text-xs">
          <span class="text-[10px] text-slate-400 block">Vui lòng cung cấp: Tên ngân hàng - Số tài khoản - Tên chủ thẻ thụ hưởng</span>
        </div>
      </div>

      <!-- Lý do hủy -->
      <div class="space-y-2">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300">
          Vui lòng chọn lý do hủy đơn:
        </label>
        
        <div class="space-y-2 text-xs">
          <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white/5 border border-white/5 hover:border-white/20 cursor-pointer">
            <input type="radio" name="ly_do_huy" value="Đổi ý, muốn mua model đàn hoặc dáng cần khác" checked class="text-amber-500 focus:ring-0">
            <span class="text-slate-200">Đổi ý, muốn đổi sang model đàn hoặc dáng cần khác</span>
          </label>
          <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white/5 border border-white/5 hover:border-white/20 cursor-pointer">
            <input type="radio" name="ly_do_huy" value="Thay đổi địa chỉ nhận hàng hoặc dời ngày nhận" class="text-amber-500 focus:ring-0">
            <span class="text-slate-200">Thay đổi địa chỉ nhận hàng hoặc dời ngày nhận</span>
          </label>
          <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white/5 border border-white/5 hover:border-white/20 cursor-pointer">
            <input type="radio" name="ly_do_huy" value="Đặt nhầm thông số kỹ thuật (Action, Relief, Loại gỗ)" class="text-amber-500 focus:ring-0">
            <span class="text-slate-200">Đặt nhầm thông số kỹ thuật (Action, Relief, Loại gỗ)</span>
          </label>
          <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white/5 border border-white/5 hover:border-white/20 cursor-pointer">
            <input type="radio" name="ly_do_huy" value="Lý do cá nhân / tài chính khác" class="text-amber-500 focus:ring-0">
            <span class="text-slate-200">Lý do cá nhân / tài chính khác</span>
          </label>
        </div>
      </div>

      <!-- Ghi chú thêm -->
      <div class="space-y-1.5">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300">
          Ghi chú thêm (không bắt buộc):
        </label>
        <textarea name="ghi_chu_huy" rows="2" placeholder="Góp ý thêm cho đội ngũ phục vụ của shop..."
                  class="w-full px-3.5 py-2.5 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs"></textarea>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
        <button type="button" onclick="closeCancelModal()" class="px-5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white font-bold text-xs transition cursor-pointer">
          Không Hủy Nữa
        </button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-lg shadow-rose-600/30 cursor-pointer">
          <i class="fa-solid fa-ban"></i>
          <span>Xác Nhận Hủy Đơn</span>
        </button>
      </div>
    </form>

  </div>
</div>

<!-- JAVASCRIPT GIẢ LẬP QUÉT MÃ QR & ÂM THANH XÁC NHẬN -->
<script>
  let autoTimer = null;
  let countdownSec = 5;
  let isAutoRunning = false;

  // Phát âm thanh "Ting-Ting" xác nhận thanh toán thành công (Web Audio API)
  function playSuccessChime() {
    try {
      const AudioContext = window.AudioContext || window.webkitAudioContext;
      if (!AudioContext) return;
      const ctx = new AudioContext();

      // Note 1: C5 (523.25 Hz)
      const osc1 = ctx.createOscillator();
      const gain1 = ctx.createGain();
      osc1.type = 'sine';
      osc1.frequency.setValueAtTime(523.25, ctx.currentTime);
      gain1.gain.setValueAtTime(0.3, ctx.currentTime);
      gain1.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
      osc1.connect(gain1);
      gain1.connect(ctx.destination);
      osc1.start(ctx.currentTime);
      osc1.stop(ctx.currentTime + 0.35);

      // Note 2: G5 (783.99 Hz) sau 0.12s
      const osc2 = ctx.createOscillator();
      const gain2 = ctx.createGain();
      osc2.type = 'sine';
      osc2.frequency.setValueAtTime(783.99, ctx.currentTime + 0.12);
      gain2.gain.setValueAtTime(0.35, ctx.currentTime + 0.12);
      gain2.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.65);
      osc2.connect(gain2);
      gain2.connect(ctx.destination);
      osc2.start(ctx.currentTime + 0.12);
      osc2.stop(ctx.currentTime + 0.65);
    } catch (e) {
      console.log('Web Audio notification not available:', e);
    }
  }

  // Hàm mô phỏng quét mã QR và gửi xác thực đến server
  function simulateQrPayment() {
    if (autoTimer) clearInterval(autoTimer);
    const btnSimulate = document.getElementById('btn-simulate-pay');
    const spinner = document.getElementById('simulating-spinner');

    if (btnSimulate) btnSimulate.disabled = true;
    if (spinner) spinner.classList.remove('hidden');

    fetch('/thanh-toan/xac-nhan-qr', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ order_code: '{{ $order->ma_don_hang }}' })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        // 1. Phát âm thanh xác nhận
        playSuccessChime();

        // 2. Cập nhật giao diện biên lai
        document.getElementById('receipt-txn-id').innerText = data.transaction_id;
        document.getElementById('receipt-paid-amount').innerText = data.paid_amount_formatted;
        document.getElementById('receipt-paid-time').innerText = data.paid_at;
        if (document.getElementById('receipt-remaining-amount')) {
          document.getElementById('receipt-remaining-amount').innerText = data.remaining_amount_formatted;
        }

        // 3. Ẩn khung chờ quét mã, hiện biên lai thành công
        document.getElementById('payment-pending-view').classList.add('hidden');
        document.getElementById('payment-success-receipt').classList.remove('hidden');

        // 4. Thay đổi icon trạng thái
        const mainIcon = document.getElementById('main-status-icon');
        if (mainIcon) {
          mainIcon.classList.add('ring-4', 'ring-emerald-400/50');
        }

        // 5. Cập nhật nút Hủy Đơn Hàng (nếu khách đổi ý sau khi vừa quét mã thanh toán)
        const cancelBtn = document.getElementById('btn-cancel-this-order');
        if (cancelBtn) {
          cancelBtn.setAttribute('onclick', `openCancelModal('${data.order_code || '{{ $order->ma_don_hang }}'}', true, '${data.paid_amount_formatted}')`);
        }
      } else {
        alert(data.message || 'Có lỗi xảy ra khi xác thực!');
      }
    })
    .catch(err => {
      console.error(err);
      alert('Không thể kết nối máy chủ xác thực.');
    })
    .finally(() => {
      if (btnSimulate) btnSimulate.disabled = false;
      if (spinner) spinner.classList.add('hidden');
    });
  }

  // Tự động đếm ngược 5 giây để giả lập quét mã
  function toggleAutoSimulate() {
    const label = document.getElementById('countdown-label');
    if (isAutoRunning) {
      clearInterval(autoTimer);
      isAutoRunning = false;
      label.innerText = 'Tự động sau (5s)';
      return;
    }

    isAutoRunning = true;
    countdownSec = 5;
    label.innerText = `Đang quét... (${countdownSec}s)`;

    autoTimer = setInterval(() => {
      countdownSec--;
      if (countdownSec <= 0) {
        clearInterval(autoTimer);
        label.innerText = 'Đang xử lý...';
        simulateQrPayment();
      } else {
        label.innerText = `Đang quét... (${countdownSec}s)`;
      }
    }, 1000);
  }

  // Modal Hủy Đơn Hàng
  function openCancelModal(orderCode, isPaid, paidAmountFormatted) {
    const modal = document.getElementById('cancel-order-modal');
    const form = document.getElementById('cancel-order-form');
    const orderCodeDisplay = document.getElementById('cancel-modal-order-code-display');
    const refundNotice = document.getElementById('cancel-modal-refund-notice');
    const paidAmount = document.getElementById('cancel-modal-paid-amount');
    const bankInput = document.getElementById('cancel-modal-bank-input');

    if (!modal || !form) return;

    orderCodeDisplay.innerText = orderCode;
    form.action = '/don-hang/' + orderCode + '/huy';

    if (isPaid) {
      refundNotice.classList.remove('hidden');
      paidAmount.innerText = paidAmountFormatted || '0 ₫';
      if (bankInput) bankInput.required = true;
    } else {
      refundNotice.classList.add('hidden');
      if (bankInput) bankInput.required = false;
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeCancelModal() {
    const modal = document.getElementById('cancel-order-modal');
    if (modal) {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  window.openCancelModal = openCancelModal;
  window.closeCancelModal = closeCancelModal;
</script>
@endsection