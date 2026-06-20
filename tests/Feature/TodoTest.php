<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_todo()
    {
        $response = $this->post('/todos', [
            'title' => 'Test todo',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('todos', ['title' => 'Test todo']);
    }
}
