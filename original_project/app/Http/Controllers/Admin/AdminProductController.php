<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where('ten', 'like', "%{$keyword}%")
                  ->orWhere('thuong_hieu', 'like', "%{$keyword}%");
        }

        if ($request->filled('danh_muc')) {
            $query->where('slug_danh_muc', $request->danh_muc);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten' => 'required|string|max:255',
            'danh_muc' => 'required|string',
            'thuong_hieu' => 'required|string',
            'gia' => 'required|numeric|min:0',
        ]);

        $slug = Str::slug($request->ten) . '-' . rand(100, 999);
        $slugDanhMuc = Str::slug($request->danh_muc);

        Product::create([
            'ten' => $request->ten,
            'slug' => $slug,
            'danh_muc' => $request->danh_muc,
            'slug_danh_muc' => $slugDanhMuc,
            'thuong_hieu' => $request->thuong_hieu,
            'gia' => $request->gia,
            'gia_cu' => $request->gia_cu,
            'nhan' => $request->nhan,
            'hinh_anh' => $request->hinh_anh ?: 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?q=80&w=600&auto=format&fit=crop',
            'mo_ta' => $request->mo_ta,
            'thong_so_ky_thuat' => [
                'Thương hiệu' => $request->thuong_hieu,
                'Đặc tính công thái học' => $request->dac_tinh_ergo ?: 'Cần đàn công thái học, giảm áp lực cổ tay',
                'Khối lượng' => $request->khoi_luong ?: '2.2 kg (Siêu nhẹ)',
                'Cần đàn' => $request->can_dan ?: 'EndurNeck™ / Asymmetric profile',
            ],
            'con_hang' => $request->has('con_hang'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Đã thêm nhạc cụ mới thành công!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'ten' => 'required|string|max:255',
            'danh_muc' => 'required|string',
            'thuong_hieu' => 'required|string',
            'gia' => 'required|numeric|min:0',
        ]);

        $product->update([
            'ten' => $request->ten,
            'danh_muc' => $request->danh_muc,
            'slug_danh_muc' => Str::slug($request->danh_muc),
            'thuong_hieu' => $request->thuong_hieu,
            'gia' => $request->gia,
            'gia_cu' => $request->gia_cu,
            'nhan' => $request->nhan,
            'hinh_anh' => $request->hinh_anh ?: $product->hinh_anh,
            'mo_ta' => $request->mo_ta,
            'con_hang' => $request->has('con_hang'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Đã cập nhật thông tin nhạc cụ!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm thành công!');
    }
}
