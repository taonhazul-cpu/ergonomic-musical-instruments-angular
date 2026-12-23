@extends('layouts.app')

@section('title', 'Shop Nhạc Cụ Công Thái Học - Cửa Hàng Nhạc Cụ Công Thái Học Cao Cấp')

@section('content')

<!-- HERO SECTION -->
<section class="relative bg-gradient-to-b from-obsidian-950 via-obsidian-900 to-obsidian-850 pt-12 pb-24 overflow-hidden border-b border-white/5">
  <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-amber-500/10 blur-[120px] rounded-full pointer-events-none"></div>
  <div class="absolute top-1/3 -left-40 w-[500px] h-[500px] bg-emerald-500/5 blur-[120px] rounded-full pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      
      <!-- Left Content -->
      <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-xs font-semibold text-amber-400">
          <i class="fa-solid fa-dna text-amber-500 animate-spin" style="animation-duration: 10s;"></i>
          <span>Tiên Phong Công Nghệ Nhạc Cụ Cơ Sinh Học Tại Việt Nam</span>
        </div>

        <h1 class="font-heading font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.15]">
          Chơi Nhạc <br> Không Căng Cơ. <br>
          <span class="gold-gradient-text">Đỉnh Cao Hiệu Suất Sinh Học.</span>
        </h1>

        <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto lg:mx-0">
          Hệ thống phân phối chuyên biệt hơn 100 nhạc cụ và phụ kiện công thái học: cần đàn bất đối xứng 
          <strong class="text-white">Strandberg EndurNeck™</strong>, phím quạt đa tỉ lệ 
          <strong class="text-white">Dingwall</strong>, ghế đỡ rãnh cột sống 
          <strong class="text-white">Ahead Spinal-G</strong>, cùng giải pháp bảo vệ khớp cổ tay toàn diện cho nhạc công.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
          <a href="#fit-finder" class="px-7 py-4 rounded-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-black text-sm tracking-wide shadow-xl shadow-amber-500/25 transition transform hover:-translate-y-0.5 flex items-center gap-2.5">
            <i class="fa-solid fa-stethoscope text-base"></i>
            <span>CHUẨN ĐOÁN THỂ TRẠNG NGAY</span>
          </a>
          <a href="/san-pham" class="px-7 py-4 rounded-full bg-white/5 hover:bg-white/10 border border-white/15 text-white font-bold text-sm tracking-wide transition flex items-center gap-2">
            <span>Khám Phá 100 Sản Phẩm</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
          </a>
        </div>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-8 border-t border-white/10 text-left">
          <div>
            <div class="font-heading font-black text-2xl text-white">100+</div>
            <div class="text-[11px] text-slate-400">Nhạc Cụ & Phụ Kiện</div>
          </div>
          <div>
            <div class="font-heading font-black text-2xl text-amber-400">5 Bước</div>
            <div class="text-[11px] text-slate-400">Kiểm Định Chuẩn QC55</div>
          </div>
          <div>
            <div class="font-heading font-black text-2xl text-emerald-400">99/100</div>
            <div class="text-[11px] text-slate-400">Chỉ Số EMI Score™ Max</div>
          </div>
          <div>
            <div class="font-heading font-black text-2xl text-sky-400">3 Năm</div>
            <div class="text-[11px] text-slate-400">Bảo Hành Chuẩn Thomann</div>
          </div>
        </div>
      </div>

      <!-- Right Showcase Card -->
      <div class="lg:col-span-5 relative">
        <div class="relative mx-auto max-w-md luxury-card rounded-3xl p-6 shadow-2xl border border-amber-500/30 overflow-hidden group">
          
          <div class="flex items-center justify-between gap-2 mb-4">
            <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/40 text-[11px] font-black uppercase tracking-wider">
              Flagship Tiêu Biểu
            </span>
            <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[11px] font-bold">
              <i class="fa-solid fa-heart-pulse"></i> EMI 99/100
            </div>
          </div>

          <div class="relative h-64 rounded-2xl overflow-hidden bg-obsidian-950 flex items-center justify-center">
            <img src="{{ asset('images/products/strandberg-boden-original-nx-6.jpg') }}" alt="Strandberg Boden NX 6" 
                 class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-obsidian-950/80 via-transparent to-transparent pointer-events-none emi-img-overlay"></div>
            
            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-xs text-white">
              <span class="px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md emi-spec-badge font-semibold">Trọng lượng: 2.2 kg</span>
              <span class="px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md emi-spec-badge font-semibold">Cần: EndurNeck™</span>
            </div>
          </div>

          <div class="mt-5 space-y-2">
            <h3 class="font-heading font-bold text-lg text-white group-hover:text-amber-400 transition">
              Strandberg Boden Original NX 6
            </h3>
            <p class="text-xs text-slate-400 line-clamp-2">
              Bằng sáng chế mặt phẳng dẫn hướng ngón tay cái, giải phóng 50% nguy cơ viêm bao gân cổ tay De Quervain.
            </p>
            
            <div class="flex items-center justify-between pt-3 border-t border-white/10">
              <div>
                <span class="text-xs text-slate-400">Giá niêm yết:</span>
                <div class="text-xl font-extrabold text-amber-400 font-heading">54.500.000 ₫</div>
              </div>
              <a href="/san-pham/strandberg-boden-original-nx-6" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition">
                Xem Chi Tiết
              </a>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- INTERACTIVE TOOL: ERGONOMIC FIT FINDER (LỐI ĐI MỚI ĐẶC BIỆT & ĐỘT PHÁ) -->
