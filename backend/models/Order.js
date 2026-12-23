const mongoose = require('mongoose');

const orderItemSchema = new mongoose.Schema({
  id_san_pham: { type: Number },
  product_slug: { type: String },
  product_name: { type: String },
  product_image: { type: String },
  gia: { type: Number, required: true },
  so_luong: { type: Number, default: 1 }
});

const orderSchema = new mongoose.Schema({
  id: { type: Number },
  ma_don_hang: { type: String, required: true, unique: true, index: true },
  id_user: { type: Number, default: 1 },
  trang_thai: { 
    type: String, 
    default: 'pending' 
  },
  thoi_diem_dat_hang: { type: Date, default: Date.now },
  phuong_thuc_thanh_toan: { 
    type: String, 
    default: 'bank_transfer'
  },
  trang_thai_thanh_toan: { 
    type: String, 
    default: 'unpaid' 
  },
  thoi_diem_thanh_toan: { type: Date },
  so_tien_thanh_toan: { type: Number, default: 0 },
  tien_dat_coc: { type: Number, default: 0 },
  tien_con_lai: { type: Number, default: 0 },
  ma_giao_dich: { type: String },
  ten_nguoi_nhan: { type: String, required: true },
  dien_thoai_nguoi_nhan: { type: String, required: true },
  dia_chi_nguoi_nhan: { type: String, required: true },
  phi_giao_hang: { type: Number, default: 50000 },
  id_phieu_giam_gia: { type: Number },
  ma_giam_gia: { type: String },
  tong_tien_cuoi_cung: { type: Number, required: true },
  ma_kiem_dinh: { type: String },
  ghi_chu: { type: String },
  ly_do_huy: { type: String },
  thoi_diem_huy: { type: Date },
  tai_khoan_hoan_tien: { type: String },
  items: [orderItemSchema]
}, { timestamps: true });

module.exports = mongoose.model('Order', orderSchema);
