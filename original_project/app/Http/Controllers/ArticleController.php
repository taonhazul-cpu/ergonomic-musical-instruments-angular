<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\ArticleCategory;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('trang_thai', 'hien');
        
        if ($request->filled('chuyen_muc')) {
            $cat = ArticleCategory::where('slug', $request->chuyen_muc)->first();
            if ($cat) {
                $query->where('id_danh_muc', $cat->id);
            }
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function($q) use ($keyword) {
                $q->where('tieu_de', 'like', "%{$keyword}%")
                  ->orWhere('mo_ta_ngan', 'like', "%{$keyword}%");
            });
        }

        $articles = $query->latest()->paginate(9)->withQueryString();
        $categories = ArticleCategory::all();
        $featuredArticle = Article::where('trang_thai', 'hien')->where('is_featured', 1)->first() 
            ?? Article::where('trang_thai', 'hien')->latest()->first();

        return view('bai-viet', compact('articles', 'categories', 'featuredArticle'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->first();
        if (!$article) {
            if (is_numeric($slug)) {
                $article = Article::find($slug);
            }
            if (!$article) {
                abort(404, 'Bài viết không tồn tại');
            }
        }
        
        $relatedArticles = Article::where('id', '!=', $article->id)
            ->where('trang_thai', 'hien')
            ->limit(3)
            ->get();

        return view('chi-tiet-bai-viet', compact('article', 'relatedArticles'));
    }
}
