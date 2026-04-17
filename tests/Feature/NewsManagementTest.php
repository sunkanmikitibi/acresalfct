<?php

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public can view published news on index', function () {
    $news = News::create([
        'title' => 'Test FCT News',
        'slug' => 'test-fct-news',
        'category' => 'fct',
        'content' => 'Test content',
        'status' => 'published',
        'published_at' => now(),
    ]);

    $response = $this->get(route('fct-news'));

    $response->assertStatus(200);
    $response->assertSee('Test FCT News');
});

test('public cannot see draft news on index', function () {
    $news = News::create([
        'title' => 'Secret FCT News',
        'slug' => 'secret-fct-news',
        'category' => 'fct',
        'content' => 'Test content',
        'status' => 'draft',
    ]);

    $response = $this->get(route('fct-news'));

    $response->assertStatus(200);
    $response->assertDontSee('Secret FCT News');
});

test('public can view single published news', function () {
    $news = News::create([
        'title' => 'Test Single News',
        'slug' => 'test-single-news',
        'category' => 'fct',
        'content' => 'Full test content here',
        'status' => 'published',
        'published_at' => now(),
    ]);

    $response = $this->get(route('news.show', ['category' => 'fct', 'slug' => 'test-single-news']));

    $response->assertStatus(200);
    $response->assertSee('Full test content here');
});

test('public gets 404 for draft single news', function () {
    $news = News::create([
        'title' => 'Draft Single News',
        'slug' => 'draft-single-news',
        'category' => 'fct',
        'content' => 'Draft test content here',
        'status' => 'draft',
    ]);

    $response = $this->get(route('news.show', ['category' => 'fct', 'slug' => 'draft-single-news']));

    $response->assertStatus(404);
});

test('authenticated user can view admin news index', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('admin.news.index'));

    $response->assertStatus(200);
});

test('guest cannot view admin news index', function () {
    $response = $this->get(route('admin.news.index'));

    $response->assertRedirect('/login');
});
