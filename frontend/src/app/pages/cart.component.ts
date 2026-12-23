import { Component, inject, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule, Router } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { CartService } from '../services/cart.service';
import { ApiService } from '../services/api.service';
import { Order } from '../models/types';

@Component({
  selector: 'app-cart',
  standalone: true,
  imports: [CommonModule, RouterModule, FormsModule],
  template: `
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      
      <div class="mb-8">
        <h1 class="font-heading font-black text-2xl sm:text-4xl text-white">Giỏ Hàng Của Bạn</h1>
        <p class="text-slate-400 text-sm mt-1">Kiểm tra nhạc cụ, chọn phương thức thanh toán & đặt hàng</p>
      </div>

      @if (cart.items().length === 0) {
        <div class="py-20 text-center rounded-3xl bg-obsidian-900 border border-obsidian-800 p-8 max-w-lg mx-auto">
          <div class="w-16 h-16 rounded-full bg-obsidian-800 text-slate-400 flex items-center justify-center mx-auto text-2xl mb-4">
            <i class="fa-solid fa-cart-shopping"></i>
          </div>
          <h2 class="font-heading font-bold text-xl text-white mb-2">Giỏ hàng đang trống</h2>
          <p class="text-slate-400 text-sm mb-6">Bạn chưa chọn sản phẩm công thái học nào. Hãy khám phá ngay!</p>
          <a routerLink="/san-pham" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-sm transition">
            Khám Phá Sản Phẩm
          </a>
        </div>
      } @else {

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
          
          <!-- Cart Items List (7 cols) -->
          <div class="lg:col-span-7 space-y-4">
            <div class="p-6 rounded-2xl bg-obsidian-900 border border-obsidian-800 divide-y divide-obsidian-800">
              @for (item of cart.items(); track item.id) {
                <div class="py-4 first:pt-0 last:pb-0 flex items-center gap-4">
                  <img [src]="item.hinh_anh || '/images/products/strandberg-boden-original-nx-6.jpg'" 
                       [alt]="item.ten" 
                       class="w-20 h-20 object-contain rounded-xl bg-obsidian-950 p-2 border border-obsidian-800 flex-shrink-0" />
                  
                  <div class="flex-1 min-w-0">
                    <div class="text-xs text-amber-400 font-semibold">{{ item.thuong_hieu }}</div>
                    <a [routerLink]="['/san-pham', item.slug]" class="text-sm font-bold text-slate-100 hover:text-amber-400 transition truncate block">
                      {{ item.ten }}
                    </a>
                    <div class="text-amber-400 font-bold text-sm mt-1">
                      {{ cart.formatPrice(item.gia) }}
                    </div>
                  </div>

                  <!-- Quantity Controls -->
                  <div class="flex items-center rounded-xl bg-obsidian-950 border border-obsidian-800 p-1">
                    <button (click)="cart.updateQuantity(item.id, item.so_luong - 1)" class="w-7 h-7 text-slate-400 hover:text-white flex items-center justify-center">
                      <i class="fa-solid fa-minus text-xs"></i>
                    </button>
                    <span class="w-8 text-center text-xs font-bold text-white">{{ item.so_luong }}</span>
                    <button (click)="cart.updateQuantity(item.id, item.so_luong + 1)" class="w-7 h-7 text-slate-400 hover:text-white flex items-center justify-center">
                      <i class="fa-solid fa-plus text-xs"></i>
                    </button>
                  </div>

                  <!-- Remove Button -->
                  <button (click)="cart.removeFromCart(item.id)" class="text-slate-500 hover:text-red-400 text-sm p-2 transition">
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                </div>
              }
            </div>

            <!-- Clear Cart -->
            <div class="flex justify-between items-center text-xs text-slate-400">
              <button (click)="cart.clearCart()" class="hover:text-red-400 transition">
                <i class="fa-solid fa-trash-can mr-1"></i> Xóa toàn bộ giỏ hàng
              </button>
              <a routerLink="/san-pham" class="hover:text-amber-400 transition">
                + Tiếp tục chọn thêm nhạc cụ
              </a>
            </div>
          </div>

          <!-- Checkout & Payment Selection (5 cols) -->
          <div class="lg:col-span-5 space-y-6">
            <div class="p-6 rounded-2xl bg-obsidian-900 border border-obsidian-800 space-y-6">
              <h2 class="font-heading font-bold text-lg text-white pb-3 border-b border-obsidian-800 flex items-center gap-2">
                <i class="fa-solid fa-credit-card text-amber-400"></i> Thanh Toán & Đặt Hàng
              </h2>

              <!-- Customer Info Form -->
              <div class="space-y-3">
                <div>
                  <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Họ tên người nhận *</label>
                  <input type="text" [(ngModel)]="customerName" placeholder="Nguyễn Văn A" 
                         class="w-full px-3.5 py-2.5 bg-obsidian-950 border border-obsidian-700 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Số điện thoại *</label>
                  <input type="tel" [(ngModel)]="customerPhone" placeholder="0901 234 567" 
                         class="w-full px-3.5 py-2.5 bg-obsidian-950 border border-obsidian-700 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Địa chỉ giao hàng *</label>
                  <input type="text" [(ngModel)]="customerAddress" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/TP" 
                         class="w-full px-3.5 py-2.5 bg-obsidian-950 border border-obsidian-700 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
              </div>

              <!-- Payment Method Selection -->
              <div>
                <label class="block text-xs font-bold text-slate-300 uppercase mb-2">Phương thức thanh toán</label>
                <div class="space-y-3">
                  
                  <!-- Option 1: COD with Deposit Requirement -->
                  <label class="flex items-start gap-3 p-3.5 rounded-xl border cursor-pointer transition"
                         [class.border-amber-500]="paymentMethod === 'cod'"
                         [class.bg-amber-500/10]="paymentMethod === 'cod'"
                         [class.border-obsidian-800]="paymentMethod !== 'cod'">
                    <input type="radio" name="payment" value="cod" [(ngModel)]="paymentMethod" class="mt-1 accent-amber-500">
                    <div>
                      <div class="font-bold text-sm text-white">Giao hàng trước rồi trả tiền (COD + Cọc bảo đảm)</div>
                      <div class="text-xs text-amber-300 mt-1 leading-relaxed">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                        Đặt cọc trước <strong>500.000 ₫ / sản phẩm</strong> (Tổng cọc: <strong>{{ cart.formatPrice(cart.depositAmount()) }}</strong>). Số tiền còn lại sẽ thanh toán cho shipper khi nhận hàng.
                      </div>
                    </div>
                  </label>

                  <!-- Option 2: Bank Transfer QR Code -->
                  <label class="flex items-start gap-3 p-3.5 rounded-xl border cursor-pointer transition"
                         [class.border-amber-500]="paymentMethod === 'bank_transfer'"
                         [class.bg-amber-500/10]="paymentMethod === 'bank_transfer'"
                         [class.border-obsidian-800]="paymentMethod !== 'bank_transfer'">
                    <input type="radio" name="payment" value="bank_transfer" [(ngModel)]="paymentMethod" class="mt-1 accent-amber-500">
                    <div>
                      <div class="font-bold text-sm text-white">Chuyển khoản trực tiếp (Quét mã QR Ngân Hàng)</div>
                      <div class="text-xs text-slate-400 mt-0.5">
                        Thanh toán 100% qua VietQR tự động, miễn phí vận chuyển toàn quốc.
                      </div>
                    </div>
                  </label>

                </div>
              </div>

              <!-- Price Breakdown -->
              <div class="pt-4 border-t border-obsidian-800 space-y-2 text-sm">
                <div class="flex justify-between text-slate-400">
                  <span>Tạm tính ({{ cart.itemCount() }} sản phẩm):</span>
                  <span>{{ cart.formatPrice(cart.subtotal()) }}</span>
                </div>
                <div class="flex justify-between text-slate-400">
                  <span>Phí vận chuyển:</span>
                  <span class="text-emerald-400 font-semibold">{{ cart.subtotal() > 10000000 ? 'Miễn phí' : '50.000 ₫' }}</span>
                </div>

                @if (paymentMethod === 'cod') {
                  <div class="p-3 rounded-xl bg-obsidian-950 border border-amber-500/30 space-y-1.5 text-xs">
                    <div class="flex justify-between text-amber-400 font-bold">
                      <span>Tiền cần đặt cọc ngay:</span>
                      <span>{{ cart.formatPrice(cart.depositAmount()) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-400">
                      <span>Số tiền còn lại trả khi nhận:</span>
                      <span>{{ cart.formatPrice(cart.subtotal() + (cart.subtotal() > 10000000 ? 0 : 50000) - cart.depositAmount()) }}</span>
                    </div>
                  </div>
                }

                <div class="pt-2 border-t border-obsidian-800 flex justify-between items-baseline">
                  <span class="font-bold text-white">Tổng đơn hàng:</span>
                  <span class="font-heading font-black text-2xl text-amber-400">
                    {{ cart.formatPrice(cart.subtotal() + (cart.subtotal() > 10000000 ? 0 : 50000)) }}
                  </span>
                </div>
              </div>

              <!-- Submit Button -->
              <button 
                type="button" 
                (click)="submitOrder()"
                [disabled]="isSubmitting() || !customerName || !customerPhone || !customerAddress"
                class="w-full py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 disabled:opacity-50 disabled:cursor-not-allowed text-obsidian-950 font-heading font-bold text-base shadow-xl shadow-amber-500/20 transition flex items-center justify-center gap-2">
                @if (isSubmitting()) {
                  <i class="fa-solid fa-circle-notch fa-spin"></i> Đang xử lý...
                } @else {
                  <i class="fa-solid fa-check"></i> Xác Nhận Đặt Hàng
                }
              </button>

            </div>
          </div>

        </div>

      }

      <!-- QR PAYMENT MODAL SIMULATOR -->
      @if (createdOrder()) {
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
          <div class="bg-obsidian-900 border border-obsidian-700 rounded-3xl max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl relative">
            
            <div class="text-center">
              <div class="w-12 h-12 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center mx-auto text-xl mb-3">
                <i class="fa-solid fa-qrcode"></i>
              </div>
              <h3 class="font-heading font-black text-xl text-white">
                {{ createdOrder()!.phuong_thuc_thanh_toan === 'cod' ? 'Quét Mã QR Đặt Cọc' : 'Quét Mã QR Thanh Toán' }}
              </h3>
              <p class="text-xs text-slate-400 mt-1">Mã đơn: <strong class="text-amber-400">{{ createdOrder()!.ma_don_hang }}</strong></p>
            </div>

            <!-- Simulated QR Card -->
            <div class="bg-white rounded-2xl p-6 text-center text-black space-y-3">
              <div class="font-bold text-xs uppercase text-slate-600">VIETQR - NGÂN HÀNG QUÂN ĐỘI (MB BANK)</div>
              <!-- Generated Visual QR using standard online QR or SVG representation -->
              <div class="flex justify-center">
                <img 
                  [src]="'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=HARMONIA_PAYMENT_' + createdOrder()!.ma_don_hang" 
                  alt="QR Code" 
                  class="w-44 h-44 rounded-lg border border-slate-200" 
                />
              </div>
              <div class="text-xs text-slate-500">Số tài khoản: <strong class="text-slate-900">0901000001</strong></div>
              <div class="text-xs text-slate-500">Chủ tài khoản: <strong class="text-slate-900">HARMONIA INSTRUMENTS VN</strong></div>
              <div class="pt-2 border-t border-slate-200">
                <div class="text-xs text-slate-500">Số tiền cần quét:</div>
                <div class="font-heading font-black text-xl text-emerald-600">
                  {{ createdOrder()!.phuong_thuc_thanh_toan === 'cod' ? createdOrder()!.formatted_deposit : createdOrder()!.formatted_total }}
                </div>
              </div>
            </div>

            <!-- Simulation Action -->
            <div class="space-y-3">
              <button 
                type="button" 
                (click)="simulatePaymentSuccess()"
                [disabled]="isPaying()"
                class="w-full py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-obsidian-950 font-bold text-sm transition flex items-center justify-center gap-2 shadow-lg shadow-emerald-500/20">
                @if (isPaying()) {
                  <i class="fa-solid fa-circle-notch fa-spin"></i> Đang xác nhận giao dịch...
                } @else {
                  <i class="fa-solid fa-circle-check"></i> [Giả lập] Xác Nhận Đã Quét Mã Chuyển Khoản
                }
              </button>

              <button 
                type="button" 
                (click)="finishOrder()" 
                class="w-full py-2.5 rounded-xl bg-obsidian-950 border border-obsidian-800 hover:border-obsidian-700 text-slate-400 text-xs font-semibold">
                Xem lại đơn hàng sau
              </button>
            </div>

          </div>
        </div>
      }

    </div>
  `
})
export class CartComponent {
  cart = inject(CartService);
  private api = inject(ApiService);
  private router = inject(Router);

