import { Component, Input, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { Product } from '../models/types';
import { CartService } from '../services/cart.service';

@Component({
  selector: 'app-product-card',
  standalone: true,
  imports: [CommonModule, RouterModule],
  template: `
    <div class="group bg-obsidian-900/90 dark:bg-obsidian-900/90 border border-obsidian-800 rounded-2xl overflow-hidden hover:border-amber-500/50 hover:shadow-xl hover:shadow-amber-500/10 transition-all duration-300 flex flex-col h-full">
      
      <!-- Thumbnail & Badges -->
      <div class="relative aspect-square overflow-hidden bg-obsidian-950 p-4">
        <a [routerLink]="['/san-pham', product.slug]" class="block w-full h-full">
          <img 
            [src]="product.hinh_anh || '/images/products/strandberg-boden-original-nx-6.jpg'" 
            [alt]="product.ten" 
            class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500" 
            loading="lazy"
          />
        </a>

        <!-- EMI Score Badge -->
        @if (product.diem_emi) {
          <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold border border-emerald-500/30 backdrop-blur-sm flex items-center gap-1">
            <i class="fa-solid fa-shield-heart"></i>
            <span>EMI {{ product.diem_emi }}</span>
          </div>
        }

        <!-- Discount / Label Badge -->
        <div class="absolute top-3 right-3 flex flex-col items-end gap-1.5">
          @if (product.giam_gia) {
            <span class="px-2 py-0.5 rounded-md bg-red-500/20 text-red-400 text-xs font-bold border border-red-500/30">
              -{{ product.giam_gia }}
            </span>
          }
          @if (product.nhan) {
            <span class="px-2 py-0.5 rounded-md bg-amber-500/20 text-amber-300 text-[11px] font-semibold border border-amber-500/30">
              {{ product.nhan }}
            </span>
          }
        </div>
      </div>

      <!-- Info Body -->
      <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
        <div>
          <!-- Brand & Category -->
          <div class="flex items-center justify-between text-xs text-slate-400 mb-1.5">
            <span class="font-medium text-amber-400/90">{{ product.thuong_hieu || 'Chính hãng' }}</span>
            <span class="truncate max-w-[130px]">{{ product.danh_muc }}</span>
          </div>

          <!-- Title -->
          <h3 class="font-heading font-bold text-sm sm:text-base text-slate-100 hover:text-amber-400 transition line-clamp-2 mb-2 leading-snug">
            <a [routerLink]="['/san-pham', product.slug]">{{ product.ten }}</a>
          </h3>

          <!-- Ergonomic highlight -->
          @if (product.loi_ich_co_xuong_khop) {
            <p class="text-xs text-slate-400 line-clamp-2 mb-3">
              <i class="fa-solid fa-check text-emerald-400 mr-1"></i>
              {{ product.loi_ich_co_xuong_khop }}
            </p>
          }
        </div>

        <!-- Pricing & Action -->
        <div class="pt-3 border-t border-obsidian-800/80 flex items-center justify-between gap-2 mt-auto">
          <div>
            <div class="font-heading font-extrabold text-base sm:text-lg text-amber-400">
              {{ product.formatted_gia || (product.gia | number) + ' ₫' }}
            </div>
            @if (product.gia_cu) {
              <div class="text-xs text-slate-500 line-through">
                {{ product.formatted_gia_cu || (product.gia_cu | number) + ' ₫' }}
              </div>
            }
          </div>

          <!-- Add to Cart Button -->
          <button 
            type="button" 
            (click)="addToCart($event)"
            title="Thêm vào giỏ hàng"
            class="w-10 h-10 rounded-xl bg-amber-500/10 hover:bg-amber-500 text-amber-400 hover:text-obsidian-950 border border-amber-500/20 hover:border-amber-500 flex items-center justify-center transition-all duration-200">
            <i class="fa-solid fa-cart-plus text-sm"></i>
          </button>
        </div>

      </div>

    </div>
  `
})
export class ProductCardComponent {
  @Input({ required: true }) product!: Product;
  private cart = inject(CartService);

  addToCart(event: Event): void {
    event.stopPropagation();
    this.cart.addToCart(this.product, 1);
  }
}
