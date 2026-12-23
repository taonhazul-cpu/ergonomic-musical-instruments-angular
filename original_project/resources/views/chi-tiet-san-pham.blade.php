@extends('layouts.app')

@section('title', $product->ten . ' - Shop Nhạc Cụ Công Thái Học')
@section('meta_description', $product->loi_ich_co_xuong_khop ?: $product->mo_ta)

@section('content')
<!-- BREADCRUMB BAR -->
<div class="border-b border-white/5 bg-obsidian-900/40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
    <nav class="flex items-center flex-wrap gap-2 text-xs text-slate-400 font-sans" aria-label="Breadcrumb">
      <a href="/" class="hover:text-amber-400 transition flex items-center gap-1.5">
        <i class="fa-solid fa-house text-[10px]"></i>
        <span>Trang chủ</span>
      </a>
      <i class="fa-solid fa-chevron-right text-[8px] text-slate-600"></i>
      <a href="/san-pham" class="hover:text-amber-400 transition">Nhạc cụ công thái học</a>
      @if($product->danh_muc)
        <i class="fa-solid fa-chevron-right text-[8px] text-slate-600"></i>
        <a href="/san-pham?danh_muc={{ $product->slug_danh_muc }}" class="hover:text-amber-400 transition">{{ $product->danh_muc }}</a>
      @endif
      <i class="fa-solid fa-chevron-right text-[8px] text-slate-600"></i>
      <span class="text-white font-semibold truncate max-w-xs sm:max-w-md">{{ $product->ten }}</span>
    </nav>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
    
    <!-- LEFT: PRODUCT GALLERY & TRUST SEALS (5 cols) -->
    <div class="lg:col-span-5 space-y-6">
      
      <!-- Main Image Card -->
      <div class="luxury-card rounded-3xl p-6 border border-white/10 relative overflow-hidden group">
        <!-- Badges -->
        <div class="absolute top-5 left-5 z-10 flex flex-col gap-2">
          @if($product->phan_khuc_gia === 'entry')
            <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-xs font-black uppercase">
              Phổ Thông &lt; 5M
            </span>
          @elseif($product->phan_khuc_gia === 'mid')
            <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 text-xs font-black uppercase">
              Tầm Trung 5-25M
            </span>
          @else
            <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-400 border border-purple-500/30 text-xs font-black uppercase">
              Flagship &gt; 25M
            </span>
          @endif

          <span class="px-3 py-1 rounded-full bg-black/70 backdrop-blur-md text-amber-300 border border-amber-500/40 text-xs font-black flex items-center gap-1.5">
            <i class="fa-solid fa-dna text-amber-400"></i> EMI {{ $product->diem_emi }}/100
          </span>
        </div>

        <div class="h-96 rounded-2xl overflow-hidden bg-obsidian-950 flex items-center justify-center">
          <img src="{{ $product->hinh_anh }}" alt="{{ $product->ten }}" 
               class="w-full h-full object-contain object-center group-hover:scale-105 transition duration-500">
        </div>

        <!-- Sweetwater 55-Point Inspection Stamp -->
        <div class="mt-4 p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-between text-xs">
          <div class="flex items-center gap-2 text-amber-400 font-bold">
            <i class="fa-solid fa-certificate text-amber-500 text-sm"></i>
            <span>Sweetwater 55-Point Inspected</span>
          </div>
          <span class="text-slate-400">QC55 Ready-to-Play</span>
        </div>
      </div>

      <!-- Trust Pillars Box -->
      <div class="luxury-card rounded-2xl p-5 space-y-3 text-xs text-slate-300">
        <div class="flex items-center gap-3">
          <i class="fa-solid fa-shield-halved text-emerald-400 text-base"></i>
          <div>
            <strong class="text-white">Bảo Hành 3 Năm Thomann:</strong> Cam kết đổi mới linh kiện chính hãng.
          </div>
        </div>
        <div class="flex items-center gap-3">
          <i class="fa-solid fa-rotate-left text-amber-400 text-base"></i>
          <div>
            <strong class="text-white">30 Ngày Dùng Thử:</strong> Đổi trả không cần lý do nếu cảm thấy không hợp tư thế tay.
          </div>
        </div>
        <div class="flex items-center gap-3">
          <i class="fa-solid fa-box text-sky-400 text-base"></i>
          <div>
            <strong class="text-white">Cân Bằng Ẩm 24H:</strong> Nhạc cụ được tinh chỉnh trong phòng vi khí hậu trước khi ship.
          </div>
        </div>
      </div>

    </div>

    <!-- RIGHT: PRODUCT DETAILS & PERSONALIZED SETUP (7 cols) -->
    <div class="lg:col-span-7 space-y-8">
      
      <!-- Title & Ratings -->
      <div class="space-y-2">
        <div class="text-xs text-amber-400 font-bold uppercase tracking-widest flex items-center gap-2">
          <span>{{ $product->thuong_hieu }}</span>
          <span class="text-slate-700">•</span>
          <span>{{ $product->danh_muc }}</span>
        </div>
        <h1 class="font-heading font-black text-2xl sm:text-3xl text-white leading-tight">
          {{ $product->ten }}
        </h1>
        
        <div class="flex items-center gap-4 text-xs pt-1">
          <div class="flex items-center gap-1 text-amber-400">
            @for($i = 1; $i <= 5; $i++)
              <i class="fa-solid fa-star text-[11px]"></i>
            @endfor
            <span class="text-white font-bold ml-1">{{ $product->danh_gia }}</span>
          </div>
          <span class="text-slate-500">|</span>
          <span class="text-slate-400">{{ $product->luot_danh_gia }} đánh giá từ nhạc công</span>
          <span class="text-slate-500">|</span>
          <span class="text-emerald-400 font-bold"><i class="fa-solid fa-circle-check text-[10px] mr-1"></i> Còn Hàng Trong Kho</span>
        </div>
      </div>

      <!-- Pricing Box -->
      <div class="luxury-card p-6 rounded-2xl flex flex-wrap items-center justify-between gap-4 border-amber-500/30">
        <div>
          <span class="text-xs text-slate-400 block mb-1">Giá Ưu Đãi Trực Tiếp:</span>
          <div class="text-3xl sm:text-4xl font-black text-amber-400 font-heading">
            {{ $product->formatted_price }}
          </div>
          @if($product->formatted_old_price)
            <div class="text-xs text-slate-400 line-through mt-1">
              Giá gốc: {{ $product->formatted_old_price }} (Tiết kiệm {{ $product->giam_gia }})
            </div>
          @endif
        </div>

        <div class="text-right text-xs text-slate-400">
          <div class="text-emerald-400 font-bold mb-1">
            <i class="fa-solid fa-truck-fast mr-1"></i> Miễn Phí Vận Chuyển Hỏa Tốc
          </div>
          <div>Hỗ trợ trả góp 0% chỉ từ <strong class="text-white">{{ number_format($product->gia / 12, 0, ',', '.') }} ₫/tháng</strong></div>
        </div>
      </div>

      <!-- BIOMECHANICAL & ERGONOMIC ANALYSIS CARD (LỐI ĐI MỚI) -->
      <div class="luxury-card p-6 rounded-2xl border-emerald-500/30 space-y-4">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
          <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
            <i class="fa-solid fa-heart-pulse text-emerald-400"></i>
            <span>Đánh Giá Cơ Sinh Học & Lợi Ích Khớp</span>
          </h3>
          <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-black">
            EMI Score: {{ $product->diem_emi }}/100
          </span>
        </div>

        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
          {{ $product->loi_ich_co_xuong_khop ?: $product->mo_ta }}
        </p>

        @if($product->thong_so_cong_thai_hoc)
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">
            @foreach($product->thong_so_cong_thai_hoc as $specKey => $specVal)
              <div class="p-3 rounded-xl bg-obsidian-950/80 border border-white/5 text-xs">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $specKey }}</span>
                <strong class="text-amber-300">{{ $specVal }}</strong>
              </div>
            @endforeach
          </div>
        @endif
      </div>

      <!-- PERSONALIZED LUTHIER SETUP FORM -->
      <form action="/gio-hang/them/{{ $product->id }}" method="POST" class="space-y-6">
        @csrf

        <!-- Hand Size Selection for Luthier Tuning -->
        <div class="luxury-card p-5 rounded-2xl space-y-3">
          <label class="block font-heading font-bold text-xs uppercase tracking-wider text-white flex items-center justify-between">
            <span>1. Chọn Kích Cỡ Bàn Tay Để Luthier Setup Riêng (Miễn Phí):</span>
            <span class="text-[11px] text-amber-400 font-normal underline cursor-pointer">Hướng dẫn đo tay</span>
          </label>
          <div class="grid grid-cols-3 gap-3">
            <label class="cursor-pointer">
              <input type="radio" name="hand_size" value="S" class="hidden peer" {{ $product->kich_co_tay_de_xuat === 'S' ? 'checked' : '' }}>
              <div class="p-3 rounded-xl bg-obsidian-950 border border-slate-700 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 text-center transition">
                <strong class="block text-white text-xs font-bold peer-checked:text-amber-300">Size S (&lt; 17cm)</strong>
                <span class="text-[10px] text-slate-400">Action cực thấp 1.1mm</span>
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="hand_size" value="M" checked class="hidden peer">
              <div class="p-3 rounded-xl bg-obsidian-950 border border-slate-700 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 text-center transition">
                <strong class="block text-white text-xs font-bold peer-checked:text-amber-300">Size M (17 - 19cm)</strong>
                <span class="text-[10px] text-slate-400">Action chuẩn 1.4mm</span>
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="hand_size" value="L" class="hidden peer" {{ $product->kich_co_tay_de_xuat === 'L' ? 'checked' : '' }}>
              <div class="p-3 rounded-xl bg-obsidian-950 border border-slate-700 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 text-center transition">
                <strong class="block text-white text-xs font-bold peer-checked:text-amber-300">Size L (&gt; 19cm)</strong>
                <span class="text-[10px] text-slate-400">Action đầm tay 1.6mm</span>
              </div>
            </label>
          </div>
        </div>

        <!-- Quantity & Add to Cart CTA -->
        <div class="flex items-center gap-4">
          <div class="w-28 flex items-center bg-obsidian-950 border border-slate-700 rounded-2xl overflow-hidden p-1">
            <button type="button" onclick="const q = document.getElementById('qty'); if(q.value > 1) q.value--;" class="w-8 h-10 flex items-center justify-center text-slate-400 hover:text-white font-bold">-</button>
            <input type="number" id="qty" name="quantity" value="1" min="1" max="10" class="w-10 bg-transparent text-center text-white font-bold text-sm focus:outline-none">
            <button type="button" onclick="const q = document.getElementById('qty'); q.value++;" class="w-8 h-10 flex items-center justify-center text-slate-400 hover:text-white font-bold">+</button>
          </div>

          <button type="submit" class="flex-1 py-4 px-8 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-black text-sm tracking-wider shadow-xl shadow-amber-500/25 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
            <i class="fa-solid fa-cart-shopping text-base"></i>
            <span>ĐẶT HÀNG &amp; YÊU CẦU SETUP CỠ TAY</span>
          </button>
        </div>
      </form>

      <!-- Technical Specifications Table -->
      @if($product->thong_so_ky_thuat)
        <div class="luxury-card rounded-2xl p-6 space-y-4">
          <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
            <i class="fa-solid fa-list-check text-amber-500"></i>
            <span>Thông Số Kỹ Thuật Chi Tiết</span>
          </h3>
          <div class="divide-y divide-white/5 text-xs">
            @foreach($product->thong_so_ky_thuat as $tKey => $tVal)
              <div class="py-2.5 flex justify-between gap-4">
                <span class="text-slate-400">{{ $tKey }}</span>
                <strong class="text-white text-right">{{ $tVal }}</strong>
              </div>
            @endforeach
          </div>
        </div>
      @endif

    </div>

  </div>

  <!-- RELATED PRODUCTS -->
  @if($relatedProducts->count() > 0)
    <section class="mt-20 pt-12 border-t border-white/10 space-y-8">
      <div class="flex items-center justify-between">
        <h2 class="font-heading font-black text-2xl text-white">
          Nhạc Cụ Cùng Danh Mục Công Thái Học
        </h2>
        <a href="/san-pham?danh_muc={{ $product->slug_danh_muc }}" class="text-xs text-amber-400 font-bold hover:underline">
          Xem thêm &gt;
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($relatedProducts as $rel)
          @include('partials.product-card', ['product' => $rel])
        @endforeach
      </div>
    </section>
  @endif

</div>
@endsection