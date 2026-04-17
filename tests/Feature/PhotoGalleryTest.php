<?php

use App\Models\Gallery;

test('photo gallery page displays published galleries', function () {
    $galleries = Gallery::factory(5)->published()->create();
    $draftGallery = Gallery::factory()->create(['status' => 'draft']);

    $response = $this->get(route('photo-gallery'));

    $response->assertStatus(200);
    $response->assertViewHas('galleries');

    foreach ($galleries as $gallery) {
        $response->assertSeeText($gallery->title);
    }

    $response->assertDontSeeText($draftGallery->title);
});

test('photo gallery page handles empty galleries', function () {
    Gallery::truncate();

    $response = $this->get(route('photo-gallery'));

    $response->assertStatus(200);
    $response->assertSeeText('No photo galleries available');
});

test('photo gallery shows gallery descriptions', function () {
    $gallery = Gallery::factory()->published()->create([
        'title' => 'Test Gallery',
        'description' => 'This is a test description for the gallery',
    ]);

    $response = $this->get(route('photo-gallery'));

    $response->assertStatus(200);
    $response->assertSeeText('Test Gallery');
    $response->assertSeeText('This is a test description');
});

test('photo gallery paginates results', function () {
    Gallery::factory(15)->published()->create();

    $response = $this->get(route('photo-gallery'));

    $response->assertStatus(200);
    $response->assertViewHas('galleries');
    expect($response->viewData('galleries')->count())->toBeLessThanOrEqual(12);
});
test('photo gallery show page displays gallery and its images', function () {
    $gallery = Gallery::factory()->published()->create();
    $image = $gallery->images()->create(['image_path' => 'galleries/test.jpg']);

    $response = $this->get(route('photo-gallery.show', $gallery));

    $response->assertStatus(200);
    $response->assertSee($gallery->title);
    $response->assertSee(Storage::url($image->image_path));
});
