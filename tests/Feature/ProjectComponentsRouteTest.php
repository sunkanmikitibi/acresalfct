<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('project component routes are accessible', function (string $route) {
    $response = $this->get(route($route));

    $response->assertOk();
})->with([
    'project-components',
    'component-a',
    'component-b',
    'component-c',
    'project-gaps',
]);
