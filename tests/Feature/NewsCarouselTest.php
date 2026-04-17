<?php

use Tests\TestCase;

it('renders the news carousel on the homepage', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('news-carousel');
});
