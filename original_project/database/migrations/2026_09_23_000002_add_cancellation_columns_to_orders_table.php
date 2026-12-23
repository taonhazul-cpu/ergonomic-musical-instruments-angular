<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->text('ly_do_huy')->nullable()->after('ghi_chu');
            $table->timestamp('thoi_diem_huy')->nullable()->after('ly_do_huy');
            $table->string('tai_khoan_hoan_tien')->nullable()->after('thoi_diem_huy');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['ly_do_huy', 'thoi_diem_huy', 'tai_khoan_hoan_tien']);
        });
    }
};
