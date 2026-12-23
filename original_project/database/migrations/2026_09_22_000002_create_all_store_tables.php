<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('ten');
            $table->string('bieu_tuong')->nullable();
            $table->string('slug')->nullable();
            $table->text('mo_ta')->nullable();
            $table->timestamps();
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->string('slug')->nullable();
            $table->string('logo')->nullable();
            $table->text('mo_ta')->nullable();
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('ma_phieu')->unique();
            $table->string('discount_type')->default('amount'); // amount or percentage
            $table->decimal('discount_value', 15, 0)->default(0);
            $table->decimal('max_discount_amount', 15, 0)->nullable();
            $table->decimal('min_order_amount', 15, 0)->default(0);
            $table->integer('usage_limit_total')->nullable();
            $table->integer('usage_limit_per_user')->default(1);
            $table->integer('da_su_dung')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('article_categories', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->string('slug')->unique();
            $table->integer('thu_tu_hien_thi')->default(1);
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('tieu_de');
            $table->string('slug')->unique();
            $table->text('mo_ta_ngan')->nullable();
            $table->longText('noi_dung')->nullable();
            $table->string('hinh')->nullable();
            $table->unsignedBigInteger('id_danh_muc')->nullable();
            $table->string('trang_thai')->default('hien');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('url');
            $table->string('link')->nullable();
            $table->string('vi_tri')->default('home_top');
            $table->integer('thu_tu_hien_thi')->default(1);
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('ma_don_hang')->unique();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->string('trang_thai')->default('pending'); // pending, inspecting, shipping, delivered, cancelled
            $table->timestamp('thoi_diem_dat_hang')->nullable();
            $table->string('phuong_thuc_thanh_toan')->default('cod'); // cod, qr_banking
            $table->string('trang_thai_thanh_toan')->default('unpaid'); // unpaid, paid
            $table->timestamp('thoi_diem_thanh_toan')->nullable();
            $table->decimal('so_tien_thanh_toan', 15, 0)->default(0);
            $table->string('ma_giao_dich')->nullable();
            $table->string('ten_nguoi_nhan');
            $table->string('dien_thoai_nguoi_nhan');
            $table->text('dia_chi_nguoi_nhan');
            $table->decimal('phi_giao_hang', 15, 0)->default(0);
            $table->unsignedBigInteger('id_phieu_giam_gia')->nullable();
            $table->string('ma_giam_gia')->nullable();
            $table->decimal('tong_tien_cuoi_cung', 15, 0)->default(0);
            $table->string('ma_kiem_dinh')->nullable();
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_don_hang');
            $table->unsignedBigInteger('id_san_pham');
            $table->decimal('gia', 15, 0);
            $table->integer('so_luong')->default(1);
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->string('session_id')->nullable();
            $table->unsignedBigInteger('id_san_pham');
            $table->integer('so_luong')->default(1);
            $table->timestamps();
        });

        Schema::create('trade_ins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->string('ho_ten');
            $table->string('dien_thoai');
            $table->string('email')->nullable();
            $table->string('loai_nhac_cu');
            $table->string('thuong_hieu_cu')->nullable();
            $table->string('tinh_trang')->nullable();
            $table->string('nam_mua')->nullable();
            $table->string('hinh_anh')->nullable();
            $table->unsignedBigInteger('id_san_pham_muon_doi')->nullable();
            $table->decimal('gia_de_xuat', 15, 0)->nullable();
            $table->string('trang_thai')->default('cho_tham_dinh'); // cho_tham_dinh, da_dinh_gia, da_chap_nhan, tu_choi
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });

        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->string('ma_kiem_dinh')->unique();
            $table->unsignedBigInteger('id_don_hang')->nullable();
            $table->unsignedBigInteger('id_san_pham');
            $table->string('ky_thuat_vien')->default('Nguyễn Hoàng Luthier');
            $table->date('ngay_kiem_dinh');
            $table->json('ket_qua_kiem_dinh')->nullable();
            $table->string('action_phim_1')->default('0.4mm');
            $table->string('action_phim_12')->default('1.5mm');
            $table->string('relief')->default('0.28mm');
            $table->string('trang_thai')->default('dat_chuan'); // dat_chuan, can_can_chinh
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('inspections');
        Schema::dropIfExists('trade_ins');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('article_categories');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('categories');
    }
};
