const express = require('express');
const mongoose = require('mongoose');
const cors = require('cors');
const morgan = require('morgan');
const path = require('path');

const Product = require('./models/Product');
const Category = require('./models/Category');
const Brand = require('./models/Brand');
const Banner = require('./models/Banner');
const Order = require('./models/Order');
const Inspection = require('./models/Inspection');

const app = express();
const PORT = process.env.PORT || 5000;
const MONGO_URI = process.env.MONGO_URI || 'mongodb://127.0.0.1:27017/ergonomic_instruments';

// Connect MongoDB
mongoose.connect(MONGO_URI)
  .then(() => console.log('✅ Connected to MongoDB at', MONGO_URI))
  .catch(err => console.error('❌ MongoDB Connection Error:', err));

// Middlewares
app.use(cors());
app.use(express.json());
app.use(morgan('dev'));

// Static files for product images
app.use('/images', express.static(path.join(__dirname, 'public/images')));

// Helper for formatting VND
function formatVND(amount) {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
}

// ======================== API ROUTES ========================

// 1. Categories
app.get('/api/categories', async (req, res) => {
  try {
    const categories = await Category.find().sort({ id: 1 });
    res.json(categories);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 2. Brands
app.get('/api/brands', async (req, res) => {
  try {
    const brands = await Brand.find().sort({ ten: 1 });
    res.json(brands);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 3. Banners
app.get('/api/banners', async (req, res) => {
  try {
    const banners = await Banner.find({ trang_thai: 1 }).sort({ thu_tu_hien_thi: 1 });
    res.json(banners);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 4. Live Search Autocomplete (Dropdown)
app.get('/api/products/search/live', async (req, res) => {
  try {
    const q = (req.query.q || '').trim();
    if (!q || q.length < 1) {
      return res.json({ success: true, count: 0, products: [] });
    }

    const regex = new RegExp(q, 'i');
    const matched = await Product.find({
      $or: [
        { ten: regex },
        { thuong_hieu: regex },
        { danh_muc: regex },
        { mo_ta: regex }
      ]
    })
    .select('id slug ten gia gia_cu giam_gia hinh_anh thuong_hieu danh_muc diem_emi nhan con_hang')
    .limit(6);

    const formatted = matched.map(p => ({
      id: p.id,
      slug: p.slug,
      ten: p.ten,
      gia: p.gia,
      gia_cu: p.gia_cu,
      giam_gia: p.giam_gia,
      hinh_anh: p.hinh_anh,
      thuong_hieu: p.thuong_hieu,
      danh_muc: p.danh_muc,
      diem_emi: p.diem_emi,
      nhan: p.nhan,
      con_hang: p.con_hang,
      formatted_gia: formatVND(p.gia),
      formatted_gia_cu: p.gia_cu ? formatVND(p.gia_cu) : null,
      url: `/san-pham/${p.slug}`
    }));

    res.json({
      success: true,
      query: q,
      count: formatted.length,
      products: formatted
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 5. Products Catalog with Filters, Pagination, Sorting
app.get('/api/products', async (req, res) => {
  try {
    const { 
      q, category, brand, min_price, max_price, 
      hand_size, symptom, emi_min, sort = 'default',
      page = 1, limit = 12 
    } = req.query;

    const filter = {};

    // Search query
    if (q && q.trim()) {
      const regex = new RegExp(q.trim(), 'i');
      filter.$or = [
        { ten: regex },
        { thuong_hieu: regex },
        { danh_muc: regex },
        { mo_ta: regex }
      ];
    }

    // Category
    if (category && category !== 'all') {
      filter.$or = [
        { slug_danh_muc: category },
        { danh_muc: new RegExp(category, 'i') }
      ];
    }

    // Brand
    if (brand && brand !== 'all') {
      filter.thuong_hieu = new RegExp(brand, 'i');
    }

    // Price range
    if (min_price || max_price) {
      filter.gia = {};
      if (min_price) filter.gia.$gte = Number(min_price);
      if (max_price) filter.gia.$lte = Number(max_price);
    }

    // Hand size
    if (hand_size && hand_size !== 'All') {
      filter.kich_co_tay_de_xuat = { $in: [hand_size, 'All'] };
    }

    // Symptoms
    if (symptom && symptom !== 'all') {
      filter.trieu_chung_phu_hop = symptom;
    }

    // EMI Min score
    if (emi_min) {
      filter.diem_emi = { $gte: Number(emi_min) };
    }

    // Sorting
    let sortOptions = { _id: 1 };
    if (sort === 'price_asc') sortOptions = { gia: 1 };
    else if (sort === 'price_desc') sortOptions = { gia: -1 };
    else if (sort === 'emi_desc') sortOptions = { diem_emi: -1 };
    else if (sort === 'newest') sortOptions = { createdAt: -1 };

    const pageNum = Math.max(1, parseInt(page));
    const limitNum = Math.max(1, parseInt(limit));
    const skip = (pageNum - 1) * limitNum;

    const total = await Product.countDocuments(filter);
    const products = await Product.find(filter)
      .sort(sortOptions)
      .skip(skip)
      .limit(limitNum);

    const formattedProducts = products.map(p => ({
      ...p.toObject(),
      formatted_gia: formatVND(p.gia),
      formatted_gia_cu: p.gia_cu ? formatVND(p.gia_cu) : null
    }));

    res.json({
      success: true,
      total,
      page: pageNum,
      totalPages: Math.ceil(total / limitNum),
      limit: limitNum,
      products: formattedProducts
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 6. Product Detail by Slug
app.get('/api/products/:slug', async (req, res) => {
  try {
    const product = await Product.findOne({ slug: req.params.slug });
    if (!product) {
      return res.status(404).json({ error: 'Sản phẩm không tồn tại' });
    }

    // Related products in same category
    const related = await Product.find({
      danh_muc: product.danh_muc,
      slug: { $ne: product.slug }
    }).limit(4);

    const formattedProduct = {
      ...product.toObject(),
      formatted_gia: formatVND(product.gia),
      formatted_gia_cu: product.gia_cu ? formatVND(product.gia_cu) : null,
      related: related.map(r => ({
        ...r.toObject(),
        formatted_gia: formatVND(r.gia)
      }))
    };

    res.json(formattedProduct);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 7. QC55 Inspection Lookup
app.get('/api/inspections/:code', async (req, res) => {
  try {
    const code = req.params.code.trim();
    const inspection = await Inspection.findOne({
      $or: [
        { ma_kiem_dinh: new RegExp(`^${code}$`, 'i') },
        { ma_kiem_dinh: new RegExp(code, 'i') }
      ]
    });

    if (!inspection) {
      return res.status(404).json({ error: 'Không tìm thấy hồ sơ kiểm định QC55' });
    }

    let product = null;
    if (inspection.id_san_pham) {
      product = await Product.findOne({ id: inspection.id_san_pham });
    }

    res.json({
      ...inspection.toObject(),
      product: product ? {
        id: product.id,
        ten: product.ten,
        slug: product.slug,
        hinh_anh: product.hinh_anh,
        thuong_hieu: product.thuong_hieu
      } : null
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 8. Create Order
app.post('/api/orders', async (req, res) => {
  try {
    const {
      ten_nguoi_nhan,
      dien_thoai_nguoi_nhan,
      dia_chi_nguoi_nhan,
      phuong_thuc_thanh_toan = 'bank_transfer',
      ghi_chu,
      items = [],
      ma_giam_gia = ''
    } = req.body;

    if (!items || items.length === 0) {
      return res.status(400).json({ error: 'Giỏ hàng trống!' });
    }

    let subtotal = 0;
    const orderItems = [];

    for (const item of items) {
      const product = await Product.findOne({
        $or: [{ id: item.id }, { slug: item.slug }]
      });
      if (product) {
        const itemTotal = product.gia * (item.quantity || 1);
        subtotal += itemTotal;
        orderItems.push({
          id_san_pham: product.id,
          product_slug: product.slug,
          product_name: product.ten,
          product_image: product.hinh_anh,
          gia: product.gia,
          so_luong: item.quantity || 1
        });
      }
    }

    const shippingFee = subtotal > 10000000 ? 0 : 50000;
    let discount = 0;
    if (ma_giam_gia === 'NEWMUSIC200') discount = 200000;
    const finalTotal = Math.max(0, subtotal + shippingFee - discount);

    // Deposit calculation
    // If COD, require 500,000 VND deposit per product
    let depositAmount = 0;
    let remainingAmount = finalTotal;

    if (phuong_thuc_thanh_toan === 'cod') {
      const totalItemCount = orderItems.reduce((acc, curr) => acc + curr.so_luong, 0);
      depositAmount = Math.min(finalTotal, totalItemCount * 500000);
      remainingAmount = finalTotal - depositAmount;
    }

    const ma_don_hang = `MS${new Date().toISOString().slice(0, 10).replace(/-/g, '')}-${Math.floor(1000 + Math.random() * 9000)}`;
    const ma_kiem_dinh = `QC55-${Math.floor(100 + Math.random() * 900)}`;

    const newOrder = new Order({
      ma_don_hang,
      ten_nguoi_nhan,
      dien_thoai_nguoi_nhan,
      dia_chi_nguoi_nhan,
      phuong_thuc_thanh_toan,
      trang_thai_thanh_toan: 'unpaid',
      trang_thai: 'pending',
      phi_giao_hang: shippingFee,
      ma_giam_gia,
      tong_tien_cuoi_cung: finalTotal,
      tien_dat_coc: depositAmount,
      tien_con_lai: remainingAmount,
      ma_kiem_dinh,
      ghi_chu,
      items: orderItems
    });

    await newOrder.save();

    res.status(201).json({
      success: true,
      message: 'Đặt hàng thành công!',
      order: newOrder,
      formatted_total: formatVND(finalTotal),
      formatted_deposit: formatVND(depositAmount),
      formatted_remaining: formatVND(remainingAmount)
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 9. Get Order by Code or ID
app.get('/api/orders/:code', async (req, res) => {
  try {
    const order = await Order.findOne({
      $or: [
        { ma_don_hang: req.params.code },
        mongoose.isValidObjectId(req.params.code) ? { _id: req.params.code } : null
      ].filter(Boolean)
    });

    if (!order) {
      return res.status(404).json({ error: 'Không tìm thấy đơn hàng' });
    }

    res.json({
      ...order.toObject(),
      formatted_total: formatVND(order.tong_tien_cuoi_cung),
      formatted_deposit: formatVND(order.tien_dat_coc || 0),
      formatted_remaining: formatVND(order.tien_con_lai || order.tong_tien_cuoi_cung)
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 10. Simulate QR Code Payment Confirmation
app.post('/api/orders/:code/simulate-payment', async (req, res) => {
  try {
    const order = await Order.findOne({ ma_don_hang: req.params.code });
    if (!order) {
      return res.status(404).json({ error: 'Không tìm thấy đơn hàng' });
    }

    const isDeposit = order.phuong_thuc_thanh_toan === 'cod' && order.tien_dat_coc > 0;
    const paidAmount = isDeposit ? order.tien_dat_coc : order.tong_tien_cuoi_cung;
    const transactionCode = `FT${new Date().toISOString().slice(0, 19).replace(/[-:T]/g, '')}${Math.random().toString(36).substring(2, 6).toUpperCase()}`;

    order.trang_thai_thanh_toan = isDeposit ? 'deposit_paid' : 'paid';
    order.trang_thai = 'processing';
    order.thoi_diem_thanh_toan = new Date();
    order.so_tien_thanh_toan = paidAmount;
    order.ma_giao_dich = transactionCode;

    await order.save();

    res.json({
      success: true,
      message: isDeposit 
        ? `Xác nhận thanh toán đặt cọc thành công: ${formatVND(paidAmount)}` 
        : `Xác nhận thanh toán toàn phần thành công: ${formatVND(paidAmount)}`,
      order: {
        ...order.toObject(),
        formatted_total: formatVND(order.tong_tien_cuoi_cung),
        formatted_deposit: formatVND(order.tien_dat_coc),
        formatted_remaining: formatVND(order.tien_con_lai)
      }
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 11. Cancel Order After Payment
app.post('/api/orders/:code/cancel', async (req, res) => {
  try {
    const { ly_do_huy, tai_khoan_hoan_tien } = req.body;
    const order = await Order.findOne({ ma_don_hang: req.params.code });
    if (!order) {
      return res.status(404).json({ error: 'Không tìm thấy đơn hàng' });
    }

    if (['shipping', 'completed', 'delivered'].includes(order.trang_thai)) {
      return res.status(400).json({ 
        error: 'Đơn hàng đang giao hoặc đã hoàn thành, không thể tự hủy trực tuyến. Vui lòng liên hệ hotline!' 
      });
    }

    if (order.trang_thai === 'cancelled') {
      return res.status(400).json({ error: 'Đơn hàng này đã được hủy trước đó!' });
    }

    order.trang_thai = 'cancelled';
    order.ly_do_huy = ly_do_huy || 'Khách hàng yêu cầu hủy đơn';
    order.tai_khoan_hoan_tien = tai_khoan_hoan_tien || '';
    order.thoi_diem_huy = new Date();
    
    if (order.trang_thai_thanh_toan === 'paid' || order.trang_thai_thanh_toan === 'deposit_paid') {
      order.trang_thai_thanh_toan = 'refunded';
    }

    await order.save();

    res.json({
      success: true,
      message: 'Hủy đơn hàng thành công. Tiền đặt cọc/thanh toán sẽ được hoàn về tài khoản trong 24h làm việc.',
      order
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// 12. Customer Orders List (Purchase History)
app.get('/api/customer/orders', async (req, res) => {
  try {
    const orders = await Order.find().sort({ createdAt: -1 }).limit(20);
    const formatted = orders.map(o => ({
      ...o.toObject(),
      formatted_total: formatVND(o.tong_tien_cuoi_cung),
      formatted_deposit: formatVND(o.tien_dat_coc || 0),
      formatted_remaining: formatVND(o.tien_con_lai || o.tong_tien_cuoi_cung)
    }));
    res.json(formatted);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Root & Health check
app.get('/api', (req, res) => {
  res.json({
    name: 'Ergonomic Musical Instruments API (MEAN Stack)',
    version: '1.0.0',
    status: 'online',
    database: 'MongoDB (ergonomic_instruments)'
  });
});

app.listen(PORT, () => {
  console.log(`🚀 Express Backend API running at http://localhost:${PORT}`);
});
