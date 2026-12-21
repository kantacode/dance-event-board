<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * トップページ（/）はイベント一覧に移動する
     */
    public function test_the_top_page_redirects_to_events(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/events');
    }
}