<section id="fit-finder" class="py-16 bg-obsidian-900 border-b border-white/5 relative scroll-mt-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="text-center max-w-3xl mx-auto mb-12 space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-bold uppercase tracking-wider">
        <i class="fa-solid fa-hand-holding-medical"></i> Trợ Lý Chuẩn Đoán Thể Trạng Nhạc Công
      </div>
      <h2 class="font-heading font-black text-3xl sm:text-4xl text-white">
        Bạn Đang Gặp Khó Khăn Gì Khi Biểu Diễn?
      </h2>
      <p class="text-slate-400 text-sm">
        Chọn tình trạng cơ thể hoặc mục tiêu biểu diễn của bạn, hệ thống thông minh sẽ lọc ngay nhóm nhạc cụ và phụ kiện giải phẫu học tương thích:
      </p>
    </div>

    <!-- Symptom Selector Buttons Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
      
      <a href="/san-pham?trieu_chung=dau_co_tay" class="luxury-card p-5 rounded-2xl text-center group hover:border-amber-500 transition block">
        <div class="w-12 h-12 mx-auto rounded-2xl bg-amber-500/10 group-hover:bg-amber-500/20 text-amber-400 flex items-center justify-center text-xl mb-3 transition">
          <i class="fa-solid fa-hand-dots"></i>
        </div>
        <h4 class="font-heading font-bold text-sm text-white group-hover:text-amber-400 transition mb-1">
          Mỏi Cổ Tay / Khớp
        </h4>
        <p class="text-[11px] text-slate-400 leading-tight">
          Hội chứng ống cổ tay, gập ngón bị căng
        </p>
        <span class="inline-block mt-3 text-[10px] text-amber-400 font-bold group-hover:underline">
          Lọc Cần EndurNeck &gt;
        </span>
      </a>

      <a href="/san-pham?trieu_chung=dau_vai" class="luxury-card p-5 rounded-2xl text-center group hover:border-sky-500 transition block">
        <div class="w-12 h-12 mx-auto rounded-2xl bg-sky-500/10 group-hover:bg-sky-500/20 text-sky-400 flex items-center justify-center text-xl mb-3 transition">
          <i class="fa-solid fa-person-falling-burst"></i>
        </div>
        <h4 class="font-heading font-bold text-sm text-white group-hover:text-sky-400 transition mb-1">
          Đau Mỏi Vai Gáy
        </h4>
        <p class="text-[11px] text-slate-400 leading-tight">
          Đeo đàn nặng lâu bị sụm vai, lệch đốt sống
        </p>
        <span class="inline-block mt-3 text-[10px] text-sky-400 font-bold group-hover:underline">
          Lọc Đàn Headless &gt;
        </span>
      </a>

      <a href="/san-pham?trieu_chung=dau_lung" class="luxury-card p-5 rounded-2xl text-center group hover:border-emerald-500 transition block">
        <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-500/10 group-hover:bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl mb-3 transition">
          <i class="fa-solid fa-chair"></i>
        </div>
        <h4 class="font-heading font-bold text-sm text-white group-hover:text-emerald-400 transition mb-1">
          Đau Thắt Lưng
        </h4>
        <p class="text-[11px] text-slate-400 leading-tight">
          Ngồi tập đàn lâu bị ê buốt xương cùng
        </p>
        <span class="inline-block mt-3 text-[10px] text-emerald-400 font-bold group-hover:underline">
          Lọc Ghế Spinal-G &gt;
        </span>
      </a>

      <a href="/san-pham?trieu_chung=ngon_tay_ngan" class="luxury-card p-5 rounded-2xl text-center group hover:border-purple-500 transition block">
        <div class="w-12 h-12 mx-auto rounded-2xl bg-purple-500/10 group-hover:bg-purple-500/20 text-purple-400 flex items-center justify-center text-xl mb-3 transition">
          <i class="fa-solid fa-hands"></i>
        </div>
        <h4 class="font-heading font-bold text-sm text-white group-hover:text-purple-400 transition mb-1">
          Bàn Tay Nhỏ / Ngắn
        </h4>
        <p class="text-[11px] text-slate-400 leading-tight">
          Khó với phím nốt trầm, giãn ngón bị mỏi
        </p>
        <span class="inline-block mt-3 text-[10px] text-purple-400 font-bold group-hover:underline">
          Lọc Cần Mỏng Short-Scale &gt;
        </span>
      </a>

      <a href="/san-pham?trieu_chung=thinh_luc" class="luxury-card p-5 rounded-2xl text-center group hover:border-rose-500 transition block">
        <div class="w-12 h-12 mx-auto rounded-2xl bg-rose-500/10 group-hover:bg-rose-500/20 text-rose-400 flex items-center justify-center text-xl mb-3 transition">
          <i class="fa-solid fa-ear-listen"></i>
        </div>
        <h4 class="font-heading font-bold text-sm text-white group-hover:text-rose-400 transition mb-1">
          Bảo Vệ Thính Lực
        </h4>
        <p class="text-[11px] text-slate-400 leading-tight">
          Luyện tập yên tĩnh đêm khuya & chống ù tai
        </p>
        <span class="inline-block mt-3 text-[10px] text-rose-400 font-bold group-hover:underline">
          Lọc Silent & In-Ear &gt;
        </span>
      </a>

    </div>

  </div>
