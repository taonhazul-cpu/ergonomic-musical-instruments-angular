import { Injectable, signal, computed } from '@angular/core';
import { CartItem, Product } from '../models/types';

@Injectable({
  providedIn: 'root'
})
export class CartService {
  private cartKey = 'emi_cart_items';
  
  // Reactive Signal for cart items
  items = signal<CartItem[]>(this.loadCart());

  // Computed signals
  itemCount = computed(() => {
    return this.items().reduce((acc, item) => acc + item.so_luong, 0);
  });

  subtotal = computed(() => {
    return this.items().reduce((acc, item) => acc + (item.gia * item.so_luong), 0);
  });

  // 500k deposit per item for COD
  depositAmount = computed(() => {
    return this.items().reduce((acc, item) => acc + (500000 * item.so_luong), 0);
  });

  private loadCart(): CartItem[] {
    try {
      const data = localStorage.getItem(this.cartKey);
      return data ? JSON.parse(data) : [];
    } catch {
      return [];
    }
  }

  private saveCart(items: CartItem[]): void {
    try {
      localStorage.setItem(this.cartKey, JSON.stringify(items));
    } catch (e) {
      console.error('Error saving cart:', e);
    }
  }

  addToCart(product: Product, quantity = 1): void {
    const current = [...this.items()];
    const existingIndex = current.findIndex(i => i.id === product.id);

    if (existingIndex > -1) {
      current[existingIndex].so_luong += quantity;
    } else {
      current.push({
        id: product.id,
        slug: product.slug,
        ten: product.ten,
        gia: product.gia,
        hinh_anh: product.hinh_anh,
        thuong_hieu: product.thuong_hieu,
        diem_emi: product.diem_emi,
        so_luong: quantity
      });
    }

    this.items.set(current);
    this.saveCart(current);
  }

  updateQuantity(productId: number, quantity: number): void {
    if (quantity <= 0) {
      this.removeFromCart(productId);
      return;
    }
    const current = this.items().map(item => {
      if (item.id === productId) {
        return { ...item, so_luong: quantity };
      }
      return item;
    });

    this.items.set(current);
    this.saveCart(current);
  }

  removeFromCart(productId: number): void {
    const current = this.items().filter(i => i.id !== productId);
    this.items.set(current);
    this.saveCart(current);
  }

  clearCart(): void {
    this.items.set([]);
    localStorage.removeItem(this.cartKey);
  }

  formatPrice(amount: number): string {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
  }
}
