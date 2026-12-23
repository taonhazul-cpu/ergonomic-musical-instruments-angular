@extends('layouts.app')

@section('title', $article->tieu_de . ' - Shop Nhạc Cụ Công Thái Học')
@section('meta_description', Str::limit(strip_tags($article->mo_ta_ngan ?: $article->noi_dung), 160))

@section('content')
<!-- BREADCRUMB -->
<div class="border-b border-white/5 bg-obsidian-900/40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="flex items-center gap-2 text-xs text-slate-400">
      <a href="/" class="hover:text-amber-400">Trang chủ</a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <a href="/bai-viet" class="hover:text-amber-400">Cẩm nang y sinh</a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-white font-semibold truncate max-w-sm sm:max-w-md">{{ $article->tieu_de }}</span>
    </div>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
    
    <!-- LEFT: MAIN ARTICLE CONTENT (8 cols) -->
    <main class="lg:col-span-8 space-y-8">
      
      <!-- Article Header -->
      <div class="space-y-4">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
          <i class="fa-solid fa-stethoscope"></i>
          <span>{{ $article->category->ten ?? 'Y Sinh & Sức Khỏe Nhạc Công' }}</span>
        </div>

        <h1 class="font-heading font-black text-2xl sm:text-4xl lg:text-5xl text-white leading-tight">
          {{ $article->tieu_de }}
        </h1>

        <div class="flex flex-wrap items-center gap-4 sm:gap-6 text-xs text-slate-400 pt-2 border-b border-white/10 pb-4">
          <span class="flex items-center gap-1.5 text-slate-300">
            <i class="fa-solid fa-user-doctor text-amber-500"></i> Hội Đồng Luthier &amp; Y Sinh EMI
          </span>
          <span class="flex items-center gap-1.5">
            <i class="fa-regular fa-calendar text-slate-500"></i> {{ $article->created_at ? $article->created_at->format('d/m/Y') : '2026' }}
          </span>
          <span class="flex items-center gap-1.5">
            <i class="fa-regular fa-clock text-slate-500"></i> 5 phút đọc
          </span>
        </div>
      </div>

      <!-- Featured Image Card -->
      <div class="luxury-card rounded-3xl p-3 border-white/10 overflow-hidden shadow-2xl">
        <img src="{{ $article->hinh ?: 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1200&auto=format&fit=crop' }}" 
             alt="{{ $article->tieu_de }}" 
             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1200&auto=format&fit=crop';"
             class="w-full h-80 sm:h-[440px] object-cover rounded-2xl">
      </div>

      <!-- Short lead / excerpt -->
      @if($article->mo_ta_ngan)
        <div class="p-6 rounded-2xl bg-amber-500/10 border-l-4 border-amber-500 text-slate-200 text-sm sm:text-base leading-relaxed font-medium">
          {{ $article->mo_ta_ngan }}
        </div>
      @endif

      <!-- Full Body Content -->
      <article class="luxury-card rounded-3xl p-6 sm:p-10 border-white/10 text-slate-300 text-sm sm:text-base leading-relaxed space-y-6">
        <div class="prose prose-invert max-w-none space-y-4">
          {!! $article->noi_dung !!}
        </div>

        <!-- Biomechanical Medical Alert Callout -->
        <div class="p-6 rounded-2xl bg-obsidian-950 border border-emerald-500/30 space-y-2 mt-8">
          <div class="flex items-center gap-2 text-emerald-400 font-bold text-sm">
            <i class="fa-solid fa-shield-heart text-base"></i>
            <span>Lời Khuyên Chuyên Gia Sinh Học Âm Nhạc</span>
          </div>
          <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Nếu bạn cảm thấy tê bì ngón tay hoặc mỏi cơ vai liên tục trên 30 phút luyện tập, đừng ép bản thân chịu đựng. Hãy điều chỉnh tư thế ngồi, nâng cao cần đàn góc 45 độ, hoặc ghé Showroom EMI Store để kỹ thuật viên đo đạc lực bấm và căn chỉnh Action phím riêng cho thể trạng của bạn.
          </p>
        </div>

        <!-- Share & Action Tags -->
        <div class="pt-6 border-t border-white/10 flex flex-wrap items-center justify-between gap-4 text-xs">
          <div class="flex items-center gap-2">
            <span class="text-slate-400">Từ khóa:</span>
            <span class="px-2.5 py-1 rounded-md bg-white/5 text-slate-300">Công thái học</span>
            <span class="px-2.5 py-1 rounded-md bg-white/5 text-slate-300">EndurNeck</span>
            <span class="px-2.5 py-1 rounded-md bg-white/5 text-slate-300">Fanned-Fret</span>
            <span class="px-2.5 py-1 rounded-md bg-white/5 text-slate-300">PRMDs</span>
          </div>
          <a href="/bai-viet" class="text-amber-400 font-bold hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Quay lại danh mục bài viết
          </a>
        </div>
      </article>

      <!-- RELATED ARTICLES -->
      @if(isset($relatedArticles) && $relatedArticles->count() > 0)
        <div class="space-y-6 pt-6">
          <h3 class="font-heading font-black text-xl text-white flex items-center gap-2">
            <i class="fa-solid fa-book-open text-amber-500"></i>
            <span>Bài Viết Cùng Chuyên Mục</span>
          </h3>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            @foreach($relatedArticles as $rel)
              <a href="/bai-viet/{{ $rel->slug }}" class="luxury-card rounded-2xl overflow-hidden group block border border-white/10 hover:border-amber-500/40 transition">
                <div class="h-32 bg-obsidian-950 overflow-hidden">
                  <img src="{{ $rel->hinh ?: 'https://images.unsplash.com/photo-1525201548942-d8732f6617a0?q=80&w=500&auto=format&fit=crop' }}" 
                       alt="{{ $rel->tieu_de }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-4 space-y-1.5">
                  <h4 class="font-heading font-bold text-xs text-white group-hover:text-amber-400 transition line-clamp-2 leading-snug">
                    {{ $rel->tieu_de }}
                  </h4>
                  <div class="text-[10px] text-slate-400 flex items-center gap-1">
                    <i class="fa-regular fa-clock"></i> 4 phút đọc
                  </div>
                </div>
              </a>
            @endforeach
          </div>
        </div>
      @endif

    </main>

    <!-- RIGHT: SIDEBAR (4 cols) -->
    <aside class="lg:col-span-4 space-y-6">
      
      <!-- Quick Fit Finder Card -->
      <div class="luxury-card rounded-3xl p-6 sm:p-8 border-amber-500/30 space-y-4 text-center">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-2xl">
          <i class="fa-solid fa-stethoscope"></i>
        </div>
        <h3 class="font-heading font-black text-lg text-white">EMI Fit Finder™</h3>
        <p class="text-xs text-slate-300 leading-relaxed">
          Đang bị đau mỏi cổ tay hoặc vai gáy? Chuẩn đoán thể trạng trong 60 giây để nhận gợi ý đàn và profile cần phù hợp nhất.
        </p>
        <a href="/#fit-finder" class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-black text-xs uppercase tracking-wider shadow-lg shadow-amber-500/20 transition block">
          Bắt Đầu Chuẩn Đoán
        </a>
      </div>

      <!-- Hand Size Consultation Card -->
      <div class="luxury-card rounded-3xl p-6 border-white/10 space-y-4">
        <h4 class="font-heading font-bold text-sm text-white uppercase tracking-wider flex items-center gap-2 border-b border-white/10 pb-3">
          <i class="fa-solid fa-hand text-amber-500"></i> Setup Theo Cỡ Tay S / M / L
        </h4>
        <div class="space-y-3 text-xs text-slate-300">
          <div class="p-3 rounded-xl bg-obsidian-950 border border-white/5 space-y-1">
            <strong class="text-emerald-400 block font-heading">Size S (&lt; 17cm)</strong>
            <p class="text-slate-400 text-[11px]">Bản phím Nut 40-41.5mm, Action cực thấp 1.2mm giảm đau ngón.</p>
          </div>
          <div class="p-3 rounded-xl bg-obsidian-950 border border-white/5 space-y-1">
            <strong class="text-amber-400 block font-heading">Size M (17 - 19.5cm)</strong>
            <p class="text-slate-400 text-[11px]">Tiêu chuẩn Headless 6 &amp; 7 dây, cân bằng hoàn hảo tốc độ và độ bám.</p>
          </div>
          <div class="p-3 rounded-xl bg-obsidian-950 border border-white/5 space-y-1">
            <strong class="text-purple-400 block font-heading">Size L (&gt; 19.5cm)</strong>
            <p class="text-slate-400 text-[11px]">Cần EndurNeck bản rộng và Bass Fanned-Fret đa tỉ lệ mở rộng tầm với.</p>
          </div>
        </div>
        <a href="/lien-he" class="text-xs text-amber-400 font-bold hover:underline block text-center pt-2">
          Đặt hẹn đo ni tay trực tiếp tại Lab &gt;
        </a>
      </div>

      <!-- Hotlines & Support -->
      <div class="luxury-card rounded-3xl p-6 border-white/10 space-y-3">
        <h4 class="font-heading font-bold text-sm text-white flex items-center gap-2">
          <i class="fa-solid fa-headset text-amber-500"></i>
          <span>Tư Vấn Kỹ Thuật Trực Tiếp</span>
        </h4>
        <p class="text-xs text-slate-400">
          Đội ngũ nghệ nhân Luthier sẵn sàng giải đáp mọi thắc mắc về kỹ thuật bấm đàn và bảo vệ gân tay.
        </p>
        <div class="pt-2">
          <a href="tel:19006868" class="text-amber-400 font-mono font-bold text-lg hover:underline block">
            1900 6868
          </a>
          <span class="text-[10px] text-slate-500">8:00 - 21:00 (Hàng ngày)</span>
        </div>
      </div>

    </aside>

  </div>
</div>
@endsection
