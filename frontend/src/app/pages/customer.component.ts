import { Component, OnInit, inject, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../services/api.service';
import { Order } from '../models/types';

@Component({
  selector: 'app-customer',
  standalone: true,
  imports: [CommonModule, RouterModule, FormsModule],
  template: `
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
      
      <!-- PAGE HEADER -->
      <div>
        <h1 class="font-heading font-black text-2xl sm:text-4xl text-white">
          Trung Tâm Khách Hàng & Đơn Hàng
        </h1>
        <p class="text-slate-400 text-sm mt-1">
          Theo dõi tiến trình kiểm định QC55, lịch sử mua hàng và quản lý hủy đơn
        </p>
      </div>

      <!-- CUSTOMER PROFILE CARD -->
      <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-obsidian-900 via-obsidian-850 to-obsidian-900 border border-obsidian-800 shadow-xl">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-300 p-0.5 shadow-lg">
              <div class="w-full h-full bg-obsidian-950 rounded-[14px] flex items-center justify-center text-amber-400 text-2xl font-bold">
                LH
              </div>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h2 class="font-heading font-black text-xl text-white">Lê Hoàng Anh</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 text-xs font-bold">
                  VIP Ergonomic Member
                </span>
              </div>
              <div class="text-xs text-slate-400 mt-1 flex flex-wrap items-center gap-3">
                <span><i class="fa-solid fa-phone text-amber-400 mr-1"></i> 0901 000 002</span>
                <span><i class="fa-solid fa-location-dot text-amber-400 mr-1"></i> Thủ Đức, TP. Hồ Chí Minh</span>
                <span><i class="fa-solid fa-database text-emerald-400 mr-1"></i> Lưu trữ trên MongoDB</span>
              </div>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <div class="p-3 rounded-2xl bg-obsidian-950 border border-obsidian-800 text-center min-w-[100px]">
              <div class="text-xs text-slate-400">Đơn đã đặt</div>
              <div class="font-heading font-black text-xl text-white">{{ orders().length }}</div>
            </div>
            <div class="p-3 rounded-2xl bg-obsidian-950 border border-obsidian-800 text-center min-w-[100px]">
              <div class="text-xs text-slate-400">Cơ sinh học</div>
              <div class="font-heading font-black text-xl text-emerald-400">100% QC55</div>
            </div>
          </div>
        </div>
      </div>

      <!-- ORDERS HISTORY LIST -->
      <div class="space-y-6">
        <div class="flex items-center justify-between">
          <h3 class="font-heading font-black text-xl text-white flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-amber-400"></i> Lịch Sử Đơn Hàng Của Bạn
          </h3>
          <span class="text-xs text-slate-400">Cập nhật thời gian thực</span>
        </div>

        @if (isLoading()) {
          <div class="py-16 text-center text-slate-400">
            <i class="fa-solid fa-circle-notch fa-spin text-3xl text-amber-400 mb-3"></i>
            <p class="text-sm">Đang tải lịch sử mua hàng từ MongoDB...</p>
          </div>
        } @else if (orders().length === 0) {
          <div class="py-16 text-center rounded-2xl bg-obsidian-900 border border-obsidian-800 p-8">
            <p class="text-slate-400 text-sm">Chưa có đơn hàng nào trong hệ thống.</p>
          </div>
        } @else {
          <div class="space-y-4">
            @for (order of orders(); track order._id || order.ma_don_hang) {
              <div class="p-6 rounded-2xl bg-obsidian-900 border border-obsidian-800 space-y-4 hover:border-obsidian-700 transition">
                
                <!-- Order Top Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-obsidian-800">
                  <div class="flex items-center gap-3">
                    <span class="font-heading font-extrabold text-base text-white">#{{ order.ma_don_hang }}</span>
                    
                    <!-- Order Status Badge -->
                    <span [class]="getStatusBadgeClass(order.trang_thai)">
                      {{ getStatusText(order.trang_thai) }}
                    </span>

                    <!-- Payment Status Badge -->
                    <span [class]="getPaymentStatusBadgeClass(order.trang_thai_thanh_toan)">
                      {{ getPaymentStatusText(order.trang_thai_thanh_toan) }}
                    </span>
                  </div>

                  <div class="text-xs text-slate-400">
                    {{ order.createdAt ? (order.createdAt | date:'HH:mm dd/MM/yyyy') : 'Gần đây' }}
                  </div>
                </div>

                <!-- Items in Order -->
                <div class="divide-y divide-obsidian-800/40">
                  @for (item of order.items || []; track item.id_san_pham) {
                    <div class="py-2.5 flex items-center gap-3">
                      <img [src]="item.product_image || '/images/products/strandberg-boden-original-nx-6.jpg'" 
                           [alt]="item.product_name" 
                           class="w-12 h-12 object-contain rounded-lg bg-obsidian-950 p-1 border border-obsidian-800 flex-shrink-0" />
                      <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-slate-200 truncate">{{ item.product_name }}</div>
                        <div class="text-xs text-slate-400">Số lượng: {{ item.so_luong }} × {{ (item.gia | number) }} ₫</div>
                      </div>
                      <div class="text-sm font-bold text-amber-400">
                        {{ ((item.gia * item.so_luong) | number) }} ₫
                      </div>
                    </div>
                  }
                </div>

                <!-- Financial Summary & Actions -->
                <div class="pt-3 border-t border-obsidian-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                  <div class="text-xs text-slate-400 space-y-1">
                    <div>
                      Phương thức: <strong class="text-slate-200">{{ order.phuong_thuc_thanh_toan === 'cod' ? 'Ship COD (Đã cọc bảo đảm)' : 'Chuyển khoản VietQR' }}</strong>
                    </div>
                    @if (order.tien_dat_coc && order.tien_dat_coc > 0) {
                      <div>
                        Đã đặt cọc: <strong class="text-amber-400">{{ (order.tien_dat_coc | number) }} ₫</strong> — Còn lại khi nhận: <strong class="text-white">{{ (order.tien_con_lai | number) }} ₫</strong>
                      </div>
                    }
                    @if (order.ma_kiem_dinh) {
                      <div>
                        Mã QC55 đi kèm: <a [routerLink]="['/qc-55']" [queryParams]="{code: order.ma_kiem_dinh}" class="text-emerald-400 font-bold hover:underline">{{ order.ma_kiem_dinh }}</a>
                      </div>
                    }
                    @if (order.ly_do_huy) {
                      <div class="text-red-400">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Lý do hủy: {{ order.ly_do_huy }}
                        @if (order.tai_khoan_hoan_tien) {
                          <span>(Hoàn về STK: {{ order.tai_khoan_hoan_tien }})</span>
                        }
                      </div>
                    }
                  </div>

                  <div class="flex items-center gap-3">
                    <div class="text-right sm:mr-4">
                      <div class="text-[11px] text-slate-400">Tổng thanh toán</div>
                      <div class="font-heading font-black text-lg text-amber-400">
                        {{ order.formatted_total || ((order.tong_tien_cuoi_cung | number) + ' ₫') }}
                      </div>
                    </div>

                    <!-- Cancel Order Button (Available if not shipped/completed/already cancelled) -->
                    @if (canCancel(order)) {
                      <button 
                        type="button" 
                        (click)="openCancelModal(order)"
                        class="px-4 py-2 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-ban"></i> Hủy Đơn Hàng
                      </button>
                    }
                  </div>
                </div>

              </div>
            }
          </div>
        }
      </div>

      <!-- CANCEL ORDER MODAL -->
      @if (orderToCancel()) {
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
          <div class="bg-obsidian-900 border border-obsidian-700 rounded-3xl max-w-md w-full p-6 space-y-5 shadow-2xl">
            
            <div class="flex items-center justify-between pb-3 border-b border-obsidian-800">
              <h3 class="font-heading font-bold text-lg text-white flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-red-400"></i> Hủy Đơn Hàng Sau Thanh Toán
              </h3>
              <button (click)="closeCancelModal()" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>

            <div class="p-3 rounded-xl bg-obsidian-950 border border-obsidian-800 text-xs text-slate-300">
              Đơn hàng: <strong class="text-amber-400">{{ orderToCancel()!.ma_don_hang }}</strong> <br/>
              Số tiền đã cọc/thanh toán: <strong class="text-emerald-400">{{ (orderToCancel()!.so_tien_thanh_toan || orderToCancel()!.tien_dat_coc || 0 | number) }} ₫</strong>
            </div>

            <div class="space-y-3">
              <div>
                <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Lý do hủy đơn *</label>
                <select [(ngModel)]="cancelReason" class="w-full px-3 py-2 bg-obsidian-950 border border-obsidian-700 rounded-xl text-sm text-slate-200">
                  <option value="Đổi ý muốn chọn mẫu đàn công thái học khác">Đổi ý muốn chọn mẫu đàn công thái học khác</option>
                  <option value="Đặt nhầm kích thước hoặc dáng cần đàn">Đặt nhầm kích thước hoặc dáng cần đàn</option>
                  <option value="Thời gian giao hàng không phù hợp lịch trình">Thời gian giao hàng không phù hợp lịch trình</option>
                  <option value="Khác">Lý do cá nhân khác</option>
                </select>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-300 uppercase mb-1">Thông tin hoàn tiền (Số tài khoản / Ngân hàng) *</label>
                <input 
                  type="text" 
                  [(ngModel)]="refundAccount" 
                  placeholder="Ví dụ: MB Bank - 0901000002 - LE HOANG ANH"
                  class="w-full px-3 py-2 bg-obsidian-950 border border-obsidian-700 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-red-400"
                />
              </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
              <button 
                type="button" 
                (click)="closeCancelModal()"
                class="flex-1 py-2.5 rounded-xl bg-obsidian-950 border border-obsidian-800 text-slate-300 text-xs font-semibold hover:border-slate-600 transition">
                Quay Lại
              </button>

              <button 
                type="button" 
                (click)="confirmCancelOrder()"
                [disabled]="isCancelling() || !refundAccount"
                class="flex-1 py-2.5 rounded-xl bg-red-500 hover:bg-red-400 disabled:opacity-50 text-obsidian-950 text-xs font-bold transition flex items-center justify-center gap-1.5">
                @if (isCancelling()) {
                  <i class="fa-solid fa-circle-notch fa-spin"></i> Đang xử lý...
                } @else {
                  <i class="fa-solid fa-check"></i> Xác Nhận Hủy
                }
              </button>
            </div>

          </div>
        </div>
      }

    </div>
  `
})
export class CustomerComponent implements OnInit {
  private api = inject(ApiService);

  orders = signal<Order[]>([]);
  isLoading = signal<boolean>(true);

  // Cancellation modal state
  orderToCancel = signal<Order | null>(null);
  cancelReason = 'Đổi ý muốn chọn mẫu đàn công thái học khác';
  refundAccount = 'MB Bank - 0901000002 - LE HOANG ANH';
  isCancelling = signal<boolean>(false);

  ngOnInit(): void {
    this.loadOrders();
  }

  loadOrders(): void {
    this.isLoading.set(true);
    this.api.getCustomerOrders().subscribe({
      next: (res) => {
        this.orders.set(res);
        this.isLoading.set(false);
      },
      error: () => {
        this.isLoading.set(false);
      }
    });
  }

  canCancel(order: Order): boolean {
    return !['shipping', 'delivered', 'completed', 'cancelled'].includes(order.trang_thai);
  }

  openCancelModal(order: Order): void {
    this.orderToCancel.set(order);
  }

  closeCancelModal(): void {
    this.orderToCancel.set(null);
  }

  confirmCancelOrder(): void {
    const order = this.orderToCancel();
    if (!order) return;

    this.isCancelling.set(true);
    this.api.cancelOrder(order.ma_don_hang, {
      ly_do_huy: this.cancelReason,
      tai_khoan_hoan_tien: this.refundAccount
    }).subscribe({
      next: (res) => {
        this.isCancelling.set(false);
        this.closeCancelModal();
        alert('✅ ' + res.message);
        this.loadOrders();
      },
      error: (err) => {
        this.isCancelling.set(false);
        alert(err.error?.error || 'Có lỗi xảy ra khi hủy đơn!');
      }
    });
  }

  getStatusBadgeClass(status: string): string {
    const base = 'px-2.5 py-0.5 rounded-full text-xs font-bold border ';
    switch (status) {
      case 'inspecting': return base + 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30';
      case 'processing': return base + 'bg-blue-500/20 text-blue-400 border-blue-500/30';
      case 'shipping': return base + 'bg-purple-500/20 text-purple-400 border-purple-500/30';
      case 'completed':
      case 'delivered': return base + 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30';
      case 'cancelled': return base + 'bg-red-500/20 text-red-400 border-red-500/30';
      default: return base + 'bg-amber-500/20 text-amber-400 border-amber-500/30';
    }
  }

  getStatusText(status: string): string {
    switch (status) {
      case 'inspecting': return 'Đang cân chỉnh QC55';
      case 'processing': return 'Đang chuẩn bị hàng';
      case 'shipping': return 'Đang vận chuyển';
      case 'completed':
      case 'delivered': return 'Giao thành công';
      case 'cancelled': return 'Đã hủy đơn';
      default: return 'Chờ xử lý';
    }
  }

  getPaymentStatusBadgeClass(status: string): string {
    const base = 'px-2 py-0.5 rounded-md text-[11px] font-semibold border ';
    switch (status) {
      case 'paid': return base + 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20';
      case 'deposit_paid': return base + 'bg-amber-500/10 text-amber-400 border-amber-500/20';
      case 'refunded': return base + 'bg-purple-500/10 text-purple-400 border-purple-500/20';
      default: return base + 'bg-slate-500/10 text-slate-400 border-slate-500/20';
    }
  }

  getPaymentStatusText(status: string): string {
    switch (status) {
      case 'paid': return 'Đã thanh toán 100%';
      case 'deposit_paid': return 'Đã thanh toán cọc';
      case 'refunded': return 'Đã hoàn tiền cọc';
      default: return 'Chưa thanh toán';
    }
  }
}
