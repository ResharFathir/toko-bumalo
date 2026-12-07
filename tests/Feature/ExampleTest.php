<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_return_successful_responses(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/products')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
    }

    public function test_accessories_redirects_to_products_catalog(): void
    {
        $this->get('/accessories')->assertRedirect('/products');
    }
}
