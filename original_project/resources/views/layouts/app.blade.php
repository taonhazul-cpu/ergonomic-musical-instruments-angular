<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Shop Nhạc Cụ Công Thái Học - Hệ Thống Thương Mại Điện Tử Nhạc Cụ Cơ Sinh Học')</title>
  <meta name="description" content="@yield('meta_description', 'Hệ thống phân phối nhạc cụ công thái học hàng đầu: Đàn Headless Strandberg, Bass Fanned-Fret Dingwall, Guitar Ibanez Q, Ghế Ahead Spinal-G, và phụ kiện bảo vệ cơ xương khớp cho nhạc công.')">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('images/logo_icon.png') }}">
  <link rel="shortcut icon" href="{{ asset('images/logo_icon.png') }}" type="image/png">
  <link rel="apple-touch-icon" href="{{ asset('images/logo_icon.png') }}">

  <!-- Fonts & Icons (Hỗ trợ chuẩn 100% tiếng Việt không lỗi font) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            obsidian: {
              950: '#04070e',
              900: '#080c14',
              850: '#0c121e',
              800: '#111827',
              700: '#1e293b',
              600: '#334155'
            },
            gold: {
              400: '#fbbf24',
              500: '#f59e0b',
              600: '#d97706',
              700: '#b45309'
            },
            emerald: {
              400: '#34d399',
              500: '#10b981',
              600: '#059669'
            }
          },
          fontFamily: {
            heading: ['"Be Vietnam Pro"', '"Plus Jakarta Sans"', 'sans-serif'],
            sans: ['"Plus Jakarta Sans"', '"Be Vietnam Pro"', 'sans-serif']
          }
        }
      }
    }
  </script>

  <style>
    /* Ẩn bong bóng tròn biểu tượng Google Translate và thanh banner, giữ tiến trình dịch hoạt động mượt mà không lỗi */
    .goog-te-banner-frame,
    .goog-te-banner-frame.skiptranslate,
    #goog-gt-tt,
    .goog-te-balloon-frame,
    div[id^="goog-gt-"],
    .VIpgJd-ZVi9od-aZ2wEe-wOHMyf,
    .VIpgJd-ZVi9od-aZ2wEe-wOHMyf-ti6hGc,
    .VIpgJd-ZVi9od-l4eHX-hSRLGd,
    .VIpgJd-ZVi9od-OR95Rare-element,
    .VIpgJd-yAWNEb-VIpgJd-fmcmS-sn54Q,
    .VIpgJd-ZVi9od-xl07Ob-OEVmcd,
    .goog-te-spinner-pos {
      display: none !important;
      visibility: hidden !important;
      opacity: 0 !important;
      pointer-events: none !important;
    }
    #google_translate_element {
      display: none !important;
    }
    body {
      top: 0px !important;
      position: static !important;
      background-color: #080c14;
      color: #e2e8f0;
      font-family: 'Plus Jakarta Sans', 'Be Vietnam Pro', sans-serif;
    }
    .gold-gradient-text {
      background: linear-gradient(135deg, #fef08a 0%, #f59e0b 50%, #b45309 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .luxury-card {
      background: linear-gradient(180deg, rgba(18, 26, 45, 0.8) 0%, rgba(12, 18, 30, 0.95) 100%);
      border: 1px solid rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .luxury-card:hover {
      border-color: rgba(245, 158, 11, 0.4);
      transform: translateY(-4px);
      box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.6), 0 0 20px -5px rgba(245, 158, 11, 0.15);
    }
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #334155;
      border-radius: 9999px;
    }
    .goog-te-banner-frame, iframe.goog-te-banner-frame { display: none !important; }
    body { top: 0px !important; position: static !important; }
    #goog-gt-tt, .goog-te-balloon-frame { display: none !important; }
    .goog-text-highlight { background-color: transparent !important; box-shadow: none !important; }
    .skiptranslate:not(.emi-allow) { display: none !important; }
    font, font * {
      font-family: inherit !important;
      font-size: inherit !important;
      line-height: inherit !important;
      color: inherit !important;
      background: none !important;
      box-shadow: none !important;
      border: none !important;
      text-decoration: none !important;
    }
  </style>

  <!-- Theme Light Overrides -->
  <link rel="stylesheet" href="/css/theme-light.css">
  <script>
    if (localStorage.getItem('emi_theme') === 'light') {
      document.documentElement.classList.add('theme-light');
    }
  </script>

  @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-amber-500 selection:text-slate-950">

  <!-- TOP TRUST & VALUE BAR (Tín Hiệu Uy Tín Kinh Doanh) -->
  <div class="bg-gradient-to-r from-obsidian-950 via-obsidian-900 to-obsidian-950 border-b border-white/5 text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 text-slate-400">
      <div class="flex items-center gap-6 overflow-x-auto custom-scrollbar whitespace-nowrap">
        <span class="flex items-center gap-1.5 text-amber-400 font-medium">
          <i class="fa-solid fa-certificate text-amber-500"></i>
          <span>Quy Trình 5 Bước QC55</span>
        </span>
        <span class="hidden sm:flex items-center gap-1.5">
          <i class="fa-solid fa-shield-halved text-emerald-400"></i>
          <span>Bảo Hành 3 Năm & Dùng Thử 30 Ngày Thomann</span>
        </span>
        <span class="hidden md:flex items-center gap-1.5">
          <i class="fa-solid fa-truck-fast text-sky-400"></i>
          <span>Đóng Gói 3 Lớp & Cân Bằng Ẩm 24h</span>
        </span>
        <span class="hidden lg:flex items-center gap-1.5">
          <i class="fa-solid fa-credit-card text-amber-400"></i>
          <span>Trả Góp 0% Thẻ Tín Dụng</span>
        </span>
      </div>

      <div class="flex items-center gap-4 text-xs font-semibold">
        <a href="/kiem-dinh" class="hover:text-amber-400 transition flex items-center gap-1">
          <i class="fa-solid fa-magnifying-glass-chart"></i> Tra Cứu QC55
        </a>
        <span class="text-slate-700">|</span>
        <a href="/thu-cu-doi-moi" class="hover:text-amber-400 transition flex items-center gap-1 text-amber-400">
          <i class="fa-solid fa-repeat"></i> Thu Cũ Đổi Mới
        </a>
        <span class="text-slate-700">|</span>
        @auth
          <div class="relative group" id="user-menu-container">
            <button id="user-menu-btn" type="button" class="flex items-center gap-1.5 hover:text-white transition py-1 cursor-pointer">
              <i class="fa-solid fa-circle-user text-amber-400 text-sm"></i>
              <span>{{ Auth::user()->name }}</span>
              <i class="fa-solid fa-chevron-down text-[10px] transition group-hover:rotate-180"></i>
            </button>
            <!-- Dropdown menu với cầu đệm hover (pt-1.5 + pseudo bridge) ngăn mất menu -->
            <div id="user-menu-dropdown" class="absolute right-0 top-full pt-1.5 w-48 hidden group-hover:block z-50 before:content-[''] before:absolute before:-top-3 before:left-0 before:right-0 before:h-3">
              <div class="bg-obsidian-800 border border-slate-700 rounded-xl shadow-2xl py-1.5 overflow-hidden">
                <a href="/khach-hang" onclick="if (window.location.pathname.includes('khach-hang') && typeof switchCustomerTab === 'function') { switchCustomerTab('profile'); const d = document.getElementById('user-menu-dropdown'); if(d) d.classList.remove('!block'); }" class="flex items-center gap-2.5 px-4 py-2 text-xs text-amber-400 hover:bg-slate-700/80 font-bold transition">
                  <i class="fa-solid fa-id-card"></i>
                  <span>Thông Tin Khách Hàng</span>
                </a>
                <a href="/khach-hang#orders" onclick="if (window.location.pathname.includes('khach-hang') && typeof switchCustomerTab === 'function') { switchCustomerTab('orders'); const d = document.getElementById('user-menu-dropdown'); if(d) d.classList.remove('!block'); }" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-slate-700/80 transition">
                  <i class="fa-solid fa-box-open"></i>
                  <span>Lịch Sử Đơn Hàng</span>
                </a>
                <a href="/khach-hang#security" onclick="if (window.location.pathname.includes('khach-hang') && typeof switchCustomerTab === 'function') { switchCustomerTab('security'); const d = document.getElementById('user-menu-dropdown'); if(d) d.classList.remove('!block'); }" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-slate-700/80 transition">
                  <i class="fa-solid fa-key"></i>
                  <span>Đổi Mật Khẩu</span>
                </a>
                @if(Auth::user()->vai_tro === 1)
                  <a href="/admin" class="flex items-center gap-2.5 px-4 py-2 text-xs text-emerald-400 hover:bg-slate-700/80 font-bold transition">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Trang Quản Trị</span>
                  </a>
                @endif
                <form action="/dang-xuat" method="POST" class="m-0 border-t border-white/5 pt-1">
                  @csrf
                  <button type="submit" class="w-full flex items-center gap-2.5 text-left px-4 py-2 text-xs text-rose-400 hover:bg-slate-700/80 transition cursor-pointer">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Đăng Xuất</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
          <script>
            document.addEventListener('DOMContentLoaded', function() {
              const btn = document.getElementById('user-menu-btn');
              const menu = document.getElementById('user-menu-dropdown');
              const container = document.getElementById('user-menu-container');
              if (btn && menu) {
                btn.addEventListener('click', function(e) {
                  e.stopPropagation();
                  menu.classList.toggle('!block');
                });
                document.addEventListener('click', function(e) {
                  if (container && !container.contains(e.target)) {
                    menu.classList.remove('!block');
                  }
                });
              }
            });
          </script>
        @else
          <a href="/dang-nhap" class="hover:text-amber-400 transition flex items-center gap-1">
            <i class="fa-regular fa-user"></i> Đăng Nhập
          </a>
        @endauth
        <span class="text-slate-700 hidden sm:inline">|</span>
        <!-- TOP BAR LANG & THEME QUICK TOGGLE -->
        <button type="button" class="emi-lang-toggle-btn notranslate hover:text-amber-400 transition flex items-center gap-1 cursor-pointer bg-transparent border-0 text-slate-300 p-0" translate="no" title="Chuyển đổi ngôn ngữ Việt / Anh">
          <span class="text-xs notranslate" translate="no">🇻🇳</span> <span class="font-bold text-[11px] notranslate" translate="no">VI</span>
        </button>
        <button type="button" class="emi-theme-toggle-btn notranslate hover:text-amber-400 transition flex items-center gap-1 cursor-pointer bg-transparent border-0 text-slate-300 p-0" translate="no" title="Chế độ Sáng / Tối">
          <i class="fa-solid fa-moon text-amber-400"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- MAIN NAVIGATION HEADER -->
  <header class="sticky top-0 z-40 bg-obsidian-900/95 backdrop-blur-md border-b border-white/10 transition">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-6">

      <!-- BRAND LOGO -->
      <a href="/" class="flex items-center gap-3.5 flex-shrink-0 group">
        <div class="w-11 h-11 rounded-2xl bg-white/95 p-1 flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:scale-105 transition overflow-hidden">
          <img src="{{ asset('images/logo_icon.png') }}" alt="Shop Nhạc Cụ Công Thái Học" class="w-full h-full object-contain">
        </div>
        <div>
          <div class="font-heading font-extrabold text-xl tracking-wider text-white flex items-center gap-1.5">
            SHOP NHẠC CỤ <span class="gold-gradient-text">CÔNG THÁI HỌC</span>
          </div>
          <div class="text-[10px] tracking-widest text-slate-400 uppercase font-semibold">
            Biomechanical Musical Gear • EMI Store
          </div>
        </div>
      </a>

      <!-- SEARCH BAR WITH LIVE AUTOCOMPLETE (DESKTOP & TABLET) -->
      <div class="hidden md:flex flex-1 max-w-xl items-center relative search-container" id="header-search-container">
        <form action="/san-pham" method="GET" class="w-full relative" id="header-search-form" autocomplete="off">
          <input type="text" name="q" id="header-search-input" value="{{ request('q') }}" placeholder="Tìm đàn Headless, phím quạt, ghế rãnh cột sống, giảm đau cổ tay..." 
                 class="w-full bg-obsidian-800/90 border border-slate-700/80 rounded-full py-2.5 pl-11 pr-28 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition shadow-inner">
          <div class="absolute left-4 top-3 text-slate-400 text-xs flex items-center pointer-events-none">
            <i class="fa-solid fa-magnifying-glass" id="header-search-icon"></i>
            <i class="fa-solid fa-spinner fa-spin hidden text-amber-400" id="header-search-spinner"></i>
          </div>
          <button type="button" id="header-search-clear" class="absolute right-24 top-2.5 text-slate-400 hover:text-white text-xs w-5 h-5 items-center justify-center rounded-full bg-white/10 hidden cursor-pointer transition" title="Xóa từ khóa">
            <i class="fa-solid fa-xmark text-[10px]"></i>
          </button>
          <button type="submit" class="absolute right-1.5 top-1.5 px-3.5 py-1.5 rounded-full bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-xs transition shadow-sm">
            Tìm kiếm
          </button>
        </form>

        <!-- LIVE AUTOCOMPLETE POPUP (HIỆN NHỎ SẢN PHẨM ĐỂ CHỌN) -->
        <div id="header-search-dropdown" class="emi-live-search-dropdown absolute left-0 right-0 top-full mt-2 bg-obsidian-900 border border-amber-500/40 rounded-2xl shadow-2xl overflow-hidden z-50 hidden backdrop-blur-xl">
        </div>
      </div>

      <!-- RIGHT ACTIONS & DIAGNOSTIC CTA -->
      <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
        
        <!-- NÚT TÌM KIẾM DÀNH CHO MOBILE -->
        <button type="button" id="mobile-search-toggle-btn" class="md:hidden p-2 rounded-xl bg-obsidian-800 border border-slate-700/80 text-amber-400 hover:border-amber-400 transition flex items-center justify-center w-9 h-9 cursor-pointer" title="Tìm kiếm nhạc cụ">
          <i class="fa-solid fa-magnifying-glass text-sm"></i>
        </button>

        <!-- NÚT ĐỔI MÀU SÁNG / TỐI -->
        <button type="button" class="emi-theme-toggle-btn notranslate p-2 rounded-xl bg-obsidian-800 border border-slate-700/80 text-amber-400 hover:border-amber-400 transition flex items-center justify-center w-9 h-9 cursor-pointer" translate="no" title="Chuyển chế độ Sáng / Tối">
          <i class="fa-solid fa-moon text-sm"></i>
        </button>

        <!-- NÚT CHUYỂN ĐỔI NGÔN NGỮ VIỆT - ANH -->
        <button type="button" class="emi-lang-toggle-btn notranslate px-2 py-1 rounded-xl bg-obsidian-800 border border-slate-700/80 text-xs font-bold text-slate-300 hover:text-white hover:border-amber-400 transition flex items-center gap-1.5 h-9 cursor-pointer" translate="no" title="Chuyển đổi ngôn ngữ Việt / Anh">
          <span class="text-sm notranslate" translate="no">🇻🇳</span>
          <span class="font-bold text-[11px] notranslate" translate="no">VI</span>
        </button>

        <!-- NÚT CHUẨN ĐOÁN THỂ TRẠNG ĐỘT PHÁ (Unique Fit Finder) -->
        <a href="/san-pham?finder=open#fit-finder" class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gradient-to-r from-amber-500/20 to-emerald-500/20 border border-amber-500/40 text-amber-300 hover:text-white hover:border-amber-400 hover:bg-amber-500/30 font-bold text-xs transition shadow-sm">
          <i class="fa-solid fa-stethoscope text-emerald-400 animate-pulse"></i>
          <span>Chuẩn Đoán Thể Trạng</span>
        </a>

        <!-- USER ACCOUNT / LOGIN ON NAVBAR -->
        @auth
          <div class="relative group/navuser" id="navbar-user-container">
            <button type="button" id="navbar-user-btn" class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-obsidian-800 border border-slate-700/80 hover:border-amber-400 text-white transition h-9 cursor-pointer shadow-sm group">
              <i class="fa-solid fa-circle-user text-amber-400 text-sm"></i>
              <span class="text-xs font-semibold max-w-[100px] truncate hidden md:inline">{{ Auth::user()->name }}</span>
              <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition group-hover:rotate-180"></i>
            </button>
            <!-- Dropdown Menu với cầu đệm hover -->
            <div id="navbar-user-dropdown" class="absolute right-0 top-full pt-1.5 w-52 hidden group-hover/navuser:block z-50 before:content-[''] before:absolute before:-top-3 before:left-0 before:right-0 before:h-3">
              <div class="bg-obsidian-800 border border-slate-700 rounded-xl shadow-2xl py-2 overflow-hidden">
                <div class="px-4 py-2 border-b border-white/10 mb-1">
                  <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</div>
                  <div class="text-[10px] text-slate-400 truncate">{{ Auth::user()->email }}</div>
                </div>
                <a href="/khach-hang" onclick="if (window.location.pathname.includes('khach-hang') && typeof switchCustomerTab === 'function') { switchCustomerTab('profile'); }" class="flex items-center gap-2.5 px-4 py-2 text-xs text-amber-400 hover:bg-slate-700/80 font-bold transition">
                  <i class="fa-solid fa-id-card w-4"></i>
                  <span>Thông Tin Khách Hàng</span>
                </a>
                <a href="/khach-hang#orders" onclick="if (window.location.pathname.includes('khach-hang') && typeof switchCustomerTab === 'function') { switchCustomerTab('orders'); }" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-slate-700/80 transition">
                  <i class="fa-solid fa-box-open w-4 text-slate-400"></i>
                  <span>Lịch Sử Đơn Hàng</span>
                </a>
                @if(Auth::user()->vai_tro === 1)
                  <a href="/admin" class="flex items-center gap-2.5 px-4 py-2 text-xs text-emerald-400 hover:bg-slate-700/80 font-bold transition">
                    <i class="fa-solid fa-gauge-high w-4"></i>
                    <span>Trang Quản Trị</span>
                  </a>
                @endif
                <a href="/khach-hang#security" onclick="if (window.location.pathname.includes('khach-hang') && typeof switchCustomerTab === 'function') { switchCustomerTab('security'); }" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-slate-700/80 transition">
                  <i class="fa-solid fa-key w-4 text-slate-400"></i>
                  <span>Đổi Mật Khẩu</span>
                </a>
                <form action="/dang-xuat" method="POST" class="m-0 mt-1 pt-1 border-t border-white/5">
                  @csrf
                  <button type="submit" class="w-full flex items-center gap-2.5 text-left px-4 py-2 text-xs text-rose-400 hover:bg-slate-700/80 transition cursor-pointer">
                    <i class="fa-solid fa-right-from-bracket w-4"></i>
                    <span>Đăng Xuất</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
          <script>
            document.addEventListener('DOMContentLoaded', function() {
              const navBtn = document.getElementById('navbar-user-btn');
              const navMenu = document.getElementById('navbar-user-dropdown');
              const navContainer = document.getElementById('navbar-user-container');
              if (navBtn && navMenu) {
                navBtn.addEventListener('click', function(e) {
                  e.stopPropagation();
                  navMenu.classList.toggle('!block');
                });
                document.addEventListener('click', function(e) {
                  if (navContainer && !navContainer.contains(e.target)) {
                    navMenu.classList.remove('!block');
                  }
                });
              }
            });
          </script>
        @else
          <a href="/dang-nhap" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-obsidian-800 border border-slate-700/80 hover:border-amber-400 text-slate-200 hover:text-white transition h-9 font-semibold text-xs shadow-sm group" title="Đăng nhập tài khoản">
            <i class="fa-regular fa-circle-user text-sm text-amber-400 group-hover:scale-110 transition-transform"></i>
            <span class="hidden sm:inline">Đăng Nhập</span>
          </a>
        @endauth

        <!-- CART BUTTON -->
        @php
          $cartCount = count(session()->get('cart', []));
        @endphp
        <a href="/gio-hang" class="relative p-2.5 rounded-xl bg-obsidian-800 border border-slate-700/80 text-white hover:border-amber-500 transition group">
          <i class="fa-solid fa-bag-shopping text-base group-hover:text-amber-400 transition"></i>
          @if($cartCount > 0)
            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-amber-500 text-obsidian-950 rounded-full font-black text-[10px] flex items-center justify-center shadow-md">
              {{ $cartCount }}
            </span>
          @endif
        </a>
      </div>
    </div>

    <!-- MOBILE SEARCH BAR DRAWER (HIỂN THỊ KHI BẤM NÚT TÌM KIẾM TRÊN MOBILE) -->
    <div id="mobile-search-bar" class="md:hidden px-4 pb-3 pt-2 border-t border-white/10 hidden bg-obsidian-950/98 relative search-container">
      <form action="/san-pham" method="GET" class="w-full relative" id="mobile-search-form" autocomplete="off">
        <input type="text" name="q" id="mobile-search-input" value="{{ request('q') }}" placeholder="Tìm đàn Headless, phím quạt, ghế rãnh..." 
               class="w-full bg-obsidian-800/95 border border-slate-700/80 rounded-full py-2.5 pl-10 pr-24 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-amber-500 shadow-inner">
        <div class="absolute left-3.5 top-3 text-slate-400 text-xs pointer-events-none flex items-center">
          <i class="fa-solid fa-magnifying-glass" id="mobile-search-icon"></i>
          <i class="fa-solid fa-spinner fa-spin hidden text-amber-400" id="mobile-search-spinner"></i>
        </div>
        <button type="button" id="mobile-search-clear" class="absolute right-20 top-2.5 text-slate-400 hover:text-white text-xs w-5 h-5 items-center justify-center rounded-full bg-white/10 hidden cursor-pointer transition" title="Xóa từ khóa">
          <i class="fa-solid fa-xmark text-[10px]"></i>
        </button>
        <button type="submit" class="absolute right-1.5 top-1.5 px-3.5 py-1.5 rounded-full bg-amber-500 text-obsidian-950 font-bold text-xs">
          Tìm
        </button>
      </form>

      <!-- LIVE AUTOCOMPLETE POPUP FOR MOBILE -->
      <div id="mobile-search-dropdown" class="emi-live-search-dropdown absolute left-4 right-4 top-full mt-1 bg-obsidian-900 border border-amber-500/40 rounded-2xl shadow-2xl overflow-hidden z-50 hidden backdrop-blur-xl">
      </div>
    </div>

    <!-- SUB-NAVIGATION: 3-TIER FUNNEL & CATEGORIES -->
    <nav class="bg-obsidian-950/80 border-t border-white/5 px-4 hidden md:block">
      <div class="max-w-7xl mx-auto flex items-center justify-between text-xs py-2.5">
        <div class="flex items-center gap-6 font-semibold">
          <a href="/" class="hover:text-amber-400 transition {{ request()->is('/') ? 'text-amber-400' : 'text-slate-300' }}">Trang chủ</a>
          <a href="/san-pham" class="hover:text-amber-400 transition {{ request()->is('san-pham*') && !request('tier') ? 'text-amber-400' : 'text-slate-300' }}">Tất Cả 100 Nhạc Cụ</a>
          
          <!-- 3 TIER PRODUCT FUNNEL LINKS -->
          <a href="/san-pham?tier=entry" class="hover:text-emerald-400 transition flex items-center gap-1.5 {{ request('tier') === 'entry' ? 'text-emerald-400 font-bold' : 'text-slate-400' }}">
            <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Phổ Thông & Phụ Kiện (&lt; 5M)
          </a>
          <a href="/san-pham?tier=mid" class="hover:text-amber-400 transition flex items-center gap-1.5 {{ request('tier') === 'mid' ? 'text-amber-400 font-bold' : 'text-slate-400' }}">
            <span class="w-2 h-2 rounded-full bg-amber-400"></span> Tầm Trung Đa Dụng (5 - 25M)
          </a>
          <a href="/san-pham?tier=flagship" class="hover:text-purple-400 transition flex items-center gap-1.5 {{ request('tier') === 'flagship' ? 'text-purple-400 font-bold' : 'text-slate-400' }}">
            <span class="w-2 h-2 rounded-full bg-purple-400"></span> Flagship Custom Shop (&gt; 25M)
          </a>

          <a href="/kiem-dinh" class="hover:text-amber-400 transition {{ request()->is('kiem-dinh*') ? 'text-amber-400 font-bold' : 'text-slate-300' }}">Quy Trình 5 Bước</a>
          <a href="/thu-cu-doi-moi" class="hover:text-amber-400 transition {{ request()->is('thu-cu-doi-moi*') ? 'text-amber-400 font-bold' : 'text-slate-300' }}">Thu Cũ Đổi Mới</a>
          <a href="/bai-viet" class="hover:text-amber-400 transition {{ request()->is('bai-viet*') ? 'text-amber-400 font-bold' : 'text-slate-300' }}">Cẩm Nang Sức Khỏe</a>
          <a href="/gioi-thieu" class="hover:text-amber-400 transition {{ request()->is('gioi-thieu*') ? 'text-amber-400 font-bold' : 'text-slate-300' }}">Giới Thiệu</a>
          <a href="/lien-he" class="hover:text-amber-400 transition {{ request()->is('lien-he*') ? 'text-amber-400 font-bold' : 'text-slate-300' }}">Liên Hệ</a>
        </div>

        <div class="text-[11px] text-slate-400 flex items-center gap-2">
          <i class="fa-solid fa-headset text-amber-500"></i> Hotline Kỹ Thuật: <span class="text-white font-bold">1900 6868</span>
        </div>
      </div>
    </nav>
  </header>

  <!-- FLASH ALERTS -->
  @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
      <div class="bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 p-4 rounded-2xl flex items-center gap-3 text-sm">
        <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
        <span>{{ session('success') }}</span>
      </div>
    </div>
  @endif

  @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
      <div class="bg-rose-500/15 border border-rose-500/40 text-rose-300 p-4 rounded-2xl flex items-center gap-3 text-sm">
        <i class="fa-solid fa-circle-exclamation text-rose-400 text-lg"></i>
        <span>{{ session('error') }}</span>
      </div>
    </div>
  @endif

  <!-- MAIN CONTENT -->
  <main class="flex-grow">
    @yield('content')
  </main>

  <!-- LUXURY FOOTER -->
  <footer class="bg-obsidian-950 border-t border-white/10 mt-20 pt-16 pb-12 text-slate-400 text-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Top 4 Value Pillars -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 pb-12 border-b border-white/5">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 text-xl flex-shrink-0">
            <i class="fa-solid fa-certificate"></i>
          </div>
          <div>
            <h4 class="text-sm font-bold text-white mb-1">Quy Trình 5 Bước QC55</h4>
            <p class="text-slate-400 leading-relaxed">Mỗi nhạc cụ đều được Luthier đo đạc Action, Relief và cân bằng ẩm trước khi xuất kho.</p>
          </div>
        </div>

        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 text-xl flex-shrink-0">
            <i class="fa-solid fa-shield-heart"></i>
          </div>
          <div>
            <h4 class="text-sm font-bold text-white mb-1">Bảo Hành 3 Năm Toàn Diện</h4>
            <p class="text-slate-400 leading-relaxed">Chính sách cam kết tiêu chuẩn Thomann Châu Âu, 30 ngày đổi trả không rủi ro.</p>
          </div>
        </div>

        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-sky-500/10 border border-sky-500/20 flex items-center justify-center text-sky-400 text-xl flex-shrink-0">
            <i class="fa-solid fa-hand-holding-medical"></i>
          </div>
          <div>
            <h4 class="text-sm font-bold text-white mb-1">Chuẩn Đoán Cơ Sinh Học</h4>
            <p class="text-slate-400 leading-relaxed">Đo lường chỉ số EMI Score™ bảo vệ cột sống, cổ tay và phòng ngừa tổn thương PRMDs.</p>
          </div>
        </div>

        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-purple-400 text-xl flex-shrink-0">
            <i class="fa-solid fa-box-open"></i>
          </div>
          <div>
            <h4 class="text-sm font-bold text-white mb-1">Setup Cá Nhân Hóa Cỡ Tay</h4>
            <p class="text-slate-400 leading-relaxed">Tùy biến độ cao phím và cỡ dây riêng theo kích thước bàn tay S / M / L của khách hàng.</p>
          </div>
        </div>
      </div>

      <!-- Links Grid -->
      <div class="grid grid-cols-2 md:grid-cols-5 gap-8 py-12 border-b border-white/5">
        <div class="col-span-2 space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/95 p-1 flex items-center justify-center overflow-hidden shadow">
              <img src="{{ asset('images/logo_icon.png') }}" alt="Shop Nhạc Cụ Công Thái Học" class="w-full h-full object-contain">
            </div>
            <span class="font-heading font-extrabold text-lg text-white">SHOP NHẠC CỤ CÔNG THÁI HỌC</span>
          </div>
          <p class="text-slate-400 leading-relaxed max-w-sm">
            Hệ thống thương mại điện tử chuyên biệt tiên phong nghiên cứu và phân phối các dòng nhạc cụ tối ưu sinh học, phụ kiện giảm áp lực vai gáy và giải pháp biểu diễn không đau mỏi.
          </p>
          <div class="text-slate-300 space-y-1">
            <p><i class="fa-solid fa-location-dot mr-2 text-amber-500"></i> Trung Tâm Trải Nghiệm: Quận 1, TP. Hồ Chí Minh</p>
            <p><i class="fa-solid fa-phone mr-2 text-amber-500"></i> Tư Vấn Luthier: 1900 6868 (8:00 - 21:00)</p>
            <p><i class="fa-solid fa-envelope mr-2 text-amber-500"></i> info@nhaccucongthaihoc.vn</p>
          </div>
        </div>

        <div>
          <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4 font-heading">Phân Khúc Giá</h4>
          <ul class="space-y-2.5">
            <li><a href="/san-pham?tier=entry" class="hover:text-amber-400 transition">Phổ Thông & Phụ Kiện (&lt;5M)</a></li>
            <li><a href="/san-pham?tier=mid" class="hover:text-amber-400 transition">Tầm Trung & Nâng Cao (5-25M)</a></li>
            <li><a href="/san-pham?tier=flagship" class="hover:text-amber-400 transition">Flagship Custom Shop (&gt;25M)</a></li>
            <li><a href="/san-pham?sort=emi_desc" class="hover:text-amber-400 transition">Top Chỉ Số EMI Score™ Cao</a></li>
            <li><a href="/thu-cu-doi-moi" class="hover:text-amber-400 transition">Hồ Sơ Thu Cũ Đổi Mới</a></li>
          </ul>
        </div>

        <div>
          <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4 font-heading">Chuẩn Đoán Thể Trạng</h4>
          <ul class="space-y-2.5">
            <li><a href="/san-pham?trieu_chung=dau_co_tay" class="hover:text-amber-400 transition">Hội Chứng Ống Cổ Tay</a></li>
            <li><a href="/san-pham?trieu_chung=dau_vai" class="hover:text-amber-400 transition">Đau Mỏi Khớp Vai Gáy</a></li>
            <li><a href="/san-pham?trieu_chung=dau_lung" class="hover:text-amber-400 transition">Đau Thắt Lưng & Thoát Vị</a></li>
            <li><a href="/san-pham?trieu_chung=ngon_tay_ngan" class="hover:text-amber-400 transition">Nhạc Công Bàn Tay Nhỏ</a></li>
            <li><a href="/san-pham?trieu_chung=thinh_luc" class="hover:text-amber-400 transition">Bảo Vệ Thính Lực Biểu Diễn</a></li>
          </ul>
        </div>

        <div>
          <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4 font-heading">Chính Sách & Hỗ Trợ</h4>
          <ul class="space-y-2.5">
            <li><a href="/gioi-thieu" class="hover:text-amber-400 transition">Về Chúng Tôi (Sứ Mệnh EMI)</a></li>
            <li><a href="/lien-he" class="hover:text-amber-400 transition">Liên Hệ & Showroom Quận 1</a></li>
            <li><a href="/khach-hang" class="hover:text-amber-400 transition">Hồ Sơ Khách Hàng & Đơn Hàng</a></li>
            <li><a href="/kiem-dinh" class="hover:text-amber-400 transition">Biên Bản Kiểm Định QC55</a></li>
            <li><a href="/thu-cu-doi-moi" class="hover:text-amber-400 transition">Hồ Sơ Thu Cũ Đổi Mới</a></li>
            <li><a href="/bai-viet" class="hover:text-amber-400 transition">Cẩm Nang Sức Khỏe Nhạc Công</a></li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-slate-400 text-xs">
        <p>© 2026 Shop Nhạc Cụ Công Thái Học. Bản quyền thuộc về Đồ Án Môn Học Trường ITC. GVHD: KS. Huỳnh Luân.</p>
        <div class="flex items-center gap-4 text-base">
          <i class="fa-brands fa-cc-visa text-slate-400 hover:text-white transition"></i>
          <i class="fa-brands fa-cc-mastercard text-slate-400 hover:text-white transition"></i>
          <i class="fa-solid fa-qrcode text-amber-400" title="VietQR Napas247"></i>
          <span class="text-xs font-semibold text-slate-400">VietQR 24/7</span>
        </div>
      </div>

    </div>
  </footer>

  <!-- Theme, Language and Scroll-to-Top Engine -->
  <script src="/js/theme-lang.js"></script>

  <!-- Live Autocomplete Search Engine -->
  <script src="/js/live-search.js"></script>

  @stack('scripts')
</body>
</html>
