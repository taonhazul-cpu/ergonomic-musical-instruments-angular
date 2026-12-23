<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('ten');
            $table->string('danh_muc');
            $table->string('slug_danh_muc');
            $table->string('thuong_hieu');
            $table->decimal('gia', 15, 0);
            $table->decimal('gia_cu', 15, 0)->nullable();
            $table->string('giam_gia')->nullable();
            $table->string('nhan')->nullable();
            $table->float('danh_gia')->default(5);
            $table->integer('luot_danh_gia')->default(0);
            $table->string('hinh_anh')->nullable();
            $table->text('mo_ta')->nullable();
            $table->json('thong_so_ky_thuat')->nullable();
            $table->string('phan_khuc_gia')->default('mid'); // entry, mid, flagship
            $table->integer('diem_emi')->default(88); // Ergonomic Musical Index (1-100)
            $table->text('loi_ich_co_xuong_khop')->nullable(); // Y sinh & cơ xương khớp
            $table->json('trieu_chung_phu_hop')->nullable(); // dau_co_tay, dau_vai, dau_lung, ngon_tay_ngan...
            $table->string('kich_co_tay_de_xuat')->default('All'); // S, M, L, All
            $table->json('thong_so_cong_thai_hoc')->nullable(); // Chi tiết thông số cơ sinh học
            $table->boolean('con_hang')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('products');
    }
};
