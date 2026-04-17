<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PhotoGalleryController;
use App\Http\Controllers\ProjectComponentsController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/cache-clear', function () {
    Artisan::call('optimize:clear');

    return redirect()->back()->with('success', 'Cache cleared successfully!');
});

Route::get('/storage-link', function () {
    Artisan::call('storage:link');

    return redirect()->back()->with('success', 'Storage linked successfully!');
});

// Route::view('/', 'welcome')->name('home');
Route::get('/', [SiteController::class, 'index'])->name('home');
Route::post('newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Who we are
Route::view('acresal-overview', 'sitepages.acresal-overview')->name('acresal-overview');
Route::get('acresal-team', [SiteController::class, 'team'])->name('acresal-team');
Route::get('team/{teamMember}', [SiteController::class, 'teamleader'])->name('team.show');
Route::view('fct-overview', 'sitepages.fct-overview')->name('fct-overview');

// What we do
Route::view('proposed-activities', 'sitepages.proposed-activities')->name('proposed-activities');
Route::view('acresal-mis', 'sitepages.acresal-mis')->name('acresal-mis');
Route::view('faqs', 'sitepages.faqs')->name('faqs');

// Contact
Route::get('contact', [SiteController::class, 'contact'])->name('contact');
Route::post('contact', [SiteController::class, 'submitContactForm'])->name('contact.submit');

// Where we work
Route::view('where-we-work', 'sitepages.where-we-work')->name('where-we-work');
Route::get('location/{location}', [SiteController::class, 'location'])->name('location');

// Media Center
Route::get('photo-gallery', [PhotoGalleryController::class, 'index'])->name('photo-gallery');
Route::get('photo-gallery/{gallery}', [PhotoGalleryController::class, 'show'])->name('photo-gallery.show');
Route::view('video-gallery', 'sitepages.video-gallery')->name('video-gallery');

// Project Development
Route::view('project-development', 'sitepages.projectdev')->name('project-development');
// Project Interventions

Route::view('project-interventions', 'sitepages.project-interventions')->name('project-interventions');
Route::get('project-components', [ProjectComponentsController::class, 'index'])->name('project-components');
Route::get('component-a', [ProjectComponentsController::class, 'showComponentA'])->name('component-a');
Route::get('component-b', [ProjectComponentsController::class, 'showComponentB'])->name('component-b');
Route::get('component-c', [ProjectComponentsController::class, 'showComponentC'])->name('component-c');
Route::get('project-gaps', [ProjectComponentsController::class, 'showProjectGaps'])->name('project-gaps');

// News
Route::get('fct-news', [NewsController::class, 'index'])->name('fct-news')->defaults('category', 'fct');
Route::get('fpmu-news', [NewsController::class, 'index'])->name('fpmu-news')->defaults('category', 'fpmu');
Route::get('state-news', [NewsController::class, 'index'])->name('state-news')->defaults('category', 'state');
Route::get('news/{category}/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('admin/news', 'admin-news-index')->name('admin.news.index');
    Route::livewire('admin/news/create', 'admin-news-create')->name('admin.news.create');
    Route::livewire('admin/news/{news}/edit', 'admin-news-edit')->name('admin.news.edit');

    // Newsletter Routes
    Route::livewire('admin/newsletter/subscribers', 'admin.newsletter.subscribers')->name('admin.newsletter.subscribers');
    Route::livewire('admin/newsletter', 'admin.newsletter.index')->name('admin.newsletter.index');
    Route::livewire('admin/newsletter/create', 'admin.newsletter.create')->name('admin.newsletter.create');
    Route::livewire('admin/newsletter/{newsletter}/edit', 'admin.newsletter.edit')->name('admin.newsletter.edit');

    // Team Routes
    Route::livewire('admin/team', 'admin.team.index')->name('admin.team.index');
    Route::livewire('admin/team/create', 'admin.team.create')->name('admin.team.create');
    Route::livewire('admin/team/{member}/edit', 'admin.team.edit')->name('admin.team.edit');

    // Gallery Routes
    Route::livewire('admin/gallery', 'admin-gallery-index')->name('admin.gallery.index');
    Route::livewire('admin/gallery/create', 'admin-gallery-create')->name('admin.gallery.create');
    Route::livewire('admin/gallery/{gallery}', 'admin-gallery-show')->name('admin.gallery.show');
    Route::livewire('admin/gallery/{gallery}/edit', 'admin-gallery-edit')->name('admin.gallery.edit');
});

require __DIR__.'/settings.php';
