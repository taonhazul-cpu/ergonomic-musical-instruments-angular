@extends('layouts.app')

@section('title', 'Cẩm Nang Y Sinh & Sức Khỏe Nhạc Công - Shop Nhạc Cụ Công Thái Học')
@section('meta_description', 'Tổng hợp nghiên cứu cơ sinh học, phương pháp phòng ngừa hội chứng ống cổ tay, giải mã cần đàn EndurNeck, phím quạt Fanned-Fret và kỹ thuật setup đàn.')

@section('content')
<!-- BREADCRUMB -->
<div class="border-b border-white/5 bg-obsidian-900/40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="flex items-center gap-2 text-xs text-slate-400">
      <a href="/" class="hover:text-amber-400">Trang chủ</a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-white font-semibold">Cẩm nang y sinh &amp; sức khỏe nhạc công</span>
      @if(request('chuyen_muc'))
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
        <span class="text-amber-400 font-bold uppercase">{{ request('chuyen_muc') }}</span>
      @endif
    </div>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
  
  <!-- PAGE HEADER -->
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-white/10 pb-8">
    <div class="space-y-3 max-w-2xl">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
        <i class="fa-solid fa-book-medical"></i> Thư Viện Kiến Thức Y Sinh Âm Nhạc
      </div>
      <h1 class="font-heading font-black text-3xl sm:text-4xl text-white">
        Cẩm Nang Y Sinh &amp; <span class="gold-gradient-text">Khoa Học Biểu Diễn</span>
      </h1>
      <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
        Phòng ngừa hội chứng chèn ép thần kinh cổ tay (CTS), giải tỏa căng cơ vai gáy và giải mã các phát minh nhạc cụ công thái học thế hệ mới từ các chuyên gia Luthier và bác sĩ cơ xương khớp.
      </p>
    </div>

    <!-- Quick Search in Articles -->
    <form action="/bai-viet" method="GET" class="relative w-full md:w-80">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm kiếm bài viết, triệu chứng..." 
             class="w-full bg-obsidian-950 border border-slate-700 rounded-full py-2.5 pl-10 pr-12 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
      <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-500 text-xs"></i>
      <button type="submit" class="absolute right-1.5 top-1 px-3 py-1.5 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 text-xs font-bold transition">
        Tìm
      </button>
    </form>
  </div>

  <!-- CATEGORY FILTER TABS -->
  <div class="flex flex-wrap items-center gap-2.5">
    <a href="/bai-viet" 
       class="px-4 py-2 rounded-full text-xs font-bold transition {{ !request('chuyen_muc') ? 'bg-amber-500 text-obsidian-950 shadow-md shadow-amber-500/20' : 'bg-obsidian-900 border border-white/10 text-slate-300 hover:border-amber-500/40 hover:text-white' }}">
      Tất Cả Bài Viết
    </a>
    @foreach($categories as $cat)
      <a href="/bai-viet?chuyen_muc={{ $cat->slug }}" 
         class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('chuyen_muc') === $cat->slug ? 'bg-amber-500 text-obsidian-950 shadow-md shadow-amber-500/20' : 'bg-obsidian-900 border border-white/10 text-slate-300 hover:border-amber-500/40 hover:text-white' }}">
        {{ $cat->ten }}
      </a>
    @endforeach
  </div>

  <!-- FEATURED ARTICLE HERO (IF ON PAGE 1 & NO FILTER) -->
  @if($featuredArticle && !request('chuyen_muc') && !request('q') && $articles->currentPage() == 1)
    <div class="luxury-card rounded-3xl p-6 sm:p-8 border-amber-500/30 overflow-hidden relative group">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <a href="/bai-viet/{{ $featuredArticle->slug }}" class="lg:col-span-7 h-72 sm:h-96 rounded-2xl overflow-hidden block bg-obsidian-950 relative">
          <img src="{{ $featuredArticle->hinh ?: 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1000&auto=format&fit=crop' }}" 
               alt="{{ $featuredArticle->tieu_de }}" 
               onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1000&auto=format&fit=crop';"
               class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
          <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-amber-500 text-obsidian-950 font-black text-xs uppercase tracking-wider shadow-lg">
            Bài Viết Nổi Bật
          </span>
        </a>

        <div class="lg:col-span-5 space-y-4">
          <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider flex items-center gap-1.5">
            <i class="fa-solid fa-stethoscope"></i> Nghiên Cứu Y Sinh Học Âm Nhạc
          </span>
          <h2 class="font-heading font-black text-2xl sm:text-3xl text-white group-hover:text-amber-400 transition leading-snug">
            <a href="/bai-viet/{{ $featuredArticle->slug }}">{{ $featuredArticle->tieu_de }}</a>
          </h2>
          <p class="text-xs sm:text-sm text-slate-300 line-clamp-3 leading-relaxed">
            {{ $featuredArticle->mo_ta_ngan }}
          </p>
          <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
            <span><i class="fa-regular fa-clock mr-1"></i> 6 phút đọc chuyên sâu</span>
            <a href="/bai-viet/{{ $featuredArticle->slug }}" class="px-5 py-2.5 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold transition flex items-center gap-1.5">
              <span>Đọc Toàn Văn</span>
              <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  @endif

  <!-- ARTICLES GRID -->
  @if($articles->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach($articles as $art)
        <article class="luxury-card rounded-3xl overflow-hidden group flex flex-col justify-between border border-white/10 hover:border-amber-500/40 transition">
          <div>
            <a href="/bai-viet/{{ $art->slug }}" class="block h-52 overflow-hidden bg-obsidian-950 relative">
              <img src="{{ $art->hinh ?: 'https://images.unsplash.com/photo-1525201548942-d8732f6617a0?q=80&w=800&auto=format&fit=crop' }}" 
                   alt="{{ $art->tieu_de }}" 
                   onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1525201548942-d8732f6617a0?q=80&w=800&auto=format&fit=crop';"
                   class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
              <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-obsidian-950/80 backdrop-blur-md text-[10px] text-amber-400 font-bold border border-white/10">
                {{ $art->category->ten ?? 'Y Sinh Nhạc Công' }}
              </span>
            </a>

            <div class="p-6 space-y-2.5">
              <h3 class="font-heading font-bold text-base text-white group-hover:text-amber-400 transition line-clamp-2 leading-snug">
                <a href="/bai-viet/{{ $art->slug }}">{{ $art->tieu_de }}</a>
              </h3>
              <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">
                {{ $art->mo_ta_ngan }}
              </p>
            </div>
          </div>

          <div class="px-6 pb-6 pt-3 border-t border-white/5 flex items-center justify-between text-xs text-slate-400">
            <span><i class="fa-regular fa-calendar mr-1"></i> {{ $art->created_at ? $art->created_at->format('d/m/Y') : '2026' }}</span>
            <a href="/bai-viet/{{ $art->slug }}" class="text-amber-400 font-bold hover:underline flex items-center gap-1">
              Đọc tiếp <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </a>
          </div>
        </article>
      @endforeach
    </div>

    <!-- PAGINATION -->
    <div class="pt-8 flex justify-center">
      {{ $articles->links() }}
    </div>
  @else
    <div class="luxury-card rounded-3xl p-12 text-center space-y-4">
      <i class="fa-solid fa-file-circle-question text-4xl text-slate-500"></i>
      <h3 class="text-lg font-bold text-white">Không tìm thấy bài viết nào phù hợp</h3>
      <p class="text-xs text-slate-400">Vui lòng thử tìm kiếm với từ khóa khác hoặc quay lại danh mục đầy đủ.</p>
      <a href="/bai-viet" class="inline-block px-6 py-2.5 rounded-full bg-amber-500 text-obsidian-950 font-bold text-xs">
        Xem Tất Cả Bài Viết
      </a>
    </div>
  @endif

  <!-- FIT FINDER CALLOUT BANNER -->
  <div class="luxury-card p-8 sm:p-10 rounded-3xl border-emerald-500/30 flex flex-col md:flex-row items-center justify-between gap-6">
    <div class="space-y-2 text-center md:text-left">
      <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold uppercase tracking-wider">
        Kiểm Tra Thể Trạng Miễn Phí
      </span>
      <h3 class="font-heading font-black text-xl sm:text-2xl text-white">
        Bạn Thường Xuyên Bị Đau Mỏi Cổ Tay Khi Chơi Đàn?
      </h3>
      <p class="text-xs text-slate-300 max-w-xl">
        Hãy trả lời 4 câu hỏi trắc nghiệm thể trạng để hệ thống trí tuệ nhân tạo EMI Fit Finder đề xuất dòng cần đàn và cỡ tay tương thích nhất.
      </p>
    </div>
    <div class="flex-shrink-0">
      <a href="/#fit-finder" class="px-7 py-3.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-obsidian-950 font-black text-xs uppercase tracking-wider shadow-lg shadow-emerald-500/25 transition inline-flex items-center gap-2">
        <i class="fa-solid fa-stethoscope"></i>
        <span>Chuẩn Đoán Ngay</span>
      </a>
    </div>
  </div>

</div>
@endsection
