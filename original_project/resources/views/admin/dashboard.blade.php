@extends('admin.layouts.app')

@section('title', 'Bảng Điều Khiển Tổng Quan')

@section('content')
<div class="page-title mb-4">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3 class="fw-bold text-dark">Tổng Quan Hoạt Động Cửa Hàng</h3>
            <p class="text-subtitle text-muted">Báo cáo chỉ số doanh số, đơn hàng và quy trình kiểm định nhạc cụ công thái học.</p>
        </div>
    </div>
</div>

<section class="row">
    <div class="col-12 col-lg-12">
        <!-- 4 KPI CARDS -->
        <div class="row">
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body px-3 py-4-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-icon purple d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-money-bill-wave text-white"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="text-muted font-semibold">Tổng Doanh Thu</h6>
                                <h5 class="font-extrabold mb-0 text-primary">{{ number_format($totalRevenue, 0, ',', '.') }} ₫</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body px-3 py-4-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-icon blue d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-cart-shopping text-white"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="text-muted font-semibold">Tổng Đơn Hàng</h6>
                                <h5 class="font-extrabold mb-0">{{ $totalOrders }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body px-3 py-4-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-icon green d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-guitar text-white"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="text-muted font-semibold">Nhạc Cụ Trong Kho</h6>
                                <h5 class="font-extrabold mb-0">{{ $totalProducts }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body px-3 py-4-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-icon red d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-users text-white"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="text-muted font-semibold">Khách Hàng</h6>
                                <h5 class="font-extrabold mb-0">{{ $totalCustomers }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($pendingTradeIns > 0)
        <div class="alert alert-warning d-flex align-items-center rounded-4 shadow-sm" role="alert">
            <i class="fa-solid fa-bell fs-4 me-3"></i>
            <div>
                <strong>Có {{ $pendingTradeIns }} yêu cầu Thu cũ đổi mới (Trade-in)</strong> đang chờ chuyên viên kỹ thuật thẩm định và định giá.
                <a href="/admin/trade-ins" class="alert-link ms-2">Xem danh sách ngay &rarr;</a>
            </div>
        </div>
        @endif

        <!-- ĐƠN HÀNG GẦN ĐÂY -->
        <div class="row">
            <div class="col-12 col-xl-8">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header d-flex justify-content-between align-items-center bg-white border-0 pt-4">
                        <h4 class="fw-bold mb-0">Đơn Hàng Gần Đây</h4>
                        <a href="/admin/orders" class="btn btn-sm btn-outline-primary rounded-pill">Xem tất cả</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-lg align-middle">
                                <thead>
                                    <tr>
                                        <th>Mã Đơn</th>
                                        <th>Khách Hàng</th>
                                        <th>Tổng Tiền</th>
                                        <th>Trạng Thái</th>
                                        <th>Hành Động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders as $o)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-primary font-monospace">{{ $o->ma_don_hang }}</span>
                                        </td>
                                        <td>
                                            <p class="font-bold mb-0">{{ $o->ten_nguoi_nhan }}</p>
                                            <span class="text-muted small">{{ $o->dien_thoai_nguoi_nhan }}</span>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ number_format($o->tong_tien_cuoi_cung, 0, ',', '.') }} ₫</span>
                                        </td>
                                        <td>
                                            {!! $o->status_badge !!}
                                        </td>
                                        <td>
                                            <a href="/admin/orders/{{ $o->id }}" class="btn btn-sm btn-light-primary rounded-pill">Chi tiết</a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Chưa có đơn hàng nào</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white border-0 pt-4">
                        <h4 class="fw-bold mb-0">Kiểm Định QC55</h4>
                        <p class="text-muted small">Quy trình 5 bước kiểm định QC55 gần nhất</p>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @forelse($recentInspections as $ins)
                            <div class="p-3 bg-light rounded-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-success font-monospace">{{ $ins->ma_kiem_dinh }}</span>
                                    <span class="text-muted small">{{ \Carbon\Carbon::parse($ins->ngay_kiem_dinh)->format('d/m/Y') }}</span>
                                </div>
                                <p class="fw-bold mb-1 small text-truncate">{{ $ins->product->ten ?? 'Nhạc cụ' }}</p>
                                <div class="d-flex justify-content-between text-muted small">
                                    <span>Action: {{ $ins->action_phim_12 }}</span>
                                    <span>Luthier: {{ $ins->ky_thuat_vien }}</span>
                                </div>
                            </div>
                            @empty
                            <p class="text-muted text-center py-4">Chưa có dữ liệu kiểm định</p>
                            @endforelse
                        </div>
                        <a href="/admin/inspections/create" class="btn btn-primary w-100 rounded-pill mt-2">
                            <i class="fa-solid fa-plus me-1"></i> Lập Biên Bản Kiểm Định
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
