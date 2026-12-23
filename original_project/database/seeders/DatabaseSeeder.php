<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Coupon;
use App\Models\ArticleCategory;
use App\Models\Article;
use App\Models\Banner;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Inspection;
use App\Models\TradeIn;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $json = File::get(public_path('db.json'));
        $data = json_decode($json, true);

        // 1. Users
        if (!empty($data['users'])) {
            foreach ($data['users'] as $u) {
                User::updateOrCreate(
                    ['id' => $u['id']],
                    [
                        'name' => $u['ho_ten'] ?? 'User ' . $u['id'],
                        'email' => $u['email'],
                        'password' => Hash::make('password'),
                        'ho_ten' => $u['ho_ten'] ?? null,
                        'dien_thoai' => $u['dien_thoai'] ?? null,
                        'mat_khau' => 'password',
                        'trang_thai' => $u['trang_thai'] ?? 'active',
                        'vai_tro' => $u['vai_tro'] ?? 0,
                        'gioi_tinh' => $u['gioi_tinh'] ?? 'nam',
                        'dia_chi' => $u['dia_chi'] ?? null,
                        'last_login_at' => $u['last_login_at'] ?? null,
                    ]
                );
            }
        }

        // 2. Categories
        if (!empty($data['danh_muc'])) {
            foreach ($data['danh_muc'] as $c) {
                Category::updateOrCreate(
                    ['id' => (string)$c['id']],
                    [
                        'ten' => $c['ten'],
                        'bieu_tuong' => $c['bieu_tuong'] ?? 'fa-music',
                        'slug' => $c['slug'] ?? '',
                        'mo_ta' => 'Danh mục ' . $c['ten'],
                    ]
                );
            }
        }

        // 3. Brands
        if (!empty($data['thuong_hieu'])) {
            foreach ($data['thuong_hieu'] as $b) {
                Brand::updateOrCreate(
                    ['id' => $b['id']],
                    [
                        'ten' => $b['ten'],
                        'slug' => \Illuminate\Support\Str::slug($b['ten']),
                        'mo_ta' => 'Thương hiệu nhạc cụ ' . $b['ten'],
                    ]
                );
            }
        }

        // 4. Products (100 Ergonomic Musical Instruments)
        $this->call(Products100Seeder::class);

        // 5. Coupons
        if (!empty($data['phieu_giam_gia'])) {
            foreach ($data['phieu_giam_gia'] as $cp) {
                Coupon::updateOrCreate(
                    ['id' => $cp['id']],
                    [
                        'ma_phieu' => $cp['ma_phieu'],
                        'discount_type' => $cp['discount_type'] ?? 'amount',
                        'discount_value' => $cp['discount_value'] ?? 0,
                        'max_discount_amount' => $cp['max_discount_amount'] ?? null,
                        'min_order_amount' => $cp['min_order_amount'] ?? 0,
                        'usage_limit_total' => $cp['usage_limit_total'] ?? 100,
                        'usage_limit_per_user' => $cp['usage_limit_per_user'] ?? 1,
                        'starts_at' => $cp['starts_at'] ?? now(),
                        'ends_at' => $cp['ends_at'] ?? now()->addMonths(6),
                        'is_active' => $cp['is_active'] ?? true,
                    ]
                );
            }
        }

        // Add typical ergonomic promo codes: SALE10, ERGO20
        Coupon::updateOrCreate(
            ['ma_phieu' => 'SALE10'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'max_discount_amount' => 1000000,
                'min_order_amount' => 1000000,
                'usage_limit_total' => 500,
                'usage_limit_per_user' => 1,
                'starts_at' => now(),
                'ends_at' => now()->addMonths(12),
                'is_active' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['ma_phieu' => 'ERGO20'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'max_discount_amount' => 2000000,
                'min_order_amount' => 5000000,
                'usage_limit_total' => 200,
                'usage_limit_per_user' => 1,
                'starts_at' => now(),
                'ends_at' => now()->addMonths(12),
                'is_active' => true,
            ]
        );

        // 6. Article Categories
        if (!empty($data['danh_muc_bai_viet'])) {
            foreach ($data['danh_muc_bai_viet'] as $ac) {
                ArticleCategory::updateOrCreate(
                    ['id' => $ac['id']],
                    [
                        'ten' => $ac['ten'],
                        'slug' => $ac['slug'],
                        'thu_tu_hien_thi' => $ac['thu_tu_hien_thi'] ?? 1,
                        'trang_thai' => $ac['trang_thai'] ?? 1,
                    ]
                );
            }
        }

        // 7. Articles
        if (!empty($data['bai_viet'])) {
            foreach ($data['bai_viet'] as $art) {
                Article::updateOrCreate(
                    ['id' => $art['id']],
                    [
                        'tieu_de' => $art['tieu_de'],
                        'slug' => $art['slug'],
                        'mo_ta_ngan' => $art['mo_ta_ngan'] ?? '',
                        'noi_dung' => $art['noi_dung'] ?? '',
                        'hinh' => $art['hinh'] ?? '',
                        'id_danh_muc' => $art['id_danh_muc'] ?? 1,
                        'trang_thai' => $art['trang_thai'] ?? 'hien',
                        'is_featured' => $art['is_featured'] ?? 0,
                    ]
                );
            }
        }

        // Add 2 dedicated Ergonomic Articles for musicians
        Article::updateOrCreate(
            ['slug' => 'cam-nang-phong-ngua-hoi-chung-ong-co-tay-prmds-cho-nhac-cong'],
            [
                'tieu_de' => 'Cẩm nang phòng ngừa hội chứng ống cổ tay và tổn thương PRMDs cho nhạc công',
                'mo_ta_ngan' => 'Các bài tập giãn cơ sinh học và cách chọn dáng cần đàn công thái học EndurNeck giúp ngón tay không bị căng cơ khi luyện tập dài.',
                'noi_dung' => 'Bài viết phân tích các nguyên nhân y khoa gây chấn thương cơ xương khớp do biểu diễn nhạc cụ (PRMDs). Hướng dẫn nhạc công điều chỉnh độ cao quai đeo, tư thế ngồi 45 độ và ưu điểm của việc sử dụng phím đàn cánh quạt Fanned Frets để giữ thẳng cổ tay.',
                'hinh' => '/images/posts/ergo-tips.jpg',
                'id_danh_muc' => 1,
                'trang_thai' => 'hien',
                'is_featured' => 1,
            ]
        );

        // 8. Banners
        if (!empty($data['banner'])) {
            foreach ($data['banner'] as $bn) {
                Banner::updateOrCreate(
                    ['id' => $bn['id']],
                    [
                        'url' => $bn['url'],
                        'link' => $bn['link'] ?? '#',
                        'vi_tri' => $bn['vi_tri'] ?? 'home_top',
                        'thu_tu_hien_thi' => $bn['thu_tu_hien_thi'] ?? 1,
                        'trang_thai' => $bn['trang_thai'] ?? 1,
                    ]
                );
            }
        }

        // 9. Orders & Order Items
        if (!empty($data['don_hang'])) {
            foreach ($data['don_hang'] as $dh) {
                $order = Order::updateOrCreate(
                    ['id' => $dh['id']],
                    [
                        'ma_don_hang' => $dh['ma_don_hang'],
                        'id_user' => $dh['id_user'] ?? null,
                        'trang_thai' => $dh['trang_thai'] ?? 'delivered',
                        'thoi_diem_dat_hang' => $dh['thoi_diem_dat_hang'] ?? now(),
                        'phuong_thuc_thanh_toan' => $dh['phuong_thuc_thanh_toan'] ?? 'cod',
                        'trang_thai_thanh_toan' => $dh['trang_thai_thanh_toan'] ?? 'paid',
                        'thoi_diem_thanh_toan' => $dh['thoi_diem_thanh_toan'] ?? null,
                        'so_tien_thanh_toan' => $dh['so_tien_thanh_toan'] ?? 0,
                        'ma_giao_dich' => $dh['ma_giao_dich'] ?? null,
                        'ten_nguoi_nhan' => $dh['ten_nguoi_nhan'] ?? 'Khách hàng',
                        'dien_thoai_nguoi_nhan' => $dh['dien_thoai_nguoi_nhan'] ?? '0901000000',
                        'dia_chi_nguoi_nhan' => $dh['dia_chi_nguoi_nhan'] ?? 'TP.HCM',
                        'phi_giao_hang' => $dh['phi_giao_hang'] ?? 0,
                        'id_phieu_giam_gia' => $dh['id_phieu_giam_gia'] ?? null,
                        'ma_giam_gia' => $dh['ma_giam_gia'] ?? null,
                        'tong_tien_cuoi_cung' => $dh['tong_tien_cuoi_cung'] ?? 0,
                        'ma_kiem_dinh' => 'QC55-' . $dh['id'],
                    ]
                );
            }
        }

        if (!empty($data['chi_tiet_don_hang'])) {
            foreach ($data['chi_tiet_don_hang'] as $ct) {
                OrderItem::updateOrCreate(
                    ['id' => $ct['id']],
                    [
                        'id_don_hang' => $ct['id_don_hang'],
                        'id_san_pham' => $ct['id_san_pham'],
                        'gia' => $ct['gia'],
                        'so_luong' => $ct['so_luong'] ?? 1,
                    ]
                );
            }
        }

        // 10. Inspections (Biên bản kiểm định QC55 theo quy trình 5 bước)
        for ($i = 1; $i <= 6; $i++) {
            Inspection::updateOrCreate(
                ['ma_kiem_dinh' => 'QC55-' . $i],
                [
                    'id_don_hang' => $i,
                    'id_san_pham' => 101,
                    'ky_thuat_vien' => 'Nguyễn Tuấn Luthier',
                    'ngay_kiem_dinh' => now()->subDays(10 - $i),
                    'ket_qua_kiem_dinh' => [
                        'ngoai_quan_son' => 'Đạt chuẩn 100% không xước',
                        'can_dan_relief' => '0.28mm (Chuẩn lá thước)',
                        'action_phim_1' => '0.4mm',
                        'action_phim_12' => '1.5mm',
                        'dien_tu_pickup' => 'Alnico 5 chuẩn tần số, chiết áp êm ái',
                        'phim_dan_fret_ends' => 'Vát cạnh 45 độ bo tròn êm tay',
                    ],
                    'action_phim_1' => '0.4mm',
                    'action_phim_12' => '1.5mm',
                    'relief' => '0.28mm',
                    'trang_thai' => 'dat_chuan',
                    'ghi_chu' => 'Nhạc cụ đã qua phòng cân bằng ẩm 24h, sẵn sàng biểu diễn (Ready-to-Play).',
                ]
            );
        }

        // 11. Trade-in Requests (Yêu cầu thu cũ đổi mới mẫu)
        TradeIn::updateOrCreate(
            ['id' => 1],
            [
                'id_user' => 2,
                'ho_ten' => 'Lê Hoàng Anh',
                'dien_thoai' => '0901000002',
                'email' => 'hoanganh.guitar@gmail.com',
                'loai_nhac_cu' => 'Guitar Điện truyền thống',
                'thuong_hieu_cu' => 'Ibanez RG350',
                'tinh_trang' => 'Đàn mua 2 năm, ngoại quan 90%, phím còn tốt, muốn nâng cấp sang mẫu Strandberg Headless giảm mỏi vai',
                'nam_mua' => '2022',
                'hinh_anh' => '/images/trade-in/ibanez-rg.jpg',
                'id_san_pham_muon_doi' => 101,
                'gia_de_xuat' => 5500000,
                'trang_thai' => 'da_dinh_gia',
                'ghi_chu' => 'Đã thẩm định: cần thẳng, phím mòn nhẹ, đề xuất thu mua 5.500.000đ trừ thẳng vào đơn hàng Strandberg.',
            ]
        );
    }
}
