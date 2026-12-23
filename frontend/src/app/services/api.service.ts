import { Injectable, inject } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Product, Category, Brand, Banner, Order, Inspection } from '../models/types';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private http = inject(HttpClient);
  private apiUrl = 'http://localhost:5000/api';

  // Categories
  getCategories(): Observable<Category[]> {
    return this.http.get<Category[]>(`${this.apiUrl}/categories`);
  }

  // Brands
  getBrands(): Observable<Brand[]> {
    return this.http.get<Brand[]>(`${this.apiUrl}/brands`);
  }

  // Banners
  getBanners(): Observable<Banner[]> {
    return this.http.get<Banner[]>(`${this.apiUrl}/banners`);
  }

  // Live Search Autocomplete
  liveSearch(query: string): Observable<{ success: boolean; count: number; products: Product[] }> {
    return this.http.get<{ success: boolean; count: number; products: Product[] }>(
      `${this.apiUrl}/products/search/live`,
      { params: new HttpParams().set('q', query) }
    );
  }

  // Products with Filters & Pagination
  getProducts(params: Record<string, any> = {}): Observable<{
    success: boolean;
    total: number;
    page: number;
    totalPages: number;
    limit: number;
    products: Product[];
  }> {
    let httpParams = new HttpParams();
    Object.keys(params).forEach(key => {
      if (params[key] !== undefined && params[key] !== null && params[key] !== '') {
        httpParams = httpParams.set(key, params[key]);
      }
    });

    return this.http.get<any>(`${this.apiUrl}/products`, { params: httpParams });
  }

  // Product Detail by Slug
  getProductBySlug(slug: string): Observable<Product & { related: Product[] }> {
    return this.http.get<Product & { related: Product[] }>(`${this.apiUrl}/products/${slug}`);
  }

  // QC55 Inspection Lookup
  getInspection(code: string): Observable<Inspection> {
    return this.http.get<Inspection>(`${this.apiUrl}/inspections/${encodeURIComponent(code)}`);
  }

  // Orders
  createOrder(orderData: any): Observable<{
    success: boolean;
    message: string;
    order: Order;
    formatted_total: string;
    formatted_deposit: string;
    formatted_remaining: string;
  }> {
    return this.http.post<any>(`${this.apiUrl}/orders`, orderData);
  }

  getOrder(code: string): Observable<Order> {
    return this.http.get<Order>(`${this.apiUrl}/orders/${code}`);
  }

  simulatePayment(code: string): Observable<{ success: boolean; message: string; order: Order }> {
    return this.http.post<any>(`${this.apiUrl}/orders/${code}/simulate-payment`, {});
  }

  cancelOrder(code: string, data: { ly_do_huy: string; tai_khoan_hoan_tien?: string }): Observable<{
    success: boolean;
    message: string;
    order: Order;
  }> {
    return this.http.post<any>(`${this.apiUrl}/orders/${code}/cancel`, data);
  }

  getCustomerOrders(): Observable<Order[]> {
    return this.http.get<Order[]>(`${this.apiUrl}/customer/orders`);
  }
}
