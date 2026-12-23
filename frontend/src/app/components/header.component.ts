import { Component, inject, signal, HostListener, ElementRef } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule, Router } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../services/api.service';
import { CartService } from '../services/cart.service';
import { ThemeService } from '../services/theme.service';
import { Product } from '../models/types';
import { Subject, debounceTime, distinctUntilChanged, switchMap, of } from 'rxjs';

@Component({
  selector: 'app-header',
  standalone: true,
  imports: [CommonModule, RouterModule, FormsModule],
  template: `
    <header class="sticky top-0 z-50 bg-obsidian-950/90 dark:bg-obsidian-950/90 backdrop-blur-md border-b border-obsidian-800 transition-colors">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-4">
          
          <!-- Logo -->
          <a routerLink="/" class="flex items-center gap-3 group flex-shrink-0">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-amber-500 to-amber-300 p-0.5 shadow-lg shadow-amber-500/20 group-hover:scale-105 transition-transform">
              <div class="w-full h-full bg-obsidian-950 rounded-[10px] flex items-center justify-center">
                <i class="fa-solid fa-guitar text-amber-400 text-xl"></i>
              </div>
            </div>
            <div>
              <div class="font-heading font-black text-xl tracking-tight text-white group-hover:text-amber-400 transition-colors flex items-center gap-1.5">
                <span>HARMONIA</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 font-bold border border-amber-500/30">MEAN</span>
              </div>
              <div class="text-[10px] text-slate-400 tracking-wider font-semibold uppercase">Ergonomic Instruments</div>
            </div>
          </a>

          <!-- Navigation Links -->
          <nav class="hidden md:flex items-center gap-1 lg:gap-2">
            <a routerLink="/" routerLinkActive="text-amber-400 bg-obsidian-800/80" [routerLinkActiveOptions]="{exact: true}" 
               class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-200 hover:text-amber-400 hover:bg-obsidian-800/50 transition">
              Trang Chủ
            </a>
            <a routerLink="/san-pham" routerLinkActive="text-amber-400 bg-obsidian-800/80" 
               class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-200 hover:text-amber-400 hover:bg-obsidian-800/50 transition">
              Sản Phẩm
            </a>
            <a routerLink="/qc-55" routerLinkActive="text-amber-400 bg-obsidian-800/80" 
               class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-200 hover:text-amber-400 hover:bg-obsidian-800/50 transition flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
              Kiểm Định QC55
            </a>
            <a routerLink="/khach-hang" routerLinkActive="text-amber-400 bg-obsidian-800/80" 
               class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-200 hover:text-amber-400 hover:bg-obsidian-800/50 transition">
              Đơn Hàng
            </a>
          </nav>

          <!-- Live Search Bar (Desktop) -->
          <div class="relative flex-1 max-w-md hidden sm:block">
            <form (submit)="onSearchSubmit($event)" class="relative">
              <div class="relative flex items-center">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-slate-400 text-sm"></i>
                <input 
                  type="text" 
                  [(ngModel)]="searchQuery" 
                  name="q"
                  (input)="onSearchInput($event)"
                  (keydown)="onKeydown($event)"
                  (focus)="showDropdown = results().length > 0"
                  placeholder="Tìm kiếm nhạc cụ công thái học, Strandberg..."
                  class="w-full pl-10 pr-10 py-2.5 bg-obsidian-900 border border-obsidian-700/80 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500/80 focus:ring-1 focus:ring-amber-500/80 transition"
                  autocomplete="off"
                />
                @if (isLoading()) {
                  <i class="fa-solid fa-circle-notch fa-spin absolute right-3 text-amber-400 text-xs"></i>
                } @else if (searchQuery) {
                  <button type="button" (click)="clearSearch()" class="absolute right-3 text-slate-400 hover:text-white text-xs">
                    <i class="fa-solid fa-xmark"></i>
                  </button>
                }
              </div>
            </form>

            <!-- Autocomplete Dropdown -->
            @if (showDropdown && results().length > 0) {
              <div class="absolute left-0 right-0 top-full mt-2 bg-obsidian-900 border border-obsidian-700 rounded-2xl shadow-2xl overflow-hidden z-50 emi-live-search-dropdown">
                <div class="p-2.5 border-b border-obsidian-800 flex items-center justify-between text-xs text-slate-400">
                  <span class="font-medium text-amber-400">Gợi ý sản phẩm phù hợp ({{ results().length }})</span>
                  <span>Nhấn Enter để xem tất cả</span>
                </div>
                <div class="max-h-80 overflow-y-auto divide-y divide-obsidian-800/50">
                  @for (prod of results(); track prod.id; let idx = $index) {
                    <div 
                      (click)="selectProduct(prod)" 
                      [class.bg-obsidian-800]="selectedIndex() === idx"
                      class="p-2.5 flex items-center gap-3 hover:bg-obsidian-800/80 cursor-pointer transition">
                      <img [src]="prod.hinh_anh || '/images/products/strandberg-boden-original-nx-6.jpg'" 
                           [alt]="prod.ten" 
                           class="w-12 h-12 object-cover rounded-lg bg-obsidian-950 border border-obsidian-800 flex-shrink-0" />
                      <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-slate-100 truncate hover:text-amber-400 transition" [title]="prod.ten">
                          {{ prod.ten }}
                        </div>
                        <div class="flex items-center gap-2 mt-0.5 text-xs text-slate-400">
                          <span class="text-amber-400 font-bold">{{ prod.formatted_gia }}</span>
                          @if (prod.giam_gia) {
                            <span class="px-1.5 py-0.2 rounded bg-red-500/20 text-red-400 text-[10px] font-semibold border border-red-500/30">
                              -{{ prod.giam_gia }}
                            </span>
                          }
                          @if (prod.diem_emi) {
                            <span class="text-emerald-400 text-[11px] font-semibold">
                              <i class="fa-solid fa-shield-heart mr-0.5"></i> EMI {{ prod.diem_emi }}
                            </span>
                          }
                        </div>
                      </div>
                      <i class="fa-solid fa-chevron-right text-xs text-slate-500"></i>
                    </div>
                  }
                </div>
                <div class="p-2 bg-obsidian-950/80 text-center border-t border-obsidian-800">
                  <button (click)="submitFullSearch()" class="text-xs text-amber-400 font-semibold hover:underline">
                    Xem tất cả kết quả cho "{{ searchQuery }}" →
                  </button>
                </div>
              </div>
            }
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
            <!-- Theme Toggle -->
            <button 
              (click)="theme.toggleTheme()" 
              [title]="theme.isDark() ? 'Chuyển sang chế độ sáng' : 'Chuyển sang chế độ tối'"
              class="w-10 h-10 rounded-xl bg-obsidian-900 border border-obsidian-800 text-slate-300 hover:text-amber-400 hover:border-amber-500/50 flex items-center justify-center transition">
              <i class="fa-solid" [class.fa-sun]="theme.isDark()" [class.fa-moon]="!theme.isDark()"></i>
            </button>

            <!-- Customer Account / History -->
            <a 
              routerLink="/khach-hang" 
              title="Thông tin & Lịch sử đơn hàng"
              class="w-10 h-10 rounded-xl bg-obsidian-900 border border-obsidian-800 text-slate-300 hover:text-amber-400 hover:border-amber-500/50 flex items-center justify-center transition">
              <i class="fa-regular fa-user"></i>
            </a>

            <!-- Cart Button -->
            <a 
              routerLink="/gio-hang" 
              class="relative flex items-center gap-2 px-3.5 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-obsidian-950 font-bold text-sm shadow-lg shadow-amber-500/20 transition">
              <i class="fa-solid fa-cart-shopping"></i>
              <span class="hidden md:inline">Giỏ hàng</span>
              @if (cart.itemCount() > 0) {
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-obsidian-950 text-amber-400 text-xs font-black">
                  {{ cart.itemCount() }}
                </span>
              }
            </a>
          </div>

        </div>
      </div>
    </header>
  `
})
export class HeaderComponent {
  private api = inject(ApiService);
  private router = inject(Router);
  private elementRef = inject(ElementRef);
  cart = inject(CartService);
  theme = inject(ThemeService);

