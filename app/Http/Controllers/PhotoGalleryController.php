<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class PhotoGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::published()
            ->latest('published_at')
            ->paginate(12);

        return view('sitepages.photo-gallery', [
            'galleries' => $galleries,
            'pageTitle' => 'Photo Gallery',
        ]);
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('images');

        return view('sitepages.photo-gallery-show', [
            'gallery' => $gallery,
            'pageTitle' => $gallery->title,
        ]);
    }
}
