# 🎵 Ergonomic Musical Instruments
> **Hệ Thống Thương Mại Điện Tử Nhạc Cụ Công Thái Học & Chăm Sóc Sức Khỏe Nhạc Công**

[![Laravel](https://img.shields.io/badge/Laravel-12%2B-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![SQLite](https://img.shields.io/badge/SQLite-07405E?style=for-the-badge&logo=sqlite&logoColor=white)](https://sqlite.org)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](https://opensource.org/licenses/MIT)

---

## 📖 Giới Thiệu Dự Án

**Ergonomic Musical Instruments** là nền tảng thương mại điện tử chuyên biệt dành cho các dòng nhạc cụ có thiết kế **Công Thái Học (Ergonomics)**. Dự án giải quyết trực tiếp bài toán chấn thương cơ xương khớp phổ biến ở người chơi nhạc (PRMDs – *Playing-Related Musculoskeletal Disorders*), hội chứng ống cổ tay, đau mỏi vai gáy khi luyện tập và biểu diễn trong thời gian dài.

Dự án cung cấp một hệ sinh thái mua sắm toàn diện: từ danh mục sản phẩm công thái học chuyên sâu, cẩm nang phòng chống chấn thương, chương trình **Thu cũ Đổi mới (Trade-In)**, đến dịch vụ **Kiểm định kỹ thuật QC55 theo quy trình 5 bước** trước khi bàn giao nhạc cụ đến tay khách hàng.

---

## ✨ Tính Năng Nổi Bật

### 1. 🛍️ Dành Cho Khách Hàng (Customer Storefront)
- **Trang chủ hiện đại:** Banner quảng bá, danh mục nổi bật, showcase công nghệ công thái học và đánh giá từ nghệ sĩ.
- **Danh mục nhạc cụ công thái học chuyên biệt:**
  - **Guitar Điện & Headless:** Thiết kế không đầu cân bằng trọng lượng, cần đàn góc cạnh EndurNeck, phím đàn xòe cánh quạt (Multiscale / Fanned-fret).
  - **Bass Đa Tỉ Lệ (Multiscale Bass):** Giảm căng cơ ngón tay, giữ thẳng cổ tay tự nhiên.
  - **Guitar Acoustic Vát Tay (Bevel Armrest):** Đường vát viền thùng chống chèn ép mạch máu cẳng tay.
  - **Trống & Ghế Đỡ Cột Sống:** Mặt lưới triệt tiêu phản lực dội, đệm ghế rãnh thoát áp lực xương cùng Spinal-G.
  - **Piano Trợ Lực & Kèn Đai Đeo:** Cơ cấu trợ lực cổ và cột sống.
  - **Phụ kiện bảo vệ sức khỏe:** Dây đeo đệm khí AirCell, giá đỡ ErgoPlay, capo tự cân bằng lực.
- **Bộ lọc & Tìm kiếm:** Lọc theo danh mục, mức giá, tìm kiếm từ khóa thông minh, phân trang mượt mà.
- **Chi tiết sản phẩm chuyên sâu:** Thông số kỹ thuật công thái học, độ nhẹ, góc vát phím, cơ chế bảo vệ khớp.
- **Giỏ hàng & Khuyến mãi:** Thêm/sửa/xóa sản phẩm, áp dụng mã coupon giảm giá (Ví dụ: `SALE10`, `ERGO20`).
- **Đặt hàng & Thanh toán:** Hỗ trợ thanh toán COD hoặc Chuyển khoản, tự động sinh mã đơn hàng kèm biên bản kiểm định.
- **Quy trình kiểm định 5 bước (Tiêu chuẩn QC55):** Minh bạch 5 bước kiểm tra chất lượng đàn (Cân bằng ẩm 24h, Cần & Mặt phím, Action & Bấm phím, Mạch điện tử & Pickup, Thẩm mỹ & Đóng gói).
- **Chương trình Thu cũ đổi mới (Trade-In):** Khách hàng gửi thông tin nhạc cụ cũ để nhận định giá nâng cấp lên nhạc cụ công thái học.
- **Cẩm nang sức khỏe & PRMDs:** Thư viện bài viết chuyên môn về y học âm nhạc, tư thế chơi nhạc và phòng tránh chấn thương ngón tay/cổ tay.

### 2. 🛡️ Dành Cho Quản Trị Viên (Admin Portal)
- **Bảng điều khiển (Dashboard):** Tổng hợp thống kê doanh thu, đơn hàng, khách hàng và trạng thái kho.
- **Quản lý sản phẩm (Product CRUD):** Thêm mới, chỉnh sửa thông tin, hình ảnh, thông số kỹ thuật công thái học và xóa sản phẩm.
- **Quản lý đơn hàng:** Theo dõi tình trạng xử lý đơn hàng (`pending`, `inspecting`, `shipping`, `delivered`, `cancelled`), cập nhật thanh toán.
- **Quản lý kiểm định QC55 (Inspections):** Lập và lưu trữ biên bản kiểm định kỹ thuật theo quy trình 5 bước cho từng cây đàn xuất xưởng do chuyên viên Luthier ký duyệt.
- **Quản lý Thu cũ đổi mới (Trade-Ins):** Tiếp nhận yêu cầu, thẩm định hình ảnh tình trạng đàn cũ và phản hồi mức giá thu mua trực tiếp.

---

## 🛠️ Công Nghệ Sử Dụng

| Thành Phần | Công Nghệ & Thư Viện |
| :--- | :--- |
| **Framework Backend** | [Laravel 12+](https://laravel.com) (PHP 8.3+) |
| **Giao Diện Frontend** | Blade Template Engine, [Tailwind CSS](https://tailwindcss.com), Font Awesome 6 |
| **Giao Diện Quản Trị** | Mazer Admin Dashboard Theme |
| **Cơ Sở Dữ Liệu** | SQLite (Mặc định không cần cài MySQL) / MySQL (Tùy chọn) |
| **Công Cụ Build Asset** | [Vite](https://vitejs.dev) |
| **Bảo Mật** | CSRF Protection, Password Hashing (Bcrypt), Admin Role Middleware |

---

## 🚀 Hướng Dẫn Cài Đặt & Chạy Dự Án

### 1. Yêu Cầu Môi Trường
- **PHP**: `>= 8.3` (với các extensions: `sqlite3`, `mbstring`, `openssl`, `pdo_sqlite`, `curl`)
- **Composer**: `>= 2.0`
- **Node.js & NPM**: `>= 18.x` (nếu cần build lại giao diện)

---

### 2. Các Bước Cài Đặt Chi Tiết

#### Bước 1: Mở terminal tại thư mục dự án
```bash
cd c:\laragon\www\Ergonomic_Musical_Instruments\Ergonomic_Musical_Instruments
```

#### Bước 2: Cài đặt các gói phụ thuộc PHP (Composer)
```bash
composer install
```

#### Bước 3: Cấu hình file môi trường `.env`
Nếu chưa có file `.env`, sao chép từ file mẫu:
```bash
# Trên Windows PowerShell
Copy-Item .env.example .env

# Hoặc trên CMD / Linux
cp .env.example .env
```

Tạo khóa ứng dụng (Application Key):
```bash
php artisan key:generate
```

#### Bước 4: Khởi tạo Cơ Sở Dữ Liệu & Nạp Dữ Liệu Mẫu (Seed Data)
Dự án mặc định sử dụng **SQLite** lưu tại `database/database.sqlite`.

Chạy lệnh di chuyển database và nạp dữ liệu mẫu (100 sản phẩm công thái học, danh mục, bài viết, mã giảm giá, biên bản mẫu):
```bash
php artisan migrate:fresh --seed
```

> **Lưu ý:** Nếu bạn muốn dùng **MySQL**, chỉ cần mở file `.env` và điều chỉnh:
> ```env
> DB_CONNECTION=mysql
> DB_HOST=127.0.0.1
> DB_PORT=3306
> DB_DATABASE=ergonomic_music
> DB_USERNAME=root
> DB_PASSWORD=
> ```
> Sau đó chạy lại lệnh `php artisan migrate:fresh --seed`.

#### Bước 5: Cài đặt Node modules & Build tài nguyên (Tùy chọn)
```bash
npm install
npm run build
```

---

### 3. Khởi Chạy Server

Khởi chạy máy chủ phát triển nội bộ của Laravel:
```bash
php artisan serve
```

Ứng dụng sẽ hoạt động tại: **[http://localhost:8000](http://localhost:8000)** (hoặc domain ảo trong Laragon: `http://ergonomic-musical-instruments.test`).

---

## 🔑 Tài Khoản Trải Nghiệm Mẫu

Hệ thống đã chuẩn bị sẵn tài khoản quản trị và khách hàng để kiểm thử nhanh:

| Vai Trò | Email Đăng Nhập | Mật Khẩu | Quyền Truy Cập |
| :--- | :--- | :--- | :--- |
| **Quản trị viên (Admin)** | `admin@musicstore.vn` | `password` | Toàn quyền trang Admin (`/admin`) & Mua sắm |
| **Khách hàng mẫu** | `hoanganh.guitar@gmail.com` | `password` | Khách hàng mua sắm, trade-in, đặt hàng |

### 🎟️ Mã Giảm Giá Khả Dụng (Test Coupon)
- **`SALE10`**: Giảm 10% cho đơn hàng từ 1.000.000đ (giảm tối đa 1.000.000đ).
- **`ERGO20`**: Giảm 20% cho đơn hàng từ 5.000.000đ (giảm tối đa 2.000.000đ).

---

## 🗺️ Sơ Đồ Điều Hướng (Site Map & URL Routes)

### 🌐 Dành Cho Người Dùng (Frontend)
| Đường Dẫn (URL) | Chức Năng |
| :--- | :--- |
| `/` | Trang chủ - Giới thiệu & Sản phẩm nổi bật |
| `/san-pham` | Danh mục toàn bộ sản phẩm có bộ lọc & tìm kiếm |
| `/san-pham/{slug}` | Chi tiết sản phẩm & thông số công thái học |
| `/gio-hang` | Giỏ hàng, nhập coupon ưu đãi |
| `/thanh-toan` | Điền thông tin giao hàng & chọn hình thức thanh toán |
| `/kiem-dinh` | Giới thiệu quy trình 5 bước kiểm định QC55 |
| `/thu-cu-doi-moi` | Đăng ký thông tin thẩm định thu cũ đổi mới (Trade-In) |
| `/bai-viet` | Danh sách bài viết & cẩm nang phòng ngừa PRMDs |
| `/gioi-thieu` | Câu chuyện thương hiệu & sứ mệnh công thái học |
| `/lien-he` | Bản đồ, thông tin liên hệ và tư vấn trực tiếp |
| `/dang-nhap` | Đăng nhập tài khoản |
| `/dang-ky` | Đăng ký thành viên mới |

### ⚙️ Dành Cho Quản Trị Viên (Admin Portal - Cần đăng nhập Admin)
| Đường Dẫn (URL) | Chức Năng |
| :--- | :--- |
| `/admin` | Bảng điều khiển (Dashboard) thống kê |
| `/admin/products` | Danh sách & quản lý sản phẩm (Thêm/Sửa/Xóa) |
| `/admin/orders` | Danh sách & cập nhật trạng thái đơn hàng |
| `/admin/inspections` | Quản lý & tạo biên bản kiểm định QC55 (quy trình 5 bước) |
| `/admin/trade-ins` | Tiếp nhận, duyệt và định giá yêu cầu thu cũ đổi mới |

---

## 📂 Cấu Trúc Thư Mục Chính

```
Ergonomic_Musical_Instruments/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                 # Bộ điều khiển dành cho Quản trị viên
│   │   │   │   ├── AdminDashboardController.php
│   │   │   │   ├── AdminProductController.php
│   │   │   │   ├── AdminOrderController.php
│   │   │   │   ├── AdminInspectionController.php
│   │   │   │   └── AdminTradeInController.php
│   │   │   ├── ProductController.php  # Sản phẩm & Trang chủ
│   │   │   ├── CartController.php     # Giỏ hàng & Voucher
│   │   │   ├── CheckoutController.php # Đặt hàng & Thanh toán
│   │   │   ├── InspectionController.php # Kiểm định QC55 (5 bước)
│   │   │   ├── TradeInController.php  # Thu cũ đổi mới
│   │   │   ├── ArticleController.php  # Bài viết & Cẩm nang
│   │   │   └── AuthController.php     # Đăng nhập & Đăng ký
│   │   └── Middleware/
│   │       └── AdminMiddleware.php    # Chặn quyền truy cập Admin trái phép
│   └── Models/                        # Eloquent Models (Product, Order, Inspection...)
├── database/
│   ├── migrations/                    # Định nghĩa cấu trúc bảng CSDL
│   └── seeders/                       # Dữ liệu mẫu (DatabaseSeeder, Products100Seeder)
├── public/                            # Tài nguyên tĩnh (ảnh sản phẩm, css, js)
├── resources/
│   └── views/                         # Giao diện Blade Views
│       ├── admin/                     # Giao diện trang quản trị Mazer Admin
│       ├── layouts/                   # Layout khung chung (header, footer, meta)
│       ├── partials/                  # Các thành phần tái sử dụng
│       ├── index.blade.php            # Trang chủ
│       ├── san-pham.blade.php         # Trang danh mục sản phẩm
│       ├── chi-tiet-san-pham.blade.php
│       ├── gio-hang.blade.php
│       ├── thanh-toan.blade.php
│       ├── kiem-dinh.blade.php
│       └── thu-cu-doi-moi.blade.php
├── routes/
│   └── web.php                        # Định tuyến toàn bộ URL hệ thống
└── README.md
```

---

## 📄 Bản Quyền & Giấy Phép

Dự án được phát triển dưới giấy phép [MIT License](LICENSE). Mọi đóng góp, phản hồi xin vui lòng liên hệ ban quản trị qua trang Liên Hệ hoặc gửi Pull Request.

