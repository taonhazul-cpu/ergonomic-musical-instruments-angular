<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('ho_ten')->nullable();
            $table->string('dien_thoai')->nullable();
            $table->string('mat_khau')->nullable();
            $table->string('trang_thai')->default('active');
            $table->integer('vai_tro')->default(0); // 1 = Admin, 0 = User
            $table->string('gioi_tinh')->nullable();
            $table->text('dia_chi')->nullable();
            $table->timestamp('last_login_at')->nullable();
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ho_ten', 'dien_thoai', 'mat_khau', 'trang_thai', 'vai_tro', 'gioi_tinh', 'dia_chi', 'last_login_at']);
        });
    }
};
