/**
 * EMI Store - Live Autocomplete Search Engine
 * Tính năng tìm kiếm trực tiếp, gợi ý sản phẩm ngay khi gõ từ khóa & đồng bộ tìm kiếm
 */

(function () {
  'use strict';

  // Bộ nhớ đệm tạm thời để tìm kiếm tức thì không cần gọi server nhiều lần
  const searchCache = new Map();

  function escapeHtml(str) {
    if (!str) return '';
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  // Highlight từ khóa khớp trong chuỗi
  function highlightMatch(text, keyword) {
    if (!text || !keyword) return escapeHtml(text);
    const escapedText = escapeHtml(text);
    const cleanKeyword = keyword.trim().replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    if (!cleanKeyword) return escapedText;

    try {
      const regex = new RegExp(`(${cleanKeyword})`, 'gi');
      return escapedText.replace(regex, '<span class="text-amber-400 font-bold bg-amber-500/15 px-0.5 rounded">$1</span>');
    } catch (e) {
      return escapedText;
    }
  }

  // Khởi tạo một cụm tìm kiếm (Search Instance)
  function initSearchInstance(config) {
    const {
      inputEl,
      dropdownEl,
      iconEl,
      spinnerEl,
      clearEl,
      formEl
    } = config;

    if (!inputEl || !dropdownEl) return;

    let debounceTimer = null;
    let selectedIndex = -1;
    let currentResults = [];

    function showSpinner(show) {
      if (spinnerEl && iconEl) {
        if (show) {
          spinnerEl.classList.remove('hidden');
          iconEl.classList.add('hidden');
        } else {
          spinnerEl.classList.add('hidden');
          iconEl.classList.remove('hidden');
        }
      }
    }

    function updateClearButton() {
      if (clearEl) {
        if (inputEl.value.trim().length > 0) {
          clearEl.classList.remove('hidden');
          clearEl.classList.add('flex');
        } else {
          clearEl.classList.add('hidden');
          clearEl.classList.remove('flex');
        }
      }
    }

    function closeDropdown() {
      dropdownEl.classList.add('hidden');
      selectedIndex = -1;
      currentResults = [];
    }

    function renderDropdown(data) {
      const { keyword, total, results, view_all_url } = data;
      selectedIndex = -1;
      currentResults = results || [];

      if (!results || results.length === 0) {
        dropdownEl.innerHTML = `
          <div class="p-6 text-center space-y-3">
            <div class="w-10 h-10 mx-auto rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-slate-500 text-lg">
              <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div class="space-y-1">
              <p class="text-xs font-bold text-white">Không tìm thấy sản phẩm khớp với "${escapeHtml(keyword)}"</p>
              <p class="text-[11px] text-slate-400">Bạn có thể thử tìm với các từ khóa công thái học gợi ý bên dưới:</p>
            </div>
            <div class="flex flex-wrap justify-center gap-1.5 pt-1">
              <button type="button" class="emi-quick-search-tag px-2.5 py-1 rounded-full bg-white/5 hover:bg-amber-500 hover:text-obsidian-950 border border-white/10 text-amber-300 text-[11px] font-semibold transition cursor-pointer" data-keyword="Strandberg">Strandberg</button>
              <button type="button" class="emi-quick-search-tag px-2.5 py-1 rounded-full bg-white/5 hover:bg-amber-500 hover:text-obsidian-950 border border-white/10 text-amber-300 text-[11px] font-semibold transition cursor-pointer" data-keyword="Headless">Headless</button>
              <button type="button" class="emi-quick-search-tag px-2.5 py-1 rounded-full bg-white/5 hover:bg-amber-500 hover:text-obsidian-950 border border-white/10 text-amber-300 text-[11px] font-semibold transition cursor-pointer" data-keyword="Phím quạt">Phím quạt Multiscale</button>
              <button type="button" class="emi-quick-search-tag px-2.5 py-1 rounded-full bg-white/5 hover:bg-amber-500 hover:text-obsidian-950 border border-white/10 text-amber-300 text-[11px] font-semibold transition cursor-pointer" data-keyword="Ghế trống">Ghế rãnh cột sống</button>
              <button type="button" class="emi-quick-search-tag px-2.5 py-1 rounded-full bg-white/5 hover:bg-amber-500 hover:text-obsidian-950 border border-white/10 text-amber-300 text-[11px] font-semibold transition cursor-pointer" data-keyword="Bass">Bass 5 dây</button>
            </div>
          </div>
        `;
        dropdownEl.classList.remove('hidden');

        // Gắn sự kiện cho các tag gợi ý
        dropdownEl.querySelectorAll('.emi-quick-search-tag').forEach(btn => {
          btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const kw = this.getAttribute('data-keyword');
            inputEl.value = kw;
            inputEl.focus();
            fetchResults(kw);
          });
        });
        return;
      }

      let itemsHtml = results.map((item, index) => {
        const hasDiscount = item.gia_cu_formatted && item.gia_cu_formatted !== item.gia_formatted;
        return `
          <a href="${item.url}" data-index="${index}" class="emi-live-search-item flex items-center gap-3 px-4 py-2.5 hover:bg-white/10 transition border-b border-white/5 last:border-0 group cursor-pointer text-left">
            <div class="emi-live-search-thumb w-12 h-12 rounded-xl bg-white/5 p-1 flex-shrink-0 border border-white/10 flex items-center justify-center overflow-hidden">
              <img src="${item.hinh_anh}" alt="${escapeHtml(item.ten)}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300" loading="lazy">
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-1.5 flex-wrap">
                <span class="emi-live-search-item-title text-xs font-bold text-white group-hover:text-amber-400 transition truncate">${highlightMatch(item.ten, keyword)}</span>
                ${item.giam_gia ? `<span class="px-1.5 py-0.2 rounded bg-rose-500/20 text-rose-400 text-[9px] font-extrabold">-${item.giam_gia}</span>` : ''}
              </div>
              <div class="flex items-center gap-2 text-[10px] text-slate-400 mt-0.5">
                <span class="emi-live-search-item-brand font-semibold">${escapeHtml(item.thuong_hieu || '')}</span>
                <span>•</span>
                <span class="truncate">${escapeHtml(item.danh_muc || '')}</span>
                ${item.diem_emi ? `<span class="px-1.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-400 font-bold border border-emerald-500/30 text-[9px]">EMI ${item.diem_emi}</span>` : ''}
              </div>
            </div>
            <div class="text-right flex-shrink-0">
              <div class="text-xs font-black text-amber-400 font-mono">${item.gia_formatted}</div>
              ${hasDiscount ? `<div class="text-[10px] text-slate-500 line-through font-mono">${item.gia_cu_formatted}</div>` : ''}
            </div>
          </a>
        `;
      }).join('');

      dropdownEl.innerHTML = `
        <div class="emi-live-search-header flex items-center justify-between px-4 py-2 bg-obsidian-950/95 border-b border-white/10 text-[11px] font-bold text-amber-400">
          <span class="flex items-center gap-1.5">
            <i class="fa-solid fa-sparkles text-amber-400 text-xs"></i>
            <span>Gợi ý sản phẩm (${total})</span>
          </span>
          <span class="text-slate-400 font-normal text-[10px]">Bấm vào sản phẩm để xem chi tiết</span>
        </div>
        <div class="max-h-80 overflow-y-auto custom-scrollbar">
          ${itemsHtml}
        </div>
        <div class="emi-live-search-footer p-2.5 bg-obsidian-950/95 border-t border-white/10 flex items-center justify-between text-xs">
          <span class="text-slate-400 text-[10px] hidden sm:inline">Dùng phím <kbd class="px-1 py-0.5 rounded bg-white/10 text-white font-mono text-[9px]">↑</kbd> <kbd class="px-1 py-0.5 rounded bg-white/10 text-white font-mono text-[9px]">↓</kbd> để chọn</span>
          <a href="${view_all_url}" class="text-amber-400 hover:text-amber-300 font-bold text-xs flex items-center gap-1 ml-auto">
            <span>Xem tất cả <strong>${total}</strong> kết quả</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
          </a>
        </div>
      `;

      dropdownEl.classList.remove('hidden');
    }

    function fetchResults(keyword) {
      keyword = keyword.trim();
      if (keyword.length < 1) {
        closeDropdown();
        showSpinner(false);
        return;
      }

      // Kiểm tra cache
      if (searchCache.has(keyword.toLowerCase())) {
        renderDropdown(searchCache.get(keyword.toLowerCase()));
        showSpinner(false);
        return;
      }

      showSpinner(true);

      fetch('/tim-kiem-nhanh?q=' + encodeURIComponent(keyword), {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
        .then(res => res.json())
        .then(data => {
          showSpinner(false);
          if (data && data.success) {
            searchCache.set(keyword.toLowerCase(), data);
            // Chỉ render nếu input hiện tại vẫn chứa từ khóa này
            if (inputEl.value.trim().toLowerCase() === keyword.toLowerCase()) {
              renderDropdown(data);
            }
          }
        })
        .catch(err => {
          console.error('Lỗi tìm kiếm:', err);
          showSpinner(false);
        });
    }

    // Lắng nghe sự kiện gõ phím
    inputEl.addEventListener('input', function () {
      updateClearButton();
      const val = this.value;
      if (debounceTimer) clearTimeout(debounceTimer);

      if (val.trim().length === 0) {
        closeDropdown();
        showSpinner(false);
        return;
      }

      debounceTimer = setTimeout(() => {
        fetchResults(val);
      }, 180);
    });

    // Lắng nghe phím mũi tên và Enter để điều hướng
    inputEl.addEventListener('keydown', function (e) {
      if (dropdownEl.classList.contains('hidden') || currentResults.length === 0) {
        return;
      }

      const items = dropdownEl.querySelectorAll('.emi-live-search-item');
      if (!items || items.length === 0) return;

      if (e.key === 'ArrowDown') {
        e.preventDefault();
        selectedIndex++;
        if (selectedIndex >= items.length) selectedIndex = 0;
        updateItemSelection(items);
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        selectedIndex--;
        if (selectedIndex < 0) selectedIndex = items.length - 1;
        updateItemSelection(items);
      } else if (e.key === 'Enter') {
        if (selectedIndex >= 0 && selectedIndex < items.length) {
          e.preventDefault();
          items[selectedIndex].click();
        }
      } else if (e.key === 'Escape') {
        closeDropdown();
      }
    });

    function updateItemSelection(items) {
      items.forEach((it, idx) => {
        if (idx === selectedIndex) {
          it.classList.add('is-selected', 'bg-white/10');
          it.scrollIntoView({ block: 'nearest' });
        } else {
          it.classList.remove('is-selected', 'bg-white/10');
        }
      });
    }

    // Khi focus vào input nếu đã có chữ thì hiện lại kết quả
    inputEl.addEventListener('focus', function () {
      updateClearButton();
      if (this.value.trim().length >= 1) {
        fetchResults(this.value);
      }
    });

    // Nút Xóa từ khóa
    if (clearEl) {
      clearEl.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        inputEl.value = '';
        updateClearButton();
        closeDropdown();
        inputEl.focus();
      });
    }

    // Đóng dropdown khi click ra ngoài
    document.addEventListener('click', function (e) {
      if (!inputEl.contains(e.target) && !dropdownEl.contains(e.target)) {
        closeDropdown();
      }
    });

    // Đồng bộ giá trị input ban đầu nếu có trên URL
    updateClearButton();
  }

  // Khởi tạo khi DOM sẵn sàng
  document.addEventListener('DOMContentLoaded', function () {
    // 1. Header Desktop Search
    initSearchInstance({
      inputEl: document.getElementById('header-search-input'),
      dropdownEl: document.getElementById('header-search-dropdown'),
      iconEl: document.getElementById('header-search-icon'),
      spinnerEl: document.getElementById('header-search-spinner'),
      clearEl: document.getElementById('header-search-clear'),
      formEl: document.getElementById('header-search-form')
    });

    // 2. Mobile Search Drawer
    const mobileToggleBtn = document.getElementById('mobile-search-toggle-btn');
    const mobileSearchBar = document.getElementById('mobile-search-bar');
    const mobileSearchInput = document.getElementById('mobile-search-input');

    if (mobileToggleBtn && mobileSearchBar) {
      mobileToggleBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        mobileSearchBar.classList.toggle('hidden');
        if (!mobileSearchBar.classList.contains('hidden') && mobileSearchInput) {
          mobileSearchInput.focus();
        }
      });
    }

    initSearchInstance({
      inputEl: mobileSearchInput,
      dropdownEl: document.getElementById('mobile-search-dropdown'),
      iconEl: document.getElementById('mobile-search-icon'),
      spinnerEl: document.getElementById('mobile-search-spinner'),
      clearEl: document.getElementById('mobile-search-clear'),
      formEl: document.getElementById('mobile-search-form')
    });

    // 3. In-page search bar on /san-pham (nếu có)
    const inPageInput = document.getElementById('inpage-search-input');
    const inPageDropdown = document.getElementById('inpage-search-dropdown');
    if (inPageInput && inPageDropdown) {
      initSearchInstance({
        inputEl: inPageInput,
        dropdownEl: inPageDropdown,
        iconEl: document.getElementById('inpage-search-icon'),
        spinnerEl: document.getElementById('inpage-search-spinner'),
        clearEl: document.getElementById('inpage-search-clear'),
        formEl: document.getElementById('inpage-search-form')
      });
    }

    // 4. Đồng bộ giá trị tìm kiếm giữa Desktop và Mobile inputs
    const headerInput = document.getElementById('header-search-input');
    if (headerInput && mobileSearchInput) {
      headerInput.addEventListener('input', function () {
        mobileSearchInput.value = this.value;
      });
      mobileSearchInput.addEventListener('input', function () {
        headerInput.value = this.value;
      });
    }
  });

})();
