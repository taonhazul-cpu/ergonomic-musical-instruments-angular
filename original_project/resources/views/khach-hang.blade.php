@extends('layouts.app')

@section('title', 'Thông Tin Khách Hàng - Shop Nhạc Cụ Công Thái Học')

@section('content')
<style>
  /* =========================================================
     CUSTOMER PAGE COMPONENT STYLES (DARK & LIGHT DUAL THEME)
     ========================================================= */
  /* Tab Buttons Default (Dark Theme) */
  .customer-tab-btn {
    background-color: #0b1120;
    color: #94a3b8;
    border: 1px solid rgba(255, 255, 255, 0.08);
  }
  .customer-tab-btn:hover {
    background-color: #1e293b;
    color: #ffffff;
  }
  .customer-tab-btn.is-active {
    background-color: #f59e0b !important;
    color: #04070e !important;
    border-color: #f59e0b !important;
    box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25) !important;
  }

  /* Light Mode Specific Overrides */
  body.theme-light .customer-breadcrumb {
    background-color: #ffffff !important;
    border-bottom: 1px solid #e2e8f0 !important;
  }
  body.theme-light .customer-breadcrumb a {
    color: #64748b !important;
  }
  body.theme-light .customer-breadcrumb a:hover {
    color: #b45309 !important;
  }
  body.theme-light .customer-breadcrumb span {
    color: #0f172a !important;
  }

  body.theme-light .customer-hero-card {
    background-color: #ffffff !important;
    border-color: #e2e8f0 !important;
  }

  body.theme-light .customer-avatar-inner {
    background-color: #0f172a !important;
    color: #f59e0b !important;
  }

  body.theme-light .customer-vip-badge {
    background-color: #fef3c7 !important;
    border-color: #fde68a !important;
    color: #92400e !important;
  }

  body.theme-light .customer-admin-badge {
    background-color: #faf5ff !important;
    border-color: #e9d5ff !important;
    color: #6b21a8 !important;
  }

  body.theme-light .customer-user-meta {
    color: #64748b !important;
  }
  body.theme-light .customer-user-meta i {
    color: #94a3b8 !important;
  }

  body.theme-light .customer-metrics-container {
    border-color: #e2e8f0 !important;
  }

  body.theme-light .customer-metric-box {
    background-color: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
  }
  body.theme-light .customer-metric-box:hover {
    background-color: #f1f5f9 !important;
    border-color: #cbd5e1 !important;
  }
  body.theme-light .customer-metric-box .metric-label {
    color: #64748b !important;
  }
  body.theme-light .customer-metric-number {
    color: #0f172a !important;
  }
  body.theme-light .customer-metric-spent {
    color: #b45309 !important;
  }
  body.theme-light .customer-metric-qc {
    color: #047857 !important;
  }

  body.theme-light .customer-tabs-bar {
    border-color: #e2e8f0 !important;
  }

  body.theme-light .customer-tab-btn {
    background-color: #f1f5f9 !important;
    color: #475569 !important;
    border: 1px solid #e2e8f0 !important;
  }
  body.theme-light .customer-tab-btn:hover {
    background-color: #e2e8f0 !important;
    color: #0f172a !important;
  }
  body.theme-light .customer-tab-btn.is-active {
    background-color: #f59e0b !important;
    color: #04070e !important;
    border-color: #f59e0b !important;
    box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3) !important;
  }

  body.theme-light .customer-pane-card {
    background-color: #ffffff !important;
    border-color: #e2e8f0 !important;
  }

  body.theme-light .customer-section-header,
  body.theme-light .customer-form-footer,
  body.theme-light .customer-order-divider {
    border-color: #e2e8f0 !important;
  }

  body.theme-light .customer-heading {
    color: #0f172a !important;
  }
  body.theme-light .customer-subheading {
    color: #64748b !important;
  }

  body.theme-light .customer-label {
    color: #334155 !important;
  }

  body.theme-light .customer-input {
    background-color: #ffffff !important;
    color: #0f172a !important;
    border-color: #cbd5e1 !important;
  }
  body.theme-light .customer-input:focus {
    border-color: #f59e0b !important;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15) !important;
  }

  body.theme-light .customer-input-readonly {
    background-color: #f1f5f9 !important;
    color: #64748b !important;
    border-color: #e2e8f0 !important;
    cursor: not-allowed !important;
  }

  body.theme-light .customer-order-card {
    background-color: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03) !important;
  }
  body.theme-light .customer-order-card:hover {
    border-color: #cbd5e1 !important;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06) !important;
  }

  body.theme-light .customer-order-code {
    color: #0f172a !important;
  }
  body.theme-light .customer-order-date {
    color: #64748b !important;
  }

  body.theme-light .customer-qc-badge {
    background-color: #ecfdf5 !important;
    border-color: #a7f3d0 !important;
    color: #047857 !important;
  }

  body.theme-light .customer-order-thumb {
    background-color: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
  }
  body.theme-light .customer-item-link {
    color: #0f172a !important;
  }
  body.theme-light .customer-item-link:hover {
    color: #b45309 !important;
  }
  body.theme-light .customer-item-qty {
    color: #64748b !important;
  }
  body.theme-light .customer-item-price {
    color: #0f172a !important;
  }

  body.theme-light .customer-order-recipient {
    color: #64748b !important;
  }
  body.theme-light .customer-recipient-name {
    color: #1e293b !important;
  }

  body.theme-light .customer-order-total-label {
    color: #64748b !important;
  }
  body.theme-light .customer-order-total-value {
    color: #b45309 !important;
  }

  body.theme-light .customer-btn-qc {
    background-color: #fef3c7 !important;
    border-color: #f59e0b !important;
    color: #92400e !important;
  }
  body.theme-light .customer-btn-qc:hover {
    background-color: #f59e0b !important;
    color: #04070e !important;
  }

  body.theme-light .customer-btn-secondary {
    background-color: #f1f5f9 !important;
    border-color: #cbd5e1 !important;
    color: #0f172a !important;
  }
  body.theme-light .customer-btn-secondary:hover {
    background-color: #e2e8f0 !important;
    color: #b45309 !important;
  }

  body.theme-light .status-badge-delivered {
    background-color: #ecfdf5 !important;
    border-color: #a7f3d0 !important;
    color: #047857 !important;
  }
  body.theme-light .status-badge-shipping {
    background-color: #f0f9ff !important;
    border-color: #bae6fd !important;
    color: #0369a1 !important;
  }
  body.theme-light .status-badge-inspecting {
    background-color: #fffbeb !important;
    border-color: #fde68a !important;
    color: #92400e !important;
  }
  body.theme-light .status-badge-cancelled {
    background-color: #fff1f2 !important;
    border-color: #fecdd3 !important;
    color: #9f1239 !important;
  }
  body.theme-light .status-badge-pending {
    background-color: #fefce8 !important;
    border-color: #fef08a !important;
    color: #854d0e !important;
  }
  body.theme-light .status-badge-paid {
    background-color: #ecfdf5 !important;
    color: #047857 !important;
    border: 1px solid #a7f3d0 !important;
  }
  body.theme-light .status-badge-deposit {
    background-color: #f0f9ff !important;
    color: #0284c7 !important;
    border: 1px solid #bae6fd !important;
  }
  body.theme-light .status-badge-pending-deposit {
    background-color: #fffbeb !important;
    color: #d97706 !important;
    border: 1px solid #fde68a !important;
  }
  body.theme-light .status-badge-refund-pending {
    background-color: #fff1f2 !important;
    color: #e11d48 !important;
    border: 1px solid #fecdd3 !important;
  }
  body.theme-light .status-badge-refunded {
    background-color: #f1f5f9 !important;
    color: #475569 !important;
    border: 1px solid #cbd5e1 !important;
  }
  body.theme-light .customer-btn-cancel {
    background-color: #fff1f2 !important;
    border-color: #fecdd3 !important;
    color: #e11d48 !important;
  }
  body.theme-light .customer-btn-cancel:hover {
    background-color: #ffe4e6 !important;
    color: #be123c !important;
  }
  body.theme-light .customer-cancel-modal-card {
    background-color: #ffffff !important;
    border-color: #e2e8f0 !important;
  }
  body.theme-light .status-badge-unpaid {
    background-color: #f1f5f9 !important;
    color: #64748b !important;
    border: 1px solid #cbd5e1 !important;
  }

  body.theme-light .customer-benefit-card {
    background-color: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03) !important;
  }
  body.theme-light .customer-benefit-card h4 {
    color: #0f172a !important;
  }
  body.theme-light .customer-benefit-card p {
    color: #475569 !important;
  }
  body.theme-light .customer-benefit-card strong {
    color: #0f172a !important;
  }
  body.theme-light .customer-empty-icon {
    background-color: #f1f5f9 !important;
    border-color: #e2e8f0 !important;
    color: #64748b !important;
  }
