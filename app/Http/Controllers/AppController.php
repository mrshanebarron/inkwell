<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;

class AppController extends Controller
{
    public function dashboard()
    {
        $totalArticles = Article::count();
        $published = Article::where('status', 'published')->count();
        $drafts = Article::where('status', 'draft')->count();
        $scheduled = Article::where('status', 'scheduled')->count();
        $generating = Article::where('status', 'generating')->count();
        $inReview = Article::where('status', 'review')->count();

        $totalWords = Article::sum('actual_word_count');
        $avgConfidence = Article::whereNotNull('ai_confidence')->avg('ai_confidence');

        $recentArticles = Article::with('user')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        $writers = User::withCount('articles')
            ->get()
            ->where('articles_count', '>', 0);

        $categoryBreakdown = Article::selectRaw('category, count(*) as count')
            ->whereNotNull('category')
            ->groupBy('category')
            ->pluck('count', 'category');

        return view('dashboard', compact(
            'totalArticles', 'published', 'drafts', 'scheduled', 'generating',
            'inReview', 'totalWords', 'avgConfidence', 'recentArticles', 'writers',
            'categoryBreakdown'
        ));
    }

    public function articles()
    {
        $articles = Article::with('user')
            ->orderByDesc('updated_at')
            ->get();

        return view('articles', compact('articles'));
    }

    public function article(Article $article)
    {
        $article->load('user');
        return view('article-detail', compact('article'));
    }

    public function create()
    {
        return view('create');
    }

    public function publish()
    {
        $articles = Article::with('user')
            ->whereIn('status', ['published', 'scheduled'])
            ->orderByDesc('published_at')
            ->get();

        $endpoints = [
            ['name' => 'Main Blog', 'url' => 'https://blog.example.com/api/posts', 'status' => 'connected'],
            ['name' => 'Medium', 'url' => 'https://api.medium.com/v1/publications', 'status' => 'connected'],
            ['name' => 'Dev.to', 'url' => 'https://dev.to/api/articles', 'status' => 'disconnected'],
            ['name' => 'WordPress', 'url' => 'https://wp.example.com/wp-json/wp/v2/posts', 'status' => 'connected'],
        ];

        return view('publish', compact('articles', 'endpoints'));
    }
}