</section>

<!-- 3-TIER PRODUCT FUNNEL (GIẢI QUYẾT BÀI TOÁN RÀO CẢN GIÁ CAO) -->
<section class="py-20 bg-obsidian-850 border-b border-white/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

    <div class="text-center max-w-3xl mx-auto space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
        <i class="fa-solid fa-layer-group"></i> Mô Hình Phễu Sản Phẩm Đa Tầng
      </div>
      <h2 class="font-heading font-black text-3xl sm:text-4xl text-white">
        Giải Pháp Công Thái Học Cho Mọi Ngân Sách
      </h2>
      <p class="text-slate-400 text-sm">
        Từ phụ kiện trợ lực thông minh chỉ từ vài trăm nghìn đồng đến các tuyệt tác Custom Shop biểu diễn đỉnh cao thế giới:
      </p>
    </div>

    <!-- TIER 1: ENTRY & PHỤ KIỆN (Dưới 5 Triệu) -->
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-emerald-500/30">
        <div class="flex items-center gap-3">
          <span class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 font-black text-sm flex items-center justify-center border border-emerald-500/40">1</span>
          <div>
            <h3 class="font-heading font-extrabold text-xl text-white flex items-center gap-2">
              Phổ Thông & Phụ Kiện Hỗ Trợ <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-normal">Dưới 5.000.000 ₫</span>
            </h3>
            <p class="text-xs text-slate-400">Dễ dàng nâng cấp cho bất kỳ cây đàn có sẵn nào: Dây đeo đệm khí AirCell, gối ErgoPlay, móng Dunlop Flow...</p>
          </div>
        </div>
        <a href="/san-pham?tier=entry" class="text-xs text-emerald-400 font-bold hover:underline flex items-center gap-1">
          Xem tất cả 35 phụ kiện &gt;
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($entryProducts->take(4) as $product)
          @include('partials.product-card', ['product' => $product])
        @endforeach
      </div>
    </div>

    <!-- TIER 2: MID-TIER ĐA DỤNG (5 - 25 Triệu) -->
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-amber-500/30">
        <div class="flex items-center gap-3">
          <span class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-400 font-black text-sm flex items-center justify-center border border-amber-500/40">2</span>
          <div>
            <h3 class="font-heading font-extrabold text-xl text-white flex items-center gap-2">
              Tầm Trung & Nâng Cao <span class="text-xs px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 font-normal">5.000.000 ₫ - 25.000.000 ₫</span>
            </h3>
            <p class="text-xs text-slate-400">Dòng đàn không đầu Ibanez Q, Bass EHB1000, Guitar vát tỳ tay Cort Gold Passion, Trống mặt lưới Roland...</p>
          </div>
        </div>
        <a href="/san-pham?tier=mid" class="text-xs text-amber-400 font-bold hover:underline flex items-center gap-1">
          Xem tất cả 35 nhạc cụ tầm trung &gt;
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($midProducts->take(4) as $product)
          @include('partials.product-card', ['product' => $product])
        @endforeach
      </div>
    </div>

    <!-- TIER 3: FLAGSHIP CUSTOM SHOP (> 25 Triệu) -->
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-purple-500/30">
        <div class="flex items-center gap-3">
          <span class="w-8 h-8 rounded-xl bg-purple-500/20 text-purple-400 font-black text-sm flex items-center justify-center border border-purple-500/40">3</span>
          <div>
            <h3 class="font-heading font-extrabold text-xl text-white flex items-center gap-2">
              Flagship Custom Shop <span class="text-xs px-2.5 py-0.5 rounded-full bg-purple-500/20 text-purple-300 font-normal">Trên 25.000.000 ₫</span>
            </h3>
            <p class="text-xs text-slate-400">Đỉnh cao thế giới với Strandberg Boden NX, Bass Fanned-Fret Dingwall, Ghế Ahead Spinal-G, Kiesel USA...</p>
          </div>
        </div>
        <a href="/san-pham?tier=flagship" class="text-xs text-purple-400 font-bold hover:underline flex items-center gap-1">
          Xem tất cả 30 tác phẩm Flagship &gt;
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($flagshipProducts->take(4) as $product)
          @include('partials.product-card', ['product' => $product])
        @endforeach
      </div>
    </div>

  </div>
