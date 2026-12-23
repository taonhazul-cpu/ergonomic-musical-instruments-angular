@extends('layouts.app')

@section('title', 'Thu Cũ Đổi Mới Nhạc Cụ Công Thái Học - Shop Nhạc Cụ Công Thái Học')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
  
  <!-- Header -->
  <div class="text-center max-w-3xl mx-auto space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
      <i class="fa-solid fa-repeat"></i> Trade-In Program 2026
    </div>
    <h1 class="font-heading font-black text-3xl sm:text-5xl text-white">
      Thu Cũ Đổi Mới: <span class="gold-gradient-text">Nâng Tầm Trải Nghiệm Biểu Diễn</span>
    </h1>
    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
      Bạn đang sở hữu cây đàn truyền thống quá nặng nề, cần đàn dày cộm gây mỏi tay sau 30 phút luyện tập? Hãy gửi hồ sơ định giá trực tuyến, chúng tôi sẽ thu mua lại với mức giá tối đa để hỗ trợ bạn nâng cấp sang nhạc cụ công thái học thế hệ mới.
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
    
    <!-- LEFT: TRADE-IN FORM (7 cols) -->
    <div class="lg:col-span-7 luxury-card rounded-3xl p-6 sm:p-8 space-y-6 border-amber-500/30 shadow-2xl">
      <h3 class="font-heading font-black text-lg text-white border-b border-white/10 pb-3 flex items-center gap-2">
        <i class="fa-solid fa-file-pen text-amber-500"></i>
        <span>Đăng Ký Hồ Sơ Thẩm Định Đàn Cũ (Online 24H)</span>
      </h3>

      <form action="/thu-cu-doi-moi" method="POST" class="space-y-4 text-xs">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-slate-300 uppercase mb-1">Họ và tên của bạn *</label>
            <input type="text" name="ho_ten" required value="{{ old('ho_ten', auth()->user()->ho_ten ?? '') }}" placeholder="Ví dụ: Lê Hoàng Anh" 
                   class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
          </div>

          <div>
            <label class="block font-bold text-slate-300 uppercase mb-1">Số điện thoại liên hệ *</label>
            <input type="tel" name="dien_thoai" required value="{{ old('dien_thoai', auth()->user()->dien_thoai ?? '') }}" placeholder="Ví dụ: 0901234567" 
                   class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
          </div>
        </div>

        <div>
          <label class="block font-bold text-slate-300 uppercase mb-1">Địa chỉ Email</label>
          <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="name@example.com" 
                 class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-slate-300 uppercase mb-1">Loại nhạc cụ cũ *</label>
            <select name="loai_nhac_cu" required class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-amber-500">
              <option value="Guitar Electric">Guitar Điện Truyền Thống</option>
              <option value="Guitar Bass">Guitar Bass Nặng</option>
              <option value="Guitar Acoustic">Guitar Thùng Acoustic</option>
              <option value="Guitar Classic">Guitar Cổ Điển</option>
              <option value="Bo Trong">Bộ Trống / Ghế Trống Cũ</option>
              <option value="Piano / Keyboard">Piano Điện / Keyboard</option>
            </select>
          </div>

          <div>
            <label class="block font-bold text-slate-300 uppercase mb-1">Hãng sản xuất &amp; Tên Model *</label>
            <input type="text" name="thuong_hieu_cu" required placeholder="Ví dụ: Fender Player Stratocaster, Ibanez RG..." 
                   class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-slate-300 uppercase mb-1">Năm mua / Thời gian sử dụng</label>
            <input type="text" name="nam_mua" placeholder="Ví dụ: Mua năm 2023 (đã dùng 2 năm)" 
                   class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
          </div>

          <div>
            <label class="block font-bold text-slate-300 uppercase mb-1">Nhạc cụ công thái học muốn nâng cấp *</label>
            <select name="id_san_pham_muon_doi" class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-amber-500">
              <option value="">-- Chọn nhạc cụ bạn muốn đổi lấy --</option>
              @foreach($products as $p)
                <option value="{{ $p->id }}">{{ $p->ten }} ({{ number_format($p->gia, 0, ',', '.') }} ₫)</option>
              @endforeach
            </select>
          </div>
        </div>

        <div>
          <label class="block font-bold text-slate-300 uppercase mb-1">Mô tả chi tiết tình trạng cây đàn cũ *</label>
          <textarea name="tinh_trang" rows="3" required placeholder="Ví dụ: Cần đàn thẳng, phím có mòn nhẹ ở ngăn 1-5, ngoại quan 90%, pickup nguyên bản, muốn nâng cấp sang Strandberg Boden để giảm đau vai..." 
                    class="w-full px-4 py-3 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500"></textarea>
        </div>

        <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-black text-sm tracking-wider shadow-xl shadow-amber-500/25 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
          <i class="fa-solid fa-paper-plane"></i>
          <span>GỬI HỒ SƠ ĐỊNH GIÁ TRONG 24H</span>
        </button>

        <p class="text-[10px] text-center text-slate-400">
          Sau khi nhận hồ sơ, Luthier của chúng tôi sẽ gọi điện thẩm định và gửi báo giá bù chênh lệch trực tiếp qua Zalo / Số điện thoại của bạn.
        </p>
      </form>
    </div>

    <!-- RIGHT: BENEFITS & WORKFLOW (5 cols) -->
    <div class="lg:col-span-5 space-y-6">
      
      <!-- 4 Steps Workflow -->
      <div class="luxury-card rounded-3xl p-6 sm:p-8 space-y-5 border-white/10">
        <h3 class="font-heading font-black text-lg text-white border-b border-white/10 pb-3 flex items-center gap-2">
          <i class="fa-solid fa-list-ol text-amber-500"></i>
          <span>Quy Trình 4 Bước Thu Cũ Đổi Mới</span>
        </h3>

        <div class="space-y-4 text-xs">
          <div class="flex items-start gap-3">
            <span class="w-6 h-6 rounded-full bg-amber-500 text-obsidian-950 font-bold flex items-center justify-center text-xs flex-shrink-0">1</span>
            <div>
              <strong class="text-white block">Gửi Thông Tin &amp; Hình Ảnh:</strong>
              <p class="text-slate-400">Điền biểu mẫu bên cạnh kèm tình trạng sử dụng và model muốn đổi.</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <span class="w-6 h-6 rounded-full bg-amber-500 text-obsidian-950 font-bold flex items-center justify-center text-xs flex-shrink-0">2</span>
            <div>
              <strong class="text-white block">Luthier Thẩm Định Định Giá:</strong>
              <p class="text-slate-400">Chuyên viên kỹ thuật liên hệ, định giá khấu hao sát giá thị trường nhất.</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <span class="w-6 h-6 rounded-full bg-amber-500 text-obsidian-950 font-bold flex items-center justify-center text-xs flex-shrink-0">3</span>
            <div>
              <strong class="text-white block">Giao Nhận Tận Nhà:</strong>
              <p class="text-slate-400">Shipper mang cây đàn công thái học mới đến tận nhà bạn và nhận lại cây đàn cũ.</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <span class="w-6 h-6 rounded-full bg-amber-500 text-obsidian-950 font-bold flex items-center justify-center text-xs flex-shrink-0">4</span>
            <div>
              <strong class="text-white block">Kích Hoạt Bảo Hành 3 Năm:</strong>
              <p class="text-slate-400">Tận hưởng cây đàn công thái học nhẹ êm với đầy đủ chứng chỉ QC-55 và 3 năm bảo hành.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Why Upgrade Callout -->
      <div class="luxury-card rounded-3xl p-6 sm:p-8 space-y-4 border-emerald-500/30">
        <h4 class="font-heading font-bold text-sm text-emerald-400 uppercase tracking-wider flex items-center gap-2">
          <i class="fa-solid fa-heart-pulse"></i> Tại Sao Bạn Nên Nâng Cấp?
        </h4>
        <ul class="space-y-2.5 text-xs text-slate-300">
          <li class="flex items-start gap-2">
            <i class="fa-solid fa-check text-emerald-400 mt-0.5"></i>
            <span>Giảm từ 4.5kg xuống chỉ còn 2.2kg đối với dòng Headless Strandberg.</span>
          </li>
          <li class="flex items-start gap-2">
            <i class="fa-solid fa-check text-emerald-400 mt-0.5"></i>
            <span>Cần EndurNeck dẫn hướng ngón cái, luyện tập 4-5 tiếng không bị tê cứng cổ tay.</span>
          </li>
          <li class="flex items-start gap-2">
            <i class="fa-solid fa-check text-emerald-400 mt-0.5"></i>
            <span>Được trợ giá thêm 10% khi đổi từ đàn truyền thống sang nhạc cụ công thái học.</span>
          </li>
        </ul>
      </div>

    </div>

  </div>

</div>
@endsection