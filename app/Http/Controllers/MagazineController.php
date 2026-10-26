<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class MagazineController extends Controller
{
    public function index(Request $request)
    {
        $topics = Article::published()->distinct()->orderBy('topic')->pluck('topic');
        $topic = $topics->contains($request->query('topic')) ? $request->query('topic') : null;

        $articles = Article::published()
            ->when($topic, fn ($q) => $q->where('topic', $topic))
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->get();

        return view('magazine.index', compact('articles', 'topics', 'topic'));
    }

    public function show(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        $more = Article::published()
            ->where('id', '!=', $article->id)
            ->orderByRaw('topic = ? desc', [$article->topic])
            ->orderByDesc('published_at')
            ->take(3)->get();

        return view('magazine.show', compact('article', 'more'));
    }
}
