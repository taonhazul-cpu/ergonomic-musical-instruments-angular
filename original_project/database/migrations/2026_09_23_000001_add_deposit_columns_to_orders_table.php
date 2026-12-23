<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('tien_dat_coc', 15, 0)->default(0)->after('so_tien_thanh_toan');
            $table->decimal('tien_con_lai', 15, 0)->default(0)->after('tien_dat_coc');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tien_dat_coc', 'tien_con_lai']);
        });
    }
};
