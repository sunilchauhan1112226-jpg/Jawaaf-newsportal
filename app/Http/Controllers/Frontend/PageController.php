<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Advertise;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $articles = Article::with('author', 'categories')->latest()->get();
        $categories = Category::with('articles')->get();
        return view('welcome', compact('articles', 'categories'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $results = Article::where('title', 'like', '%' . $query . '%')
            ->orWhere('content', 'like', '%' . $query . '%')
            ->get();
        $advertises = Advertise::all();

        return view('search-result', compact('results', 'advertises', 'query'));
    }

    // Accepts category slug context and the specific article slug
    public function show($category, $slug)
    {
        $advertises = Advertise::all();

        // Verifies the article exists and matches the provided slug
        $article = Article::where('slug', $slug)->firstOrFail();

        return view('article-show', compact('article', 'advertises'));
    }

    // FIXED: Only requires the specific category slug now
    public function category($slug)
    {
        $advertises = Advertise::all();
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = $category->articles()->latest()->get();

        return view('articles-categories', compact('category', 'articles', 'advertises'));
    }
}