</section>

<!-- QUY TRÌNH KIỂM ĐỊNH 5 BƯỚC QC55 & CÂN BẰNG ẨM -->
<section class="py-20 bg-obsidian-900 border-b border-white/5 relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      
      <div class="lg:col-span-5 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
          <i class="fa-solid fa-award"></i> Tiêu Chuẩn Kỹ Thuật Độc Quyền
        </div>

        <h2 class="font-heading font-black text-3xl sm:text-4xl text-white leading-tight">
          Quy Trình Kiểm Định <span class="gold-gradient-text">5 Bước Chuẩn QC55</span> & Setup Cỡ Tay
        </h2>

        <p class="text-slate-300 text-sm leading-relaxed">
          Không một cây đàn nào tại EMI Store được phép xuất kho mà chưa qua phòng cân bằng độ ẩm 24 giờ và quy trình kiểm định 5 bước tiêu chuẩn QC55 nghiêm ngặt bởi các nghệ nhân Luthier giàu kinh nghiệm.
        </p>

        <div class="space-y-3.5 text-xs text-slate-300">
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-amber-500 text-sm mt-0.5"></i>
            <div>
              <strong class="text-white">Cân Bằng Nhiệt Ẩm 24H:</strong> Đưa gỗ về trạng thái ổn định lý tưởng (độ ẩm 45-55%, nhiệt độ 22-25°C) trước khi tinh chỉnh.
            </div>
          </div>
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-amber-500 text-sm mt-0.5"></i>
            <div>
              <strong class="text-white">Đo Action & Relief Bằng Thước Lá:</strong> Chuẩn xác đến 0.01mm (Action phím 1: 0.4mm, phím 12: 1.5mm, Relief: 0.28mm).
            </div>
          </div>
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-amber-500 text-sm mt-0.5"></i>
            <div>
              <strong class="text-white">Setup Riêng Theo Cỡ Bàn Tay (S/M/L):</strong> Khách hàng được tùy biến độ cao phím đàn phù hợp với lực bấm ngón tay của mình.
            </div>
          </div>
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-amber-500 text-sm mt-0.5"></i>
            <div>
              <strong class="text-white">Cấp Biên Bản Kiểm Định QC55 Có Mã Số Riêng:</strong> Kèm theo máy có chữ ký Luthier và tra cứu trực tuyến trọn đời.
            </div>
          </div>
        </div>

        <div class="pt-2">
          <a href="/kiem-dinh" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition">
            <i class="fa-solid fa-magnifying-glass"></i> Tra Cứu Chứng Chỉ QC55 Đơn Hàng Của Bạn
          </a>
        </div>
      </div>

      <div class="lg:col-span-7">
        <div class="grid grid-cols-2 gap-4">
          <div class="luxury-card p-6 rounded-3xl space-y-3 border-amber-500/20">
            <div class="text-3xl font-black text-amber-400 font-heading">01</div>
            <h4 class="font-bold text-white text-sm">Kiểm Tra Ngoại Quan & Cấu Trúc</h4>
            <p class="text-xs text-slate-400 leading-relaxed">Soi kính lúp 50x mặt phím, độ phẳng của cần, kiểm tra vân nứt gỗ và lớp phủ mạ satin.</p>
          </div>
          <div class="luxury-card p-6 rounded-3xl space-y-3 border-emerald-500/20">
            <div class="text-3xl font-black text-emerald-400 font-heading">02</div>
            <h4 class="font-bold text-white text-sm">Căn Chỉnh Ti Truss Rod</h4>
            <p class="text-xs text-slate-400 leading-relaxed">Căn chỉnh độ võng cần đàn relief đạt đúng chuẩn công thái học thả lỏng cơ ngón tay.</p>
          </div>
          <div class="luxury-card p-6 rounded-3xl space-y-3 border-sky-500/20">
            <div class="text-3xl font-black text-sky-400 font-heading">03</div>
            <h4 class="font-bold text-white text-sm">Đo Sóng Điện Tử & Pickup</h4>
            <p class="text-xs text-slate-400 leading-relaxed">Đo điện trở cuộn dây Alnico và kiểm tra chống nhiễu khoang điện bằng máy hiện sóng oscilloscope.</p>
          </div>
          <div class="luxury-card p-6 rounded-3xl space-y-3 border-purple-500/20">
            <div class="text-3xl font-black text-purple-400 font-heading">04</div>
            <h4 class="font-bold text-white text-sm">Đóng Gói Chống Sốc 3 Lớp</h4>
            <p class="text-xs text-slate-400 leading-relaxed">Thùng carton 5 lớp gia cường, túi khí chèn kín và gói hút ẩm duy trì vi khí hậu trên hành trình.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- THU CŨ ĐỔI MỚI (TRADE-IN) CALLOUT BANNER -->
