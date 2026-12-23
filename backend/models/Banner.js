const mongoose = require('mongoose');

const bannerSchema = new mongoose.Schema({
  id: { type: Number, unique: true },
  url: { type: String, required: true },
  link: { type: String },
  vi_tri: { type: String, default: 'home_top' },
  thu_tu_hien_thi: { type: Number, default: 1 },
  trang_thai: { type: Number, default: 1 }
}, { timestamps: true });

module.exports = mongoose.model('Banner', bannerSchema);
