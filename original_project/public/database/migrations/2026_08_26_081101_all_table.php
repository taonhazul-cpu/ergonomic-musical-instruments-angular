<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tạo bảng Khoa
        Schema::create('khoa', function (Blueprint $table) {
            $table->id();
            $table->string('ma_khoa', 50)->unique()->comment('Mã khoa');
            $table->string('ten_khoa')->comment('Tên khoa');
            $table->timestamps();
        });

        // 2. Tạo bảng Ngành
        Schema::create('nganh', function (Blueprint $table) {
            $table->id();
            $table->string('ma_nganh', 50)->unique()->comment('Mã ngành');
            $table->string('ten_nganh')->comment('Tên ngành');
            $table->foreignId('khoa_id')->constrained('khoa')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Tạo bảng Lớp
        Schema::create('lop', function (Blueprint $table) {
            $table->id();
            $table->string('ma_lop', 50)->unique()->comment('Mã lớp');
            $table->string('ten_lop')->comment('Tên lớp');
            $table->foreignId('nganh_id')->constrained('nganh')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });

        // 4. Tạo bảng Sinh viên
        Schema::create('sinhvien', function (Blueprint $table) {
            $table->id();
            $table->string('mssv', 20)->unique()->comment('Mã số sinh viên');
            $table->string('ho_ten')->comment('Họ và tên');
            $table->date('ngay_sinh')->nullable()->comment('Ngày sinh');
            $table->boolean('gioi_tinh')->default(1)->comment('1: Nam, 0: Nữ');
            $table->string('email')->unique()->nullable()->comment('Email liên hệ');
            $table->string('so_dien_thoai', 15)->nullable()->comment('Số điện thoại');
            $table->string('dia_chi')->nullable()->comment('Địa chỉ thường trú');
            $table->foreignId('lop_id')->constrained('lop')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sinhvien');
        Schema::dropIfExists('lop');
        Schema::dropIfExists('nganh');
        Schema::dropIfExists('khoa');
    }
};