<section class="py-16 bg-gradient-to-r from-amber-600/20 via-obsidian-900 to-emerald-600/20 border-b border-white/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="luxury-card p-8 sm:p-12 rounded-3xl border-amber-500/30 flex flex-col md:flex-row items-center justify-between gap-8">
      <div class="space-y-3 max-w-2xl text-center md:text-left">
        <span class="px-3 py-1 rounded-full bg-amber-500 text-obsidian-950 font-black text-xs uppercase tracking-wider">
          Chương Trình Đặc Quyền Nhạc Công
        </span>
        <h2 class="font-heading font-black text-2xl sm:text-3xl text-white">
          Thu Cũ Đổi Mới: Nâng Cấp Sang Đàn Công Thái Học Ngay Hôm Nay
        </h2>
        <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
          Đổi cây đàn truyền thống nặng nề gây đau mỏi của bạn sang các dòng đàn Headless Strandberg, Ibanez Q hoặc Bass Dingwall. Thẩm định trực tuyến nhanh chóng trong 24h và trừ tiền trực tiếp vào đơn hàng mới.
        </p>
      </div>

      <div class="flex-shrink-0">
        <a href="/thu-cu-doi-moi" class="px-8 py-4 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-extrabold text-sm tracking-wide shadow-xl shadow-amber-500/25 transition inline-flex items-center gap-2.5">
          <i class="fa-solid fa-repeat"></i> Gửi Hồ Sơ Định Giá Đàn Cũ
        </a>
      </div>
    </div>
  </div>
</section>

