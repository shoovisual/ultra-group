<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('news.index', [
            'articles' => Article::published()->latestPublished()->get(),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->is_published && $article->published_at && $article->published_at->lte(now()->endOfDay()), 404);

        return view('news.show', [
            'article' => $article,
            'related' => Article::published()->latestPublished()->whereKeyNot($article->id)->limit(2)->get(),
        ]);
    }
}
