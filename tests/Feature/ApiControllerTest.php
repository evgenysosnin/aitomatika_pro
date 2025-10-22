<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\PostAfterOpenai;
use App\Models\PostForProduction;
use App\Models\User;
use Carbon\Carbon;

class ApiControllerTest extends TestCase
{
    /**
     * Test UUID generation endpoint returns valid UUID
     */
    public function test_generate_immediate_posting_uuid_returns_valid_uuid(): void
    {
        $response = $this->get('/api/generate-immediate-posting-uuid');

        $response->assertStatus(200);
        $response->assertJsonStructure(['uuid']);
        
        $data = $response->json();
        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $data['uuid']);
    }

    /**
     * Test UUID generation endpoint returns unique UUIDs
     */
    public function test_generate_immediate_posting_uuid_returns_unique_uuids(): void
    {
        $response1 = $this->get('/api/generate-immediate-posting-uuid');
        $response2 = $this->get('/api/generate-immediate-posting-uuid');

        $response1->assertStatus(200);
        $response2->assertStatus(200);

        $uuid1 = $response1->json()['uuid'];
        $uuid2 = $response2->json()['uuid'];

        $this->assertNotEquals($uuid1, $uuid2);
    }

    /**
     * Test immediate posting endpoint with non-existent UUID
     */
    public function test_immediate_posting_with_non_existent_uuid(): void
    {
        $uuid = '550e8400-e29b-41d4-a716-446655440000';
        
        $response = $this->get("/api/immediate-posting/{$uuid}");

        $response->assertStatus(404);
        $response->assertJson([
            'error' => 'Post not found',
            'message' => 'No post found with the provided UUID'
        ]);
    }
}
