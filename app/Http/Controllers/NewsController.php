<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request, $category)
    {
        $newsItems = News::published()
            ->where('category', $category)
            ->latest()
            ->paginate(12);

        $titles = [
            'fct' => 'FCT News',
            'fpmu' => 'FPMU News',
            'state' => 'State News',
        ];
        $pageTitle = $titles[$category] ?? 'News';

        return view('sitepages.news', compact('newsItems', 'pageTitle', 'category'));
    }

    public function show($category, $slug)
    {
        $news = News::published()
            ->where('category', $category)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('sitepages.news-show', compact('news'));
    }
}
