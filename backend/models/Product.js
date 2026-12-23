const mongoose = require('mongoose');

const productSchema = new mongoose.Schema({
  id: { type: Number, index: true },
  slug: { type: String, required: true, unique: true, index: true },
  ten: { type: String, required: true, index: true },
  danh_muc: { type: String, index: true },
  slug_danh_muc: { type: String, index: true },
  thuong_hieu: { type: String, index: true },
  gia: { type: Number, required: true, index: true },
  gia_cu: { type: Number },
  giam_gia: { type: String },
  nhan: { type: String },
  danh_gia: { type: Number, default: 5.0 },
  luot_danh_gia: { type: Number, default: 0 },
  hinh_anh: { type: String },
  mo_ta: { type: String },
  thong_so_ky_thuat: { type: mongoose.Schema.Types.Mixed },
  phan_khuc_gia: { type: String },
  diem_emi: { type: Number, default: 85, index: true },
  loi_ich_co_xuong_khop: { type: String },
  trieu_chung_phu_hop: [{ type: String }],
  kich_co_tay_de_xuat: { type: String },
  thong_so_cong_thai_hoc: { type: mongoose.Schema.Types.Mixed },
  con_hang: { type: Number, default: 1 }
}, {
  timestamps: true
});

productSchema.index({ ten: 'text', mo_ta: 'text', thuong_hieu: 'text', danh_muc: 'text' });

module.exports = mongoose.model('Product', productSchema);
