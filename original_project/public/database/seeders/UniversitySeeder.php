<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class UniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('vi_VN');
        $now = Carbon::now();

        // 1. Reset dữ liệu cũ để tránh lỗi trùng lặp khi chạy lệnh nhiều lần
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('sinhvien')->truncate();
        DB::table('lop')->truncate();
        DB::table('nganh')->truncate();
        DB::table('khoa')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Định nghĩa dữ liệu Khoa chân thực (3 khoa)
        $khoa = [
            ['ma_khoa' => 'CNTT', 'ten_khoa' => 'Khoa Công nghệ thông tin'],
            ['ma_khoa' => 'KTQD', 'ten_khoa' => 'Khoa Kinh tế và Quản trị kinh doanh'],
            ['ma_khoa' => 'NN',   'ten_khoa' => 'Khoa Ngoại ngữ'],
        ];

        // 3. Định nghĩa dữ liệu Ngành (mỗi khoa 5 ngành)
        $nganhs = [
            // Ngành thuộc CNTT
            ['khoa_ma' => 'CNTT', 'ma_nganh' => 'KHMT', 'ten_nganh' => 'Khoa học máy tính'],
            ['khoa_ma' => 'CNTT', 'ma_nganh' => 'KTPM', 'ten_nganh' => 'Kỹ thuật phần mềm'],
            ['khoa_ma' => 'CNTT', 'ma_nganh' => 'HTTT', 'ten_nganh' => 'Hệ thống thông tin'],
            ['khoa_ma' => 'CNTT', 'ma_nganh' => 'ATTT', 'ten_nganh' => 'An toàn thông tin'],
            ['khoa_ma' => 'CNTT', 'ma_nganh' => 'TTNT', 'ten_nganh' => 'Trí tuệ nhân tạo'],
            
            // Ngành thuộc KTQD
            ['khoa_ma' => 'KTQD', 'ma_nganh' => 'QTKD', 'ten_nganh' => 'Quản trị kinh doanh'],
            ['khoa_ma' => 'KTQD', 'ma_nganh' => 'KTDN', 'ten_nganh' => 'Kế toán doanh nghiệp'],
            ['khoa_ma' => 'KTQD', 'ma_nganh' => 'TCNH', 'ten_nganh' => 'Tài chính ngân hàng'],
            ['khoa_ma' => 'KTQD', 'ma_nganh' => 'MKT',  'ten_nganh' => 'Marketing'],
            ['khoa_ma' => 'KTQD', 'ma_nganh' => 'TMDT', 'ten_nganh' => 'Thương mại điện tử'],
            
            // Ngành thuộc Ngoại ngữ
            ['khoa_ma' => 'NN', 'ma_nganh' => 'NNA', 'ten_nganh' => 'Ngôn ngữ Anh'],
            ['khoa_ma' => 'NN', 'ma_nganh' => 'NNN', 'ten_nganh' => 'Ngôn ngữ Nhật'],
            ['khoa_ma' => 'NN', 'ma_nganh' => 'NNH', 'ten_nganh' => 'Ngôn ngữ Hàn Quốc'],
            ['khoa_ma' => 'NN', 'ma_nganh' => 'NNT', 'ten_nganh' => 'Ngôn ngữ Trung Quốc'],
            ['khoa_ma' => 'NN', 'ma_nganh' => 'NNP', 'ten_nganh' => 'Ngôn ngữ Pháp'],
        ];

        $studentCounter = 1; // Biến đếm dùng để tạo MSSV tịnh tiến không trùng lặp

        foreach ($khoa as $khoaData) {
            // Insert bảng Khoa
            $khoaId = DB::table('khoa')->insertGetId([
                'ma_khoa'    => $khoaData['ma_khoa'],
                'ten_khoa'   => $khoaData['ten_khoa'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Lọc ra các ngành thuộc Khoa hiện tại
            $nganhsOfKhoa = array_filter($nganhs, fn($n) => $n['khoa_ma'] === $khoaData['ma_khoa']);

            foreach ($nganhsOfKhoa as $nganhData) {
                // Insert bảng Ngành
                $nganhId = DB::table('nganh')->insertGetId([
                    'ma_nganh'   => $nganhData['ma_nganh'],
                    'ten_nganh'  => $nganhData['ten_nganh'],
                    'khoa_id'    => $khoaId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // 4. Insert bảng Lớp (Tạo 10 lớp cho mỗi ngành)
                for ($i = 1; $i <= 10; $i++) {
                    $soLop = sprintf('%02d', $i);
                    $maLop = "K64-{$nganhData['ma_nganh']}{$soLop}"; // VD: K64-KHMT01
                    $tenLop = "{$nganhData['ten_nganh']} {$soLop} - Khóa 64"; // VD: Khoa học máy tính 01 - Khóa 64

                    $lopId = DB::table('lop')->insertGetId([
                        'ma_lop'     => $maLop,
                        'ten_lop'    => $tenLop,
                        'nganh_id'   => $nganhId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    // 5. Chuẩn bị Batch Insert 40 Sinh viên cho lớp hiện tại
                    $studentsBatch = [];
                    for ($j = 1; $j <= 40; $j++) {
                        $gender = $faker->boolean(55); // 55% Nam, 45% Nữ
                        $mssv = '64' . sprintf('%06d', $studentCounter++); // Định dạng MSSV: 64000001
                        
                        $studentsBatch[] = [
                            'mssv'          => $mssv,
                            'ho_ten'        => $faker->name($gender ? 'male' : 'female'),
                            'ngay_sinh'     => $faker->dateTimeBetween('-22 years', '-18 years')->format('Y-m-d'),
                            'gioi_tinh'     => $gender,
                            'email'         => "{$mssv}@sv.edu.vn",
                            'so_dien_thoai' => $faker->numerify('09########'),
                            'dia_chi'       => $faker->address,
                            'lop_id'        => $lopId,
                            'created_at'    => $now,
                            'updated_at'    => $now,
                        ];
                    }

                    // Chèn 40 sinh viên 1 lúc bằng mảng (rất nhanh, tối ưu tài nguyên)
                    DB::table('sinhvien')->insert($studentsBatch);
                }
            }
        }
        
        $this->command->info('Seed thành công: 3 Khoa, 15 Ngành, 150 Lớp và 6.000 Sinh viên!');
    }
}