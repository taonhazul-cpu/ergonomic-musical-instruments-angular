@extends('layouts.app')

@section('title', 'Về Chúng Tôi - Sứ Mệnh Nhạc Cụ Công Thái Học - Shop Nhạc Cụ Công Thái Học')
@section('meta_description', 'Khám phá hành trình tiên phong phân phối nhạc cụ công thái học bảo vệ cơ xương khớp cho nhạc công tại Việt Nam: Strandberg, Dingwall, Ahead Spinal-G, quy trình kiểm định 5 bước chuẩn QC55.')

@section('content')
<!-- BREADCRUMB -->
<div class="border-b border-white/5 bg-obsidian-900/40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="flex items-center gap-2 text-xs text-slate-400">
      <a href="/" class="hover:text-amber-400">Trang chủ</a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-white font-semibold">Giới thiệu hệ sinh thái EMI</span>
    </div>
  </div>
</div>

<!-- HERO BANNER -->
<section class="relative bg-gradient-to-b from-obsidian-950 via-obsidian-900 to-obsidian-850 py-20 overflow-hidden border-b border-white/5">
  <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[700px] h-[350px] bg-amber-500/10 blur-[120px] rounded-full pointer-events-none"></div>
  <div class="absolute top-1/2 -right-40 w-[450px] h-[450px] bg-emerald-500/5 blur-[120px] rounded-full pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-6">
    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-xs font-semibold text-amber-400">
      <i class="fa-solid fa-dna text-amber-500"></i>
      <span>Khởi Nguồn Từ Đam Mê &amp; Y Học Thể Thao Âm Nhạc</span>
    </div>

    <h1 class="font-heading font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-tight max-w-4xl mx-auto">
      Sứ Mệnh Giải Cứu Đôi Tay &amp; <br>
      <span class="gold-gradient-text">Cột Sống Cho Nhạc Công Việt</span>
    </h1>

    <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-3xl mx-auto">
      Shop Nhạc Cụ Công Thái Học (EMI Store) là hệ thống thương mại điện tử chuyên biệt tiên phong tại Việt Nam nghiên cứu, phân phối các dòng nhạc cụ tối ưu cơ sinh học: cần đàn bất đối xứng <strong class="text-white">Strandberg EndurNeck™</strong>, phím quạt đa tỉ lệ <strong class="text-white">Dingwall Fanned-Fret</strong>, ghế đỡ rãnh cột sống <strong class="text-white">Ahead Spinal-G</strong>, cùng quy trình kiểm định 5 bước tiêu chuẩn QC55.
    </p>

    <!-- Key Metrics Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto pt-8 border-t border-white/10 text-center">
      <div class="luxury-card p-5 rounded-2xl">
        <div class="font-heading font-black text-3xl text-white">100+</div>
        <div class="text-xs text-slate-400 mt-1">Nhạc Cụ & Phụ Kiện EMI</div>
      </div>
      <div class="luxury-card p-5 rounded-2xl">
        <div class="font-heading font-black text-3xl text-amber-400">5 Bước</div>
        <div class="text-xs text-slate-400 mt-1">Quy Trình Kiểm Định QC55</div>
      </div>
      <div class="luxury-card p-5 rounded-2xl">
        <div class="font-heading font-black text-3xl text-emerald-400">99/100</div>
        <div class="text-xs text-slate-400 mt-1">Điểm EMI Score™ Đạt Đỉnh</div>
      </div>
      <div class="luxury-card p-5 rounded-2xl">
        <div class="font-heading font-black text-3xl text-sky-400">100%</div>
        <div class="text-xs text-slate-400 mt-1">Setup Cá Nhân Hóa Cỡ Tay</div>
      </div>
    </div>
  </div>
</section>

<!-- THE PROBLEM & OUR SOLUTION -->
<section class="py-20 bg-obsidian-900 border-b border-white/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div class="space-y-6">
        <div class="inline-flex items-center gap-2 text-xs font-bold text-rose-400 uppercase tracking-wider">
          <i class="fa-solid fa-triangle-exclamation"></i> Thách thức thực tế
        </div>
        <h2 class="font-heading font-black text-2xl sm:text-4xl text-white leading-snug">
          Hơn 70% Nhạc Công Chuyên Nghiệp Bị Tổn Thương Cơ Xương Khớp (PRMDs)
        </h2>
        <p class="text-slate-300 text-sm leading-relaxed">
          Đàn guitar nặng 5kg đeo lệch một bên vai, cần đàn hình chữ C truyền thống ép ngón tay cái uốn gập bất tự nhiên, ghế ngồi cứng nén chặt vào xương cụt... Nhiều nghệ sĩ đã phải bỏ dở sự nghiệp vì hội chứng ống cổ tay (CTS), viêm bao gân và thoái hóa đốt sống cổ.
        </p>
        <p class="text-slate-300 text-sm leading-relaxed">
          Nhận ra lỗ hổng lớn này trong cộng đồng âm nhạc, <strong class="text-amber-400">Shop Nhạc Cụ Công Thái Học</strong> ra đời như giải pháp y sinh học toàn diện. Chúng tôi không chỉ bán nhạc cụ, mà cung cấp một phương pháp biểu diễn bền bỉ, giúp bạn thăng hoa với đam mê mà không phải đánh đổi sức khỏe cơ thể.
        </p>
        <div class="flex items-center gap-4 pt-2">
          <a href="/san-pham" class="px-6 py-3 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition flex items-center gap-2">
            <span>Khám Phá Hệ Sinh Thái</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
          </a>
          <a href="/thu-cu-doi-moi" class="px-6 py-3 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-xs transition">
            Đổi Đàn Cũ Nặng Lấy Đàn EMI
          </a>
        </div>
      </div>

      <div class="relative">
        <div class="luxury-card rounded-3xl p-3 border-amber-500/20 overflow-hidden shadow-2xl">
          <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1000&auto=format&fit=crop" 
               alt="Phòng thí nghiệm nhạc cụ công thái học" class="rounded-2xl w-full h-[420px] object-cover">
        </div>
        <div class="absolute -bottom-6 -left-6 luxury-card p-5 rounded-2xl border-emerald-500/30 shadow-xl hidden sm:block max-w-xs">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-lg font-bold">
              <i class="fa-solid fa-shield-heart"></i>
            </div>
            <div>
              <div class="text-white font-bold text-xs">Giảm 60% Áp Lực Gân</div>
              <div class="text-slate-400 text-[10px]">Đo kiểm sinh học lâm sàng</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3 TRỤ CỘT CAM KẾT CHẤT LƯỢNG -->