</style>

<!-- BREADCRUMB -->
<div class="customer-breadcrumb border-b border-white/5 bg-obsidian-900/40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="flex items-center gap-2 text-xs text-slate-400">
      <a href="/" class="hover:text-amber-400 transition">Trang chủ</a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-white font-semibold">Thông tin khách hàng</span>
    </div>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

  <!-- NOTIFICATIONS / ALERTS -->
  @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs flex items-center justify-between gap-3 shadow-lg">
      <div class="flex items-center gap-2.5">
        <i class="fa-solid fa-circle-check text-base"></i>
        <span>{{ session('success') }}</span>
      </div>
      <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white transition">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
  @endif

  @if(isset($errors) && $errors->any())
    <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs space-y-1.5 shadow-lg">
      <div class="font-bold flex items-center gap-2">
        <i class="fa-solid fa-triangle-exclamation"></i> Có lỗi xảy ra, vui lòng kiểm tra lại:
      </div>
      <ul class="list-disc list-inside pl-4 text-slate-300 space-y-0.5">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- CUSTOMER HEADER HERO CARD -->
  <div class="luxury-card customer-hero-card p-6 sm:p-8 rounded-3xl border-amber-500/20 relative overflow-hidden">
    <div class="absolute -right-16 -top-16 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      
      <!-- Avatar & Info -->
      <div class="flex items-center gap-4 sm:gap-6">
        <div class="w-18 h-18 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-300 p-1 flex-shrink-0 shadow-xl shadow-amber-500/20">
          <div class="customer-avatar-inner w-full h-full rounded-xl bg-obsidian-950 flex items-center justify-center text-2xl sm:text-3xl font-black text-amber-400 uppercase">
            {{ mb_substr($user->name ?? 'K', 0, 1) }}
          </div>
        </div>
        <div class="space-y-1">
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="customer-heading font-heading font-black text-xl sm:text-2xl text-white">{{ $user->name }}</h1>
            <span class="customer-vip-badge px-2.5 py-0.5 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-400 font-bold text-[10px] uppercase tracking-wider">
              <i class="fa-solid fa-crown text-[9px] mr-1"></i> Thành viên EMI
            </span>
            @if($user->vai_tro === 1)
              <span class="customer-admin-badge px-2.5 py-0.5 rounded-full bg-purple-500/20 border border-purple-500/40 text-purple-300 font-bold text-[10px]">
                Quản Trị Viên
              </span>
            @endif
          </div>
          <div class="customer-user-meta text-xs text-slate-400 flex flex-wrap items-center gap-4">
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-envelope text-slate-500"></i> {{ $user->email }}</span>
            @if($user->dien_thoai)
              <span class="flex items-center gap-1.5"><i class="fa-solid fa-phone text-slate-500"></i> {{ $user->dien_thoai }}</span>
            @endif
            <span class="flex items-center gap-1.5"><i class="fa-regular fa-calendar-check text-slate-500"></i> Tham gia: {{ $user->created_at ? $user->created_at->format('d/m/Y') : 'Thành viên mới' }}</span>
          </div>
        </div>
      </div>

      <!-- Quick Metrics Summary -->
      <div class="customer-metrics-container grid grid-cols-3 gap-3 sm:gap-4 flex-shrink-0 pt-4 lg:pt-0 border-t lg:border-t-0 lg:border-l border-white/10 lg:pl-6 text-center">
        <!-- Đơn Hàng (Bấm để nhảy sang tab lịch sử đơn hàng) -->
        <button type="button" onclick="switchCustomerTab('orders')" class="customer-metric-box p-3 sm:p-4 rounded-2xl bg-white/5 border border-white/5 hover:border-amber-500/50 hover:bg-white/10 transition cursor-pointer text-center group block w-full" title="Bấm xem Lịch sử đơn hàng">
          <div class="metric-label text-xs text-slate-400 mb-0.5 group-hover:text-amber-500 font-medium transition flex items-center justify-center gap-1">
            <span>Đơn Hàng</span>
            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] opacity-70"></i>
          </div>
          <div class="customer-metric-number font-heading font-black text-lg sm:text-xl text-white group-hover:text-amber-500 transition">{{ $orderCount }}</div>
        </button>

        <div class="customer-metric-box p-3 sm:p-4 rounded-2xl bg-white/5 border border-white/5 text-center">
          <div class="metric-label text-xs text-slate-400 mb-0.5 font-medium">Chi Tiêu</div>
          <div class="customer-metric-spent font-heading font-black text-lg sm:text-xl text-amber-400">
            {{ number_format($totalSpent, 0, ',', '.') }} ₫
          </div>
        </div>

        <a href="/kiem-dinh" class="customer-metric-box p-3 sm:p-4 rounded-2xl bg-white/5 border border-white/5 hover:border-emerald-500/50 hover:bg-white/10 transition cursor-pointer text-center group block" title="Tra cứu chứng chỉ QC55">
          <div class="metric-label text-xs text-slate-400 mb-0.5 group-hover:text-emerald-500 font-medium transition flex items-center justify-center gap-1">
            <span>Chứng Chỉ QC55</span>
            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] opacity-70"></i>
          </div>
          <div class="customer-metric-qc font-heading font-black text-lg sm:text-xl text-emerald-400 flex items-center justify-center gap-1 group-hover:scale-105 transition">
            <i class="fa-solid fa-certificate text-xs"></i> {{ $inspectionCount }}
          </div>
        </a>
      </div>

    </div>
  </div>

  <!-- TAB NAVIGATION BUTTONS -->
  <div class="customer-tabs-bar flex items-center gap-2 border-b border-white/10 pb-3 overflow-x-auto custom-scrollbar">
    <button type="button" onclick="switchCustomerTab('profile')" id="tab-btn-profile" 
            class="customer-tab-btn is-active px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer">
      <i class="fa-solid fa-user-pen"></i>
      <span>Thông Tin Cá Nhân</span>
    </button>

    <button type="button" onclick="switchCustomerTab('orders')" id="tab-btn-orders" 
            class="customer-tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer">
      <i class="fa-solid fa-clock-rotate-left"></i>
      <span>Lịch Sử Đơn Hàng ({{ $orderCount }})</span>
    </button>

    <button type="button" onclick="switchCustomerTab('security')" id="tab-btn-security" 
            class="customer-tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Bảo Mật & Mật Khẩu</span>
    </button>

    <button type="button" onclick="switchCustomerTab('benefits')" id="tab-btn-benefits" 
            class="customer-tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer">
      <i class="fa-solid fa-gift"></i>
      <span>Đặc Quyền Thành Viên</span>
    </button>
  </div>

  <!-- TAB 1: THÔNG TIN CÁ NHÂN -->
  <div id="tab-pane-profile" class="customer-tab-pane space-y-6">
    <div class="luxury-card customer-pane-card p-6 sm:p-8 rounded-3xl border-slate-700/80">
      <div class="customer-section-header border-b border-white/10 pb-4 mb-6">
        <h3 class="customer-heading font-heading font-black text-lg text-white flex items-center gap-2">
          <i class="fa-solid fa-id-badge text-amber-400"></i> Hồ Sơ Khách Hàng
        </h3>
        <p class="customer-subheading text-xs text-slate-400 mt-1">Cập nhật thông tin nhận hàng và thông số để đội ngũ Luthier setup đàn tối ưu nhất cho bạn.</p>
      </div>

      <form action="{{ route('customer.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          
          <!-- Họ và tên -->
          <div class="space-y-1.5">
            <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
              Họ và tên *
            </label>
            <div class="relative">
              <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                     class="customer-input w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
              <i class="fa-regular fa-user absolute right-4 top-3.5 text-slate-500"></i>
            </div>
          </div>

          <!-- Email (Read-only) -->
          <div class="space-y-1.5">
            <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
              Địa chỉ Email
            </label>
            <div class="relative">
              <input type="email" value="{{ $user->email }}" readonly
                     class="customer-input-readonly w-full px-4 py-3 bg-obsidian-950/60 border border-slate-800 rounded-xl text-slate-400 text-xs cursor-not-allowed">
              <i class="fa-solid fa-lock absolute right-4 top-3.5 text-slate-500 text-xs"></i>
            </div>
            <p class="customer-subheading text-[10px] text-slate-500">Email dùng để đăng nhập và nhận mã kích hoạt QC55 tự động.</p>
          </div>

          <!-- Số điện thoại -->
          <div class="space-y-1.5">
            <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
              Số điện thoại liên hệ
            </label>
            <div class="relative">
              <input type="tel" name="dien_thoai" value="{{ old('dien_thoai', $user->dien_thoai) }}" placeholder="Ví dụ: 0901234567"
                     class="customer-input w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
              <i class="fa-solid fa-phone absolute right-4 top-3.5 text-slate-500 text-xs"></i>
            </div>
          </div>

          <!-- Giới tính -->
          <div class="space-y-1.5">
            <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
              Giới tính
            </label>
            <select name="gioi_tinh" class="customer-input w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-amber-500 text-xs">
              <option value="" {{ empty($user->gioi_tinh) ? 'selected' : '' }}>-- Chưa thiết lập --</option>
              <option value="Nam" {{ $user->gioi_tinh === 'Nam' ? 'selected' : '' }}>Nam</option>
              <option value="Nữ" {{ $user->gioi_tinh === 'Nữ' ? 'selected' : '' }}>Nữ</option>
              <option value="Khác" {{ $user->gioi_tinh === 'Khác' ? 'selected' : '' }}>Khác</option>
            </select>
          </div>

          <!-- Địa chỉ nhận hàng -->
          <div class="space-y-1.5 md:col-span-2">
            <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
              Địa chỉ nhận hàng mặc định
            </label>
            <textarea name="dia_chi" rows="3" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố..."
                      class="customer-input w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs leading-relaxed">{{ old('dia_chi', $user->dia_chi) }}</textarea>
            <p class="customer-subheading text-[10px] text-slate-500">Địa chỉ này sẽ được tự động điền vào trang thanh toán khi bạn đặt hàng.</p>
          </div>

        </div>

        <div class="customer-form-footer flex items-center justify-end gap-3 pt-4 border-t border-white/10">
          <button type="submit" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition flex items-center gap-2 cursor-pointer shadow-lg shadow-amber-500/20">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Lưu Thông Tin Hồ Sơ</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- TAB 2: LỊCH SỬ ĐƠN HÀNG -->
  <div id="tab-pane-orders" class="customer-tab-pane hidden space-y-6">
    <div class="luxury-card customer-pane-card p-6 sm:p-8 rounded-3xl border-slate-700/80 space-y-6">
      <div class="customer-section-header flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/10 pb-4">
        <div>
          <h3 class="customer-heading font-heading font-black text-lg text-white flex items-center gap-2">
            <i class="fa-solid fa-boxes-packing text-amber-400"></i> Danh Sách Đơn Hàng Của Bạn
          </h3>
          <p class="customer-subheading text-xs text-slate-400 mt-1">Theo dõi tiến trình xử lý, kiểm định QC55 và trạng thái giao hàng.</p>
        </div>
        <a href="/san-pham" class="customer-btn-secondary inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs text-amber-400 font-bold transition self-start sm:self-auto">
          <i class="fa-solid fa-plus"></i> Mua Thêm Nhạc Cụ
        </a>
      </div>

      @if($orders->count() > 0)
        <div class="space-y-4">
          @foreach($orders as $ord)
            <div class="customer-order-card p-5 sm:p-6 rounded-2xl bg-obsidian-950 border border-white/5 space-y-4 hover:border-amber-500/30 transition">
              
              <!-- Order Header -->
              <div class="customer-order-divider flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-3">
                <div class="space-y-0.5">
                  <div class="flex items-center gap-2">
                    <span class="customer-order-code text-xs font-mono font-bold text-white">{{ $ord->ma_don_hang }}</span>
                    @if($ord->ma_kiem_dinh)
                      <a href="/kiem-dinh?code={{ $ord->ma_kiem_dinh }}" class="customer-qc-badge inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[10px] font-bold hover:bg-emerald-500/20 transition" title="Tra cứu chứng chỉ QC55">
                        <i class="fa-solid fa-certificate text-[9px]"></i> {{ $ord->ma_kiem_dinh }}
                      </a>
                    @endif
                  </div>
                  <div class="customer-order-date text-[11px] text-slate-400">
                    Ngày đặt: {{ \Carbon\Carbon::parse($ord->thoi_diem_dat_hang ?? $ord->created_at)->format('d/m/Y H:i') }}
                  </div>
                </div>

                <!-- Status Badges -->
                <div class="flex items-center gap-2">
                  @if($ord->trang_thai === 'delivered')
                    <span class="status-badge-delivered px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-bold text-[11px]">Đã giao hàng</span>
                  @elseif($ord->trang_thai === 'shipping')
                    <span class="status-badge-shipping px-2.5 py-1 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-400 font-bold text-[11px]">Đang vận chuyển</span>
                  @elseif($ord->trang_thai === 'inspecting')
                    <span class="status-badge-inspecting px-2.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 font-bold text-[11px]">Đang kiểm định QC55</span>
                  @elseif($ord->trang_thai === 'cancelled')
                    <span class="status-badge-cancelled px-2.5 py-1 rounded-full bg-rose-500/10 border border-rose-500/30 text-rose-400 font-bold text-[11px]">Đã hủy</span>
                  @else
                    <span class="status-badge-pending px-2.5 py-1 rounded-full bg-yellow-500/10 border border-yellow-500/30 text-yellow-400 font-bold text-[11px]">Chờ xử lý</span>
                  @endif

                  @if($ord->trang_thai_thanh_toan === 'paid')
                    <span class="status-badge-paid px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-[10px] font-bold">Đã thanh toán 100%</span>
                  @elseif($ord->trang_thai_thanh_toan === 'deposit_paid')
                    <span class="status-badge-deposit px-2.5 py-1 rounded-full bg-sky-500/20 text-sky-400 text-[10px] font-bold">Đã đặt cọc (COD)</span>
                  @elseif($ord->trang_thai_thanh_toan === 'pending_deposit')
                    <span class="status-badge-pending-deposit px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-400 text-[10px] font-bold">Chờ quét cọc</span>
                  @elseif($ord->trang_thai_thanh_toan === 'refund_pending')
                    <span class="status-badge-refund-pending px-2.5 py-1 rounded-full bg-rose-500/20 text-rose-300 text-[10px] font-bold">Chờ hoàn tiền</span>
                  @elseif($ord->trang_thai_thanh_toan === 'refunded')
                    <span class="status-badge-refunded px-2.5 py-1 rounded-full bg-slate-700 text-slate-300 text-[10px] font-bold">Đã hoàn tiền</span>
                  @elseif($ord->trang_thai_thanh_toan === 'cancelled')
                    <span class="status-badge-unpaid px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 text-[10px]">Đã hủy</span>
                  @else
                    <span class="status-badge-unpaid px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 text-[10px]">Chưa thanh toán</span>
                  @endif
                </div>
              </div>

              <!-- THÔNG BÁO NẾU ĐƠN HÀNG ĐÃ HỦY -->
              @if($ord->trang_thai === 'cancelled')
                <div class="p-3.5 sm:p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-xs space-y-1.5">
                  <div class="flex items-center gap-2 text-rose-400 font-bold">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <span>Đơn hàng đã hủy vào {{ \Carbon\Carbon::parse($ord->thoi_diem_huy ?? $ord->updated_at)->format('d/m/Y H:i') }}</span>
                  </div>
                  @if($ord->ly_do_huy)
                    <div class="text-slate-300 text-[11px]">
                      <span class="text-slate-400">Lý do hủy:</span> {{ $ord->ly_do_huy }}
                    </div>
                  @endif
                  @if($ord->trang_thai_thanh_toan === 'refund_pending')
                    <div class="flex items-center gap-1.5 text-amber-300 text-[11px] font-medium pt-1 border-t border-rose-500/10">
                      <i class="fa-solid fa-clock-rotate-left text-amber-400"></i>
                      <span>Đang chờ hoàn tiền trong 24 giờ</span>
                      @if($ord->tai_khoan_hoan_tien)
                        <span class="text-slate-300">• Tài khoản thụ hưởng: <strong>{{ $ord->tai_khoan_hoan_tien }}</strong></span>
                      @endif
                    </div>
                  @elseif($ord->trang_thai_thanh_toan === 'refunded')
                    <div class="flex items-center gap-1.5 text-emerald-400 text-[11px] font-medium pt-1 border-t border-rose-500/10">
                      <i class="fa-solid fa-circle-check"></i>
                      <span>Đã hoàn tiền thành công theo thông tin quý khách cung cấp.</span>
                    </div>
                  @endif
                </div>
              @endif

              <!-- Order Items List -->
              <div class="space-y-2">
                @foreach($ord->items as $it)
                  <div class="customer-order-item flex items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3">
                      <div class="customer-order-thumb w-10 h-10 rounded-lg bg-white/5 border border-white/10 p-1 flex-shrink-0 flex items-center justify-center overflow-hidden">
                        @if($it->product && $it->product->hinh_anh)
                          <img src="{{ asset($it->product->hinh_anh) }}" alt="{{ $it->product->ten }}" class="w-full h-full object-contain">
                        @else
                          <i class="fa-solid fa-guitar text-slate-500"></i>
                        @endif
                      </div>
                      <div>
                        <a href="/san-pham/{{ $it->product->slug ?? '#' }}" class="customer-item-link text-white hover:text-amber-400 font-medium transition line-clamp-1">
                          {{ $it->product->ten ?? 'Nhạc cụ công thái học' }}
                        </a>
                        <span class="customer-item-qty text-[10px] text-slate-400">Số lượng: x{{ $it->so_luong }}</span>
                      </div>
                    </div>
                    <div class="text-right flex-shrink-0">
                      <span class="customer-item-price text-white font-bold">{{ number_format($it->gia * $it->so_luong, 0, ',', '.') }} ₫</span>
                    </div>
                  </div>
                @endforeach
              </div>

              <!-- Order Footer Total & Actions -->
              <div class="customer-order-divider flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-white/5 text-xs">
                <div class="customer-order-recipient text-slate-400">
                  <span>Người nhận: <strong class="customer-recipient-name text-slate-300">{{ $ord->ten_nguoi_nhan }}</strong> ({{ $ord->dien_thoai_nguoi_nhan }})</span>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                  <div class="text-right">
                    <span class="customer-order-total-label text-[11px] text-slate-400 block">Tổng thanh toán:</span>
                    <strong class="customer-order-total-value text-amber-400 font-heading text-base font-black">
                      {{ number_format($ord->tong_tien_cuoi_cung, 0, ',', '.') }} ₫
                    </strong>
                  </div>
                  @if($ord->ma_kiem_dinh)
                    <a href="/kiem-dinh?code={{ $ord->ma_kiem_dinh }}" class="customer-btn-qc px-3.5 py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500 border border-amber-500/40 text-amber-300 hover:text-obsidian-950 font-bold text-xs transition flex items-center gap-1.5">
                      <i class="fa-solid fa-certificate"></i>
                      <span>Tra Cứu QC55</span>
                    </a>
                  @endif

                  @if($ord->canBeCancelled())
                    @php
                      $isPaidOrder = in_array($ord->trang_thai_thanh_toan, ['paid', 'deposit_paid']);
                      $paidAmtFormatted = number_format($ord->so_tien_thanh_toan > 0 ? $ord->so_tien_thanh_toan : ($ord->trang_thai_thanh_toan === 'deposit_paid' ? $ord->tien_dat_coc : $ord->tong_tien_cuoi_cung), 0, ',', '.') . ' ₫';
                    @endphp
                    <button type="button" 
                            onclick="openCancelModal('{{ $ord->ma_don_hang }}', {{ $isPaidOrder ? 'true' : 'false' }}, '{{ $paidAmtFormatted }}')"
                            class="customer-btn-cancel px-3.5 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-rose-400 hover:text-rose-300 font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                      <i class="fa-solid fa-ban"></i>
                      <span>Hủy Đơn Hàng</span>
                    </button>
                  @endif
                </div>
              </div>

            </div>
          @endforeach
        </div>
      @else
        <!-- EMPTY STATE -->
        <div class="text-center py-12 space-y-4">
          <div class="customer-empty-icon w-16 h-16 mx-auto rounded-3xl bg-white/5 border border-white/10 flex items-center justify-center text-slate-500 text-2xl">
            <i class="fa-solid fa-basket-shopping"></i>
          </div>
          <div class="space-y-1">
            <h4 class="customer-heading font-heading font-bold text-base text-white">Bạn chưa có đơn hàng nào</h4>
            <p class="customer-subheading text-xs text-slate-400 max-w-sm mx-auto">Khám phá các nhạc cụ công thái học bảo vệ cổ tay và cột sống để tạo đơn hàng đầu tiên.</p>
          </div>
          <div>
            <a href="/san-pham" class="px-6 py-2.5 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition inline-flex items-center gap-2 shadow-lg shadow-amber-500/20">
              <i class="fa-solid fa-guitar"></i> Khám Phá 100 Nhạc Cụ
            </a>
          </div>
        </div>
      @endif

    </div>
  </div>

  <!-- TAB 3: BẢO MẬT & MẬT KHẨU -->
  <div id="tab-pane-security" class="customer-tab-pane hidden space-y-6">
    <div class="luxury-card customer-pane-card p-6 sm:p-8 rounded-3xl border-slate-700/80 max-w-2xl">
      <div class="customer-section-header border-b border-white/10 pb-4 mb-6">
        <h3 class="customer-heading font-heading font-black text-lg text-white flex items-center gap-2">
          <i class="fa-solid fa-key text-amber-400"></i> Đổi Mật Khẩu Đăng Nhập
        </h3>
        <p class="customer-subheading text-xs text-slate-400 mt-1">Nên sử dụng mật khẩu an toàn kết hợp chữ in hoa, chữ thường, số và ký tự đặc biệt.</p>
      </div>

      <form action="{{ route('customer.password') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Current Password -->
        <div class="space-y-1.5">
          <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
            Mật khẩu hiện tại *
          </label>
          <input type="password" name="current_password" required placeholder="••••••••"
                 class="customer-input w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
        </div>

        <!-- New Password -->
        <div class="space-y-1.5">
          <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
            Mật khẩu mới * (tối thiểu 6 ký tự)
          </label>
          <input type="password" name="password" required placeholder="••••••••"
                 class="customer-input w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
        </div>

        <!-- Confirm Password -->
        <div class="space-y-1.5">
          <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
            Xác nhận mật khẩu mới *
          </label>
          <input type="password" name="password_confirmation" required placeholder="••••••••"
                 class="customer-input w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs">
        </div>

        <div class="customer-form-footer pt-4 border-t border-white/10 flex items-center justify-end">
          <button type="submit" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition flex items-center gap-2 cursor-pointer shadow-lg shadow-amber-500/20">
            <i class="fa-solid fa-lock"></i>
            <span>Cập Nhật Mật Khẩu</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- TAB 4: ĐẶC QUYỀN THÀNH VIÊN -->
  <div id="tab-pane-benefits" class="customer-tab-pane hidden space-y-6">
    <div class="luxury-card customer-pane-card p-6 sm:p-8 rounded-3xl border-slate-700/80 space-y-6">
      <div class="customer-section-header border-b border-white/10 pb-4">
        <h3 class="customer-heading font-heading font-black text-lg text-white flex items-center gap-2">
          <i class="fa-solid fa-award text-amber-400"></i> Quyền Lợi & Hỗ Trợ Độc Quyền Khách Hàng EMI
        </h3>
        <p class="customer-subheading text-xs text-slate-400 mt-1">Mọi khách hàng tại Shop Nhạc Cụ Công Thái Học đều được thụ hưởng chế độ hậu mãi chuẩn Thomann Đức.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <div class="customer-benefit-card p-5 rounded-2xl bg-obsidian-950 border border-white/5 space-y-2">
          <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-lg">
            <i class="fa-solid fa-certificate"></i>
          </div>
          <h4 class="font-bold text-white text-xs">Quy Trình 5 Bước QC55 Trọn Đời</h4>
          <p class="text-[11px] text-slate-400 leading-relaxed">
            Mỗi cây đàn mua tại EMI Store được hỗ trợ cân chỉnh Action, Relief và bảo dưỡng định kỳ hoàn toàn miễn phí trọn đời bởi các nghệ nhân Luthier.
          </p>
        </div>

        <div class="customer-benefit-card p-5 rounded-2xl bg-obsidian-950 border border-white/5 space-y-2">
          <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-lg">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <h4 class="font-bold text-white text-xs">Bảo Hành 3 Năm & Dùng Thử 30 Ngày</h4>
          <p class="text-[11px] text-slate-400 leading-relaxed">
            Nếu sau 30 ngày tập luyện bạn cảm thấy dáng cần đàn không phù hợp với thể trạng bàn tay, EMI Store hỗ trợ đổi sang mẫu đàn khác linh hoạt 100%.
          </p>
        </div>

        <div class="customer-benefit-card p-5 rounded-2xl bg-obsidian-950 border border-white/5 space-y-2">
          <div class="w-10 h-10 rounded-xl bg-sky-500/10 text-sky-400 flex items-center justify-center text-lg">
            <i class="fa-solid fa-arrow-rotate-left"></i>
          </div>
          <h4 class="font-bold text-white text-xs">Đặc Quyền Thu Cũ Đổi Mới (Trade-In)</h4>
          <p class="text-[11px] text-slate-400 leading-relaxed">
            Ưu đãi trợ giá thêm 10% khi quý khách có nhu cầu nâng cấp từ các dòng đàn thông thường lên các dòng Flagship Custom Shop (> 25M).
          </p>
        </div>

        <div class="customer-benefit-card p-5 rounded-2xl bg-obsidian-950 border border-white/5 space-y-2">
          <div class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-lg">
            <i class="fa-solid fa-headset"></i>
          </div>
          <h4 class="font-bold text-white text-xs">Tư Vấn Thể Trạng 1-on-1 Cùng Chuyên Gia</h4>
          <p class="text-[11px] text-slate-400 leading-relaxed">
            Được chuyên viên Luthier và chuyên gia thể thái học âm nhạc tư vấn trực tiếp qua Zalo/Hotline kỹ thuật: <strong>0909.123.456</strong>.
          </p>
        </div>

      </div>
    </div>
  </div>

