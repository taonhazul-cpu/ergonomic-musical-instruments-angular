@extends('layouts.app')

@section('title', 'Liên Hệ & Trung Tâm Trải Nghiệm - Shop Nhạc Cụ Công Thái Học')
@section('meta_description', 'Đặt lịch trải nghiệm trực tiếp nhạc cụ công thái học tại Quận 1, TP.HCM. Đo ni bàn tay S/M/L, test đàn Headless Strandberg, Bass Dingwall và tư vấn cùng nghệ nhân Luthier.')

@section('content')
<!-- BREADCRUMB -->
<div class="border-b border-white/5 bg-obsidian-900/40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="flex items-center gap-2 text-xs text-slate-400">
      <a href="/" class="hover:text-amber-400">Trang chủ</a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-white font-semibold">Liên hệ &amp; Trung tâm trải nghiệm</span>
    </div>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
  
  <!-- PAGE HEADER -->
  <div class="text-center max-w-3xl mx-auto space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
      <i class="fa-solid fa-location-dot"></i> Ergonomic Experience Lounge &amp; Lab
    </div>
    <h1 class="font-heading font-black text-3xl sm:text-5xl text-white">
      Trung Tâm Trải Nghiệm &amp; <span class="gold-gradient-text">Tư Vấn Sinh Học 1-1</span>
    </h1>
    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
      Hãy ghé thăm không gian cách âm tiêu chuẩn phòng thu của chúng tôi tại Quận 1 để thử trực tiếp các model đàn công thái học, đo kích thước bàn tay S / M / L và nhận tư vấn Action phím chuẩn y khoa từ nghệ nhân Luthier.
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    
    <!-- LEFT: CONTACT & SHOWROOM INFO (5 cols) -->
    <div class="lg:col-span-5 space-y-6">
      
      <!-- Showroom Card -->
      <div class="luxury-card rounded-3xl p-6 sm:p-8 space-y-6 border-amber-500/30">
        <h3 class="font-heading font-black text-lg text-white border-b border-white/10 pb-3 flex items-center gap-2.5">
          <i class="fa-solid fa-building text-amber-500"></i>
          <span>Showroom &amp; Phòng Lab Kỹ Thuật</span>
        </h3>

        <div class="space-y-5 text-xs text-slate-300">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-base flex-shrink-0 border border-amber-500/20">
              <i class="fa-solid fa-location-dot"></i>
            </div>
            <div class="space-y-1">
              <h4 class="font-bold text-white text-sm">Địa Chỉ Trải Nghiệm</h4>
              <p class="text-slate-400 leading-relaxed">Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh (Khu vực trung tâm, có bãi đậu xe ô tô thuận tiện)</p>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-base flex-shrink-0 border border-amber-500/20">
              <i class="fa-solid fa-phone"></i>
            </div>
            <div class="space-y-1">
              <h4 class="font-bold text-white text-sm">Hotline &amp; Tư Vấn Luthier</h4>
              <p class="text-amber-400 font-mono font-bold text-sm">1900 6868</p>
              <p class="text-slate-400">Hỗ trợ kỹ thuật 24/7: 0909 123 456</p>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-base flex-shrink-0 border border-amber-500/20">
              <i class="fa-solid fa-envelope"></i>
            </div>
            <div class="space-y-1">
              <h4 class="font-bold text-white text-sm">Hòm Thư Điện Tử</h4>
              <p class="text-slate-400">info@ergonomic-instruments.vn</p>
              <p class="text-slate-400">qc55@ergonomic-instruments.vn (Phòng kiểm định)</p>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-base flex-shrink-0 border border-amber-500/20">
              <i class="fa-solid fa-clock"></i>
            </div>
            <div class="space-y-1">
              <h4 class="font-bold text-white text-sm">Khung Giờ Mở Cửa</h4>
              <p class="text-slate-400">Thứ Hai - Chủ Nhật: 08:30 - 21:00</p>
              <span class="inline-block px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 text-[10px] font-bold">Mở cửa đón khách tất cả các ngày lễ</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Experience Guarantee Card -->
      <div class="luxury-card rounded-3xl p-6 border-emerald-500/30 space-y-3">
        <div class="flex items-center gap-2 text-emerald-400 font-bold text-xs">
          <i class="fa-solid fa-circle-check text-sm"></i>
          <span>Đặc Quyền Khi Đến Trải Nghiệm Trực Tiếp</span>
        </div>
        <ul class="text-xs text-slate-400 space-y-2">
          <li class="flex items-center gap-2">
            <i class="fa-solid fa-check text-emerald-400 text-[10px]"></i>
            <span>Được đo đạc lực bấm phím bằng thiết bị cảm biến lực chuyên dụng.</span>
          </li>
          <li class="flex items-center gap-2">
            <i class="fa-solid fa-check text-emerald-400 text-[10px]"></i>
            <span>Thử so sánh trực tiếp cảm giác cổ tay giữa cần EndurNeck và cần C-Shape.</span>
          </li>
          <li class="flex items-center gap-2">
            <i class="fa-solid fa-check text-emerald-400 text-[10px]"></i>
            <span>Miễn phí cân chỉnh Action và vệ sinh dưỡng dầu bàn phím cho đàn cũ mang theo.</span>
          </li>
        </ul>
      </div>

    </div>

    <!-- RIGHT: APPOINTMENT & CONTACT FORM (7 cols) -->
    <div class="lg:col-span-7">
      <div class="luxury-card rounded-3xl p-6 sm:p-10 border-white/10 space-y-6 shadow-2xl">
        <div class="border-b border-white/10 pb-4">
          <h2 class="font-heading font-black text-xl text-white">Đăng Ký Đặt Lịch Hẹn / Gửi Yêu Cầu Tư Vấn</h2>
          <p class="text-xs text-slate-400 mt-1">Chuyên gia của chúng tôi sẽ liên hệ xác nhận lịch hẹn trong vòng 15 phút.</p>
        </div>

        <form onsubmit="event.preventDefault(); alert('Cảm ơn bạn! Yêu cầu hẹn tư vấn công thái học đã được gửi thành công. Nghệ nhân Luthier sẽ liên hệ với bạn trong 15 phút.'); this.reset();" class="space-y-4 text-xs">
          
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-bold text-slate-300 uppercase mb-1">Họ và tên của bạn *</label>
              <input type="text" required placeholder="Ví dụ: Hoàng Minh Trí" 
                     class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
            </div>

            <div>
              <label class="block font-bold text-slate-300 uppercase mb-1">Số điện thoại liên hệ *</label>
              <input type="tel" required placeholder="0901234567" 
                     class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-bold text-slate-300 uppercase mb-1">Địa chỉ Email</label>
              <input type="email" placeholder="name@example.com" 
                     class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
            </div>

            <div>
              <label class="block font-bold text-slate-300 uppercase mb-1">Cỡ bàn tay ước lượng</label>
              <select class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-amber-500">
                <option value="chua-ro">Chưa rõ (Muốn đo trực tiếp tại Showroom)</option>
                <option value="S">Size S (Dưới 17cm - Cỡ tay nhỏ)</option>
                <option value="M">Size M (17 - 19.5cm - Cỡ tay tiêu chuẩn)</option>
                <option value="L">Size L (Trên 19.5cm - Cỡ tay lớn)</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block font-bold text-slate-300 uppercase mb-1">Nội dung bạn quan tâm *</label>
            <select required class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-amber-500">
              <option value="test-strandberg">Đặt lịch trải nghiệm cần đàn Strandberg EndurNeck™</option>
              <option value="test-dingwall">Đặt lịch trải nghiệm phím quạt Dingwall Bass Fanned-Fret</option>
              <option value="test-spinal-g">Trải nghiệm ghế đỡ rãnh cột sống Ahead Spinal-G</option>
              <option value="tu-van-co-tay">Tư vấn chọn đàn giảm đau mỏi cổ tay / viêm gân</option>
              <option value="thu-cu-doi-moi">Định giá thẩm định thu cũ đổi mới trực tiếp</option>
              <option value="setup-luthier">Đặt lịch cân chỉnh phím đàn (Setup cá nhân hóa)</option>
            </select>
          </div>

          <div>
            <label class="block font-bold text-slate-300 uppercase mb-1">Triệu chứng hiện tại hoặc yêu cầu đặc biệt</label>
            <textarea rows="4" placeholder="Ví dụ: Tôi hay bị tê ngón tay út và đau cổ tay trái sau khi chơi đàn 30 phút, muốn tìm cây đàn nhẹ dưới 2.5kg..." 
                      class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500"></textarea>
          </div>

          <button type="submit" class="w-full py-4 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-black text-sm uppercase tracking-wider shadow-xl shadow-amber-500/25 transition">
            GỬI YÊU CẦU &amp; XÁC NHẬN LỊCH HẸN
          </button>
        </form>

      </div>
    </div>

  </div>

</div>
@endsection
