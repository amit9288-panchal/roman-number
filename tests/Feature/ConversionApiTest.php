<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConversionApiTest extends TestCase
{
    use RefreshDatabase;

    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->token = env('API_TOKEN', 'fallback-token');
    }

    public function test_successful_conversion(): void
    {
        $response = $this->postJson('/api/v1/convert', [
            'integer' => 123
        ], [
            'X-Auth-Token' => $this->token
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'errorCode' => null,
            'message' => 'Converted successfully',
            'data' => [
                'integer' => 123,
                'roman' => 'CXXIII'
            ]
        ]);
    }

    public function test_conversion_fails_for_zero(): void
    {
        $response = $this->postJson('/api/v1/convert', [
            'integer' => 0
        ], [
            'X-Auth-Token' => $this->token
        ]);

        $response->assertStatus(422); // or 400 depending on your validation
    }

    public function test_conversion_fails_for_above_3999(): void
    {
        $response = $this->postJson('/api/v1/convert', [
            'integer' => 4000
        ], [
            'X-Auth-Token' => $this->token
        ]);

        $response->assertStatus(422);
    }

    public function test_conversion_requires_auth_token(): void
    {
        $response = $this->postJson('/api/v1/convert', [
            'integer' => 123
        ]);

        $response->assertStatus(401); // assuming middleware enforces token
    }

    public function test_conversion_requires_integer(): void
    {
        $response = $this->postJson('/api/v1/convert', [], [
            'X-Auth-Token' => $this->token
        ]);

        $response->assertStatus(422);
    }
}
