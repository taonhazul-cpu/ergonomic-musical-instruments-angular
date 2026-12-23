<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng Nhập - Shop Nhạc Cụ Công Thái Học</title>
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
<body class="bg-slate-900 text-slate-100 flex items-center justify-center min-h-screen p-4 font-sans relative">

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
      <h1 class="text-xl font-bold text-white font-heading pt-2">Đăng Nhập Tài Khoản</h1>
      <p class="text-xs text-slate-400">Chào mừng bạn đến với Shop Nhạc Cụ Công Thái Học</p>
    </div>

    @if($errors->any())
    <div class="p-3 bg-red-500/10 border border-red-500/20 text-red-400 rounded-xl text-xs space-y-1">
      @foreach($errors->all() as $error)
      <p><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $error }}</p>
      @endforeach
    </div>
    @endif

    <!-- Login Form -->
    <form action="{{ url('/dang-nhap') }}" method="POST" class="space-y-4">
      @csrf
      
      <div>
        <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Địa chỉ Email</label>
        <input type="email" name="email" required value="{{ old('email', 'admin@musicstore.vn') }}" placeholder="name@example.com" class="w-full px-4 py-3 text-sm bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
      </div>

      <div>
        <div class="flex justify-between items-center mb-1">
          <label class="block text-xs font-bold text-slate-300 uppercase">Mật khẩu</label>
          <a href="/quen-mat-khau" class="text-xs text-amber-400 hover:underline">Quên mật khẩu?</a>
        </div>
        <input type="password" name="password" required value="password" placeholder="••••••••" class="w-full px-4 py-3 text-sm bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
      </div>

      <div class="flex items-center gap-2 text-xs text-slate-400">
        <input type="checkbox" name="remember" id="remember" class="rounded border-slate-700 bg-slate-900 text-amber-500">
        <label for="remember">Ghi nhớ đăng nhập</label>
      </div>

      <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-extrabold text-sm shadow-lg shadow-amber-600/30 transition">
        ĐĂNG NHẬP
      </button>

      <div class="text-center pt-2 p-2.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-xs text-slate-300 space-y-1">
        <div class="text-amber-400 font-bold flex items-center justify-center gap-1">
          <i class="fa-solid fa-key"></i> Tài khoản trải nghiệm:
        </div>
        <div>Admin: <code class="text-amber-300 font-semibold">admin@musicstore.vn</code></div>
        <div>Khách: <code class="text-amber-300 font-semibold">hoanganh.guitar@gmail.com</code></div>
        <div class="text-[11px] text-slate-400 pt-0.5">Mật khẩu: <code class="text-white font-bold bg-slate-900 px-1.5 py-0.5 rounded border border-slate-700">password</code> hoặc <code class="text-white font-bold bg-slate-900 px-1.5 py-0.5 rounded border border-slate-700">123456</code></div>
      </div>
    </form>

    <div class="text-center text-xs text-slate-400 pt-2 border-t border-slate-700/60">
      Chưa có tài khoản? <a href="/dang-ky" class="text-amber-400 font-bold hover:underline">Đăng ký tài khoản mới</a>
    </div>

  </div>

  <script src="/js/theme-lang.js"></script>
</body>
</html>
