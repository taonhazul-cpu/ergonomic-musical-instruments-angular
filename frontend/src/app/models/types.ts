export interface Product {
  _id?: string;
  id: number;
  slug: string;
  ten: string;
  danh_muc?: string;
  slug_danh_muc?: string;
  thuong_hieu?: string;
  gia: number;
  gia_cu?: number;
  giam_gia?: string;
  nhan?: string;
  danh_gia?: number;
  luot_danh_gia?: number;
  hinh_anh?: string;
  mo_ta?: string;
  thong_so_ky_thuat?: Record<string, string>;
  phan_khuc_gia?: string;
  diem_emi?: number;
  loi_ich_co_xuong_khop?: string;
  trieu_chung_phu_hop?: string[];
  kich_co_tay_de_xuat?: string;
  thong_so_cong_thai_hoc?: Record<string, string>;
  con_hang?: number;
  formatted_gia?: string;
  formatted_gia_cu?: string;
}

export interface Category {
  id: string;
  ten: string;
  bieu_tuong?: string;
  slug?: string;
  mo_ta?: string;
}

export interface Brand {
  id: number;
  ten: string;
  slug: string;
  logo?: string;
  mo_ta?: string;
}

export interface Banner {
  id: number;
  url: string;
  link?: string;
  vi_tri?: string;
  thu_tu_hien_thi?: number;
}

export interface CartItem {
  id: number;
  slug: string;
  ten: string;
  gia: number;
  hinh_anh?: string;
  so_luong: number;
  thuong_hieu?: string;
  diem_emi?: number;
}

export interface OrderItem {
  id_san_pham?: number;
  product_slug?: string;
  product_name?: string;
  product_image?: string;
  gia: number;
  so_luong: number;
}

export interface Order {
  _id?: string;
  ma_don_hang: string;
  trang_thai: string;
  thoi_diem_dat_hang?: string;
  phuong_thuc_thanh_toan: string;
  trang_thai_thanh_toan: string;
  thoi_diem_thanh_toan?: string;
  so_tien_thanh_toan?: number;
  tien_dat_coc?: number;
  tien_con_lai?: number;
  ma_giao_dich?: string;
  ten_nguoi_nhan: string;
  dien_thoai_nguoi_nhan: string;
  dia_chi_nguoi_nhan: string;
  phi_giao_hang?: number;
  ma_giam_gia?: string;
  tong_tien_cuoi_cung: number;
  ma_kiem_dinh?: string;
  ghi_chu?: string;
  ly_do_huy?: string;
  thoi_diem_huy?: string;
  tai_khoan_hoan_tien?: string;
  createdAt?: string;
  updatedAt?: string;
  items?: OrderItem[];
  formatted_total?: string;
  formatted_deposit?: string;
  formatted_remaining?: string;
}

export interface Inspection {
  ma_kiem_dinh: string;
  id_don_hang?: number;
  id_san_pham?: number;
  ky_thuat_vien?: string;
  ngay_kiem_dinh?: string;
  ket_qua_kiem_dinh?: Record<string, string>;
  action_phim_1?: string;
  action_phim_12?: string;
  relief?: string;
  trang_thai?: string;
  ghi_chu?: string;
  product?: {
    id: number;
    ten: string;
    slug: string;
    hinh_anh: string;
    thuong_hieu: string;
  };
}
