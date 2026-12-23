import { Routes } from '@angular/router';
import { HomeComponent } from './pages/home.component';
import { ProductsComponent } from './pages/products.component';
import { ProductDetailComponent } from './pages/product-detail.component';
import { CartComponent } from './pages/cart.component';
import { QC55Component } from './pages/qc55.component';
import { CustomerComponent } from './pages/customer.component';

export const routes: Routes = [
  { path: '', component: HomeComponent, title: 'Shop Nhạc Cụ Công Thái Học - Trang Chủ' },
  { path: 'san-pham', component: ProductsComponent, title: 'Danh Mục Sản Phẩm - Nhạc Cụ Công Thái Học' },
  { path: 'san-pham/:slug', component: ProductDetailComponent, title: 'Chi Tiết Nhạc Cụ - Harmonia Ergonomic' },
  { path: 'qc-55', component: QC55Component, title: 'Hồ Sơ Đo Lường Kiểm Định QC55' },
  { path: 'gio-hang', component: CartComponent, title: 'Giỏ Hàng & Thanh Toán - Harmonia' },
  { path: 'khach-hang', component: CustomerComponent, title: 'Lịch Sử Đơn Hàng & Khách Hàng' },
  { path: '**', redirectTo: '' }
];
