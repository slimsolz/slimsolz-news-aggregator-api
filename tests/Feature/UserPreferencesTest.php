<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserPreferencesTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpFaker();
    }

    public function test_guest_cannot_set_preferences()
    {
        $preferences = [
            'preferred_sources' => [$this->faker->company, $this->faker->company],
            'preferred_categories' => [$this->faker->word, $this->faker->word],
            'preferred_authors' => [$this->faker->name, $this->faker->name],
            'preferred_language' => $this->faker->languageCode,
        ];

        $response = $this->putJson('/api/users/preferences', $preferences);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }

    public function test_user_can_set_preferences()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $preferences = [
            'preferred_sources' => [$this->faker->company, $this->faker->company],
            'preferred_categories' => [$this->faker->word, $this->faker->word],
            'preferred_authors' => [$this->faker->name, $this->faker->name],
            'preferred_language' => $this->faker->languageCode,
        ];

        $response = $this->withToken($token)
            ->putJson('/api/users/preferences', $preferences);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Preferences updated successfully',
                'data' => $preferences,
            ]);
    }

    public function test_user_can_get_preferences()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $preferences = [
            'preferred_sources' => [$this->faker->company],
            'preferred_categories' => [$this->faker->word],
            'preferred_authors' => [$this->faker->name],
            'preferred_language' => $this->faker->languageCode,
        ];

        $this->withToken($token)->putJson('/api/users/preferences', $preferences);

        $response = $this->withToken($token)
            ->getJson('/api/users/preferences');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => $preferences,
            ]);
    }

    public function test_guest_cannot_get_preferences()
    {
        $response = $this->getJson('/api/users/preferences');

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
