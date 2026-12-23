const mongoose = require('mongoose');

const categorySchema = new mongoose.Schema({
  id: { type: String, required: true, unique: true },
  ten: { type: String, required: true },
  bieu_tuong: { type: String },
  slug: { type: String, default: '' },
  mo_ta: { type: String }
}, {
  timestamps: true
});

module.exports = mongoose.model('Category', categorySchema);
