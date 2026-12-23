@extends('admin.layouts.app')

@section('title', 'Quản Lý Đơn Hàng')

@section('content')
<div class="page-title mb-4">
    <div class="row align-items-center">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark">Quản Lý Đơn Hàng</h3>
            <p class="text-subtitle text-muted">Theo dõi tiến trình xử lý, kiểm định QC55 và giao hàng.</p>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-0 pt-4">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control bg-light border-0" placeholder="Mã đơn hàng, tên khách, số điện thoại...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="trang_thai" class="form-select bg-light border-0">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="pending" {{ request('trang_thai') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="inspecting" {{ request('trang_thai') == 'inspecting' ? 'selected' : '' }}>Đang kiểm định QC55</option>
                    <option value="shipping" {{ request('trang_thai') == 'shipping' ? 'selected' : '' }}>Đang vận chuyển</option>
                    <option value="delivered" {{ request('trang_thai') == 'delivered' ? 'selected' : '' }}>Đã giao hàng</option>
                    <option value="cancelled" {{ request('trang_thai') == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100 rounded-pill">Lọc Đơn Hàng</button>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Mã Đơn Hàng</th>
                        <th>Khách Hàng</th>
                        <th>Ngày Đặt</th>
                        <th>Thanh Toán</th>
                        <th>Tổng Tiền</th>
                        <th>Trạng Thái Đơn</th>
                        <th class="text-end">Chi Tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $o)
                    <tr>
                        <td>
                            <span class="fw-bold text-primary font-monospace">{{ $o->ma_don_hang }}</span>
                        </td>
                        <td>
                            <p class="font-bold mb-0">{{ $o->ten_nguoi_nhan }}</p>
                            <span class="text-muted small">{{ $o->dien_thoai_nguoi_nhan }}</span>
                        </td>
                        <td>
                            <span class="small text-muted">{{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y H:i') }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $o->trang_thai_thanh_toan === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $o->trang_thai_thanh_toan === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                            </span>
                            <br><small class="text-muted uppercase">{{ $o->phuong_thuc_thanh_toan }}</small>
                        </td>
                        <td>
                            <span class="fw-bold text-dark">{{ number_format($o->tong_tien_cuoi_cung, 0, ',', '.') }} ₫</span>
                        </td>
                        <td>
                            {!! $o->status_badge !!}
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $o->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                Xem chi tiết
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Không tìm thấy đơn hàng nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
