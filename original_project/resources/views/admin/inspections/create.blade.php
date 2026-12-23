@extends('admin.layouts.app')

@section('title', 'Lập Biên Bản Kiểm Định QC55 (Quy Trình 5 Bước)')

@section('content')
<div class="page-title mb-4">
    <div class="row">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark">Lập Biên Bản Kiểm Định Mới</h3>
            <p class="text-subtitle text-muted">Ghi nhận thông số Action, Relief và căn chỉnh cần đàn.</p>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="{{ route('admin.inspections.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.inspections.store') }}" method="POST">
            @csrf
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Chọn nhạc cụ kiểm định <span class="text-danger">*</span></label>
                        <select name="id_san_pham" class="form-select" required>
                            <option value="">-- Chọn sản phẩm --</option>
                            @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->ten }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Gán theo đơn hàng (Nếu có)</label>
                        <select name="id_don_hang" class="form-select">
                            <option value="">-- Không liên kết đơn hàng --</option>
                            @foreach($orders as $o)
                            <option value="{{ $o->id }}">{{ $o->ma_don_hang }} - {{ $o->ten_nguoi_nhan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kỹ thuật viên thực hiện (Luthier) <span class="text-danger">*</span></label>
                        <input type="text" name="ky_thuat_vien" class="form-control" value="Nguyễn Hoàng Luthier" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Action phím 1 <span class="text-danger">*</span></label>
                            <input type="text" name="action_phim_1" class="form-control" value="0.4mm" required placeholder="0.4mm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Action phím 12 <span class="text-danger">*</span></label>
                            <input type="text" name="action_phim_12" class="form-control" value="1.5mm" required placeholder="1.5mm">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Độ võng cần đàn (Relief) <span class="text-danger">*</span></label>
                            <input type="text" name="relief" class="form-control" value="0.28mm" required placeholder="0.28mm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Đánh giá chung <span class="text-danger">*</span></label>
                            <select name="trang_thai" class="form-select" required>
                                <option value="dat_chuan">Đạt chuẩn (Ready-to-Play)</option>
                                <option value="can_can_chinh">Cần căn chỉnh thêm</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Ghi chú kỹ thuật</label>
                        <textarea name="ghi_chu" class="form-control" rows="3" placeholder="Đã dưỡng mặt phím gỗ Rosewood bằng tinh dầu chanh, mài vát cạnh phím 45 độ êm tay."></textarea>
                    </div>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2">
                        <i class="fa-solid fa-check me-1"></i> Lưu Biên Bản Kiểm Định
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
