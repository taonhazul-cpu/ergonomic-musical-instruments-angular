@extends('admin.layouts.app')

@section('title', 'Thêm Nhạc Cụ Mới')

@section('content')
<div class="page-title mb-4">
    <div class="row">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark">Thêm Nhạc Cụ Công Thái Học Mới</h3>
            <p class="text-subtitle text-muted">Khai báo thông số kỹ thuật, hình ảnh và đặc tính công thái học của đàn.</p>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf
            
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên nhạc cụ <span class="text-danger">*</span></label>
                        <input type="text" name="ten" class="form-control" required placeholder="Ví dụ: Strandberg Boden Prog NX 6 Headless...">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Danh mục <span class="text-danger">*</span></label>
                            <input type="text" name="danh_muc" class="form-control" required placeholder="Ví dụ: Guitar Điện, Guitar Bass...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Thương hiệu <span class="text-danger">*</span></label>
                            <input type="text" name="thuong_hieu" class="form-control" required placeholder="Ví dụ: Strandberg, Ibanez, Kiesel...">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Giá bán thực tế (₫) <span class="text-danger">*</span></label>
                            <input type="number" name="gia" class="form-control" required placeholder="Ví dụ: 25000000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Giá cũ niêm yết (₫)</label>
                            <input type="number" name="gia_cu" class="form-control" placeholder="Ví dụ: 28000000">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả sản phẩm & Tính năng công thái học</label>
                        <textarea name="mo_ta" class="form-control" rows="5" placeholder="Mô tả cấu trúc cần đàn EndurNeck, phím quạt fanned frets, giảm áp lực cổ tay..."></textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">URL Hình ảnh</label>
                        <input type="text" name="hinh_anh" class="form-control" placeholder="https://...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nhãn sản phẩm</label>
                        <select name="nhan" class="form-select">
                            <option value="">Không có</option>
                            <option value="Mới">Mới</option>
                            <option value="Bán Chạy">Bán Chạy</option>
                            <option value="Khuyến Mãi">Khuyến Mãi</option>
                            <option value="Công Thái Học">Công Thái Học</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Khối lượng đàn</label>
                        <input type="text" name="khoi_luong" class="form-control" placeholder="Ví dụ: 2.1 kg (Headless)">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Dáng cần đàn</label>
                        <input type="text" name="can_dan" class="form-control" placeholder="Ví dụ: EndurNeck™ đa giác">
                    </div>

                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" name="con_hang" id="conHangCheck" checked>
                        <label class="form-check-label fw-bold" for="conHangCheck">Còn hàng trong kho</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 mt-4">
                        <i class="fa-solid fa-save me-1"></i> Lưu Nhạc Cụ
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
