<?php

use App\Models\Gallery;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('admin can view gallery index', function () {
    $response = $this->actingAs($this->user)->get(route('admin.gallery.index'));

    $response->assertStatus(200);
    $response->assertSeeLivewire('admin-gallery-index');
});

test('admin can view create gallery form', function () {
    $response = $this->actingAs($this->user)->get(route('admin.gallery.create'));

    $response->assertStatus(200);
    $response->assertSeeLivewire('admin-gallery-create');
});

test('admin can create gallery', function () {
    $response = Livewire::actingAs($this->user)->test('admin-gallery-create')
        ->set('title', 'Test Gallery')
        ->set('description', 'Test Description')
        ->set('status', 'published')
        ->call('save');

    $response->assertRedirect(route('admin.gallery.index'));
    $this->assertDatabaseHas('galleries', [
        'title' => 'Test Gallery',
        'description' => 'Test Description',
        'status' => 'published',
    ]);
});

test('admin can view edit gallery form', function () {
    $gallery = Gallery::factory()->create();

    $response = $this->actingAs($this->user)->get(route('admin.gallery.edit', $gallery));

    $response->assertStatus(200);
    $response->assertSeeLivewire('admin-gallery-edit');
});

test('admin can update gallery', function () {
    $gallery = Gallery::factory()->create();

    $response = Livewire::actingAs($this->user)->test('admin-gallery-edit', ['gallery' => $gallery])
        ->set('title', 'Updated Title')
        ->set('description', 'Updated Description')
        ->set('status', 'draft')
        ->call('save');

    $response->assertRedirect(route('admin.gallery.index'));
    $gallery->refresh();
    expect($gallery->title)->toBe('Updated Title');
    expect($gallery->description)->toBe('Updated Description');
    expect($gallery->status)->toBe('draft');
});

test('admin can delete gallery', function () {
    $gallery = Gallery::factory()->create();

    $response = Livewire::actingAs($this->user)->test('admin-gallery-index')
        ->call('deleteGallery', $gallery);

    $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
});

test('guest cannot access gallery admin', function () {
    $this->get(route('admin.gallery.index'))
        ->assertRedirect(route('login'));
});

test('gallery requires valid title', function () {
    $response = Livewire::actingAs($this->user)->test('admin-gallery-create')
        ->set('title', '')
        ->call('save');

    $response->assertHasErrors(['title']);
});

test('gallery requires at least 3 characters for title', function () {
    $response = Livewire::actingAs($this->user)->test('admin-gallery-create')
        ->set('title', 'ab')
        ->call('save');

    $response->assertHasErrors(['title']);
});
test('admin can view gallery show page', function () {
    $gallery = Gallery::factory()->create();

    $response = $this->actingAs($this->user)->get(route('admin.gallery.show', $gallery));

    $response->assertStatus(200);
    $response->assertSeeLivewire('admin-gallery-show');
    $response->assertSee($gallery->title);
});

test('admin can delete images from edit page', function () {
    $gallery = Gallery::factory()->create();
    $image = $gallery->images()->create(['image_path' => 'galleries/test.jpg']);

    $response = Livewire::actingAs($this->user)->test('admin-gallery-edit', ['gallery' => $gallery])
        ->call('deleteImage', $image->id);

    $this->assertDatabaseMissing('gallery_images', ['id' => $image->id]);
});