<!-- CẨM NANG Y SINH & SỨC KHỎE NHẠC CÔNG -->
<section class="py-20 bg-obsidian-950">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-amber-400 text-xs font-bold uppercase tracking-wider mb-2">
          <i class="fa-solid fa-book-medical"></i> Kiến Thức Y Sinh Âm Nhạc
        </div>
        <h2 class="font-heading font-black text-3xl text-white">Cẩm Nang Sức Khỏe Biểu Diễn</h2>
      </div>
      <a href="/bai-viet" class="text-xs text-amber-400 font-bold hover:underline">Xem tất cả bài viết &gt;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      @foreach($latestArticles as $art)
        <article class="luxury-card rounded-3xl overflow-hidden group flex flex-col justify-between">
          <div>
            <div class="h-48 overflow-hidden bg-obsidian-900 relative">
              <img src="{{ $art->hinh ?: '/images/products/strandberg-salen-jazz-headless.jpg' }}" alt="{{ $art->tieu_de }}" 
                   class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
              <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-obsidian-950/80 backdrop-blur-md text-[11px] text-amber-400 font-bold border border-white/10">
                Y Sinh Nhạc Công
              </span>
            </div>
            <div class="p-6 space-y-2">
              <h3 class="font-heading font-bold text-base text-white group-hover:text-amber-400 transition line-clamp-2">
                <a href="/bai-viet/{{ $art->slug }}">{{ $art->tieu_de }}</a>
              </h3>
              <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">
                {{ $art->mo_ta_ngan }}
              </p>
            </div>
          </div>
          <div class="px-6 pb-6 pt-2 border-t border-white/5 flex items-center justify-between text-xs text-slate-400">
            <span><i class="fa-regular fa-clock mr-1"></i> 5 phút đọc</span>
            <a href="/bai-viet/{{ $art->slug }}" class="text-amber-400 font-bold hover:underline flex items-center gap-1">
              Đọc tiếp <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </a>
          </div>
        </article>
      @endforeach
    </div>

  </div>
</section>

