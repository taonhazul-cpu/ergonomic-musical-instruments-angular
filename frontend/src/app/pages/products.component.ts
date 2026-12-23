import { Component, OnInit, inject, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule, ActivatedRoute, Router } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../services/api.service';
import { ProductCardComponent } from '../components/product-card.component';
import { Product, Category, Brand } from '../models/types';

@Component({
  selector: 'app-products',
  standalone: true,
  imports: [CommonModule, RouterModule, FormsModule, ProductCardComponent],
  template: `
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      
      <!-- PAGE HEADER -->
      <div class="mb-8">
        <h1 class="font-heading font-black text-2xl sm:text-4xl text-white">
          Danh Mục Nhạc Cụ Công Thái Học
        </h1>
        <p class="text-slate-400 text-sm mt-1">
          Lọc theo điểm EMI, giải pháp công thái học, kích thước tay và cấu tạo cơ sinh học
        </p>
      </div>

      <!-- ACTIVE SEARCH BANNER (IF KEYWORD PRESENT) -->
      @if (searchQuery) {
        <div class="mb-6 p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-between gap-4">
          <div class="flex items-center gap-2 text-sm text-slate-200">
            <i class="fa-solid fa-magnifying-glass text-amber-400"></i>
            <span>Kết quả tìm kiếm cho từ khóa: <strong class="text-amber-400">"{{ searchQuery }}"</strong></span>
            <span class="text-xs text-slate-400">({{ total() }} sản phẩm tìm thấy)</span>
          </div>
          <button 
            (click)="clearSearchQuery()" 
            class="px-3 py-1.5 rounded-lg bg-obsidian-900 border border-obsidian-700 hover:border-amber-500 text-slate-200 hover:text-amber-400 text-xs font-semibold flex items-center gap-1.5 transition">
            <i class="fa-solid fa-xmark"></i> Xóa từ khóa
          </button>
        </div>
      }

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- SIDEBAR FILTERS (4 COLS) -->
        <aside class="lg:col-span-3 space-y-6">
          <div class="p-5 rounded-2xl bg-obsidian-900/90 border border-obsidian-800 space-y-6">
            
            <!-- Filter Header -->
            <div class="flex items-center justify-between pb-4 border-b border-obsidian-800">
              <span class="font-heading font-bold text-white text-base flex items-center gap-2">
                <i class="fa-solid fa-sliders text-amber-400"></i> Bộ Lọc
              </span>
              <button (click)="resetFilters()" class="text-xs text-slate-400 hover:text-amber-400 transition">
                Đặt lại
              </button>
            </div>

            <!-- In-sidebar search input -->
            <div>
              <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Tìm kiếm</label>
              <div class="relative">
                <input 
                  type="text" 
                  [(ngModel)]="searchQuery" 
                  (keyup.enter)="applyFilters()" 
                  placeholder="Gõ từ khóa & Enter..."
                  class="w-full px-3.5 py-2 bg-obsidian-950 border border-obsidian-700 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500"
                />
                <button (click)="applyFilters()" class="absolute right-2.5 top-2.5 text-slate-400 hover:text-amber-400 text-xs">
                  <i class="fa-solid fa-arrow-right"></i>
                </button>
              </div>
            </div>

            <!-- Category Filter -->
            <div>
              <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Danh mục</label>
              <select 
                [(ngModel)]="selectedCategory" 
                (change)="applyFilters()"
                class="w-full px-3 py-2 bg-obsidian-950 border border-obsidian-700 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                <option value="all">Tất cả danh mục</option>
                @for (cat of categories(); track cat.id) {
                  <option [value]="cat.slug || cat.id">{{ cat.ten }}</option>
                }
              </select>
            </div>

            <!-- Brand Filter -->
            <div>
              <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Thương hiệu</label>
              <select 
                [(ngModel)]="selectedBrand" 
                (change)="applyFilters()"
                class="w-full px-3 py-2 bg-obsidian-950 border border-obsidian-700 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                <option value="all">Tất cả thương hiệu</option>
                @for (brand of brands(); track brand.id) {
                  <option [value]="brand.ten">{{ brand.ten }}</option>
                }
              </select>
            </div>

            <!-- EMI Score Filter -->
            <div>
              <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                Điểm EMI tối thiểu: <span class="text-amber-400 font-bold">{{ minEmi }}</span>
              </label>
              <input 
                type="range" 
                min="70" 
                max="99" 
                [(ngModel)]="minEmi" 
                (change)="applyFilters()"
                class="w-full accent-amber-500 bg-obsidian-950 rounded-lg cursor-pointer"
              />
              <div class="flex justify-between text-[11px] text-slate-500 mt-1">
                <span>70 EMI</span>
                <span>99 EMI</span>
              </div>
            </div>

            <!-- Hand Size Filter -->
            <div>
              <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Kích thước tay</label>
              <div class="grid grid-cols-4 gap-2">
                @for (size of ['All', 'S', 'M', 'L']; track size) {
                  <button 
                    type="button" 
                    (click)="setHandSize(size)"
                    [class.bg-amber-500]="selectedHandSize === size"
                    [class.text-obsidian-950]="selectedHandSize === size"
                    [class.font-bold]="selectedHandSize === size"
                    [class.bg-obsidian-950]="selectedHandSize !== size"
                    [class.text-slate-300]="selectedHandSize !== size"
                    class="py-1.5 px-2 rounded-lg border border-obsidian-700 text-xs text-center transition">
                    {{ size }}
                  </button>
                }
              </div>
            </div>

            <!-- Symptoms Filter -->
            <div>
              <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Hỗ trợ triệu chứng</label>
              <div class="space-y-1.5 text-xs text-slate-300">
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio" name="symptom" value="all" [(ngModel)]="selectedSymptom" (change)="applyFilters()" class="accent-amber-500">
                  <span>Tất cả</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio" name="symptom" value="dau_co_tay" [(ngModel)]="selectedSymptom" (change)="applyFilters()" class="accent-amber-500">
                  <span>Đau cổ tay / Khớp cổ tay</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio" name="symptom" value="dau_vai" [(ngModel)]="selectedSymptom" (change)="applyFilters()" class="accent-amber-500">
                  <span>Đau vai gáy / Lệch tư thế</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio" name="symptom" value="tap_lau" [(ngModel)]="selectedSymptom" (change)="applyFilters()" class="accent-amber-500">
                  <span>Luyện tập cường độ cao (&gt;4h/ngày)</span>
                </label>
              </div>
            </div>

          </div>
        </aside>

        <!-- MAIN PRODUCTS GRID (9 COLS) -->
        <main class="lg:col-span-9 space-y-6">
          
          <!-- Top Sorting & Count Bar -->
          <div class="p-4 rounded-2xl bg-obsidian-900/90 border border-obsidian-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-sm text-slate-400">
              Hiển thị <span class="font-bold text-white">{{ products().length }}</span> / <span class="font-bold text-amber-400">{{ total() }}</span> sản phẩm
            </div>

            <div class="flex items-center gap-3">
              <label class="text-xs text-slate-400 font-medium">Sắp xếp:</label>
              <select 
                [(ngModel)]="selectedSort" 
                (change)="applyFilters()"
                class="px-3 py-1.5 bg-obsidian-950 border border-obsidian-700 rounded-xl text-xs text-slate-200 focus:outline-none focus:border-amber-500">
                <option value="default">Mặc định</option>
                <option value="emi_desc">Điểm EMI cao nhất</option>
                <option value="price_asc">Giá tăng dần</option>
                <option value="price_desc">Giá giảm dần</option>
                <option value="newest">Mới nhất</option>
              </select>
            </div>
          </div>

          <!-- Products Grid -->
          @if (isLoading()) {
            <div class="py-20 flex flex-col items-center justify-center text-slate-400 gap-3">
              <i class="fa-solid fa-circle-notch fa-spin text-3xl text-amber-400"></i>
              <span class="text-sm">Đang tải sản phẩm từ MongoDB...</span>
            </div>
          } @else if (products().length === 0) {
            <div class="py-16 text-center rounded-2xl bg-obsidian-900 border border-obsidian-800 p-8">
              <div class="w-16 h-16 rounded-full bg-obsidian-800 text-slate-400 flex items-center justify-center mx-auto text-2xl mb-4">
                <i class="fa-solid fa-guitar"></i>
              </div>
              <h3 class="font-heading font-bold text-lg text-white mb-2">Không tìm thấy sản phẩm phù hợp</h3>
              <p class="text-slate-400 text-sm max-w-md mx-auto mb-6">
                Vui lòng thử tìm kiếm bằng từ khóa khác hoặc điều chỉnh lại các tiêu chí bộ lọc.
              </p>
              <button (click)="resetFilters()" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 font-bold text-sm transition">
                Xóa tất cả bộ lọc
              </button>
            </div>
          } @else {
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
              @for (prod of products(); track prod.id) {
                <app-product-card [product]="prod"></app-product-card>
              }
            </div>

            <!-- Pagination -->
            @if (totalPages() > 1) {
              <div class="pt-8 flex items-center justify-center gap-2">
                <button 
                  [disabled]="currentPage() <= 1"
                  (click)="changePage(currentPage() - 1)"
                  class="px-3.5 py-2 rounded-xl bg-obsidian-900 border border-obsidian-800 text-slate-300 disabled:opacity-40 disabled:cursor-not-allowed hover:border-amber-500 text-sm transition">
                  <i class="fa-solid fa-chevron-left"></i>
                </button>

                @for (p of getPaginationArray(); track p) {
                  <button 
                    (click)="changePage(p)"
                    [class.bg-amber-500]="p === currentPage()"
                    [class.text-obsidian-950]="p === currentPage()"
                    [class.font-bold]="p === currentPage()"
                    [class.bg-obsidian-900]="p !== currentPage()"
                    [class.text-slate-300]="p !== currentPage()"
                    class="w-10 h-10 rounded-xl border border-obsidian-800 hover:border-amber-500 text-sm transition">
                    {{ p }}
                  </button>
                }

                <button 
                  [disabled]="currentPage() >= totalPages()"
                  (click)="changePage(currentPage() + 1)"
                  class="px-3.5 py-2 rounded-xl bg-obsidian-900 border border-obsidian-800 text-slate-300 disabled:opacity-40 disabled:cursor-not-allowed hover:border-amber-500 text-sm transition">
                  <i class="fa-solid fa-chevron-right"></i>
                </button>
              </div>
            }
          }

        </main>

      </div>
    </div>
  `
})
export class ProductsComponent implements OnInit {
  private api = inject(ApiService);
  private route = inject(ActivatedRoute);
  private router = inject(Router);

