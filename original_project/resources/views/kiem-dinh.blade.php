@extends('layouts.app')

@section('title', 'Quy Trình 5 Bước & Chứng Chỉ Kiểm Định QC55 - Shop Nhạc Cụ Công Thái Học')

@section('content')
<style>
  /* =========================================================
     QC55 INSPECTION COMPONENT STYLES (DARK & LIGHT DUAL THEME)
     ========================================================= */
  .qc55-cert-card {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(8, 14, 26, 0.98) 100%);
    border: 1px solid rgba(245, 158, 11, 0.35);
    box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.7), 0 0 30px -5px rgba(245, 158, 11, 0.15);
  }

  .qc55-seal-stamp {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    border: 3px double #f59e0b;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    transform: rotate(-8deg);
    color: #f59e0b;
    background: radial-gradient(circle, rgba(245, 158, 11, 0.12) 0%, transparent 80%);
    box-shadow: 0 0 15px rgba(245, 158, 11, 0.2);
  }

  /* Light Mode Specific Overrides */
  body.theme-light .qc55-cert-card {
    background: #ffffff !important;
    border: 2px solid #f59e0b !important;
    box-shadow: 0 15px 35px -5px rgba(245, 158, 11, 0.12), 0 4px 12px rgba(0, 0, 0, 0.04) !important;
  }

  body.theme-light .qc55-box-bg {
    background-color: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
  }

  body.theme-light .qc55-item-row:hover {
    background-color: #f1f5f9 !important;
  }

  body.theme-light .qc55-text-heading {
    color: #0f172a !important;
  }

  body.theme-light .qc55-text-sub {
    color: #64748b !important;
  }

  body.theme-light .qc55-text-body {
    color: #334155 !important;
  }

  body.theme-light .qc55-divider {
    border-color: #e2e8f0 !important;
  }

  body.theme-light .qc55-input {
    background-color: #ffffff !important;
    color: #0f172a !important;
    border-color: #cbd5e1 !important;
  }

  body.theme-light .qc55-step-card {
    background-color: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03) !important;
  }

  body.theme-light .qc55-step-header {
    background-color: #f8fafc !important;
    border-bottom: 1px solid #e2e8f0 !important;
  }

  /* Print Stylesheet for Certificate */
  @media print {
    header, footer, nav, .no-print, .search-container, #back-to-top-btn {
      display: none !important;
    }
    body {
      background: white !important;
      color: black !important;
      padding: 0 !important;
    }
    .qc55-cert-card {
      box-shadow: none !important;
      border: 2px solid #000 !important;
      background: white !important;
      color: black !important;
      padding: 20px !important;
      margin: 0 !important;
      width: 100% !important;
      max-width: 100% !important;
    }
    .qc55-text-heading, .qc55-text-body {
      color: #000 !important;
    }
  }
</style>

