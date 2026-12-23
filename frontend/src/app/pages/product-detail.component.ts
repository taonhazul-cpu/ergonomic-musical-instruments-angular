import { Component, OnInit, inject, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule, ActivatedRoute, Router } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../services/api.service';
import { CartService } from '../services/cart.service';
import { ProductCardComponent } from '../components/product-card.component';
import { Product } from '../models/types';

@Component({
  selector: 'app-product-detail',
  standalone: true,
  imports: [CommonModule, RouterModule, FormsModule, ProductCardComponent],
  template: `
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      
      @if (isLoading()) {
        <div class="py-24 flex flex-col items-center justify-center text-slate-400 gap-3">
          <i class="fa-solid fa-circle-notch fa-spin text-3xl text-amber-400"></i>
          <span>Đang tải thông tin nhạc cụ...</span>
        </div>
      } @else if (!product()) {
        <div class="py-24 text-center">
          <h2 class="text-2xl font-bold text-white mb-4">Không tìm thấy sản phẩm</h2>
          <a routerLink="/san-pham" class="px-6 py-2.5 rounded-xl bg-amber-500 text-obsidian-950 font-bold text-sm">
            Quay lại danh mục
          </a>
        </div>
      } @else {
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
          <a routerLink="/" class="hover:text-amber-400 transition">Trang chủ</a>
          <i class="fa-solid fa-chevron-right text-[10px] text-slate-600"></i>
          <a routerLink="/san-pham" class="hover:text-amber-400 transition">Sản phẩm</a>
          <i class="fa-solid fa-chevron-right text-[10px] text-slate-600"></i>
          <span class="text-slate-200 truncate max-w-xs">{{ product()!.ten }}</span>
        </nav>

        <!-- Main Product Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
          
          <!-- Product Visual (5 Cols) -->
          <div class="lg:col-span-5">
            <div class="sticky top-28 bg-obsidian-900 border border-obsidian-800 rounded-3xl p-6 sm:p-8 flex items-center justify-center overflow-hidden">
              <img 
                [src]="product()!.hinh_anh || '/images/products/strandberg-boden-original-nx-6.jpg'" 
                [alt]="product()!.ten" 
                class="w-full max-h-[460px] object-contain hover:scale-105 transition-transform duration-500" 
              />
            </div>
          </div>

          <!-- Product Details (7 Cols) -->
          <div class="lg:col-span-7 space-y-6">
            
            <!-- Badges & Category -->
            <div class="flex flex-wrap items-center gap-2.5">
              <span class="px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 text-xs font-bold uppercase tracking-wider">
                {{ product()!.thuong_hieu }}
              </span>
              <span class="text-xs text-slate-400">|</span>
              <span class="text-xs text-slate-300">{{ product()!.danh_muc }}</span>
              
              @if (product()!.diem_emi) {
                <span class="ml-auto inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-xs font-bold">
                  <i class="fa-solid fa-shield-heart"></i>
                  Điểm EMI: {{ product()!.diem_emi }}/100
                </span>
              }
            </div>

            <!-- Title -->
            <h1 class="font-heading font-black text-2xl sm:text-3xl lg:text-4xl text-white leading-tight">
              {{ product()!.ten }}
            </h1>

            <!-- Price Box -->
            <div class="p-5 rounded-2xl bg-obsidian-900 border border-obsidian-800 flex items-center justify-between gap-4">
              <div>
                <div class="text-xs text-slate-400 mb-1">Giá bán niêm yết (Đã bao gồm VAT)</div>
                <div class="flex items-baseline gap-3">
                  <span class="font-heading font-black text-3xl text-amber-400">
                    {{ product()!.formatted_gia || (product()!.gia | number) + ' ₫' }}
                  </span>
                  @if (product()!.gia_cu) {
                    <span class="text-sm text-slate-500 line-through">
                      {{ product()!.formatted_gia_cu || (product()!.gia_cu | number) + ' ₫' }}
                    </span>
                  }
                </div>
              </div>
              
              @if (product()!.giam_gia) {
                <span class="px-3 py-1.5 rounded-xl bg-red-500/20 text-red-400 font-bold text-sm border border-red-500/30">
                  Tiết kiệm {{ product()!.giam_gia }}
                </span>
              }
            </div>

            <!-- Ergonomic Benefits Highlight -->
            @if (product()!.loi_ich_co_xuong_khop) {
              <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20">
                <div class="text-xs font-bold text-emerald-400 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                  <i class="fa-solid fa-hand-holding-medical"></i> Lợi ích cơ sinh học & cổ tay
                </div>
                <p class="text-sm text-slate-200 leading-relaxed">
                  {{ product()!.loi_ich_co_xuong_khop }}
                </p>
              </div>
            }

            <!-- Description -->
            <div>
              <h3 class="font-heading font-bold text-white text-base mb-2">Mô Tả Sản Phẩm</h3>
              <p class="text-sm text-slate-300 leading-relaxed">
                {{ product()!.mo_ta }}
              </p>
            </div>

            <!-- Ergonomic Specifications Grid -->
            @if (product()!.thong_so_cong_thai_hoc) {
              <div>
                <h3 class="font-heading font-bold text-white text-base mb-3">Thông Số Công Thái Học Độc Quyền</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                  @for (item of objectEntries(product()!.thong_so_cong_thai_hoc); track item[0]) {
                    <div class="p-3 rounded-xl bg-obsidian-900 border border-obsidian-800">
                      <div class="text-slate-400 mb-0.5">{{ item[0] }}</div>
                      <div class="font-semibold text-slate-100">{{ item[1] }}</div>
                    </div>
                  }
                </div>
              </div>
            }

            <!-- Technical Specifications Grid -->
            @if (product()!.thong_so_ky_thuat) {
              <div>
                <h3 class="font-heading font-bold text-white text-base mb-3">Thông Số Kỹ Thuật</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                  @for (item of objectEntries(product()!.thong_so_ky_thuat); track item[0]) {
                    <div class="p-3 rounded-xl bg-obsidian-900/60 border border-obsidian-800">
                      <div class="text-slate-400 mb-0.5">{{ item[0] }}</div>
                      <div class="font-medium text-slate-200">{{ item[1] }}</div>
                    </div>
                  }
                </div>
              </div>
            }

            <!-- Actions: Quantity & Add to Cart -->
            <div class="pt-4 border-t border-obsidian-800 flex items-center gap-4">
              <div class="flex items-center rounded-xl bg-obsidian-900 border border-obsidian-800 p-1">
                <button 
                  type="button" 
                  (click)="decreaseQty()" 
                  class="w-9 h-9 rounded-lg hover:bg-obsidian-800 text-slate-300 flex items-center justify-center transition">
                  <i class="fa-solid fa-minus text-xs"></i>
                </button>
                <span class="w-10 text-center font-bold text-white text-sm">{{ quantity() }}</span>
                <button 
                  type="button" 
                  (click)="increaseQty()" 
                  class="w-9 h-9 rounded-lg hover:bg-obsidian-800 text-slate-300 flex items-center justify-center transition">
                  <i class="fa-solid fa-plus text-xs"></i>
                </button>
              </div>

              <button 
                type="button" 
                (click)="addToCart()"
                class="flex-1 py-3.5 px-6 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-heading font-bold text-sm shadow-xl shadow-amber-500/20 transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-cart-shopping"></i>
                Thêm Vào Giỏ Hàng
              </button>

              <button 
                type="button" 
                (click)="buyNow()"
                class="py-3.5 px-6 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-obsidian-950 font-heading font-bold text-sm shadow-xl shadow-emerald-500/20 transition">
                Mua Ngay
              </button>
            </div>

            <!-- QC55 Standard Assurance -->
            <div class="p-4 rounded-2xl bg-obsidian-900/50 border border-obsidian-800 flex items-center gap-3 text-xs text-slate-400">
              <i class="fa-solid fa-shield-halved text-emerald-400 text-lg"></i>
              <span>Nhạc cụ được cân chỉnh & kiểm định <strong>QC55</strong> trước khi đóng gói gửi đi. Bảo hành chính hãng 24 tháng.</span>
            </div>

          </div>

        </div>

        <!-- RELATED PRODUCTS -->
        @if (related().length > 0) {
          <section class="mt-20 pt-12 border-t border-obsidian-800">
            <h2 class="font-heading font-black text-2xl text-white mb-6">Sản Phẩm Cùng Phân Khúc</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              @for (rel of related(); track rel.id) {
                <app-product-card [product]="rel"></app-product-card>
              }
            </div>
          </section>
        }

      }

    </div>
  `
})
export class ProductDetailComponent implements OnInit {
  private api = inject(ApiService);
  private cart = inject(CartService);
  private route = inject(ActivatedRoute);
  private router = inject(Router);

  product = signal<Product | null>(null);
  related = signal<Product[]>([]);
  isLoading = signal<boolean>(true);
  quantity = signal<number>(1);

  ngOnInit(): void {
    this.route.params.subscribe(params => {
      const slug = params['slug'];
      if (slug) {
        this.loadProduct(slug);
      }
    });
  }

  loadProduct(slug: string): void {
    this.isLoading.set(true);
    this.api.getProductBySlug(slug).subscribe({
      next: (res) => {
        this.product.set(res);
        this.related.set(res.related || []);
        this.isLoading.set(false);
        this.quantity.set(1);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      },
      error: () => {
        this.isLoading.set(false);
        this.product.set(null);
      }
    });
  }

  increaseQty(): void {
    this.quantity.update(q => q + 1);
  }

  decreaseQty(): void {
    this.quantity.update(q => (q > 1 ? q - 1 : 1));
  }

  addToCart(): void {
    if (this.product()) {
      this.cart.addToCart(this.product()!, this.quantity());
    }
  }

  buyNow(): void {
    this.addToCart();
    this.router.navigate(['/gio-hang']);
  }

  objectEntries(obj: any): [string, any][] {
    if (!obj || typeof obj !== 'object') return [];
    return Object.entries(obj);
  }
}