  searchQuery = '';
  results = signal<Product[]>([]);
  isLoading = signal<boolean>(false);
  showDropdown = false;
  selectedIndex = signal<number>(-1);

  private searchSubject = new Subject<string>();

  constructor() {
    this.searchSubject.pipe(
      debounceTime(180),
      distinctUntilChanged(),
      switchMap(query => {
        if (!query || query.trim().length === 0) {
          this.isLoading.set(false);
          return of({ success: true, count: 0, products: [] });
        }
        this.isLoading.set(true);
        return this.api.liveSearch(query.trim());
      })
    ).subscribe({
      next: (res) => {
        this.isLoading.set(false);
        this.results.set(res.products || []);
        this.showDropdown = (res.products || []).length > 0;
        this.selectedIndex.set(-1);
      },
      error: () => {
        this.isLoading.set(false);
      }
    });
  }

  onSearchInput(event: any): void {
    const val = event.target.value;
    this.searchSubject.next(val);
  }

  onKeydown(event: KeyboardEvent): void {
    const list = this.results();
    if (!this.showDropdown || list.length === 0) return;

    if (event.key === 'ArrowDown') {
      event.preventDefault();
      const next = (this.selectedIndex() + 1) % list.length;
      this.selectedIndex.set(next);
    } else if (event.key === 'ArrowUp') {
      event.preventDefault();
      const prev = (this.selectedIndex() - 1 + list.length) % list.length;
      this.selectedIndex.set(prev);
    } else if (event.key === 'Enter') {
      if (this.selectedIndex() >= 0 && this.selectedIndex() < list.length) {
        event.preventDefault();
        this.selectProduct(list[this.selectedIndex()]);
      }
    } else if (event.key === 'Escape') {
      this.showDropdown = false;
    }
  }

  selectProduct(prod: Product): void {
    this.showDropdown = false;
    this.searchQuery = '';
    this.router.navigate(['/san-pham', prod.slug]);
  }

  onSearchSubmit(event: Event): void {
    event.preventDefault();
    this.submitFullSearch();
  }

  submitFullSearch(): void {
    this.showDropdown = false;
    if (this.searchQuery.trim()) {
      this.router.navigate(['/san-pham'], { queryParams: { q: this.searchQuery.trim() } });
    }
  }

  clearSearch(): void {
    this.searchQuery = '';
    this.results.set([]);
    this.showDropdown = false;
  }

  @HostListener('document:click', ['$event'])
  onDocumentClick(event: MouseEvent): void {
    if (!this.elementRef.nativeElement.contains(event.target)) {
      this.showDropdown = false;
    }
  }
}