</div>

<!-- MODAL HỦY ĐƠN HÀNG (DÀNH CHO KHÁCH HÀNG KỂ CẢ SAU KHI ĐÃ THANH TOÁN / ĐẶT CỌC) -->
<div id="cancel-order-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-obsidian-950/85 backdrop-blur-sm hidden" style="z-index: 9999;">
  <div class="customer-cancel-modal-card luxury-card w-full max-w-lg rounded-3xl p-6 sm:p-8 bg-obsidian-900 border border-slate-700/80 space-y-6 shadow-2xl relative">
    
    <!-- Modal Header -->
    <div class="flex items-center justify-between border-b border-white/10 pb-4">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center text-lg flex-shrink-0">
          <i class="fa-solid fa-ban"></i>
        </div>
        <div>
          <h3 class="customer-heading font-heading font-black text-base text-white">Yêu Cầu Hủy Đơn Hàng</h3>
          <span class="text-xs text-amber-400 font-mono font-bold" id="cancel-modal-order-code-display">MS2026xxxx</span>
        </div>
      </div>
      <button type="button" onclick="closeCancelModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white flex items-center justify-center transition cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <!-- Modal Form -->
    <form id="cancel-order-form" method="POST" action="" class="space-y-4">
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
                 class="customer-input w-full px-3.5 py-2.5 bg-obsidian-950 border border-amber-500/40 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 text-xs">
          <span class="text-[10px] text-slate-400 block">Vui lòng cung cấp: Tên ngân hàng - Số tài khoản - Tên chủ thẻ thụ hưởng</span>
        </div>
      </div>

      <!-- Lý do hủy -->
      <div class="space-y-2">
        <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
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
        <label class="customer-label block text-xs font-bold uppercase tracking-wider text-slate-300">
          Ghi chú thêm (không bắt buộc):
        </label>
        <textarea name="ghi_chu_huy" rows="2" placeholder="Góp ý thêm cho đội ngũ phục vụ của shop..."
                  class="customer-input w-full px-3.5 py-2.5 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs"></textarea>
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

