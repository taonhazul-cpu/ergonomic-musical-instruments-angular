import { Injectable, signal, effect } from '@angular/core';

@Injectable({
  providedIn: 'root'
})
export class ThemeService {
  isDark = signal<boolean>(true);

  constructor() {
    const saved = localStorage.getItem('emi_theme');
    const prefersDark = saved ? saved === 'dark' : true;
    this.isDark.set(prefersDark);
    this.applyTheme(prefersDark);

    effect(() => {
      this.applyTheme(this.isDark());
    });
  }

  toggleTheme(): void {
    const next = !this.isDark();
    this.isDark.set(next);
    localStorage.setItem('emi_theme', next ? 'dark' : 'light');
    this.applyTheme(next);
  }

  private applyTheme(dark: boolean): void {
    const html = document.documentElement;
    const body = document.body;
    if (dark) {
      html.classList.add('dark');
      html.classList.remove('light');
      body.classList.remove('theme-light');
      body.classList.add('theme-dark', 'bg-obsidian-950', 'text-slate-100');
    } else {
      html.classList.remove('dark');
      html.classList.add('light');
      body.classList.remove('theme-dark', 'bg-obsidian-950', 'text-slate-100');
      body.classList.add('theme-light', 'bg-slate-50', 'text-slate-800');
    }
  }
}
