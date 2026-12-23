@extends('admin.layouts.app')

@section('title', 'Quản Lý Biên Bản Kiểm Định QC55')

@section('content')
<div class="page-title mb-4">
    <div class="row align-items-center">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark">Kiểm Định Kỹ Thuật QC55 (Quy Trình 5 Bước)</h3>
            <p class="text-subtitle text-muted">Hồ sơ đo đạc Action, Relief và căn chỉnh cần đàn trước khi bàn giao.</p>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="{{ route('admin.inspections.create') }}" class="btn btn-primary rounded-pill">
                <i class="fa-solid fa-plus me-1"></i> Lập Biên Bản Mới
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Mã Kiểm Định</th>
                        <th>Nhạc Cụ</th>
                        <th>Đơn Hàng</th>
                        <th>Kỹ Thuật Viên (Luthier)</th>
                        <th>Action Phím 1</th>
                        <th>Action Phím 12</th>
                        <th>Relief</th>
                        <th>Kết Quả</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inspections as $ins)
                    <tr>
                        <td>
                            <span class="fw-bold text-primary font-monospace">{{ $ins->ma_kiem_dinh }}</span>
                            <br><small class="text-muted">{{ \Carbon\Carbon::parse($ins->ngay_kiem_dinh)->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ $ins->product->hinh_anh ?? '' }}" class="rounded-3 me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                <span class="fw-bold text-truncate" style="max-width: 200px;">{{ $ins->product->ten ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="font-monospace text-muted">{{ $ins->order->ma_don_hang ?? 'Đàn trưng bày' }}</span>
                        </td>
                        <td>{{ $ins->ky_thuat_vien }}</td>
                        <td><span class="badge bg-light-info text-dark font-monospace">{{ $ins->action_phim_1 }}</span></td>
                        <td><span class="badge bg-light-info text-dark font-monospace">{{ $ins->action_phim_12 }}</span></td>
                        <td><span class="badge bg-light-info text-dark font-monospace">{{ $ins->relief }}</span></td>
                        <td>
                            <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Đạt chuẩn</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Chưa có biên bản kiểm định nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            {{ $inspections->links() }}
        </div>
    </div>
</div>
@endsection