<section class="py-20 bg-obsidian-950 border-b border-white/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    <div class="text-center max-w-2xl mx-auto space-y-3">
      <span class="px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
        Triết Lý Vận Hành
      </span>
      <h2 class="font-heading font-black text-3xl sm:text-4xl text-white">
        3 Trụ Cột Đột Phá Tại <span class="gold-gradient-text">EMI Store</span>
      </h2>
      <p class="text-slate-400 text-xs sm:text-sm">
        Mỗi trải nghiệm của khách hàng đều được xây dựng dựa trên sự chuẩn xác về y học và tay nghề thủ công của các bậc thầy chế tác.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <!-- Pillar 1 -->
      <div class="luxury-card p-8 rounded-3xl space-y-4 border-amber-500/20 hover:border-amber-500/40 transition">
        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-2xl font-black">
          01
        </div>
        <h3 class="font-heading font-black text-lg text-white">Chuẩn Hóa Sinh Học (Biomechanics First)</h3>
        <p class="text-xs text-slate-400 leading-relaxed">
          100% sản phẩm được sàng lọc theo tiêu chuẩn công thái học: cần đàn bất đối xứng chuyển góc tự nhiên, thiết kế Headless giải phóng lực đòn bẩy trên vai, và phím quạt Fanned-Fret mô phỏng bàn tay xòe tự nhiên.
        </p>
      </div>

      <!-- Pillar 2 -->
      <div class="luxury-card p-8 rounded-3xl space-y-4 border-emerald-500/20 hover:border-emerald-500/40 transition">
        <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-2xl font-black">
          02
        </div>
        <h3 class="font-heading font-black text-lg text-white">Quy Trình 5 Bước Kiểm Định QC55</h3>
        <p class="text-xs text-slate-400 leading-relaxed">
          Độc quyền áp dụng quy trình kiểm tra 5 bước tiêu chuẩn QC55 nghiêm ngặt: cân bằng độ ẩm 24H trong phòng vi khí hậu, đo Action thước lá, cân chỉnh cần đàn và soi xung điện từ Alnico bằng máy hiện sóng oscilloscope.
        </p>
      </div>

      <!-- Pillar 3 -->
      <div class="luxury-card p-8 rounded-3xl space-y-4 border-sky-500/20 hover:border-sky-500/40 transition">
        <div class="w-14 h-14 rounded-2xl bg-sky-500/10 text-sky-400 flex items-center justify-center text-2xl font-black">
          03
        </div>
        <h3 class="font-heading font-black text-lg text-white">Setup Cá Nhân Hóa Theo Cỡ Tay S / M / L</h3>
        <p class="text-xs text-slate-400 leading-relaxed">
          Không có kích cỡ đàn nào vừa vặn với mọi người. Kỹ thuật viên Luthier sẽ căn chỉnh riêng độ cao phím, cỡ dây và góc phím theo chiều dài bàn tay và thể trạng của từng khách hàng trước khi đóng gói bàn giao.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- CALL TO ACTION -->
<section class="py-16 bg-gradient-to-r from-amber-600/20 via-obsidian-900 to-emerald-600/20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
    <h2 class="font-heading font-black text-2xl sm:text-4xl text-white">
      Sẵn Sàng Nâng Tầm Biểu Diễn Cùng Nhạc Cụ Công Thái Học?
    </h2>
    <p class="text-slate-300 text-xs sm:text-sm max-w-xl mx-auto">
      Đặt lịch hẹn trải nghiệm trực tiếp tại Trung Tâm Trải Nghiệm Quận 1 hoặc thử ngay công cụ Chuẩn Đoán Thể Trạng trực tuyến.
    </p>
    <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
      <a href="/san-pham" class="px-8 py-4 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-black text-sm tracking-wide shadow-xl shadow-amber-500/25 transition">
        Xem Danh Mục 100 Sản Phẩm
      </a>
      <a href="/lien-he" class="px-8 py-4 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-sm transition">
        Liên Hệ &amp; Đặt Lịch Trải Nghiệm
      </a>
    </div>
  </div>
</section>
@endsection
