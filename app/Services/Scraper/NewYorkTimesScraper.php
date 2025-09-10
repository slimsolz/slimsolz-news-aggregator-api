<?php

namespace App\Services\Scraper;

use App\Interfaces\NewsScraperInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NewYorkTimesScraper implements NewsScraperInterface
{
    public function fetchArticles(int $limit = 20): array
    {
        $apiKey = config('services.nyt.key');
        $response = Http::get('https://api.nytimes.com/svc/topstories/v2/world.json', [
            'api-key' => $apiKey
        ]);

        $data = $response->json();

        if (!isset($data['results'])) {
            return [];
        }

        return collect($data['results'])
            ->take($limit)
            ->map(fn($article) => [
                'title' => $article['title'],
                'slug' => Str::slug($article['title']) . '-' . rand(1000, 9999),
                'url' => $article['url'],
                'summary' => $article['abstract'] ?? null,
                'content' => $article['abstract'] ?? null,
                'source' => 'New York Times',
                'author' => $article['byline'] ?? null,
                'category' => $article['section'] ?? null,
                'language' => 'en',
                'published_at' => $article['published_date'] ?? now(),
                'scraped_at' => now(),
                'multimedia' => $article['multimedia'] ?? [],
            ])
            ->toArray();
    }
}
