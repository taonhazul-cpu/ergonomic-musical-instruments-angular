<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'id',
        'ma_don_hang',
        'id_user',
        'trang_thai',
        'thoi_diem_dat_hang',
        'phuong_thuc_thanh_toan',
        'trang_thai_thanh_toan',
        'thoi_diem_thanh_toan',
        'so_tien_thanh_toan',
        'tien_dat_coc',
        'tien_con_lai',
        'ma_giao_dich',
        'ten_nguoi_nhan',
        'dien_thoai_nguoi_nhan',
        'dia_chi_nguoi_nhan',
        'phi_giao_hang',
        'id_phieu_giam_gia',
        'ma_giam_gia',
        'tong_tien_cuoi_cung',
        'ma_kiem_dinh',
        'ghi_chu',
        'ly_do_huy',
        'thoi_diem_huy',
        'tai_khoan_hoan_tien',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'id_don_hang');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function inspection()
    {
        return $this->hasOne(Inspection::class, 'id_don_hang');
    }

    public function canBeCancelled()
    {
        return in_array($this->trang_thai, ['pending', 'inspecting']);
    }

    public function isPaidOrDeposited()
    {
        return in_array($this->trang_thai_thanh_toan, ['paid', 'deposit_paid']);
    }

    public function getFormattedTotalAttribute()
    {
        return number_format($this->tong_tien_cuoi_cung, 0, ',', '.') . ' ₫';
    }

    public function getStatusBadgeAttribute()
    {
        $map = [
            'pending' => '<span class="badge bg-warning text-dark">Chờ xử lý</span>',
            'inspecting' => '<span class="badge bg-info">Đang kiểm định QC55</span>',
            'shipping' => '<span class="badge bg-primary">Đang vận chuyển</span>',
            'delivered' => '<span class="badge bg-success">Đã giao hàng</span>',
            'cancelled' => '<span class="badge bg-danger">Đã hủy</span>',
        ];
        return $map[$this->trang_thai] ?? '<span class="badge bg-secondary">' . $this->trang_thai . '</span>';
    }

    public function getPaymentStatusBadgeAttribute()
    {
        $map = [
            'paid' => '<span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-[10px] font-bold">Đã thanh toán 100%</span>',
            'deposit_paid' => '<span class="px-2.5 py-0.5 rounded-full bg-sky-500/20 text-sky-400 text-[10px] font-bold">Đã đặt cọc (COD)</span>',
            'pending_deposit' => '<span class="px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400 text-[10px] font-bold">Chờ quét cọc</span>',
            'pending' => '<span class="px-2.5 py-0.5 rounded-full bg-yellow-500/20 text-yellow-400 text-[10px] font-bold">Chờ thanh toán</span>',
            'refund_pending' => '<span class="px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 text-[10px] font-bold">Chờ hoàn tiền</span>',
            'refunded' => '<span class="px-2.5 py-0.5 rounded-full bg-slate-700 text-slate-300 text-[10px] font-bold">Đã hoàn tiền</span>',
            'cancelled' => '<span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-400 text-[10px]">Đã hủy</span>',
            'unpaid' => '<span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-400 text-[10px]">Chưa thanh toán</span>',
        ];
        return $map[$this->trang_thai_thanh_toan] ?? '<span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-400 text-[10px]">' . $this->trang_thai_thanh_toan . '</span>';
    }
}
