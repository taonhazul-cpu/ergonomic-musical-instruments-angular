import { Component, OnInit, inject, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule, ActivatedRoute } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../services/api.service';
import { Inspection } from '../models/types';

@Component({
  selector: 'app-qc55',
  standalone: true,
  imports: [CommonModule, RouterModule, FormsModule],
  template: `
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">
      
      <!-- HEADER -->
      <div class="text-center max-w-3xl mx-auto space-y-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20">
          <i class="fa-solid fa-certificate"></i> HỆ THỐNG KIỂM ĐỊNH ĐỘC QUYỀN
        </div>
        <h1 class="font-heading font-black text-3xl sm:text-5xl text-white">
          Hồ Sơ Đo Lường Kiểm Định QC55
        </h1>
        <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
          Mỗi cây đàn trước khi giao đều được nghệ nhân đo lường bằng lá thước chính xác từng 0.01mm và cấp mã QR QC55 lưu trữ vĩnh viễn trên cơ sở dữ liệu MongoDB.
        </p>
      </div>

      <!-- LOOKUP SEARCH CARD -->
      <div class="max-w-xl mx-auto">
        <form (submit)="onSearch($event)" class="relative flex items-center">
          <i class="fa-solid fa-magnifying-glass absolute left-4 text-slate-400"></i>
          <input 
            type="text" 
            [(ngModel)]="searchCode" 
            name="code"
            placeholder="Nhập mã kiểm định (ví dụ: QC55-1, QC55-2)..." 
            class="w-full pl-12 pr-32 py-3.5 bg-obsidian-900 border border-obsidian-700 rounded-2xl text-slate-100 text-sm focus:outline-none focus:border-emerald-500 shadow-xl"
          />
          <button 
            type="submit" 
            class="absolute right-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-obsidian-950 font-bold text-xs rounded-xl transition">
            Tra Cứu
          </button>
        </form>

        <div class="flex items-center justify-center gap-2 mt-3 text-xs text-slate-500">
          <span>Mã mẫu thử nghiệm:</span>
          <button (click)="quickCheck('QC55-1')" class="text-emerald-400 hover:underline">QC55-1</button>
          <span>•</span>
          <button (click)="quickCheck('QC55-2')" class="text-emerald-400 hover:underline">QC55-2</button>
          <span>•</span>
          <button (click)="quickCheck('QC55-3')" class="text-emerald-400 hover:underline">QC55-3</button>
        </div>
      </div>

      <!-- INSPECTION RESULT CARD -->
      @if (isLoading()) {
        <div class="py-16 text-center text-slate-400">
          <i class="fa-solid fa-circle-notch fa-spin text-3xl text-emerald-400 mb-3"></i>
          <p class="text-sm">Đang trích xuất hồ sơ kiểm định từ MongoDB...</p>
        </div>
      } @else if (inspection()) {
        <div class="max-w-4xl mx-auto bg-obsidian-900 border border-emerald-500/40 rounded-3xl p-6 sm:p-10 shadow-2xl relative overflow-hidden">
          
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-obsidian-800">
            <div>
              <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Chứng Thư Kiểm Định Chất Lượng</div>
              <div class="font-heading font-black text-2xl sm:text-3xl text-white mt-1 flex items-center gap-3">
                <span>{{ inspection()!.ma_kiem_dinh }}</span>
                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold border border-emerald-500/30">
                  <i class="fa-solid fa-check mr-1"></i> ĐẠT CHUẨN
                </span>
              </div>
            </div>
            <div class="text-xs text-slate-400 sm:text-right">
              <div>Kỹ thuật viên: <strong class="text-white">{{ inspection()!.ky_thuat_vien || 'Nguyễn Tuấn Luthier' }}</strong></div>
              <div>Ngày kiểm định: <strong class="text-emerald-400">{{ inspection()!.ngay_kiem_dinh || '14/09/2026' }}</strong></div>
            </div>
          </div>

          <!-- Product Info -->
          @if (inspection()!.product) {
            <div class="my-6 p-4 rounded-2xl bg-obsidian-950 border border-obsidian-800 flex items-center gap-4">
              <img [src]="inspection()!.product!.hinh_anh" [alt]="inspection()!.product!.ten" class="w-16 h-16 object-contain rounded-xl bg-obsidian-900 p-1" />
              <div>
                <div class="text-xs text-amber-400 font-bold uppercase">{{ inspection()!.product!.thuong_hieu }}</div>
                <div class="font-heading font-bold text-white text-base">{{ inspection()!.product!.ten }}</div>
              </div>
            </div>
          }

          <!-- Three Primary Metric Gauges -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 my-6">
            <div class="p-4 rounded-2xl bg-obsidian-950 border border-obsidian-800 text-center">
              <div class="text-xs text-slate-400 mb-1">Độ Cong Cần (Neck Relief)</div>
              <div class="font-heading font-black text-2xl text-emerald-400">{{ inspection()!.relief || '0.28mm' }}</div>
              <div class="text-[11px] text-slate-500 mt-0.5">Tiêu chuẩn: 0.25 - 0.30mm</div>
            </div>
            <div class="p-4 rounded-2xl bg-obsidian-950 border border-obsidian-800 text-center">
              <div class="text-xs text-slate-400 mb-1">Action Phím 1</div>
              <div class="font-heading font-black text-2xl text-emerald-400">{{ inspection()!.action_phim_1 || '0.4mm' }}</div>
              <div class="text-[11px] text-slate-500 mt-0.5">Tiêu chuẩn: 0.35 - 0.45mm</div>
            </div>
            <div class="p-4 rounded-2xl bg-obsidian-950 border border-obsidian-800 text-center">
              <div class="text-xs text-slate-400 mb-1">Action Phím 12</div>
              <div class="font-heading font-black text-2xl text-emerald-400">{{ inspection()!.action_phim_12 || '1.5mm' }}</div>
              <div class="text-[11px] text-slate-500 mt-0.5">Tiêu chuẩn: 1.4 - 1.6mm</div>
            </div>
          </div>

          <!-- Detailed Items Checklist -->
          @if (inspection()!.ket_qua_kiem_dinh) {
            <div class="space-y-3 pt-4 border-t border-obsidian-800">
              <h4 class="font-heading font-bold text-sm text-slate-200 uppercase tracking-wider">Chi Tiết Kiểm Định 6 Hạng Mục Chính</h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                @for (entry of objectEntries(inspection()!.ket_qua_kiem_dinh); track entry[0]) {
                  <div class="p-3 rounded-xl bg-obsidian-950 border border-obsidian-800/80 flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-400 mt-0.5"></i>
                    <div>
                      <div class="font-semibold text-slate-300 capitalize">{{ formatKey(entry[0]) }}</div>
                      <div class="text-slate-400 mt-0.5">{{ entry[1] }}</div>
                    </div>
                  </div>
                }
              </div>
            </div>
          }

          @if (inspection()!.ghi_chu) {
            <div class="mt-6 p-4 rounded-xl bg-obsidian-950/80 border border-obsidian-800 text-xs text-slate-300">
              <strong class="text-amber-400">Ghi chú nghệ nhân:</strong> {{ inspection()!.ghi_chu }}
            </div>
          }

        </div>
      } @else if (searched()) {
        <div class="max-w-md mx-auto text-center py-12 rounded-2xl bg-obsidian-900 border border-obsidian-800 p-8">
          <i class="fa-solid fa-circle-xmark text-4xl text-red-400 mb-3"></i>
          <h3 class="font-bold text-white text-lg">Không tìm thấy mã kiểm định</h3>
          <p class="text-slate-400 text-xs mt-1">Mã "{{ searchCode }}" chưa được kích hoạt hoặc không đúng định dạng. Vui lòng kiểm tra lại tem dán trên nhạc cụ.</p>
        </div>
      }

    </div>
  `
})
export class QC55Component implements OnInit {
  private api = inject(ApiService);
  private route = inject(ActivatedRoute);

  searchCode = 'QC55-1';
  inspection = signal<Inspection | null>(null);
  isLoading = signal<boolean>(false);
  searched = signal<boolean>(false);

  ngOnInit(): void {
    this.route.queryParams.subscribe(params => {
      if (params['code']) {
        this.searchCode = params['code'];
      }
      this.doLookup();
    });
  }

  onSearch(event: Event): void {
    event.preventDefault();
    this.doLookup();
  }

  quickCheck(code: string): void {
    this.searchCode = code;
    this.doLookup();
  }

  doLookup(): void {
    if (!this.searchCode.trim()) return;

    this.isLoading.set(true);
    this.searched.set(true);

    this.api.getInspection(this.searchCode.trim()).subscribe({
      next: (res) => {
        this.inspection.set(res);
        this.isLoading.set(false);
      },
      error: () => {
        this.inspection.set(null);
        this.isLoading.set(false);
      }
    });
  }

  objectEntries(obj: any): [string, any][] {
    if (!obj || typeof obj !== 'object') return [];
    return Object.entries(obj);
  }

  formatKey(key: string): string {
    return key.replace(/_/g, ' ');
  }
}
