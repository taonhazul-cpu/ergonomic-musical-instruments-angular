<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng Ký Tài Khoản - Shop Nhạc Cụ Công Thái Học</title>
  <link rel="icon" type="image/png" href="{{ asset('images/logo_icon.png') }}">
  <link rel="shortcut icon" href="{{ asset('images/logo_icon.png') }}" type="image/png">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            amber: { 50: '#fffbeb', 100: '#fef3c7', 500: '#f59e0b', 600: '#d97706', 700: '#b45309' },
            dark: { 900: '#0b0f19', 800: '#0f172a', 700: '#1e293b' }
          },
          fontFamily: { heading: ['"Be Vietnam Pro"', '"Plus Jakarta Sans"', 'sans-serif'], sans: ['"Plus Jakarta Sans"', '"Be Vietnam Pro"', 'sans-serif'] }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="/css/theme-light.css">
  <script>
    if (localStorage.getItem('emi_theme') === 'light') {
      document.documentElement.classList.add('theme-light');
    }
  </script>
</head>
<body class="bg-slate-900 text-slate-100 flex items-center justify-center min-h-screen p-4 relative font-sans">

  <!-- Top Navigation Controls -->
  <div class="fixed top-4 right-4 flex items-center gap-2 z-50">
    <a href="/" class="p-2 rounded-xl bg-slate-800/90 border border-slate-700 text-slate-300 hover:text-amber-400 transition flex items-center justify-center w-9 h-9 shadow-lg" title="Về trang chủ">
      <i class="fa-solid fa-house text-sm"></i>
    </a>
    <button type="button" class="emi-theme-toggle-btn notranslate p-2 rounded-xl bg-slate-800/90 border border-slate-700 text-amber-400 hover:border-amber-400 transition flex items-center justify-center w-9 h-9 cursor-pointer shadow-lg" translate="no" title="Chế độ Sáng / Tối">
      <i class="fa-solid fa-moon text-sm notranslate" translate="no"></i>
    </button>
    <button type="button" class="emi-lang-toggle-btn notranslate px-2.5 py-1.5 rounded-xl bg-slate-800/90 border border-slate-700 text-xs font-bold text-slate-300 hover:text-white hover:border-amber-400 transition flex items-center gap-1.5 h-9 cursor-pointer shadow-lg" translate="no" title="Chuyển đổi ngôn ngữ Việt / Anh">
      <span class="text-sm notranslate" translate="no">🇻🇳</span> <span class="font-bold text-[11px] notranslate" translate="no">VI</span>
    </button>
  </div>

  <div class="w-full max-w-md bg-slate-800/90 border border-slate-700 rounded-3xl p-8 shadow-2xl space-y-6">
    
    <!-- Logo Header -->
    <div class="text-center space-y-2">
      <a href="/" class="inline-flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-white/95 p-1 flex items-center justify-center overflow-hidden shadow-lg shadow-amber-500/10">
          <img src="{{ asset('images/logo_icon.png') }}" alt="Logo" class="w-full h-full object-contain">
        </div>
        <span class="font-heading font-extrabold text-xl tracking-wider text-white">ERGONOMIC <span class="text-amber-400">INSTRUMENTS</span></span>
      </a>
      <h1 class="text-xl font-bold text-white font-heading pt-2">Tạo Tài Khoản Mới</h1>
      <p class="text-xs text-slate-400">Tham gia Shop Nhạc Cụ Công Thái Học nhận ưu đãi bảo vệ sức khỏe</p>
    </div>

    <!-- Errors display -->
    @if ($errors->any())
      <div class="bg-rose-500/20 border border-rose-500 text-rose-300 p-3.5 rounded-xl text-xs space-y-1">
        @foreach ($errors->all() as $error)
          <div><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $error }}</div>
        @endforeach
      </div>
    @endif

    <!-- Registration Form -->
    <form action="/dang-ky" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Họ và tên *</label>
        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nguyễn Văn A" class="w-full px-4 py-3 text-sm bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Email đăng nhập *</label>
        <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com" class="w-full px-4 py-3 text-sm bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Số điện thoại</label>
        <input type="tel" name="dien_thoai" value="{{ old('dien_thoai') }}" placeholder="0901234567" class="w-full px-4 py-3 text-sm bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Mật khẩu *</label>
        <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 text-sm bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Xác nhận mật khẩu *</label>
        <input type="password" name="password_confirmation" required placeholder="••••••••" class="w-full px-4 py-3 text-sm bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
      </div>

      <div class="flex items-center gap-2 text-xs text-slate-400 pt-1">
        <input type="checkbox" required class="rounded border-slate-700 bg-slate-900 text-amber-500" checked>
        <span>Tôi đồng ý với <a href="#" class="text-amber-400 underline">Điều khoản & Chính sách</a></span>
      </div>

      <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-extrabold text-sm shadow-lg shadow-amber-600/30 transition">
        ĐĂNG KÝ NGAY
      </button>
    </form>

    <div class="text-center text-xs text-slate-400 pt-2 border-t border-slate-700/60">
      Đã có tài khoản? <a href="/dang-nhap" class="text-amber-400 font-bold hover:underline">Đăng nhập tại đây</a>
    </div>

  </div>

  <script src="/js/theme-lang.js"></script>
</body>
</html>