  customerName = 'Lê Hoàng Anh';
  customerPhone = '0901000002';
  customerAddress = 'Thủ Đức, TP. Hồ Chí Minh';
  paymentMethod = 'cod';

  isSubmitting = signal<boolean>(false);
  isPaying = signal<boolean>(false);
  createdOrder = signal<Order | null>(null);

  submitOrder(): void {
    if (!this.customerName || !this.customerPhone || !this.customerAddress) {
      alert('Vui lòng điền đầy đủ thông tin nhận hàng!');
      return;
    }

    this.isSubmitting.set(true);

    const payload = {
      ten_nguoi_nhan: this.customerName,
      dien_thoai_nguoi_nhan: this.customerPhone,
      dia_chi_nguoi_nhan: this.customerAddress,
      phuong_thuc_thanh_toan: this.paymentMethod,
      items: this.cart.items().map(i => ({
        id: i.id,
        slug: i.slug,
        quantity: i.so_luong
      }))
    };

    this.api.createOrder(payload).subscribe({
      next: (res) => {
        this.isSubmitting.set(false);
        this.cart.clearCart();
        this.createdOrder.set(res.order);
      },
      error: (err) => {
        this.isSubmitting.set(false);
        alert(err.error?.error || 'Có lỗi xảy ra khi tạo đơn hàng!');
      }
    });
  }

  simulatePaymentSuccess(): void {
    const order = this.createdOrder();
    if (!order) return;

    this.isPaying.set(true);
    this.api.simulatePayment(order.ma_don_hang).subscribe({
      next: (res) => {
        this.isPaying.set(false);
        alert('🎉 ' + res.message);
        this.createdOrder.set(null);
        this.router.navigate(['/khach-hang']);
      },
      error: (err) => {
        this.isPaying.set(false);
        alert('Lỗi xác nhận thanh toán: ' + (err.error?.error || err.message));
      }
    });
  }

  finishOrder(): void {
    this.createdOrder.set(null);
    this.router.navigate(['/khach-hang']);
  }
}
