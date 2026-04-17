<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class ProjectComponentsController extends Controller
{
    public function showComponentA()
    {
        $componentA = Gallery::published()
            ->where('component', 'a')
            ->latest('published_at')
            ->get();

        return view('sitepages.component-a', [
            'componentA' => $componentA,
        ]);
    }

    public function showComponentB()
    {
        $componentB = Gallery::published()
            ->where('component', 'b')
            ->latest('published_at')
            ->get();

        return view('sitepages.component-b', [
            'componentB' => $componentB,
        ]);
    }

    public function showComponentC()
    {
        $componentC = Gallery::published()
            ->where('component', 'c')
            ->latest('published_at')
            ->get();

        return view('sitepages.component-c', [
            'componentC' => $componentC,
        ]);
    }

    public function showProjectGaps()
    {
        return view('sitepages.project-gaps');
    }

    public function index()
    {
        $componentA = Gallery::published()
            ->where('component', 'a')
            ->latest('published_at')
            ->get();

        $componentB = Gallery::published()
            ->where('component', 'b')
            ->latest('published_at')
            ->get();

        $componentC = Gallery::published()
            ->where('component', 'c')
            ->latest('published_at')
            ->get();

        return view('sitepages.project-components', [
            'componentA' => $componentA,
            'componentB' => $componentB,
            'componentC' => $componentC,
        ]);
    }
}
