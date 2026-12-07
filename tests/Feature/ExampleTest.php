<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_respond(): void
    {
        foreach (['/', '/actualites', '/galerie', '/a-propos', '/contact'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
