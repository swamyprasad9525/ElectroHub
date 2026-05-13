<?php

namespace Tests\Feature;

use Tests\TestCase;

class BasicFlowTest extends TestCase
{
    /**
     * Test that the homepage loads correctly.
     */
    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test that the products page loads correctly.
     */
    public function test_products_page_loads_successfully(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
    }
}
