import { Component, OnInit, inject, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { ApiService } from '../services/api.service';
import { ProductCardComponent } from '../components/product-card.component';
import { Product, Category, Banner } from '../models/types';

@Component({
  selector: 'app-home',
  standalone: true,
  imports: [CommonModule, RouterModule, ProductCardComponent],
  template: `
    <div class="space-y-16 sm:space-y-24">
      
      <!-- HERO BANNER SECTION -->
      <section class="relative overflow-hidden pt-6 sm:pt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="relative rounded-3xl bg-gradient-to-br from-obsidian-900 via-obsidian-850 to-obsidian-950 border border-obsidian-800 p-8 sm:p-14 overflow-hidden shadow-2xl">
            
            <!-- Ambient Glow -->
            <div class="absolute -top-32 -right-32 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
              
              <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold tracking-wide">
                  <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                  KỶ NGUYÊN NHẠC CỤ CƠ SINH HỌC 2026
                </div>

                <h1 class="font-heading font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-tight">
                  Chơi Nhạc Không Đau Mỏi. <br/>
                  <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-amber-300 to-emerald-400">
                    Bảo Vệ Đôi Tay Bạn.
                  </span>
                </h1>

                <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl">
                  Hệ thống phân phối nhạc cụ công thái học chính hãng: Strandberg EndurNeck™, Bass Fanned-Fret Dingwall, Guitar Ibanez Q Series và ghế đỡ cột sống Ahead Spinal-G.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                  <a routerLink="/san-pham" 
                     class="px-7 py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-heading font-bold text-sm shadow-xl shadow-amber-500/20 hover:scale-[1.02] transition">
                    Khám Phá Sản Phẩm <i class="fa-solid fa-arrow-right ml-2"></i>
                  </a>
                  <a routerLink="/qc-55" 
                     class="px-6 py-3.5 rounded-xl bg-obsidian-900 hover:bg-obsidian-800 text-slate-200 border border-obsidian-700 font-semibold text-sm hover:border-emerald-500/50 transition flex items-center gap-2">
                    <i class="fa-solid fa-microscope text-emerald-400"></i>
                    Tra cứu tiêu chuẩn QC55
                  </a>
                </div>

                <!-- Stats Badges -->
                <div class="pt-6 grid grid-cols-3 gap-4 border-t border-obsidian-800">
                  <div>
                    <div class="font-heading font-extrabold text-2xl text-amber-400">100+</div>
                    <div class="text-xs text-slate-400">Nhạc cụ tuyển chọn</div>
                  </div>
                  <div>
                    <div class="font-heading font-extrabold text-2xl text-emerald-400">99 EMI</div>
                    <div class="text-xs text-slate-400">Điểm cơ sinh học cao nhất</div>
                  </div>
                  <div>
                    <div class="font-heading font-extrabold text-2xl text-cyan-400">QC55</div>
                    <div class="text-xs text-slate-400">Chuẩn 55 điểm kiểm định</div>
                  </div>
                </div>

              </div>

              <!-- Hero Visual Graphic -->
              <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full max-w-sm">
                  <div class="w-full aspect-square rounded-2xl bg-gradient-to-b from-amber-500/20 to-transparent p-1 shadow-2xl">
                    <img 
                      src="/images/products/strandberg-boden-original-nx-6.jpg" 
                      alt="Strandberg Boden Original NX 6 Flagship" 
                      class="w-full h-full object-contain rounded-2xl bg-obsidian-950 p-6"
                    />
                  </div>
                  <div class="absolute -bottom-4 -right-4 bg-obsidian-900/90 border border-obsidian-700 backdrop-blur-md p-3.5 rounded-2xl shadow-xl flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-lg">
                      <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                      <div class="text-xs font-bold text-slate-100">EndurNeck™ Patent</div>
                      <div class="text-[11px] text-emerald-400 font-medium">Giảm 50% áp lực gân cổ tay</div>
                    </div>
                  </div>
                </div>
              </div>

            </div>

          </div>
        </div>
      </section>

      <!-- CATEGORIES GRID -->
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8">
          <div>
            <h2 class="font-heading font-black text-2xl sm:text-3xl text-white">Danh Mục Công Thái Học</h2>
            <p class="text-slate-400 text-sm mt-1">Phân loại theo cấu tạo sinh học và nhu cầu luyện tập chuyên sâu</p>
          </div>
          <a routerLink="/san-pham" class="text-sm font-semibold text-amber-400 hover:text-amber-300 transition hidden sm:inline-flex items-center gap-1">
            Xem tất cả <i class="fa-solid fa-chevron-right text-xs"></i>
          </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
          @for (cat of categories(); track cat.id) {
            <a [routerLink]="['/san-pham']" [queryParams]="{ category: cat.slug || cat.id }" 
               class="group p-4 rounded-2xl bg-obsidian-900 border border-obsidian-800 hover:border-amber-500/50 hover:bg-obsidian-850 hover:scale-[1.03] transition flex flex-col items-center text-center">
              <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-xl mb-3 group-hover:bg-amber-500 group-hover:text-obsidian-950 transition">
                <i class="fa-solid" [class.fa-guitar]="cat.id.includes('guitar') || cat.id.includes('headless')" 
                            [class.fa-drum]="cat.id.includes('drum') || cat.id.includes('go')"
                            [class.fa-chair]="cat.id.includes('ghe')"
                            [class.fa-shield-heart]="cat.id.includes('suc-khoe')"
                            [class.fa-music]="!cat.id.includes('guitar') && !cat.id.includes('drum') && !cat.id.includes('ghe')"></i>
              </div>
              <div class="font-heading font-bold text-xs sm:text-sm text-slate-200 group-hover:text-amber-400 transition">
                {{ cat.ten }}
              </div>
            </a>
          }
        </div>
      </section>

      <!-- FEATURED FLAGSHIP PRODUCTS -->
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8">
          <div>
            <div class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-400 uppercase tracking-wider mb-1">
              <i class="fa-solid fa-crown"></i> Tuyển Chọn Đỉnh Cao
            </div>
            <h2 class="font-heading font-black text-2xl sm:text-3xl text-white">Sản Phẩm Công Thái Học Nổi Bật</h2>
          </div>
          <a routerLink="/san-pham" [queryParams]="{ emi_min: 95 }" class="text-sm font-semibold text-amber-400 hover:text-amber-300 transition inline-flex items-center gap-1">
            EMI 95+ <i class="fa-solid fa-chevron-right text-xs"></i>
          </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          @for (prod of featuredProducts(); track prod.id) {
            <app-product-card [product]="prod"></app-product-card>
          }
        </div>
      </section>

      <!-- ERGONOMIC BENCHMARK CALLOUT (QC55) -->
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-obsidian-900 to-obsidian-850 border border-emerald-500/30 p-8 sm:p-12 relative overflow-hidden">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <div class="lg:col-span-8 space-y-4">
              <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold border border-emerald-500/30">
                <i class="fa-solid fa-check-double"></i> TIÊU CHUẨN LẬP ĐẦU TIÊN TẠI VIỆT NAM
              </div>
              <h3 class="font-heading font-black text-2xl sm:text-4xl text-white">
                Quy Trình Kiểm Định QC55: <br/> 55 Bước Cân Chỉnh Cơ Sinh Học Khắt Khe
              </h3>
              <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                Mỗi cây đàn trước khi giao cho khách hàng đều phải trải qua phòng kiểm soát nhiệt ẩm 24 giờ và được nghệ nhân đo lường lá thước kiểm tra relief, action phím 1 và phím 12 chuẩn xác từng 0.01mm.
              </p>
              <div class="pt-2 flex flex-wrap items-center gap-3">
                <a routerLink="/qc-55" class="px-6 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-obsidian-950 font-bold text-sm transition">
                  Tra cứu báo cáo kiểm định QC55
                </a>
              </div>
            </div>

            <div class="lg:col-span-4 flex justify-center">
              <div class="w-44 h-44 rounded-full border-4 border-dashed border-emerald-500/40 p-3 flex items-center justify-center animate-[spin_30s_linear_infinite]">
                <div class="w-full h-full rounded-full bg-emerald-500/10 flex flex-col items-center justify-center text-center p-4">
                  <i class="fa-solid fa-award text-emerald-400 text-4xl mb-1"></i>
                  <span class="font-heading font-black text-white text-lg">QC55</span>
                  <span class="text-[10px] text-emerald-300 font-semibold uppercase">Certified</span>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>

    </div>
  `
})
export class HomeComponent implements OnInit {
  private api = inject(ApiService);

  categories = signal<Category[]>([]);
  featuredProducts = signal<Product[]>([]);
  banners = signal<Banner[]>([]);

  ngOnInit(): void {
    // Load categories
    this.api.getCategories().subscribe({
      next: (res) => {
        this.categories.set(res.filter(c => c.id !== 'all').slice(0, 6));
      }
    });

    // Load featured products (high EMI score)
    this.api.getProducts({ limit: 8, sort: 'emi_desc' }).subscribe({
      next: (res) => {
        this.featuredProducts.set(res.products);
      }
    });

    // Load banners
    this.api.getBanners().subscribe({
      next: (res) => {
        this.banners.set(res);
      }
    });
  }
}
