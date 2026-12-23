@extends('layouts.app')

@section('title', 'Danh Mục Nhạc Cụ Công Thái Học - Shop Nhạc Cụ Công Thái Học')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

  <!-- Breadcrumb & Header -->
  <div class="space-y-3 mb-8">
    <div class="flex items-center gap-2 text-xs text-slate-400">
      <a href="/" class="hover:text-amber-400">Trang chủ</a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-white font-semibold">Danh mục nhạc cụ công thái học</span>
      @if(request('tier'))
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
        <span class="text-amber-400 font-bold uppercase">
          {{ request('tier') === 'entry' ? 'Phổ Thông (< 5M)' : (request('tier') === 'mid' ? 'Tầm Trung (5-25M)' : 'Flagship (> 25M)') }}
        </span>
      @endif
      @if(request('trieu_chung'))
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
        <span class="text-emerald-400 font-bold">
          Chuẩn Đoán: {{ request('trieu_chung') }}
        </span>
      @endif
    </div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h1 class="font-heading font-black text-3xl sm:text-4xl text-white">
          Hệ Sinh Thái <span class="gold-gradient-text">100 Nhạc Cụ & Phụ Kiện</span> Công Thái Học
        </h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">
          Được phân loại theo 3 tầng ngân sách và kiểm định tiêu chuẩn QC55 nghiêm ngặt bởi các nghệ nhân Luthier.
        </p>
      </div>

      <!-- Quick Reset Filters -->
      @if(request()->hasAny(['danh_muc', 'thuong_hieu', 'tier', 'trieu_chung', 'size_tay', 'emi_min', 'q', 'sort']))
        <a href="/san-pham" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-xs text-rose-400 font-semibold transition self-start md:self-auto">
          <i class="fa-solid fa-xmark"></i> Xóa tất cả bộ lọc
        </a>
      @endif
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    
    <!-- SIDEBAR BỘ LỌC ĐA CHIỀU (Advanced E-Commerce Filters) -->
    <aside class="lg:col-span-3 space-y-6">
      <form action="/san-pham" method="GET" id="filterForm" class="space-y-6" autocomplete="off">
        
        <!-- TÌM KIẾM THEO TỪ KHÓA (ĐỒNG BỘ TRỰC TIẾP VỚI HEADER) -->
        <div class="luxury-card p-5 rounded-2xl space-y-3 relative search-container">
          <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-amber-400 flex items-center gap-2">
            <i class="fa-solid fa-magnifying-glass"></i> Tìm Kiếm Nhanh
          </h4>
          <div class="relative">
            <input type="text" name="q" id="inpage-search-input" value="{{ request('q') }}" placeholder="Nhập tên đàn, hãng, tính năng..." 
                   class="w-full bg-obsidian-900 border border-slate-700/80 rounded-xl py-2.5 pl-9 pr-9 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-amber-500 transition shadow-inner">
            <div class="absolute left-3 top-3 text-slate-400 text-xs pointer-events-none flex items-center">
              <i class="fa-solid fa-magnifying-glass" id="inpage-search-icon"></i>
              <i class="fa-solid fa-spinner fa-spin hidden text-amber-400" id="inpage-search-spinner"></i>
            </div>
            <button type="button" id="inpage-search-clear" class="absolute right-2.5 top-2.5 text-slate-400 hover:text-white text-xs w-4 h-4 items-center justify-center rounded-full bg-white/10 hidden cursor-pointer transition" title="Xóa từ khóa">
              <i class="fa-solid fa-xmark text-[9px]"></i>
            </button>
          </div>
          <!-- Dropdown autocomplete cho input trên trang san-pham -->
          <div id="inpage-search-dropdown" class="emi-live-search-dropdown absolute left-0 right-0 top-full mt-2 bg-obsidian-900 border border-amber-500/40 rounded-2xl shadow-2xl overflow-hidden z-50 hidden backdrop-blur-xl">
          </div>
        </div>

        <!-- 1. BỘ LỌC THEO PHÂN KHÚC GIÁ (3-TIER FUNNEL) -->
        <div class="luxury-card p-5 rounded-2xl space-y-3">
          <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-amber-400 flex items-center gap-2">
            <i class="fa-solid fa-layer-group"></i> Phân Khúc Ngân Sách
          </h4>
          <div class="space-y-2 text-xs">
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="tier" value="" {{ !request('tier') ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
              <span>Tất Cả 3 Phân Khúc (100)</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="tier" value="entry" {{ request('tier') === 'entry' ? 'checked' : '' }} onchange="this.form.submit()" class="text-emerald-500 bg-obsidian-900 border-slate-700">
              <span class="text-emerald-400 font-semibold">Phổ Thông & Phụ Kiện (&lt; 5M)</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="tier" value="mid" {{ request('tier') === 'mid' ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
              <span class="text-amber-400 font-semibold">Tầm Trung Đa Dụng (5 - 25M)</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="tier" value="flagship" {{ request('tier') === 'flagship' ? 'checked' : '' }} onchange="this.form.submit()" class="text-purple-500 bg-obsidian-900 border-slate-700">
              <span class="text-purple-400 font-semibold">Flagship Custom Shop (&gt; 25M)</span>
            </label>
          </div>
        </div>

        <!-- 2. BỘ LỌC CHUẨN ĐOÁN THỂ TRẠNG (ERGONOMIC FIT FINDER) -->
        <div class="luxury-card p-5 rounded-2xl space-y-3 border-emerald-500/30">
          <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-emerald-400 flex items-center gap-2">
            <i class="fa-solid fa-stethoscope"></i> Chuẩn Đoán Thể Trạng
          </h4>
          <div class="space-y-2 text-xs">
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="trieu_chung" value="" {{ !request('trieu_chung') ? 'checked' : '' }} onchange="this.form.submit()" class="text-emerald-500 bg-obsidian-900 border-slate-700">
              <span>Mọi Tình Trạng Cơ Thể</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="trieu_chung" value="dau_co_tay" {{ request('trieu_chung') === 'dau_co_tay' ? 'checked' : '' }} onchange="this.form.submit()" class="text-emerald-500 bg-obsidian-900 border-slate-700">
              <span>Mỏi Cổ Tay / Khớp Ngón (RSI)</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="trieu_chung" value="dau_vai" {{ request('trieu_chung') === 'dau_vai' ? 'checked' : '' }} onchange="this.form.submit()" class="text-emerald-500 bg-obsidian-900 border-slate-700">
              <span>Đau Mỏi Khớp Vai Gáy (Cổ)</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="trieu_chung" value="dau_lung" {{ request('trieu_chung') === 'dau_lung' ? 'checked' : '' }} onchange="this.form.submit()" class="text-emerald-500 bg-obsidian-900 border-slate-700">
              <span>Đau Thắt Lưng & Xương Cùng</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="trieu_chung" value="ngon_tay_ngan" {{ request('trieu_chung') === 'ngon_tay_ngan' ? 'checked' : '' }} onchange="this.form.submit()" class="text-emerald-500 bg-obsidian-900 border-slate-700">
              <span>Bàn Tay Nhỏ / Ngón Ngắn</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="trieu_chung" value="thinh_luc" {{ request('trieu_chung') === 'thinh_luc' ? 'checked' : '' }} onchange="this.form.submit()" class="text-emerald-500 bg-obsidian-900 border-slate-700">
              <span>Bảo Vệ Thính Lực & Yên Tĩnh</span>
            </label>
          </div>
        </div>

        <!-- 3. BỘ LỌC CHỈ SỐ EMI SCORE™ -->
        <div class="luxury-card p-5 rounded-2xl space-y-3">
          <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-amber-400 flex items-center gap-2">
            <i class="fa-solid fa-dna"></i> Điểm Công Thái Học EMI
          </h4>
          <div class="space-y-2 text-xs">
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="emi_min" value="" {{ !request('emi_min') ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
              <span>Tất cả mức điểm</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="emi_min" value="95" {{ request('emi_min') === '95' ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
              <span class="text-emerald-400 font-bold">Từ 95 đến 99 điểm (Xuất Sắc)</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="emi_min" value="90" {{ request('emi_min') === '90' ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
              <span class="text-amber-400 font-bold">Từ 90 điểm trở lên</span>
            </label>
          </div>
        </div>

        <!-- 4. BỘ LỌC CỠ BÀN TAY (HAND SIZE) -->
        <div class="luxury-card p-5 rounded-2xl space-y-3">
          <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-white flex items-center gap-2">
            <i class="fa-solid fa-hand"></i> Kích Cỡ Bàn Tay
          </h4>
          <div class="grid grid-cols-4 gap-2 text-center text-xs">
            <label class="cursor-pointer">
              <input type="radio" name="size_tay" value="All" {{ !request('size_tay') || request('size_tay') === 'All' ? 'checked' : '' }} onchange="this.form.submit()" class="hidden peer">
              <div class="p-2 rounded-xl bg-obsidian-900 border border-slate-700 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 peer-checked:text-amber-300 font-bold">
                Tất Cả
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="size_tay" value="S" {{ request('size_tay') === 'S' ? 'checked' : '' }} onchange="this.form.submit()" class="hidden peer">
              <div class="p-2 rounded-xl bg-obsidian-900 border border-slate-700 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 peer-checked:text-amber-300 font-bold">
                Size S
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="size_tay" value="M" {{ request('size_tay') === 'M' ? 'checked' : '' }} onchange="this.form.submit()" class="hidden peer">
              <div class="p-2 rounded-xl bg-obsidian-900 border border-slate-700 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 peer-checked:text-amber-300 font-bold">
                Size M
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="size_tay" value="L" {{ request('size_tay') === 'L' ? 'checked' : '' }} onchange="this.form.submit()" class="hidden peer">
              <div class="p-2 rounded-xl bg-obsidian-900 border border-slate-700 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 peer-checked:text-amber-300 font-bold">
                Size L
              </div>
            </label>
          </div>
        </div>

        <!-- 5. BỘ LỌC DANH MỤC -->
        <div class="luxury-card p-5 rounded-2xl space-y-3">
          <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-white">
            Danh Mục Nhạc Cụ
          </h4>
          <div class="space-y-2 text-xs">
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="danh_muc" value="" {{ !request('danh_muc') ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
              <span>Tất Cả Danh Mục</span>
            </label>
            @foreach($categories as $cat)
              <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
                <input type="radio" name="danh_muc" value="{{ $cat->slug }}" {{ request('danh_muc') === $cat->slug ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
                <span class="truncate">{{ $cat->ten }}</span>
              </label>
            @endforeach
          </div>
        </div>

        <!-- 6. BỘ LỌC THƯƠNG HIỆU -->
        <div class="luxury-card p-5 rounded-2xl space-y-3">
          <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-white">
            Thương Hiệu
          </h4>
          <div class="max-h-48 overflow-y-auto custom-scrollbar space-y-2 text-xs pr-1">
            <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
              <input type="radio" name="thuong_hieu" value="" {{ !request('thuong_hieu') ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
              <span>Tất Cả Hãng</span>
            </label>
            @foreach($brands as $b)
              <label class="flex items-center gap-2.5 cursor-pointer hover:text-white">
                <input type="radio" name="thuong_hieu" value="{{ $b->ten }}" {{ request('thuong_hieu') === $b->ten ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 bg-obsidian-900 border-slate-700">
                <span>{{ $b->ten }}</span>
              </label>
            @endforeach
          </div>
        </div>

      </form>
    </aside>

    <!-- PRODUCT LISTING GRID -->
    <main class="lg:col-span-9 space-y-6">
      
      @if(request('q'))
        <!-- THANH ĐỒNG BỘ TRẠNG THÁI TÌM KIẾM TỪ KHÓA -->
        <div class="luxury-card p-4 rounded-2xl flex flex-wrap items-center justify-between gap-3 border-amber-500/40 bg-amber-500/10 text-xs">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-500 text-obsidian-950 flex items-center justify-center font-bold text-base flex-shrink-0 shadow-md shadow-amber-500/20">
              <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div>
              <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Đang lọc theo từ khóa tìm kiếm:</span>
              <div class="flex items-center gap-2">
                <span class="text-white font-black text-sm">"{{ request('q') }}"</span>
                <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400 font-bold text-[11px]">{{ $products->total() }} sản phẩm khớp</span>
              </div>
            </div>
          </div>
          <a href="{{ request()->fullUrlWithQuery(['q' => null]) }}" class="px-3.5 py-1.5 rounded-full bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/40 text-rose-300 hover:text-white text-xs font-bold transition flex items-center gap-1.5">
            <i class="fa-solid fa-xmark"></i> Xóa từ khóa tìm kiếm
          </a>
        </div>
      @endif

      <!-- Top Sorting & Counter Bar -->
      <div class="luxury-card p-4 rounded-2xl flex flex-wrap items-center justify-between gap-4 text-xs">
        <div class="text-slate-400">
          Hiển thị <strong class="text-white">{{ $products->total() }}</strong> sản phẩm công thái học
        </div>

        <div class="flex items-center gap-3">
          <span class="text-slate-400">Sắp xếp theo:</span>
          <select onchange="location = this.value;" class="bg-obsidian-900 border border-slate-700 rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-amber-500">
            <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" {{ request('sort') === 'newest' ? 'selected' : '' }}>Mới nhất</option>
            <option value="{{ request()->fullUrlWithQuery(['sort' => 'emi_desc']) }}" {{ request('sort') === 'emi_desc' ? 'selected' : '' }}>Điểm EMI Score™ cao nhất</option>
            <option value="{{ request()->fullUrlWithQuery(['sort' => 'gia_asc']) }}" {{ request('sort') === 'gia_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
            <option value="{{ request()->fullUrlWithQuery(['sort' => 'gia_desc']) }}" {{ request('sort') === 'gia_desc' ? 'selected' : '' }}>Giá: Cao đến Thấp</option>
            <option value="{{ request()->fullUrlWithQuery(['sort' => 'danh_gia']) }}" {{ request('sort') === 'danh_gia' ? 'selected' : '' }}>Đánh giá cao nhất</option>
          </select>
        </div>
      </div>

      <!-- Products Grid -->
      @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
          @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-8">
          {{ $products->links() }}
        </div>
      @else
        <div class="luxury-card rounded-3xl p-12 sm:p-16 text-center space-y-4">
          <div class="w-16 h-16 mx-auto rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center text-2xl">
            <i class="fa-solid fa-filter-circle-xmark"></i>
          </div>
          <h3 class="font-heading font-bold text-xl text-white">
            @if(request('q'))
              Không Tìm Thấy Sản Phẩm Khớp Với "{{ request('q') }}"
            @else
              Không Tìm Thấy Sản Phẩm Phù Hợp
            @endif
          </h3>
          <p class="text-xs text-slate-400 max-w-md mx-auto">
            @if(request('q'))
              Không tìm thấy sản phẩm nào có tên hoặc đặc tính công thái học tương ứng với từ khóa này. Hãy thử từ khóa khác như "Strandberg", "Headless", "Ghế rãnh", "Phím quạt", "Bass"...
            @else
              Không có sản phẩm nào khớp với bộ lọc thể trạng hoặc tầm giá hiện tại. Bạn vui lòng bấm nút bên dưới để xem toàn bộ 100 sản phẩm.
            @endif
          </p>
          <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            @if(request('q'))
              <a href="{{ request()->fullUrlWithQuery(['q' => null]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition">
                <i class="fa-solid fa-xmark"></i> Bỏ Lọc Từ Khóa "{{ request('q') }}"
              </a>
            @endif
            <a href="/san-pham" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-white font-bold text-xs transition">
              <i class="fa-solid fa-rotate-left"></i> Xem Toàn Bộ 100 Sản Phẩm
            </a>
          </div>
        </div>
      @endif

    </main>

  </div>
</div>
@endsection
