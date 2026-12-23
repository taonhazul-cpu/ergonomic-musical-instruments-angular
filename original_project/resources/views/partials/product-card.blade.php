<div class="luxury-card rounded-3xl p-5 flex flex-col justify-between group relative overflow-hidden border border-white/10 hover:border-amber-500/40 transition duration-300">
  
  <div>
    <!-- Top Badges -->
    <div class="flex items-center justify-between gap-2 mb-3">
      <!-- Tier Badge -->
      @if($product->phan_khuc_gia === 'entry')
        <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[10px] font-bold uppercase tracking-wider">
          Phổ Thông &lt; 5M
        </span>
      @elseif($product->phan_khuc_gia === 'mid')
        <span class="px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-400 text-[10px] font-bold uppercase tracking-wider">
          Tầm Trung 5-25M
        </span>
      @else
        <span class="px-2.5 py-1 rounded-full bg-purple-500/15 border border-purple-500/30 text-purple-400 text-[10px] font-bold uppercase tracking-wider">
          Flagship &gt; 25M
        </span>
      @endif

      <!-- EMI Score Badge -->
      <div class="flex items-center gap-1 px-2.5 py-1 rounded-full bg-black/50 border border-amber-500/40 text-[10px] font-black text-amber-300" title="Chỉ số công thái học cơ sinh học">
        <i class="fa-solid fa-dna text-amber-400 text-[9px]"></i>
        <span>EMI {{ $product->diem_emi }}/100</span>
      </div>
    </div>

    <!-- Product Image with Zoom -->
    <a href="/san-pham/{{ $product->slug }}" class="block relative h-48 rounded-2xl overflow-hidden bg-obsidian-950 mb-4 group/img">
      <img src="{{ $product->hinh_anh }}" alt="{{ $product->ten }}" 
           class="w-full h-full object-cover object-center group-hover/img:scale-110 transition duration-500">
      
      <!-- Hand Size Tag -->
      @if($product->kich_co_tay_de_xuat)
        <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md bg-black/70 backdrop-blur-sm text-[10px] text-slate-300 font-medium">
          <i class="fa-solid fa-hand text-[9px] mr-1 text-amber-400"></i> Tay: {{ $product->kich_co_tay_de_xuat }}
        </span>
      @endif

      <!-- Brand -->
      <span class="absolute top-2 right-2 px-2 py-0.5 rounded-md bg-obsidian-900/80 backdrop-blur-sm text-[10px] text-amber-400 font-bold">
        {{ $product->thuong_hieu }}
      </span>
    </a>

    <!-- Category & Name -->
    <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider mb-1">
      {{ $product->danh_muc }}
    </div>
    <h3 class="font-heading font-bold text-sm text-white group-hover:text-amber-400 transition line-clamp-2 mb-2">
      <a href="/san-pham/{{ $product->slug }}">{{ $product->ten }}</a>
    </h3>

    <!-- Biomechanical benefit snippet -->
    <p class="text-[11px] text-slate-400 line-clamp-2 leading-relaxed mb-3">
      {{ $product->loi_ich_co_xuong_khop ?: $product->mo_ta }}
    </p>
  </div>

  <!-- Bottom Price & Actions -->
  <div class="pt-3 border-t border-white/10 space-y-3">
    <div class="flex items-baseline justify-between">
      <div>
        <div class="text-base font-extrabold text-amber-400 font-heading">
          {{ $product->formatted_price }}
        </div>
        @if($product->formatted_old_price)
          <div class="text-[11px] text-slate-400 line-through">
            {{ $product->formatted_old_price }}
          </div>
        @endif
      </div>

      <!-- Warranty Badge -->
      <div class="text-[10px] text-emerald-400 flex items-center gap-1 font-semibold">
        <i class="fa-solid fa-shield-check"></i> 3 Năm BH
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="grid grid-cols-2 gap-2">
      <a href="/san-pham/{{ $product->slug }}" class="py-2 px-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-xs text-center transition">
        Chi Tiết
      </a>

      <form action="/gio-hang/them/{{ $product->id }}" method="POST">
        @csrf
        <button type="submit" class="w-full py-2 px-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-black text-xs text-center transition flex items-center justify-center gap-1 shadow-md shadow-amber-500/20">
          <i class="fa-solid fa-cart-plus text-[11px]"></i> Thêm
        </button>
      </form>
    </div>
  </div>

</div>
