<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - EMI Admin Portal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/admin-assets/css/bootstrap.css">
    <link rel="stylesheet" href="/admin-assets/vendors/iconly/bold.css">
    <link rel="stylesheet" href="/admin-assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="/admin-assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="/admin-assets/css/app.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo_icon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body, .sidebar-wrapper, .card, table, input, select, textarea, button {
            font-family: 'Plus Jakarta Sans', 'Be Vietnam Pro', 'Nunito', sans-serif !important;
        }
        h1, h2, h3, h4, h5, h6, .sidebar-title, .modal-title {
            font-family: 'Be Vietnam Pro', 'Plus Jakarta Sans', sans-serif !important;
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- SIDEBAR -->
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href="/admin" class="fs-5 fw-bold text-primary d-flex align-items-center">
                                <img src="{{ asset('images/logo_icon.png') }}" alt="Logo" class="rounded-3 me-2 border shadow-sm" style="width: 38px; height: 38px; object-fit: contain; background: #fff; padding: 2px;"><span>EMI <span class="text-warning">ADMIN</span></span>
                            </a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>

                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">BẢNG ĐIỀU KHIỂN</li>
                        
                        <li class="sidebar-item {{ request()->is('admin') ? 'active' : '' }}">
                            <a href="/admin" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Tổng Quan (Dashboard)</span>
                            </a>
                        </li>

                        <li class="sidebar-title">QUẢN LÝ KINH DOANH</li>

                        <li class="sidebar-item {{ request()->is('admin/products*') ? 'active' : '' }}">
                            <a href="/admin/products" class='sidebar-link'>
                                <i class="bi bi-box-seam"></i>
                                <span>Nhạc Cụ Công Thái Học</span>
                            </a>
                        </li>

                        <li class="sidebar-item {{ request()->is('admin/orders*') ? 'active' : '' }}">
                            <a href="/admin/orders" class='sidebar-link'>
                                <i class="bi bi-cart-check-fill"></i>
                                <span>Đơn Hàng Khách Đặt</span>
                            </a>
                        </li>

                        <li class="sidebar-item {{ request()->is('admin/inspections*') ? 'active' : '' }}">
                            <a href="/admin/inspections" class='sidebar-link'>
                                <i class="bi bi-shield-check"></i>
                                <span>Kiểm Định QC55</span>
                            </a>
                        </li>

                        <li class="sidebar-item {{ request()->is('admin/trade-ins*') ? 'active' : '' }}">
                            <a href="/admin/trade-ins" class='sidebar-link'>
                                <i class="bi bi-arrow-repeat"></i>
                                <span>Thu Cũ Đổi Mới (Trade-in)</span>
                            </a>
                        </li>

                        <li class="sidebar-title">TIỆN ÍCH & HỆ THỐNG</li>

                        <li class="sidebar-item">
                            <a href="/" target="_blank" class='sidebar-link'>
                                <i class="bi bi-shop"></i>
                                <span>Xem Trang Bán Hàng</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <form action="/dang-xuat" method="POST" id="logout-form">
                                @csrf
                                <button type="submit" class="sidebar-link border-0 bg-transparent text-danger w-100 text-start">
                                    <i class="bi bi-box-arrow-right text-danger"></i>
                                    <span>Đăng Xuất</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div id="main">
            <header class="mb-3 d-flex justify-content-between align-items-center">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>

                <div class="user-menu ms-auto d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary emi-lang-toggle-btn notranslate d-flex align-items-center gap-1 shadow-sm" translate="no" title="Chuyển đổi ngôn ngữ Việt / Anh">
                        <span class="notranslate" translate="no">🇻🇳</span> <span class="fw-bold notranslate" translate="no">VI</span>
                    </button>
                    <a href="/" target="_blank" class="btn btn-sm btn-outline-primary d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="fa-solid fa-store"></i> <span>Xem Cửa Hàng</span>
                    </a>
                    <span class="ms-2 me-2 fw-bold text-gray-600">Xin chào, {{ auth()->user()->name ?? 'Quản Trị Viên' }}</span>
                    <div class="avatar avatar-md bg-primary text-white d-flex align-items-center justify-content-center rounded-circle">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                </div>
            </header>

            <div class="page-heading">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible show fade">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible show fade">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @yield('content')
            </div>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2026 &copy; Shop Nhạc Cụ Công Thái Học - Biomechanical Music Portal</p>
                    </div>
                    <div class="float-end">
                        <p>Đồ án Lập trình PHP2 - Khoa CNTT - Điện tử (ITC)</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="/admin-assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="/admin-assets/js/bootstrap.bundle.min.js"></script>
    <script src="/admin-assets/js/main.js"></script>
    <script src="/js/theme-lang.js"></script>
    @yield('scripts')
</body>
</html>
