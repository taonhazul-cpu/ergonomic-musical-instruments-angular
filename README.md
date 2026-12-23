# HARMONIA ERGONOMIC MUSICAL INSTRUMENTS (MEAN STACK)

Dự án Thương mại Điện tử Nhạc cụ Công thái học chuyển đổi sang kiến trúc **MEAN Stack** hiện đại:
* **M**ongoDB: Cơ sở dữ liệu NoSQL lưu trữ toàn bộ 100 sản phẩm cơ sinh học, danh mục, kiểm định QC55 và đơn hàng.
* **E**xpress.js: RESTful API server tốc độ cao, xử lý nghiệp vụ, đặt cọc COD, giả lập thanh toán QR và hủy đơn hàng.
* **A**ngular (v22): Frontend SPA hiện đại với Standalone Components, Signals, Reactive Forms, Tailwind CSS & hỗ trợ đầy đủ 2 chế độ Dark Mode / Light Mode.
* **N**ode.js (v24): Môi trường thực thi JavaScript server-side.

---

## 📁 Cấu Trúc Thư Mục Dự Án

```
C:\laragon\www\Ergonomic_Musical_Instruments_Angular\
├── backend/                  # Node.js + Express + Mongoose Backend API
│   ├── models/               # Schemas: Product, Category, Brand, Order, Inspection, Banner
│   ├── public/images/        # Toàn bộ hình ảnh sản phẩm, banner, logo chính hãng
│   ├── data.json             # Dữ liệu xuất từ hệ thống cũ (100 sản phẩm, 13 đơn hàng, QC55...)
│   ├── export_data.py        # Kịch bản trích xuất dữ liệu SQLite sang JSON
│   ├── seed.js               # Kịch bản nạp dữ liệu vào MongoDB
│   ├── server.js             # Express API Server (Port 5000)
│   └── package.json
├── frontend/                 # Angular 22 Single Page Application
│   ├── src/
│   │   ├── app/
│   │   │   ├── components/   # Header (Live Search dropdown, Sync, Theme Toggle), Footer, ProductCard
│   │   │   ├── pages/        # Home, Products (Bộ lọc đa chiều), ProductDetail, Cart, QC55, Customer
│   │   │   ├── services/     # ApiService, CartService (Signals), ThemeService (Dark/Light)
│   │   │   └── models/       # TypeScript Types & Interfaces
│   │   └── index.html        # Fonts, FontAwesome 6, Tailwind CSS CDN & Theme setup
│   └── package.json
├── original_project/         # Bản sao lưu toàn vẹn của dự án Laravel ban đầu
├── package.json              # Quản lý lệnh khởi chạy tổng thể
└── start.bat                 # File thực thi 1-click khởi động cùng lúc Backend & Frontend
```

---

## 🚀 Hướng Dẫn Khởi Động

### Cách 1: Khởi động nhanh bằng 1 cú nhấp chuột (Khuyên dùng)
* Nhấp đúp vào file `start.bat` trong thư mục gốc `C:\laragon\www\Ergonomic_Musical_Instruments_Angular\start.bat`.
* Hệ thống sẽ tự động mở 2 cửa sổ chạy song song Backend API (Port 5000) và Angular Frontend (Port 4200).

---

### Cách 2: Khởi động thủ công bằng dòng lệnh

1. **Khởi động Backend API (Port 5000):**
```bash
cd C:\laragon\www\Ergonomic_Musical_Instruments_Angular\backend
npm start
```
*API sẽ chạy tại:* `http://localhost:5000/api`

2. **Khởi động Frontend Angular (Port 4200):**
```bash
cd C:\laragon\www\Ergonomic_Musical_Instruments_Angular\frontend
npm start
```
*Giao diện người dùng sẽ chạy tại:* `http://localhost:4200`

3. **(Tùy chọn) Nạp lại dữ liệu MongoDB:**
Nếu muốn làm mới hoặc nạp lại toàn bộ dữ liệu vào MongoDB:
```bash
cd C:\laragon\www\Ergonomic_Musical_Instruments_Angular\backend
npm run seed
```

---

## 🌟 Các Tính Năng Đã Chuyển Đổi & Nâng Cấp

1. **Tìm kiếm thời gian thực (Live Search Autocomplete & Đồng bộ hóa)**:
   * Gõ 1-2 ký tự hiển thị ngay gợi ý popup với ảnh, tên, giá, EMI Score, nhãn giảm giá.
   * Đồng bộ từ khóa tìm kiếm 2 chiều giữa Header và Bộ lọc tại trang danh mục sản phẩm `/san-pham`.
   * Banner hiển thị từ khóa đang tìm kèm nút `✕ Xóa từ khóa`.

2. **Cơ sở dữ liệu MongoDB Native**:
   * Toàn bộ 100 sản phẩm nhạc cụ cơ sinh học (Strandberg, Ibanez, Dingwall, v.v.) được lưu trữ NoSQL trên database `ergonomic_instruments`.
   * Hỗ trợ tìm kiếm Text Index, lọc theo điểm EMI, kích thước tay (S/M/L/All), hỗ trợ triệu chứng đau mỏi.

3. **Hệ thống Kiểm định QC55**:
   * Trang tra cứu `/qc-55` với mã kiểm định (ví dụ: `QC55-1`, `QC55-2`).
   * Hiển thị kết quả đo lường độ cong cần đàn (Neck relief < 0.3mm), action phím 1 và 12, phòng cân bằng ẩm 24h.

4. **Thanh toán & Đặt cọc COD**:
   * Khi chọn thanh toán COD (giao hàng trả tiền sau): Bắt buộc đặt cọc trước **500.000 ₫ / sản phẩm**.
   * Hệ thống tự động tính tiền đặt cọc và tiền còn lại trả khi nhận hàng.
   * Tích hợp khung giả lập quét mã QR VietQR tự động xác nhận chuyển khoản.

5. **Hủy đơn hàng sau khi thanh toán**:
   * Khách hàng có thể hủy đơn tại trang `/khach-hang`.
   * Nhập lý do hủy và số tài khoản ngân hàng để hoàn trả tiền đặt cọc/thanh toán trong 24 giờ.

6. **Giao diện đa chế độ (Dark / Light Mode)**:
   * Chuyển đổi linh hoạt Dark Obsidian và Light Theme chỉ với 1 click, tự động lưu lựa chọn người dùng vào LocalStorage.
