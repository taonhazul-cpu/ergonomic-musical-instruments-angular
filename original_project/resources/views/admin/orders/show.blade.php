@extends('admin.layouts.app')

@section('title', 'Chi Tiết Đơn Hàng #' . $order->ma_don_hang)

@section('content')
<div class="page-title mb-4">
    <div class="row align-items-center">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark">Đơn Hàng: {{ $order->ma_don_hang }}</h3>
            <p class="text-subtitle text-muted">Ngày đặt: {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i:s') }}</p>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold mb-0">Danh Sách Nhạc Cụ Đặt Mua</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Nhạc Cụ</th>
                                <th>Đơn Giá</th>
                                <th>Số Lượng</th>
                                <th class="text-end">Thành Tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item->product->hinh_anh ?? 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?q=80&w=300' }}" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                        <div>
                                            <h6 class="mb-0 fw-bold">{{ $item->product->ten ?? 'Nhạc cụ' }}</h6>
                                            <span class="text-muted small">{{ $item->product->danh_muc ?? '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ number_format($item->gia, 0, ',', '.') }} ₫</td>
                                <td>{{ $item->so_luong }}</td>
                                <td class="text-end fw-bold">{{ number_format($item->gia * $item->so_luong, 0, ',', '.') }} ₫</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end text-muted">Phí giao hàng bảo hiểm:</td>
                                <td class="text-end fw-bold">{{ $order->phi_giao_hang > 0 ? number_format($order->phi_giao_hang, 0, ',', '.') . ' ₫' : 'Miễn phí' }}</td>
                            </tr>
                            @if($order->ma_giam_gia)
                            <tr>
                                <td colspan="3" class="text-end text-success">Mã giảm giá ({{ $order->ma_giam_gia }}):</td>
                                <td class="text-end text-success fw-bold">- Áp dụng</td>
                            </tr>
                            @endif
                            <tr class="fs-5">
                                <td colspan="3" class="text-end fw-bold">Tổng Thanh Toán:</td>
                                <td class="text-end fw-extrabold text-primary">{{ number_format($order->tong_tien_cuoi_cung, 0, ',', '.') }} ₫</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold mb-0">Biên Bản Kiểm Định QC55 (Quy Trình 5 Bước)</h5>
            </div>
            <div class="card-body">
                @if($order->inspection)
                <div class="p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-success font-monospace">{{ $order->inspection->ma_kiem_dinh }}</span>
                        <span class="text-muted small">Ngày: {{ \Carbon\Carbon::parse($order->inspection->ngay_kiem_dinh)->format('d/m/Y') }}</span>
                    </div>
                    <div class="row text-sm">
                        <div class="col-md-4"><strong>Luthier:</strong> {{ $order->inspection->ky_thuat_vien }}</div>
                        <div class="col-md-4"><strong>Action phím 1:</strong> {{ $order->inspection->action_phim_1 }}</div>
                        <div class="col-md-4"><strong>Action phím 12:</strong> {{ $order->inspection->action_phim_12 }}</div>
                    </div>
                    <div class="mt-2 text-muted small">
                        <strong>Ghi chú kỹ thuật:</strong> {{ $order->inspection->ghi_chu }}
                    </div>
                </div>
                @else
                <p class="text-muted">Chưa có biên bản kiểm định cho đơn hàng này.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- CẬP NHẬT TRẠNG THÁI -->
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold mb-0">Cập Nhật Tiến Trình</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Trạng thái đơn hàng</label>
                        <select name="trang_thai" class="form-select">
                            <option value="pending" {{ $order->trang_thai == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                            <option value="inspecting" {{ $order->trang_thai == 'inspecting' ? 'selected' : '' }}>Đang kiểm định QC55</option>
                            <option value="shipping" {{ $order->trang_thai == 'shipping' ? 'selected' : '' }}>Đang vận chuyển</option>
                            <option value="delivered" {{ $order->trang_thai == 'delivered' ? 'selected' : '' }}>Đã giao hàng</option>
                            <option value="cancelled" {{ $order->trang_thai == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Trạng thái thanh toán</label>
                        <select name="trang_thai_thanh_toan" class="form-select">
                            <option value="unpaid" {{ $order->trang_thai_thanh_toan == 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                            <option value="pending_deposit" {{ $order->trang_thai_thanh_toan == 'pending_deposit' ? 'selected' : '' }}>Chờ quét cọc (COD)</option>
                            <option value="deposit_paid" {{ $order->trang_thai_thanh_toan == 'deposit_paid' ? 'selected' : '' }}>Đã đặt cọc (COD)</option>
                            <option value="paid" {{ $order->trang_thai_thanh_toan == 'paid' ? 'selected' : '' }}>Đã thanh toán 100%</option>
                            <option value="refund_pending" {{ $order->trang_thai_thanh_toan == 'refund_pending' ? 'selected' : '' }}>Chờ hoàn tiền</option>
                            <option value="refunded" {{ $order->trang_thai_thanh_toan == 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                            <option value="cancelled" {{ $order->trang_thai_thanh_toan == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                        <i class="fa-solid fa-sync me-1"></i> Lưu Trạng Thái
                    </button>
                </form>
            </div>
        </div>

        @if($order->trang_thai === 'cancelled' || $order->thoi_diem_huy)
        <!-- THÔNG TIN HỦY ĐƠN & HOÀN TIỀN -->
        <div class="card shadow-sm border-0 border-start border-danger border-4 rounded-4 mb-4 bg-danger bg-opacity-10">
            <div class="card-header bg-transparent border-0 pt-4 pb-0">
                <h5 class="fw-bold text-danger mb-0"><i class="fa-solid fa-ban me-1"></i> Đơn Hàng Đã Hủy</h5>
            </div>
            <div class="card-body">
                <p class="mb-1 small"><strong>Thời gian hủy:</strong> {{ $order->thoi_diem_huy ? \Carbon\Carbon::parse($order->thoi_diem_huy)->format('d/m/Y H:i:s') : 'N/A' }}</p>
                @if($order->ly_do_huy)
                <p class="mb-2 small"><strong>Lý do:</strong> {{ $order->ly_do_huy }}</p>
                @endif
                @if($order->tai_khoan_hoan_tien)
                <div class="p-2 bg-white rounded-3 border">
                    <span class="text-muted d-block small"><strong>STK Nhận Hoàn Tiền:</strong></span>
                    <span class="text-danger fw-bold font-monospace">{{ $order->tai_khoan_hoan_tien }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- THÔNG TIN NGƯỜI NHẬN -->
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold mb-0">Thông Tin Giao Hàng</h5>
            </div>
            <div class="card-body">
                <p class="mb-1 fw-bold text-dark">{{ $order->ten_nguoi_nhan }}</p>
                <p class="mb-1 text-muted"><i class="fa-solid fa-phone me-2 text-primary"></i>{{ $order->dien_thoai_nguoi_nhan }}</p>
                <p class="mb-1 text-muted"><i class="fa-solid fa-location-dot me-2 text-primary"></i>{{ $order->dia_chi_nguoi_nhan }}</p>
                <p class="mb-0 text-muted"><i class="fa-solid fa-credit-card me-2 text-primary"></i>Hình thức: {{ strtoupper($order->phuong_thuc_thanh_toan) }}</p>
                @if($order->ghi_chu)
                <hr>
                <p class="mb-0 small text-muted"><strong>Ghi chú:</strong> {{ $order->ghi_chu }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
