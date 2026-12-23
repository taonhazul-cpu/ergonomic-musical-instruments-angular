@extends('admin.layouts.app')

@section('title', 'Quản Lý Nhạc Cụ')

@section('content')
<div class="page-title mb-4">
    <div class="row align-items-center">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark">Danh Sách Nhạc Cụ Công Thái Học</h3>
            <p class="text-subtitle text-muted">Quản lý các dòng sản phẩm guitar, bass, phím và phụ kiện công thái học trong kho.</p>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary rounded-pill shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Thêm Nhạc Cụ Mới
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-0 pt-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control bg-light border-0" placeholder="Tìm kiếm theo tên đàn, thương hiệu...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="danh_muc" class="form-select bg-light border-0">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories as $c)
                    <option value="{{ $c->slug }}" {{ request('danh_muc') == $c->slug ? 'selected' : '' }}>{{ $c->ten }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100 rounded-pill">Lọc Dữ Liệu</button>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 80px;">Hình Ảnh</th>
                        <th>Tên Nhạc Cụ</th>
                        <th>Danh Mục</th>
                        <th>Thương Hiệu</th>
                        <th>Giá Bán</th>
                        <th>Trạng Thái</th>
                        <th class="text-end">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td>
                            <img src="{{ $p->hinh_anh }}" alt="{{ $p->ten }}" class="rounded-3 object-fit-cover" style="width: 60px; height: 60px; background-color: #f8f9fa;">
                        </td>
                        <td>
                            <h6 class="mb-0 fw-bold">{{ $p->ten }}</h6>
                            <span class="text-muted small">Slug: {{ $p->slug }}</span>
                        </td>
                        <td><span class="badge bg-light-primary text-primary">{{ $p->danh_muc }}</span></td>
                        <td><span class="fw-semibold">{{ $p->thuong_hieu }}</span></td>
                        <td>
                            <span class="fw-bold text-dark">{{ number_format($p->gia, 0, ',', '.') }} ₫</span>
                            @if($p->gia_cu)
                            <br><small class="text-muted text-decoration-line-through">{{ number_format($p->gia_cu, 0, ',', '.') }} ₫</small>
                            @endif
                        </td>
                        <td>
                            @if($p->con_hang)
                            <span class="badge bg-success">Còn hàng</span>
                            @else
                            <span class="badge bg-danger">Hết hàng</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-sm btn-light-warning rounded-circle me-1" title="Sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light-danger rounded-circle" title="Xóa">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Không tìm thấy nhạc cụ nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