<!-- JAVASCRIPT TAB SWITCHING & DEEP LINK ENGINE -->
<script>
  function switchCustomerTab(tabId) {
    if (!tabId) return;

    // Chuẩn hóa tabId
    tabId = tabId.replace('#', '').trim();
    if (!['profile', 'orders', 'security', 'benefits'].includes(tabId)) {
      tabId = 'profile';
    }

    // 1. Ẩn tất cả panes
    const panes = document.querySelectorAll('.customer-tab-pane');
    panes.forEach(el => {
      el.classList.add('hidden');
    });

    // 2. Bỏ trạng thái active của tất cả các nút
    const buttons = document.querySelectorAll('.customer-tab-btn');
    buttons.forEach(btn => {
      btn.classList.remove('is-active');
    });

    // 3. Hiện pane mục tiêu
    const targetPane = document.getElementById('tab-pane-' + tabId);
    if (targetPane) {
      targetPane.classList.remove('hidden');
    }

    // 4. Highlight nút mục tiêu
    const targetBtn = document.getElementById('tab-btn-' + tabId);
    if (targetBtn) {
      targetBtn.classList.add('is-active');
    }

    // 5. Đồng bộ hash trên URL mà không gây giật màn hình
    if (window.location.hash !== '#' + tabId) {
      history.replaceState(null, null, '#' + tabId);
    }
  }

  // Đưa ra scope window để header/menu có thể gọi trực tiếp
  window.switchCustomerTab = switchCustomerTab;

  // Lắng nghe sự kiện hashchange khi bấm link có #orders trên navbar
  window.addEventListener('hashchange', function() {
    const hash = window.location.hash.replace('#', '');
    if (hash && ['profile', 'orders', 'security', 'benefits'].includes(hash)) {
      switchCustomerTab(hash);
    }
  });

  // Modal Hủy Đơn Hàng Logic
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

  // Khởi tạo tab khi vừa tải trang
  function initCustomerTab() {
    const hash = window.location.hash.replace('#', '');
    if (hash && ['profile', 'orders', 'security', 'benefits'].includes(hash)) {
      switchCustomerTab(hash);
    } else {
      switchCustomerTab('profile');
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCustomerTab);
  } else {
    initCustomerTab();
  }
</script>
@endsection