<!-- BREADCRUMB -->
<div class="no-print border-b border-white/5 bg-obsidian-900/40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="flex items-center gap-2 text-xs text-slate-400">
      <a href="/" class="hover:text-amber-400 transition">Trang chủ</a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
      <span class="text-white font-semibold">Quy Trình 5 Bước &amp; Tra Cứu QC55</span>
    </div>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
  
  <!-- HERO INTRO -->
  <div class="no-print text-center max-w-4xl mx-auto space-y-4">
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
      <i class="fa-solid fa-certificate"></i> Tiêu Chuẩn Sweetwater &amp; Thomann Cho Nhạc Cụ Công Thái Học
    </div>
    <h1 class="font-heading font-black text-3xl sm:text-5xl text-white tracking-tight">
      Quy Trình 5 Bước &amp; <span class="gold-gradient-text">Chứng Chỉ Kiểm Định QC55</span>
    </h1>
    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed max-w-2xl mx-auto">
      Mỗi cây đàn trước khi xuất xưởng và giao đến tay nhạc công đều trải qua <strong>Quy trình 5 bước</strong> gồm <strong>55 hạng mục kiểm định chi tiết (QC55)</strong> bởi đội ngũ Master Luthier: đảm bảo độ chính xác cơ học, triệt tiêu lực cản cổ tay và sẵn sàng biểu diễn ngay khi mở hộp.
    </p>

    <!-- Quick Stats Pill -->
    <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-6 pt-2 text-xs font-medium text-slate-300">
      <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10">
        <i class="fa-solid fa-clock text-amber-400"></i> 24H Cân Bằng Vi Khí Hậu
      </span>
      <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10">
        <i class="fa-solid fa-ruler-combined text-emerald-400"></i> Thước Lá Feeler Gauge 0.02mm
      </span>
      <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10">
        <i class="fa-solid fa-shield-halved text-sky-400"></i> 55/55 Tiêu Chí Đạt 100%
      </span>
    </div>
  </div>

  <!-- SEARCH CERTIFICATE FORM -->
  <div class="no-print luxury-card max-w-2xl mx-auto p-6 sm:p-8 rounded-3xl border-amber-500/30 shadow-2xl relative overflow-hidden">
    <div class="absolute -right-12 -top-12 w-48 h-48 bg-amber-500/10 rounded-full blur-2xl pointer-events-none"></div>

    <form action="/kiem-dinh" method="GET" class="space-y-4 relative z-10">
      <div class="flex items-center justify-between">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300">
          Tra Cứu Mã Chứng Chỉ QC55 Hoặc Mã Đơn Hàng:
        </label>
        <span class="text-[11px] text-amber-400 font-medium">Bảo chứng điện tử trọn đời</span>
      </div>

      <div class="flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
          <input type="text" name="code" value="{{ request('code') }}" placeholder="Nhập mã: QC55-1, QC55-2, MS-001..." required 
                 class="qc55-input w-full px-4 py-3.5 bg-obsidian-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 text-xs uppercase tracking-wider font-mono">
          <i class="fa-solid fa-magnifying-glass absolute right-4 top-4 text-slate-400"></i>
        </div>
        <button type="submit" class="px-7 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition flex items-center justify-center gap-2 cursor-pointer shadow-lg shadow-amber-500/20">
          <i class="fa-solid fa-qrcode"></i>
          <span>Tra Cứu Ngay</span>
        </button>
      </div>

      <!-- Quick Test Suggestions -->
      <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-400 pt-1">
        <span>Gợi ý mã kiểm tra mẫu:</span>
        <a href="/kiem-dinh?code=QC55-1" class="px-2 py-0.5 rounded bg-white/5 hover:bg-amber-500/20 text-amber-400 hover:text-amber-300 transition font-mono border border-white/5">QC55-1</a>
        <a href="/kiem-dinh?code=QC55-2" class="px-2 py-0.5 rounded bg-white/5 hover:bg-amber-500/20 text-amber-400 hover:text-amber-300 transition font-mono border border-white/5">QC55-2</a>
        <a href="/kiem-dinh?code=QC55-3" class="px-2 py-0.5 rounded bg-white/5 hover:bg-amber-500/20 text-amber-400 hover:text-amber-300 transition font-mono border border-white/5">QC55-3</a>
        <span class="text-slate-500">•</span>
        <span class="text-slate-400">Hoặc mã đơn: <strong>MS-001</strong></span>
      </div>
    </form>
  </div>

  <!-- TRƯỜNG HỢP 1: TÌM THẤY CHỨNG CHỈ ($inspection) -->
  @if(isset($inspection) && $inspection)
    <div class="qc55-cert-card max-w-4xl mx-auto p-6 sm:p-10 rounded-3xl space-y-8 relative overflow-hidden">
      
      <!-- Watermark Background Logo -->
      <div class="absolute -right-16 -bottom-16 opacity-5 pointer-events-none text-[220px] text-amber-500">
        <i class="fa-solid fa-certificate"></i>
      </div>

      <!-- Header Chứng Chỉ -->
      <div class="qc55-divider flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-white/10 pb-6">
        <div class="space-y-1">
          <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-400 text-[10px] font-bold uppercase tracking-wider">
              Chứng Nhận Chất Lượng Độc Quyền
            </span>
            <span class="text-xs text-slate-400">Sweetwater &amp; Thomann QC Standard</span>
          </div>
          <h2 class="qc55-text-heading font-heading font-black text-2xl sm:text-3xl text-white">
            BIÊN BẢN KIỂM ĐỊNH KỸ THUẬT: <span class="text-amber-400 font-mono">{{ $inspection->ma_kiem_dinh }}</span>
          </h2>
          <p class="qc55-text-sub text-xs text-slate-400">
            Xác thực quá trình hoàn tất 55 tiêu chuẩn đo đạc cơ sinh học, âm học và xuất kho.
          </p>
        </div>

        <div class="flex items-center gap-4 flex-shrink-0">
          <div class="qc55-seal-stamp">
            <i class="fa-solid fa-stamp text-xs mb-0.5"></i>
            <span class="text-[9px] font-black uppercase tracking-wider">QC55 PASSED</span>
            <span class="text-[7px] font-bold text-amber-400 uppercase">100% ĐẠT CHUẨN</span>
            <span class="text-[7px] opacity-75">SWEETWATER</span>
          </div>
        </div>
      </div>

      <!-- Thông Tin Sản Phẩm & Kỹ Thuật Viên -->
      <div class="qc55-box-bg p-5 sm:p-6 rounded-2xl bg-white/5 border border-white/5 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
        <div>
          <span class="qc55-text-sub text-[10px] text-slate-400 uppercase tracking-wider block font-bold">Nhạc Cụ Kiểm Định:</span>
          <strong class="qc55-text-heading text-white text-sm block mt-1 line-clamp-1">
            {{ $inspection->product->ten ?? 'Guitar Điện Công Thái Học EMI' }}
          </strong>
          @if($inspection->product)
            <a href="/san-pham/{{ $inspection->product->slug ?? '#' }}" class="text-amber-400 hover:underline text-[11px] inline-flex items-center gap-1 mt-0.5">
              <span>Xem cấu hình đàn</span> <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
            </a>
          @endif
        </div>

        <div>
          <span class="qc55-text-sub text-[10px] text-slate-400 uppercase tracking-wider block font-bold">Luthier Chịu Trách Nhiệm:</span>
          <strong class="text-amber-400 text-sm block mt-1 flex items-center gap-1.5">
            <i class="fa-solid fa-user-check"></i> {{ $inspection->ky_thuat_vien ?? 'Master Luthier Nguyễn Tuấn' }}
          </strong>
          <span class="text-[10px] text-slate-400 block mt-0.5">Chuyên gia cân chỉnh cơ sinh học</span>
        </div>

        <div>
          <span class="qc55-text-sub text-[10px] text-slate-400 uppercase tracking-wider block font-bold">Thời Điểm Kiểm Định:</span>
          <strong class="qc55-text-heading text-white text-sm block mt-1">
            {{ \Carbon\Carbon::parse($inspection->ngay_kiem_dinh)->format('d/m/Y') }}
          </strong>
          <span class="text-emerald-400 text-[10px] block mt-0.5">
            <i class="fa-solid fa-circle-check"></i> Đạt chuẩn xuất kho
          </span>
        </div>

        <div>
          <span class="qc55-text-sub text-[10px] text-slate-400 uppercase tracking-wider block font-bold">Đơn Hàng Xuất Kho:</span>
          <strong class="qc55-text-heading text-white text-sm block mt-1 font-mono">
            {{ $inspection->order->ma_don_hang ?? ('MS-00' . $inspection->id_don_hang) }}
          </strong>
          <span class="text-[10px] text-slate-400 block mt-0.5">Bảo hành 3 năm Thomann</span>
        </div>
      </div>

      <!-- 6 THÔNG SỐ ĐO ĐẠC THỰC TẾ BẰNG THƯỚC LÁ (CRITICAL SPECS) -->
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <h4 class="qc55-text-heading font-heading font-black text-xs uppercase tracking-wider text-amber-400 flex items-center gap-2">
            <i class="fa-solid fa-gauge-high"></i> Số Liệu Đo Đạc Thực Tế Trên Cần Đàn (Thước Lá Feeler Gauge):
          </h4>
          <span class="text-[10px] text-emerald-400 font-bold uppercase tracking-wider">
            <i class="fa-solid fa-shield-check"></i> Sai số cơ học &lt; 0.02mm
          </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3 text-center">
          <!-- Action Phím 1 -->
          <div class="qc55-box-bg p-3.5 rounded-2xl bg-white/5 border border-white/5 space-y-1">
            <span class="qc55-text-sub text-[10px] text-slate-400 block">Action Phím 1</span>
            <strong class="text-base sm:text-lg font-heading font-black text-emerald-400 block">
              {{ $inspection->action_phim_1 ?? '0.4mm' }}
            </strong>
            <span class="text-[9px] text-slate-500 block">Chuẩn: 0.4mm</span>
          </div>

          <!-- Action Phím 12 -->
          <div class="qc55-box-bg p-3.5 rounded-2xl bg-white/5 border border-white/5 space-y-1">
            <span class="qc55-text-sub text-[10px] text-slate-400 block">Action Phím 12</span>
            <strong class="text-base sm:text-lg font-heading font-black text-emerald-400 block">
              {{ $inspection->action_phim_12 ?? '1.5mm' }}
            </strong>
            <span class="text-[9px] text-slate-500 block">Chuẩn: 1.2 - 1.5mm</span>
          </div>

          <!-- Độ Võng Relief -->
          <div class="qc55-box-bg p-3.5 rounded-2xl bg-white/5 border border-white/5 space-y-1">
            <span class="qc55-text-sub text-[10px] text-slate-400 block">Độ Võng Relief</span>
            <strong class="text-base sm:text-lg font-heading font-black text-emerald-400 block">
              {{ $inspection->relief ?? '0.28mm' }}
            </strong>
            <span class="text-[9px] text-slate-500 block">Thước lá phím 7-8</span>
          </div>

          <!-- Vi Khí Hậu -->
          <div class="qc55-box-bg p-3.5 rounded-2xl bg-white/5 border border-white/5 space-y-1">
            <span class="qc55-text-sub text-[10px] text-slate-400 block">Độ Ẩm Vi Khí Hậu</span>
            <strong class="text-base sm:text-lg font-heading font-black text-amber-400 block">48% RH</strong>
            <span class="text-[9px] text-slate-500 block">Lưu kho 24H</span>
          </div>

          <!-- Intonation -->
          <div class="qc55-box-bg p-3.5 rounded-2xl bg-white/5 border border-white/5 space-y-1">
            <span class="qc55-text-sub text-[10px] text-slate-400 block">Ngữ Điệu Phím 12</span>
            <strong class="text-base sm:text-lg font-heading font-black text-emerald-400 block">0.0 cent</strong>
            <span class="text-[9px] text-slate-500 block">Peterson Strobe</span>
          </div>

          <!-- Trọng Lượng -->
          <div class="qc55-box-bg p-3.5 rounded-2xl bg-white/5 border border-white/5 space-y-1">
            <span class="qc55-text-sub text-[10px] text-slate-400 block">Trọng Lượng Đàn</span>
            <strong class="text-base sm:text-lg font-heading font-black text-sky-400 block">2.25 kg</strong>
            <span class="text-[9px] text-slate-500 block">Siêu nhẹ Ergo</span>
          </div>
        </div>
      </div>

      <!-- THANH TIẾN ĐỘ 55/55 TIÊU CHÍ ĐẠT CHUẨN -->
      <div class="qc55-box-bg p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-emerald-500 text-obsidian-950 flex items-center justify-center text-lg font-black flex-shrink-0">
            <i class="fa-solid fa-check-double"></i>
          </div>
          <div>
            <div class="font-bold text-emerald-400 sm:text-sm">Trạng Thái: ĐẠT ĐỦ 55/55 TIÊU CHÍ KIỂM ĐỊNH (100%)</div>
            <div class="text-slate-400 text-[11px]">Đã hoàn thành toàn bộ 5 bước quy trình kỹ thuật nghiêm ngặt. Sẵn sàng biểu diễn (Ready-to-Play).</div>
          </div>
        </div>
        <div class="flex items-center gap-2 self-end sm:self-auto font-mono text-emerald-400 font-black text-sm">
          <span>55 / 55 PASSED</span>
        </div>
      </div>

      <!-- CHI TIẾT 55 HẠNG MỤC PHÂN BỔ TRONG 5 BƯỚC -->
      <div class="space-y-4">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
          <h3 class="qc55-text-heading font-heading font-black text-base text-white flex items-center gap-2">
            <i class="fa-solid fa-list-check text-amber-400"></i> Bảng Chi Tiết 55 Hạng Mục Kiểm Tra Thực Tế (QC55):
          </h3>
          <span class="text-[11px] text-slate-400">Bấm từng bước để xem chi tiết</span>
        </div>

        <div class="space-y-3">
          @foreach($qc55Steps as $stepNum => $stepData)
            <div class="qc55-step-card rounded-2xl border border-white/10 bg-white/5 overflow-hidden transition">
              <!-- Step Accordion Trigger -->
              <button type="button" onclick="toggleStepAccordion({{ $stepNum }})" 
                      class="qc55-step-header w-full px-5 py-4 flex items-center justify-between text-left cursor-pointer hover:bg-white/5 transition">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-400 font-heading font-black text-xs flex items-center justify-center flex-shrink-0">
                    {{ $stepNum }}
                  </span>
                  <div>
                    <h5 class="qc55-text-heading font-bold text-xs sm:text-sm text-white flex items-center gap-2">
                      {{ $stepData['title'] }}
                    </h5>
                    <p class="qc55-text-sub text-[11px] text-slate-400 line-clamp-1">{{ $stepData['subtitle'] }}</p>
                  </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                  <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-[10px] font-bold flex items-center gap-1">
                    <i class="fa-solid fa-check text-[9px]"></i> {{ $stepData['count'] }}/{{ $stepData['count'] }} Đạt
                  </span>
                  <i id="accordion-icon-{{ $stepNum }}" class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200"></i>
                </div>
              </button>

              <!-- Step Points List -->
              <div id="accordion-content-{{ $stepNum }}" class="px-5 pb-4 pt-1 divide-y divide-white/5">
                @foreach($stepData['points'] as $pNum => $pItem)
                  <div class="qc55-item-row py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs">
                    <div class="flex items-center gap-2.5">
                      <span class="w-5 text-[10px] font-mono font-bold text-slate-500">#{{ str_pad($pNum, 2, '0', STR_PAD_LEFT) }}</span>
                      <i class="fa-solid fa-circle-check text-emerald-400 text-xs"></i>
                      <span class="qc55-text-body text-slate-200 font-medium">{{ $pItem['name'] }}</span>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-3 pl-7 sm:pl-0">
                      <span class="qc55-text-sub text-[10px] text-slate-400 italic">{{ $pItem['spec'] }}</span>
                      <span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 text-[10px] font-bold whitespace-nowrap">
                        {{ $pItem['status'] }}
                      </span>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Luthier Note & Chữ Ký Bảo Chứng -->
      <div class="qc55-divider flex flex-col sm:flex-row items-center justify-between gap-6 pt-4 border-t border-white/10 text-xs">
        <div class="space-y-1.5 flex-1">
          <span class="qc55-text-sub text-[10px] text-slate-400 uppercase font-bold tracking-wider">Nhận Xét Của Thợ Đàn Phụ Trách:</span>
          <p class="qc55-text-body text-slate-300 italic text-xs leading-relaxed bg-white/5 p-3.5 rounded-xl border-l-2 border-amber-500">
            &ldquo;{{ $inspection->ghi_chu ?? 'Cây đàn có độ hoàn thiện xuất sắc. Các góc vát công thái học Forearm Bevel và Torso ôm trọn cơ thể, cần EndurNeck cân đối tuyệt đối. Dây đàn mượt mà, lực bấm nhẹ, hoàn toàn không bị rè phím. Sẵn sàng đồng hành cùng nghệ sĩ trong mọi buổi diễn.' }}&rdquo;
          </p>
        </div>

        <div class="text-center sm:text-right flex-shrink-0 space-y-1">
          <span class="qc55-text-sub text-[10px] text-slate-400 block uppercase tracking-wider">Chứng thực điện tử EMI Store</span>
          <div class="font-serif italic font-bold text-amber-400 text-base">Nguyen Tuan Luthier</div>
          <span class="text-[9px] text-slate-500 block font-mono">ID: EMI-QC55-MASTER-2026</span>
        </div>
      </div>

      <!-- ACTION BUTTONS -->
      <div class="no-print flex flex-wrap items-center justify-between gap-3 pt-6 border-t border-white/10">
        <div class="flex items-center gap-2">
          <button type="button" onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-print text-amber-400"></i>
            <span>In Bản Chứng Nhận</span>
          </button>
          <button type="button" onclick="copyCertificateLink()" id="btn-copy-cert" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white font-bold text-xs transition flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-share-nodes text-sky-400"></i>
            <span>Sao Chép Liên Kết</span>
          </button>
        </div>

        <a href="/san-pham" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition flex items-center gap-2">
          <i class="fa-solid fa-guitar"></i>
          <span>Khám Phá Thêm Nhạc Cụ</span>
        </a>
      </div>

    </div>

  <!-- TRƯỜNG HỢP 2: TÌM KIẾM NHƯNG KHÔNG CÓ KẾT QUẢ -->
  @elseif(request('code'))
    <div class="luxury-card max-w-2xl mx-auto p-8 sm:p-10 rounded-3xl text-center space-y-4 border-rose-500/30 shadow-2xl">
      <div class="w-16 h-16 mx-auto rounded-full bg-rose-500/10 border border-rose-500/30 text-rose-400 flex items-center justify-center text-3xl">
        <i class="fa-solid fa-triangle-exclamation"></i>
      </div>
      <div class="space-y-1">
        <h3 class="font-heading font-black text-xl text-white">Không Tìm Thấy Mã Kiểm Định: <span class="text-rose-400 font-mono">{{ request('code') }}</span></h3>
        <p class="text-xs text-slate-400 max-w-md mx-auto">
          Mã số này chưa được kích hoạt hoặc không tồn tại trong hệ thống. Vui lòng kiểm tra lại tem kiểm định dán trên cần đàn hoặc mã đơn hàng của bạn.
        </p>
      </div>

      <div class="flex flex-wrap items-center justify-center gap-2 pt-2">
        <a href="/kiem-dinh?code=QC55-1" class="px-4 py-2 rounded-xl bg-amber-500/20 text-amber-400 font-bold text-xs border border-amber-500/30 hover:bg-amber-500 hover:text-obsidian-950 transition">
          Xem Mẫu QC55-1
        </a>
        <a href="/kiem-dinh?code=QC55-2" class="px-4 py-2 rounded-xl bg-amber-500/20 text-amber-400 font-bold text-xs border border-amber-500/30 hover:bg-amber-500 hover:text-obsidian-950 transition">
          Xem Mẫu QC55-2
        </a>
        <a href="/kiem-dinh" class="px-4 py-2 rounded-xl bg-white/10 text-white font-bold text-xs hover:bg-white/20 transition">
          Xem Bộ Tiêu Chuẩn 55 Điểm
        </a>
      </div>
    </div>
  @endif

  <!-- BẢNG TIÊU CHUẨN 55 ĐIỂM KIỂM ĐỊNH TOÀN DIỆN (HIỂN THỊ CẢ KHI CHƯA SEARCH ĐỂ GIỚI THIỆU) -->
  <div class="space-y-8 pt-4">
    <div class="text-center max-w-3xl mx-auto space-y-2">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-[11px] font-bold uppercase tracking-wider border border-emerald-500/20">
        <i class="fa-solid fa-list-ol"></i> Bảng Danh Mục Toàn Diện
      </div>
      <h2 class="qc55-text-heading font-heading font-black text-2xl sm:text-3xl text-white">
        Tiêu Chuẩn 55 Điểm Kiểm Định QC55 Chi Tiết
      </h2>
      <p class="qc55-text-sub text-xs text-slate-400 leading-relaxed">
        Toàn bộ 55 hạng mục kiểm định được phân bổ chặt chẽ theo 5 bước quy trình, đảm bảo tính minh bạch và uy tín tuyệt đối chuẩn quốc tế.
      </p>
    </div>

    <!-- 5 STEPS OVERVIEW CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <div class="qc55-step-card luxury-card p-5 rounded-2xl space-y-2.5 border-amber-500/20">
        <div class="flex items-center justify-between">
          <span class="w-7 h-7 rounded-lg bg-amber-500/20 text-amber-400 font-black text-xs flex items-center justify-center">1</span>
          <span class="text-[10px] text-amber-400 font-bold">8 Điểm</span>
        </div>
        <h4 class="qc55-text-heading font-bold text-white text-xs">Cân Bằng Ẩm 24H</h4>
        <p class="qc55-text-sub text-[11px] text-slate-400 leading-relaxed">Đo độ ẩm thớ gỗ 45-50% RH, phòng vi khí hậu ổn định keo ghép và cần đàn sau vận chuyển.</p>
      </div>

      <div class="qc55-step-card luxury-card p-5 rounded-2xl space-y-2.5 border-emerald-500/20">
        <div class="flex items-center justify-between">
          <span class="w-7 h-7 rounded-lg bg-emerald-500/20 text-emerald-400 font-black text-xs flex items-center justify-center">2</span>
          <span class="text-[10px] text-emerald-400 font-bold">10 Điểm</span>
        </div>
        <h4 class="qc55-text-heading font-bold text-white text-xs">Thân Đàn Công Thái Học</h4>
        <p class="qc55-text-sub text-[11px] text-slate-400 leading-relaxed">Kiểm tra vết vát tì tay Forearm Bevel, hốc vát bụng Torso Carve, Neck Joint siêu mỏng và trọng lượng &lt; 2.5kg.</p>
      </div>

      <div class="qc55-step-card luxury-card p-5 rounded-2xl space-y-2.5 border-sky-500/20">
        <div class="flex items-center justify-between">
          <span class="w-7 h-7 rounded-lg bg-sky-500/20 text-sky-400 font-black text-xs flex items-center justify-center">3</span>
          <span class="text-[10px] text-sky-400 font-bold">15 Điểm</span>
        </div>
        <h4 class="qc55-text-heading font-bold text-white text-xs">Cần EndurNeck &amp; Phím</h4>
        <p class="qc55-text-sub text-[11px] text-slate-400 leading-relaxed">Cần bất đối xứng, góc phím quạt Multiscale, vát 45° bo cạnh phím Fret Ends êm tay, Action phím 12 đạt 1.5mm.</p>
      </div>

      <div class="qc55-step-card luxury-card p-5 rounded-2xl space-y-2.5 border-purple-500/20">
        <div class="flex items-center justify-between">
          <span class="w-7 h-7 rounded-lg bg-purple-500/20 text-purple-400 font-black text-xs flex items-center justify-center">4</span>
          <span class="text-[10px] text-purple-400 font-bold">12 Điểm</span>
        </div>
        <h4 class="qc55-text-heading font-bold text-white text-xs">Phần Cứng &amp; Điện Tử</h4>
        <p class="qc55-text-sub text-[11px] text-slate-400 leading-relaxed">Khóa Headless 1:18, đo DCR Pickup Alnico trên máy hiện sóng, bọc bạc Shielding chống ù và chiết áp CTS mượt mà.</p>
      </div>

      <div class="qc55-step-card luxury-card p-5 rounded-2xl space-y-2.5 border-rose-500/20">
        <div class="flex items-center justify-between">
          <span class="w-7 h-7 rounded-lg bg-rose-500/20 text-rose-400 font-black text-xs flex items-center justify-center">5</span>
          <span class="text-[10px] text-rose-400 font-bold">10 Điểm</span>
        </div>
        <h4 class="qc55-text-heading font-bold text-white text-xs">Intonation &amp; Đóng Gói</h4>
        <p class="qc55-text-sub text-[11px] text-slate-400 leading-relaxed">Ngữ điệu phím 12 lệch 0 cent, dưỡng dầu chanh mặt phím, dán tem QC55 và đóng gói 3 lớp chuẩn Thomann.</p>
      </div>
    </div>

    <!-- NẾU CHƯA SEARCH THÌ HIỂN THỊ BẢNG SỔ RA CẢ 55 TIÊU CHÍ ĐỂ KHÁCH HÀNG TỰ DO XEM -->
    @if(!isset($inspection) || !$inspection)
      <div class="luxury-card max-w-4xl mx-auto p-6 sm:p-8 rounded-3xl space-y-6 border-white/10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
          <div>
            <h3 class="qc55-text-heading font-heading font-black text-lg text-white flex items-center gap-2">
              <i class="fa-solid fa-clipboard-check text-amber-400"></i> Danh Mục Đầy Đủ 55 Điểm Kiểm Định
            </h3>
            <p class="qc55-text-sub text-xs text-slate-400 mt-0.5">Khám phá chi tiết cách các kỹ thuật viên EMI kiểm định nhạc cụ trước khi đến tay bạn.</p>
          </div>
          <div class="text-xs text-amber-400 font-bold">
            Tổng cộng: 55 Tiêu Chí
          </div>
        </div>

        <div class="space-y-4">
          @foreach($qc55Steps as $stepNum => $stepData)
            <div class="qc55-step-card rounded-2xl border border-white/10 bg-white/5 overflow-hidden">
              <div class="qc55-step-header px-5 py-3.5 flex items-center justify-between bg-white/5 border-b border-white/5">
                <div class="flex items-center gap-2.5">
                  <span class="w-6 h-6 rounded-lg bg-amber-500/20 text-amber-400 font-bold text-xs flex items-center justify-center">
                    {{ $stepNum }}
                  </span>
                  <span class="qc55-text-heading font-bold text-xs sm:text-sm text-white">{{ $stepData['title'] }}</span>
                </div>
                <span class="text-[10px] text-slate-400 font-mono">{{ $stepData['count'] }} Tiêu Chí</span>
              </div>
              <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
                @foreach($stepData['points'] as $pNum => $pItem)
                  <div class="qc55-item-row p-2 rounded-xl bg-white/5 flex items-start gap-2.5">
                    <span class="text-[10px] font-mono text-slate-500 mt-0.5">#{{ str_pad($pNum, 2, '0', STR_PAD_LEFT) }}</span>
                    <i class="fa-solid fa-circle-check text-emerald-400 text-xs mt-0.5 flex-shrink-0"></i>
                    <div>
                      <div class="qc55-text-body font-medium text-slate-200">{{ $pItem['name'] }}</div>
                      <div class="qc55-text-sub text-[10px] text-slate-400 italic">{{ $pItem['spec'] }}</div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif

  </div>

</div>

<!-- JAVASCRIPT LOGIC -->
<script>
  function toggleStepAccordion(stepNum) {
    const content = document.getElementById('accordion-content-' + stepNum);
    const icon = document.getElementById('accordion-icon-' + stepNum);
    if (!content) return;

    if (content.classList.contains('hidden')) {
      content.classList.remove('hidden');
      if (icon) icon.classList.add('rotate-180');
    } else {
      content.classList.add('hidden');
      if (icon) icon.classList.remove('rotate-180');
    }
  }

  function copyCertificateLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
      const btn = document.getElementById('btn-copy-cert');
      if (btn) {
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check text-emerald-400"></i><span>Đã Sao Chép Link!</span>';
        setTimeout(() => {
          btn.innerHTML = originalHtml;
        }, 2500);
      }
    });
  }
</script>
@endsection