<!-- MODAL POPUP QUẢNG CÁO SẢN PHẨM NỔI BẬT & GIẢM GIÁ (HOMEPAGE PROMO POPUP) -->
<div id="emi-promo-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 opacity-0 pointer-events-none transition-all duration-300">
  <!-- Backdrop mờ nhẹ 15% xuyên thấu hiển thị trang bên dưới -->
  <div id="emi-promo-backdrop" class="absolute inset-0 bg-black/15 backdrop-blur-[2px] transition-opacity"></div>

  <!-- Hộp nội dung Modal -->
  <div class="relative w-full max-w-2xl bg-gradient-to-b from-obsidian-900/95 via-obsidian-950/95 to-obsidian-950/95 backdrop-blur-xl border border-amber-500/40 rounded-3xl shadow-2xl shadow-black/80 overflow-hidden transform scale-95 transition-all duration-300 max-h-[92vh] flex flex-col custom-scrollbar">
    
    <!-- Ánh sáng trang trí Ambient Glows -->
    <div class="absolute -right-24 -top-24 w-72 h-72 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-24 -bottom-24 w-72 h-72 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Nút Đóng (Góc trên phải) -->
    <button type="button" onclick="closePromoModal(false)" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/10 hover:bg-rose-500/20 text-slate-300 hover:text-rose-400 border border-white/10 flex items-center justify-center transition cursor-pointer" title="Đóng">
      <i class="fa-solid fa-xmark text-sm"></i>
    </button>

    <!-- Header Modal -->
    <div class="relative z-10 px-6 sm:px-8 pt-7 pb-4 text-center border-b border-white/10">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-400 text-[11px] font-bold uppercase tracking-wider mb-2">
        <i class="fa-solid fa-fire text-amber-500 animate-pulse"></i>
        <span>FLASH SALE CÔNG THÁI HỌC • GIẢM ĐẾN 35%</span>
      </div>
      <h3 class="font-heading font-black text-xl sm:text-2xl text-white">
        Đại Tiệc Ưu Đãi Nhạc Cụ Sinh Học
      </h3>
      <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
        Trải nghiệm đàn Headless, phím quạt và phụ kiện công thái học với mức giá trợ lực tốt nhất trong tháng.
      </p>

      <!-- Đồng hồ đếm ngược Flash Sale trong ngày -->
      <div class="flex items-center justify-center gap-3 mt-3 text-xs text-slate-300">
        <span class="text-slate-400 text-[11px]"><i class="fa-regular fa-clock mr-1 text-amber-400"></i> Ưu đãi kết thúc sau:</span>
        <div class="flex items-center gap-1.5 font-mono font-bold text-amber-400 text-xs">
          <span id="promo-cd-hours" class="px-2 py-0.5 rounded bg-white/5 border border-white/10">08</span>:
          <span id="promo-cd-minutes" class="px-2 py-0.5 rounded bg-white/5 border border-white/10">45</span>:
          <span id="promo-cd-seconds" class="px-2 py-0.5 rounded bg-white/5 border border-white/10">12</span>
        </div>
      </div>
    </div>

    <!-- Danh sách sản phẩm nổi bật & giảm giá sâu -->
    <div class="relative z-10 px-6 sm:px-8 py-5 overflow-y-auto space-y-4 max-h-[50vh] custom-scrollbar">
      @if(isset($featuredDeals) && $featuredDeals->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          @foreach($featuredDeals as $deal)
            <div class="p-3 rounded-2xl bg-white/5 border border-white/10 hover:border-amber-500/40 transition flex flex-col justify-between group">
              <div class="relative aspect-square rounded-xl bg-obsidian-950 overflow-hidden p-2 flex items-center justify-center mb-2">
                <img src="{{ asset($deal->hinh_anh) }}" alt="{{ $deal->ten }}" class="w-full h-full object-contain group-hover:scale-105 transition duration-300">
                @if($deal->giam_gia > 0)
                  <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-md bg-rose-500 text-white font-black text-[10px] shadow">
                    -{{ $deal->giam_gia }}%
                  </span>
                @endif
                @if($deal->diem_emi >= 95)
                  <span class="absolute top-1.5 right-1.5 px-1.5 py-0.5 rounded-md bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 text-[9px] font-bold">
                    EMI {{ $deal->diem_emi }}
                  </span>
                @endif
              </div>

              <div class="space-y-1">
                <div class="text-[10px] text-amber-400/90 font-bold uppercase truncate">{{ $deal->thuong_hieu }}</div>
                <h4 class="font-heading font-bold text-xs text-white line-clamp-1 group-hover:text-amber-400 transition" title="{{ $deal->ten }}">
                  {{ $deal->ten }}
                </h4>
                <div class="pt-1 flex flex-wrap items-baseline gap-1.5">
                  <span class="font-heading font-black text-amber-400 text-xs">
                    {{ number_format($deal->gia, 0, ',', '.') }} ₫
                  </span>
                  @if($deal->gia_cu && $deal->gia_cu > $deal->gia)
                    <span class="text-[10px] text-slate-500 line-through">
                      {{ number_format($deal->gia_cu, 0, ',', '.') }} ₫
                    </span>
                  @endif
                </div>
              </div>

              <a href="/san-pham/{{ $deal->slug }}" class="mt-3 block text-center py-1.5 rounded-lg bg-amber-500/20 hover:bg-amber-500 text-amber-300 hover:text-obsidian-950 text-[11px] font-bold transition">
                Xem Chi Tiết
              </a>
            </div>
          @endforeach
        </div>
      @endif

      <!-- Hộp Voucher Độc Quyền -->
      <div class="p-3.5 rounded-2xl bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent border border-amber-500/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="space-y-0.5">
          <div class="flex items-center gap-1.5 text-xs font-bold text-white">
            <i class="fa-solid fa-ticket text-amber-400"></i>
            <span>Mã giảm giá độc quyền:</span>
            <code class="px-2 py-0.5 rounded bg-black/40 border border-amber-400/40 text-amber-300 font-mono font-bold text-xs tracking-wider">EMI-ERGOPRO</code>
          </div>
          <p class="text-[11px] text-slate-400">Giảm thêm 500.000₫ cho đơn từ 10M hoặc tặng kèm dây đeo trợ lực Air-Cell.</p>
        </div>
        <button type="button" onclick="copyPromoCode('EMI-ERGOPRO')" id="btn-copy-promo" class="px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition flex-shrink-0 flex items-center justify-center gap-1.5 cursor-pointer shadow-sm">
          <i class="fa-regular fa-copy"></i>
          <span id="copy-promo-text">Sao chép mã</span>
        </button>
      </div>
    </div>

    <!-- Footer Modal: Tùy chọn Ẩn trong ngày & Các nút hành động -->
    <div class="relative z-10 px-6 sm:px-8 py-4 bg-obsidian-950 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
      
      <!-- Checkbox "Ẩn trong ngày" -->
      <label class="flex items-center gap-2 cursor-pointer text-slate-400 hover:text-slate-200 select-none">
        <input type="checkbox" id="emi-hide-today-checkbox" class="w-4 h-4 rounded border-slate-700 bg-obsidian-900 text-amber-500 focus:ring-amber-500 focus:ring-offset-0 cursor-pointer accent-amber-500">
        <span class="text-[11px] font-medium">Không hiển thị lại trong hôm nay</span>
      </label>

      <!-- Các nút thao tác -->
      <div class="flex items-center gap-2.5 justify-end">
        <button type="button" onclick="closePromoModal(true)" class="px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white transition text-xs font-semibold cursor-pointer">
          Bỏ qua hôm nay
        </button>
        <a href="/san-pham?tier=flagship" class="px-5 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-bold text-xs transition flex items-center gap-1.5 shadow-md shadow-amber-500/20">
          <span>Khám Phá Toàn Bộ Ưu Đãi</span>
          <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
      </div>

    </div>

  </div>
</div>

<!-- SCRIPT ĐIỀU KHIỂN QUẢNG CÁO & ẨN TRONG NGÀY -->
<script>
  function getPromoTodayString() {
    const d = new Date();
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }

  function openPromoModal() {
    const modal = document.getElementById('emi-promo-modal');
    if (!modal) return;
    modal.classList.remove('opacity-0', 'pointer-events-none');
    modal.classList.add('opacity-100');
    const modalBox = modal.querySelector('.relative.w-full');
    if (modalBox) {
      modalBox.classList.remove('scale-95');
      modalBox.classList.add('scale-100');
    }
  }

  function closePromoModal(forceHideToday = false) {
    const modal = document.getElementById('emi-promo-modal');
    if (!modal) return;

    const checkbox = document.getElementById('emi-hide-today-checkbox');
    if (forceHideToday || (checkbox && checkbox.checked)) {
      localStorage.setItem('emi_hide_promo_date', getPromoTodayString());
    }

    modal.classList.remove('opacity-100');
    modal.classList.add('opacity-0', 'pointer-events-none');
    const modalBox = modal.querySelector('.relative.w-full');
    if (modalBox) {
      modalBox.classList.remove('scale-100');
      modalBox.classList.add('scale-95');
    }
  }

  function copyPromoCode(code) {
    if (navigator.clipboard) {
      navigator.clipboard.writeText(code).then(() => {
        const btnText = document.getElementById('copy-promo-text');
        if (btnText) {
          const oldText = btnText.textContent;
          btnText.textContent = 'Đã sao chép!';
          setTimeout(() => {
            btnText.textContent = oldText;
          }, 2000);
        }
      }).catch(() => {
        prompt('Mã ưu đãi của bạn:', code);
      });
    } else {
      prompt('Mã ưu đãi của bạn:', code);
    }
  }

  // Khởi tạo kiểm tra hiển thị khi mở trang chủ
  document.addEventListener('DOMContentLoaded', function() {
    const savedDate = localStorage.getItem('emi_hide_promo_date');
    const today = getPromoTodayString();

    // Nếu chưa ẩn trong ngày hôm nay thì tự động hiện popup sau 1.2 giây
    if (savedDate !== today) {
      setTimeout(openPromoModal, 1200);
    }

    // Backdrop click đóng modal
    const backdrop = document.getElementById('emi-promo-backdrop');
    if (backdrop) {
      backdrop.addEventListener('click', function() {
        closePromoModal(false);
      });
    }

    // Phím ESC đóng modal
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closePromoModal(false);
      }
    });

    // Countdown Timer mô phỏng kết thúc Flash Sale trong ngày
    function updateCountdown() {
      const now = new Date();
      const endOfDay = new Date();
      endOfDay.setHours(23, 59, 59, 999);
      const diff = Math.max(0, endOfDay - now);

      const hours = Math.floor(diff / (1000 * 60 * 60));
      const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((diff % (1000 * 60)) / 1000);

      const hEl = document.getElementById('promo-cd-hours');
      const mEl = document.getElementById('promo-cd-minutes');
      const sEl = document.getElementById('promo-cd-seconds');

      if (hEl) hEl.textContent = String(hours).padStart(2, '0');
      if (mEl) mEl.textContent = String(minutes).padStart(2, '0');
      if (sEl) sEl.textContent = String(seconds).padStart(2, '0');
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
  });
</script>

@endsection