  products = signal<Product[]>([]);
  categories = signal<Category[]>([]);
  brands = signal<Brand[]>([]);
  total = signal<number>(0);
  totalPages = signal<number>(1);
  currentPage = signal<number>(1);
  isLoading = signal<boolean>(false);

  // Filters state
  searchQuery = '';
  selectedCategory = 'all';
  selectedBrand = 'all';
  minEmi = 70;
  selectedHandSize = 'All';
  selectedSymptom = 'all';
  selectedSort = 'default';

  ngOnInit(): void {
    // Load metadata
    this.api.getCategories().subscribe(cats => this.categories.set(cats.filter(c => c.id !== 'all')));
    this.api.getBrands().subscribe(b => this.brands.set(b));

    // Watch query params
    this.route.queryParams.subscribe(params => {
      this.searchQuery = params['q'] || '';
      this.selectedCategory = params['category'] || 'all';
      this.selectedBrand = params['brand'] || 'all';
      this.minEmi = params['emi_min'] ? Number(params['emi_min']) : 70;
      this.selectedHandSize = params['hand_size'] || 'All';
      this.selectedSymptom = params['symptom'] || 'all';
      this.selectedSort = params['sort'] || 'default';
      this.currentPage.set(params['page'] ? Number(params['page']) : 1);

      this.fetchProducts();
    });
  }

