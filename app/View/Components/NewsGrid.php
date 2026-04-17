<?php

namespace App\View\Components;

use App\Models\News;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NewsGrid extends Component
{
    public $news;

    public $otherNews;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
        $this->news = News::published()->latest()->take(3)->get();
        // dd($this->news);
        $this->otherNews = $this->news;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.news-grid');
    }
}
