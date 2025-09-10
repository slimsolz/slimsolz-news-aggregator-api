<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_guest_can_fetch_all_articles()
    {
        Article::factory()->count(5)->create();

        $response = $this->getJson('/api/articles');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'data' => [
                        '*' => ['id', 'title', 'slug', 'url', 'source', 'language']
                    ],
                    'current_page',
                    'last_page',
                    'per_page',
                ]
            ]);
    }

    public function test_authenticated_user_can_fetch_all_articles()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        Article::factory()->count(3)->create();

        $response = $this->withToken($token)
            ->getJson('/api/articles');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);
    }

    public function test_guest_can_view_a_single_article()
    {
        $article = Article::factory()->create();

        $response = $this->getJson("/api/articles/{$article->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $article->id,
                    'title' => $article->title,
                ]
            ]);
    }

    public function test_it_returns_404_if_article_not_found()
    {
        $response = $this->getJson('/api/articles/999');

        $response->assertStatus(404);
    }
}
