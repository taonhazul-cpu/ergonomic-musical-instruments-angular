const mongoose = require('mongoose');

const brandSchema = new mongoose.Schema({
  id: { type: Number, unique: true },
  ten: { type: String, required: true },
  slug: { type: String, required: true },
  logo: { type: String },
  mo_ta: { type: String }
}, { timestamps: true });

module.exports = mongoose.model('Brand', brandSchema);
