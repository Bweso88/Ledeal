<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class InsightController extends Controller
{
    public function index(): View
    {
        return view('insights.index', ['articles' => Article::published()->ordered()->paginate(9)]);
    }

    public function show(Article $article): View
    {
        abort_unless(Article::published()->whereKey($article->id)->exists(), 404);

        return view('insights.show', [
            'article' => $article,
            'others' => Article::published()->ordered()->whereKeyNot($article->id)->take(2)->get(),
        ]);
    }
}
