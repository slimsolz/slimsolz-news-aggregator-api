<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition()
    {
        $title = $this->faker->sentence;
        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 9999),
            'url' => $this->faker->unique()->url,
            'summary' => $this->faker->paragraph,
            'content' => $this->faker->text(1000),
            'source' => $this->faker->company,
            'author' => $this->faker->name,
            'category' => $this->faker->word,
            'language' => $this->faker->languageCode,
            'published_at' => now(),
            'scraped_at' => now(),
            'meta' => null,
        ];
    }
}
