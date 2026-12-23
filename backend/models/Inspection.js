const mongoose = require('mongoose');

const inspectionSchema = new mongoose.Schema({
  id: { type: Number },
  ma_kiem_dinh: { type: String, required: true, unique: true, index: true },
  id_don_hang: { type: Number },
  id_san_pham: { type: Number },
  ky_thuat_vien: { type: String, default: 'Nguyễn Tuấn Luthier' },
  ngay_kiem_dinh: { type: String },
  ket_qua_kiem_dinh: { type: mongoose.Schema.Types.Mixed },
  action_phim_1: { type: String },
  action_phim_12: { type: String },
  relief: { type: String },
  trang_thai: { type: String, default: 'dat_chuan' },
  ghi_chu: { type: String }
}, { timestamps: true });

module.exports = mongoose.model('Inspection', inspectionSchema);
