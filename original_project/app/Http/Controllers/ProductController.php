<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Banner;
use App\Models\Article;

class ProductController extends Controller
{
    public function index()
    {
        $banners = Banner::where('trang_thai', 1)->orderBy('thu_tu_hien_thi')->get();
        $categories = Category::all();

        // 3 Tiers for the Product Value Ladder
        $entryProducts = Product::where('phan_khuc_gia', 'entry')->where('con_hang', true)->take(8)->get();
        $midProducts = Product::where('phan_khuc_gia', 'mid')->where('con_hang', true)->take(8)->get();
        $flagshipProducts = Product::where('phan_khuc_gia', 'flagship')->where('con_hang', true)->take(8)->get();

        // Top rated EMI products (> 97 score)
        $topEmiProducts = Product::where('diem_emi', '>=', 97)->where('con_hang', true)->take(6)->get();

        // Latest articles
        $latestArticles = Article::where('trang_thai', 'hien')->latest()->limit(3)->get();

        // Top sản phẩm nổi bật & giảm giá sâu nhất cho popup quảng cáo trang chủ
        $featuredDeals = Product::where('con_hang', true)
            ->where(function($q) {
                $q->where('giam_gia', '>', 0)
                  ->orWhereNotNull('gia_cu');
            })
            ->orderByDesc('giam_gia')
            ->take(3)
            ->get();

        return view('index', compact(
            'banners',
            'categories',
            'entryProducts',
            'midProducts',
            'flagshipProducts',
            'topEmiProducts',
            'latestArticles',
            'featuredDeals'
        ));
    }

    public function sanpham(Request $request)
    {
        $query = Product::query()->where('con_hang', true);

        // 1. Lọc theo danh mục
        if ($request->filled('danh_muc')) {
            $query->where('slug_danh_muc', $request->danh_muc);
        }

        // 2. Lọc theo thương hiệu
        if ($request->filled('thuong_hieu')) {
            $query->where('thuong_hieu', $request->thuong_hieu);
        }

        // 3. Lọc theo phân khúc giá (3-tier funnel)
        if ($request->filled('tier')) {
            $query->where('phan_khuc_gia', $request->tier);
        }

        // 4. Lọc theo triệu chứng thể trạng (Ergonomic Fit Finder)
        if ($request->filled('trieu_chung')) {
            $symptom = $request->trieu_chung;
            $query->whereJsonContains('trieu_chung_phu_hop', $symptom);
        }

        // 5. Lọc theo kích cỡ bàn tay (Hand size)
        if ($request->filled('size_tay') && $request->size_tay !== 'All') {
            $size = $request->size_tay;
            $query->where(function($q) use ($size) {
                $q->where('kich_co_tay_de_xuat', 'like', "%{$size}%")
                  ->orWhere('kich_co_tay_de_xuat', 'All');
            });
        }

        // 6. Lọc theo điểm công thái học EMI Score (vd: >= 95)
        if ($request->filled('emi_min')) {
            $query->where('diem_emi', '>=', (int)$request->emi_min);
        }

        // 7. Tìm kiếm theo từ khóa
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function($q) use ($keyword) {
                $q->where('ten', 'like', "%{$keyword}%")
                  ->orWhere('mo_ta', 'like', "%{$keyword}%")
                  ->orWhere('thuong_hieu', 'like', "%{$keyword}%")
                  ->orWhere('loi_ich_co_xuong_khop', 'like', "%{$keyword}%");
            });
        }

        // 8. Lọc theo khoảng giá
        if ($request->filled('gia_min')) {
            $query->where('gia', '>=', (float)$request->gia_min);
        }
        if ($request->filled('gia_max')) {
            $query->where('gia', '<=', (float)$request->gia_max);
        }

        // 9. Sắp xếp
        if ($request->get('sort') === 'gia_asc') {
            $query->orderBy('gia', 'asc');
        } elseif ($request->get('sort') === 'gia_desc') {
            $query->orderBy('gia', 'desc');
        } elseif ($request->get('sort') === 'emi_desc') {
            $query->orderBy('diem_emi', 'desc');
        } elseif ($request->get('sort') === 'danh_gia') {
            $query->orderBy('danh_gia', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();
        $brands = Brand::all();

        return view('san-pham', compact('products', 'categories', 'brands'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('slug_danh_muc', $product->slug_danh_muc)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('chi-tiet-san-pham', compact('product', 'relatedProducts'));
    }

    /**
     * API Tìm kiếm nhanh sản phẩm (Live Autocomplete Search)
     */
    public function liveSearch(Request $request)
    {
        $keyword = trim($request->input('q', ''));
        if (mb_strlen($keyword) < 1) {
            return response()->json([
                'success' => true,
                'keyword' => '',
                'total' => 0,
                'results' => []
            ]);
        }

        $baseQuery = Product::where('con_hang', true)
            ->where(function($q) use ($keyword) {
                $q->where('ten', 'like', "%{$keyword}%")
                  ->orWhere('thuong_hieu', 'like', "%{$keyword}%")
                  ->orWhere('danh_muc', 'like', "%{$keyword}%")
                  ->orWhere('mo_ta', 'like', "%{$keyword}%")
                  ->orWhere('loi_ich_co_xuong_khop', 'like', "%{$keyword}%");
            });

        $total = (clone $baseQuery)->count();

        // Ưu tiên sản phẩm có tên bắt đầu bằng từ khóa hoặc thương hiệu khớp
        $products = $baseQuery
            ->orderByRaw("CASE 
                WHEN ten LIKE ? THEN 1
                WHEN ten LIKE ? THEN 2
                WHEN thuong_hieu LIKE ? THEN 3
                ELSE 4 
            END", ["{$keyword}%", "%{$keyword}%", "%{$keyword}%"])
            ->take(6)
            ->get();

        $results = $products->map(function($item) {
            return [
                'id' => $item->id,
                'ten' => $item->ten,
                'slug' => $item->slug,
                'url' => route('products.show', $item->slug),
                'hinh_anh' => $item->hinh_anh ? asset($item->hinh_anh) : 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?q=80&w=300',
                'gia' => $item->gia,
                'gia_formatted' => number_format($item->gia, 0, ',', '.') . ' ₫',
                'gia_cu_formatted' => $item->gia_cu ? number_format($item->gia_cu, 0, ',', '.') . ' ₫' : null,
                'giam_gia' => $item->giam_gia,
                'thuong_hieu' => $item->thuong_hieu,
                'danh_muc' => $item->danh_muc,
                'diem_emi' => $item->diem_emi,
                'tier_label' => $item->tier_label,
                'loi_ich' => $item->loi_ich_co_xuong_khop,
            ];
        });

        return response()->json([
            'success' => true,
            'keyword' => $keyword,
            'total' => $total,
            'view_all_url' => route('products.index', ['q' => $keyword]),
            'results' => $results,
        ]);
    }
}
