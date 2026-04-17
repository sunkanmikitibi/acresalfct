<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\News;

class NewsCarousel extends Component
{
    public array $slides = [];

    public function mount(): void
    {
        $news = News::published()
            ->orderByDesc('published_at')
            ->take(5)
            ->get()
            ->map(function (News $n) {
                return [
                    'title' => $n->title,
                    'slug' => $n->slug,
                    'excerpt' => $n->excerpt,
                    'image' => $n->image_path ? asset('storage/' . $n->image_path) : null,
                    'published_at' => $n->published_at ? $n->published_at->toDateString() : null,
                ];
            });

        $this->slides = $news->toArray();
    }

    public function render()
    {
        return view('livewire.news-carousel');
    }
}