  fetchProducts(): void {
    this.isLoading.set(true);

    const queryParams: any = {
      page: this.currentPage(),
      limit: 12,
      sort: this.selectedSort
    };

    if (this.searchQuery) queryParams.q = this.searchQuery;
    if (this.selectedCategory !== 'all') queryParams.category = this.selectedCategory;
    if (this.selectedBrand !== 'all') queryParams.brand = this.selectedBrand;
    if (this.minEmi > 70) queryParams.emi_min = this.minEmi;
    if (this.selectedHandSize !== 'All') queryParams.hand_size = this.selectedHandSize;
    if (this.selectedSymptom !== 'all') queryParams.symptom = this.selectedSymptom;

    this.api.getProducts(queryParams).subscribe({
      next: (res) => {
        this.products.set(res.products);
        this.total.set(res.total);
        this.totalPages.set(res.totalPages);
        this.isLoading.set(false);
      },
      error: () => {
        this.isLoading.set(false);
      }
    });
  }

  applyFilters(): void {
    const qParams: any = {};
    if (this.searchQuery) qParams.q = this.searchQuery;
    if (this.selectedCategory !== 'all') qParams.category = this.selectedCategory;
    if (this.selectedBrand !== 'all') qParams.brand = this.selectedBrand;
    if (this.minEmi > 70) qParams.emi_min = this.minEmi;
    if (this.selectedHandSize !== 'All') qParams.hand_size = this.selectedHandSize;
    if (this.selectedSymptom !== 'all') qParams.symptom = this.selectedSymptom;
    if (this.selectedSort !== 'default') qParams.sort = this.selectedSort;
    qParams.page = 1;

    this.router.navigate(['/san-pham'], { queryParams: qParams });
  }

  clearSearchQuery(): void {
    this.searchQuery = '';
    this.applyFilters();
  }

  setHandSize(size: string): void {
    this.selectedHandSize = size;
    this.applyFilters();
  }

  resetFilters(): void {
    this.searchQuery = '';
    this.selectedCategory = 'all';
    this.selectedBrand = 'all';
    this.minEmi = 70;
    this.selectedHandSize = 'All';
    this.selectedSymptom = 'all';
    this.selectedSort = 'default';
    this.router.navigate(['/san-pham']);
  }

  changePage(page: number): void {
    this.currentPage.set(page);
    this.router.navigate([], {
      relativeTo: this.route,
      queryParams: { page },
      queryParamsHandling: 'merge'
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  getPaginationArray(): number[] {
    const total = this.totalPages();
    const current = this.currentPage();
    const delta = 2;
    const range: number[] = [];

    for (let i = Math.max(1, current - delta); i <= Math.min(total, current + delta); i++) {
      range.push(i);
    }
    return range;
  }
}
