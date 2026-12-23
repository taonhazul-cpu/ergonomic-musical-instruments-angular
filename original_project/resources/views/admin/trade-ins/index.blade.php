@extends('admin.layouts.app')

@section('title', 'Quản Lý Thu Cũ Đổi Mới')

@section('content')
<div class="page-title mb-4">
    <div class="row align-items-center">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark">Hồ Sơ Thu Cũ Đổi Mới (Trade-in)</h3>
            <p class="text-subtitle text-muted">Thẩm định tình trạng đàn cũ và đề xuất mức định giá thu mua cho khách hàng.</p>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Khách Hàng</th>
                        <th>Nhạc Cụ Cũ</th>
                        <th>Tình Trạng Khách Mô Tả</th>
                        <th>Muốn Đổi Sang</th>
                        <th>Giá Đề Xuất</th>
                        <th>Trạng Thái</th>
                        <th class="text-end">Xử Lý</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tradeIns as $t)
                    <tr>
                        <td>
                            <p class="font-bold mb-0">{{ $t->ho_ten }}</p>
                            <span class="text-muted small"><i class="fa-solid fa-phone me-1"></i>{{ $t->dien_thoai }}</span>
                        </td>
                        <td>
                            <span class="fw-bold">{{ $t->thuong_hieu_cu }}</span>
                            <br><small class="text-muted">{{ $t->loai_nhac_cu }} ({{ $t->nam_mua ?? 'K rõ năm' }})</small>
                        </td>
                        <td>
                            <span class="small text-muted text-truncate d-inline-block" style="max-width: 250px;" title="{{ $t->tinh_trang }}">
                                {{ $t->tinh_trang }}
                            </span>
                        </td>
                        <td>
                            <span class="fw-semibold text-primary">{{ $t->desiredProduct->ten ?? 'Cần tư vấn' }}</span>
                        </td>
                        <td>
                            <span class="fw-bold text-success">{{ $t->gia_de_xuat ? number_format($t->gia_de_xuat, 0, ',', '.') . ' ₫' : 'Chưa định giá' }}</span>
                        </td>
                        <td>
                            @if($t->trang_thai === 'cho_tham_dinh')
                            <span class="badge bg-warning text-dark">Chờ thẩm định</span>
                            @elseif($t->trang_thai === 'da_dinh_gia')
                            <span class="badge bg-info">Đã định giá</span>
                            @elseif($t->trang_thai === 'da_chap_nhan')
                            <span class="badge bg-success">Khách đồng ý</span>
                            @else
                            <span class="badge bg-danger">Từ chối</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#tradeInModal{{ $t->id }}">
                                Định giá & Duyệt
                            </button>

                            <!-- MODAL XỬ LÝ -->
                            <div class="modal fade text-start" id="tradeInModal{{ $t->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 border-0">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Thẩm Định Đàn: {{ $t->thuong_hieu_cu }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.tradeins.status', $t->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p><strong>Khách hàng:</strong> {{ $t->ho_ten }} - {{ $t->dien_thoai }}</p>
                                                <p><strong>Mô tả tình trạng:</strong> {{ $t->tinh_trang }}</p>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Mức giá thu mua đề xuất (₫)</label>
                                                    <input type="number" name="gia_de_xuat" class="form-control" value="{{ $t->gia_de_xuat }}" placeholder="Ví dụ: 4500000">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Trạng thái hồ sơ</label>
                                                    <select name="trang_thai" class="form-select">
                                                        <option value="cho_tham_dinh" {{ $t->trang_thai == 'cho_tham_dinh' ? 'selected' : '' }}>Chờ thẩm định</option>
                                                        <option value="da_dinh_gia" {{ $t->trang_thai == 'da_dinh_gia' ? 'selected' : '' }}>Đã định giá (Gửi khách)</option>
                                                        <option value="da_chap_nhan" {{ $t->trang_thai == 'da_chap_nhan' ? 'selected' : '' }}>Khách chấp nhận nâng cấp</option>
                                                        <option value="tu_choi" {{ $t->trang_thai == 'tu_choi' ? 'selected' : '' }}>Từ chối thu mua</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Ghi chú của chuyên viên kỹ thuật</label>
                                                    <textarea name="ghi_chu" class="form-control" rows="3">{{ $t->ghi_chu }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Đóng</button>
                                                <button type="submit" class="btn btn-primary rounded-pill">Lưu Kết Quả</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Chưa có yêu cầu thu cũ đổi mới nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            {{ $tradeIns->links() }}
        </div>
    </div>
</div>
@endsection
