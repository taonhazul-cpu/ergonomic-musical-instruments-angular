import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';

@Component({
  selector: 'app-footer',
  standalone: true,
  imports: [CommonModule, RouterModule],
  template: `
    <footer class="bg-obsidian-950 border-t border-obsidian-800/80 pt-16 pb-12 mt-20 text-slate-400">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
          
          <!-- Column 1: Info -->
          <div>
            <div class="flex items-center gap-3 mb-4">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 to-amber-300 p-0.5">
                <div class="w-full h-full bg-obsidian-950 rounded-[10px] flex items-center justify-center">
                  <i class="fa-solid fa-guitar text-amber-400 text-lg"></i>
                </div>
              </div>
              <div class="font-heading font-black text-xl text-white tracking-tight">HARMONIA</div>
            </div>
            <p class="text-sm leading-relaxed text-slate-400 mb-6">
              Hệ thống tiên phong cung cấp nhạc cụ công thái học chuẩn cơ sinh học tại Việt Nam. Bảo vệ cổ tay, vai gáy và hỗ trợ nhạc công luyện tập lâu dài.
            </p>
            <div class="flex items-center gap-3 text-slate-400">
              <a href="#" class="w-9 h-9 rounded-lg bg-obsidian-900 border border-obsidian-800 hover:text-amber-400 hover:border-amber-500/50 flex items-center justify-center transition">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="#" class="w-9 h-9 rounded-lg bg-obsidian-900 border border-obsidian-800 hover:text-amber-400 hover:border-amber-500/50 flex items-center justify-center transition">
                <i class="fa-brands fa-youtube"></i>
              </a>
              <a href="#" class="w-9 h-9 rounded-lg bg-obsidian-900 border border-obsidian-800 hover:text-amber-400 hover:border-amber-500/50 flex items-center justify-center transition">
                <i class="fa-brands fa-tiktok"></i>
              </a>
            </div>
          </div>

          <!-- Column 2: Categories -->
          <div>
            <h4 class="font-heading font-bold text-white text-base mb-4">Danh Mục Nhạc Cụ</h4>
            <ul class="space-y-2.5 text-sm">
              <li><a routerLink="/san-pham" [queryParams]="{category: 'guitar-dien-headless'}" class="hover:text-amber-400 transition">Guitar Điện & Headless</a></li>
              <li><a routerLink="/san-pham" [queryParams]="{category: 'guitar-acoustic-bevel'}" class="hover:text-amber-400 transition">Guitar Acoustic Vát Cạnh</a></li>
              <li><a routerLink="/san-pham" [queryParams]="{category: 'bass-da-ti-le-headless'}" class="hover:text-amber-400 transition">Bass Fanned-Fret & Multiscale</a></li>
              <li><a routerLink="/san-pham" [queryParams]="{category: 'piano-phim-khi-tro-luc'}" class="hover:text-amber-400 transition">Piano Trợ Lực Khí Nén</a></li>
              <li><a routerLink="/san-pham" [queryParams]="{category: 'ghe-ngoi-chong-thoai-hoa-cot-song'}" class="hover:text-amber-400 transition">Ghế Ngồi Chống Thoái Hoá Cột Sống</a></li>
            </ul>
          </div>

          <!-- Column 3: QC55 & Technology -->
          <div>
            <h4 class="font-heading font-bold text-white text-base mb-4">Tiêu Chuẩn QC55</h4>
            <ul class="space-y-2.5 text-sm">
              <li><a routerLink="/qc-55" class="hover:text-amber-400 transition">Tra cứu mã kiểm định QC55</a></li>
              <li><span class="text-slate-500">Độ cong cần (Neck Relief) &lt; 0.3mm</span></li>
              <li><span class="text-slate-500">Action phím 12 &lt; 1.6mm</span></li>
              <li><span class="text-slate-500">Cân bằng trọng lượng triệt tiêu đổ cần</span></li>
              <li><span class="text-slate-500">Phòng cân bằng ẩm 24h trước khi xuất xưởng</span></li>
            </ul>
          </div>

          <!-- Column 4: Contact -->
          <div>
            <h4 class="font-heading font-bold text-white text-base mb-4">Liên Hệ & Hỗ Trợ</h4>
            <ul class="space-y-3 text-sm">
              <li class="flex items-start gap-3">
                <i class="fa-solid fa-location-dot text-amber-400 mt-1"></i>
                <span>Thủ Đức, TP. Hồ Chí Minh, Việt Nam</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-phone text-amber-400"></i>
                <span>Hotline: 0901 000 001 (8:00 - 21:00)</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-envelope text-amber-400"></i>
                <span>support&#64;harmonia-ergo.vn</span>
              </li>
              <li class="pt-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-semibold border border-emerald-500/20">
                  <i class="fa-solid fa-check-circle"></i> MEAN Stack + MongoDB Native
                </span>
              </li>
            </ul>
          </div>

        </div>

        <div class="mt-12 pt-8 border-t border-obsidian-800/60 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
          <div>© 2026 HARMONIA Ergonomic Instruments. Tất cả quyền được bảo lưu.</div>
          <div class="flex items-center gap-6">
            <a href="#" class="hover:text-slate-400 transition">Chính sách bảo hành</a>
            <a href="#" class="hover:text-slate-400 transition">Vận chuyển & Đặt cọc COD</a>
            <a href="#" class="hover:text-slate-400 transition">Quy định hủy đơn</a>
          </div>
        </div>
      </div>
    </footer>
  `
})
export class FooterComponent {}
