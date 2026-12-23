const mongoose = require('mongoose');
const fs = require('fs');
const path = require('path');

const Product = require('./models/Product');
const Category = require('./models/Category');
const Brand = require('./models/Brand');
const Banner = require('./models/Banner');
const Order = require('./models/Order');
const Inspection = require('./models/Inspection');

const MONGO_URI = process.env.MONGO_URI || 'mongodb://127.0.0.1:27017/ergonomic_instruments';

async function seed() {
  try {
    console.log('Connecting to MongoDB:', MONGO_URI);
    await mongoose.connect(MONGO_URI);
    console.log('Connected to MongoDB successfully.');

    const dataPath = path.join(__dirname, 'data.json');
    if (!fs.existsSync(dataPath)) {
      throw new Error(`Data file not found at ${dataPath}`);
    }

    const data = JSON.parse(fs.readFileSync(dataPath, 'utf-8'));

    // Clear old collections
    console.log('Clearing old collections...');
    await Product.deleteMany({});
    await Category.deleteMany({});
    await Brand.deleteMany({});
    await Banner.deleteMany({});
    await Order.deleteMany({});
    await Inspection.deleteMany({});

    // Seed Categories
    console.log(`Seeding ${data.categories.length} categories...`);
    await Category.insertMany(data.categories);

    // Seed Brands
    console.log(`Seeding ${data.brands.length} brands...`);
    await Brand.insertMany(data.brands);

    // Seed Banners
    console.log(`Seeding ${data.banners.length} banners...`);
    await Banner.insertMany(data.banners);

    // Seed Inspections
    console.log(`Seeding ${data.inspections.length} inspections...`);
    await Inspection.insertMany(data.inspections);

    // Seed Products
    console.log(`Seeding ${data.products.length} products...`);
    const formattedProducts = data.products.map(p => {
      let trieuChung = p.trieu_chung_phu_hop;
      if (typeof trieuChung === 'string') {
        try { trieuChung = JSON.parse(trieuChung); } catch(e) { trieuChung = [trieuChung]; }
      }
      return {
        ...p,
        trieu_chung_phu_hop: Array.isArray(trieuChung) ? trieuChung : []
      };
    });
    await Product.insertMany(formattedProducts);

    // Seed Orders with items attached
    console.log(`Seeding ${data.orders.length} orders...`);
    const productMap = new Map();
    for (const p of formattedProducts) {
      productMap.set(p.id, p);
    }

    const ordersWithItems = data.orders.map(order => {
      const matchedItems = (data.order_items || [])
        .filter(item => item.id_don_hang === order.id)
        .map(item => {
          const prod = productMap.get(item.id_san_pham);
          return {
            id_san_pham: item.id_san_pham,
            product_slug: prod ? prod.slug : '',
            product_name: prod ? prod.ten : `Sản phẩm #${item.id_san_pham}`,
            product_image: prod ? prod.hinh_anh : '',
            gia: item.gia,
            so_luong: item.so_luong
          };
        });

      return {
        ...order,
        items: matchedItems
      };
    });
    await Order.insertMany(ordersWithItems);

    console.log('✅ Seeding completed successfully!');
    process.exit(0);
  } catch (err) {
    console.error('❌ Seeding error:', err);
    process.exit(1);
  }
}

seed();
