<?php

namespace App\Services\Scraper;

use App\Interfaces\NewsScraperInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NewsApiScraper implements NewsScraperInterface
{
    public function fetchArticles(int $limit = 20): array
    {
        $apiKey = config('services.newsapi.key');

        $response = Http::get('https://newsapi.org/v2/top-headlines', [
            'apiKey' => $apiKey,
            'pageSize' => $limit,
            'country' => 'us'
        ]);

        $data = $response->json();
        if (!isset($data['articles'])) {
            return [];
        }

        return collect($data['articles'])
            ->take($limit)
            ->map(fn($article) => [
                'title' => $article['title'],
                'slug' => Str::slug($article['title']) . '-' . rand(1000, 9999),
                'url' => $article['url'],
                'summary' => $article['description'] ?? null,
                'content' => $article['content'] ?? null,
                'source' => $article['source']['name'] ?? 'NewsAPI',
                'author' => $article['author'] ?? null,
                'category' => $article['category'] ?? null,
                'language' => $article['language'] ?? 'en',
                'published_at' => $article['publishedAt'] ?? now(),
                'scraped_at' => now(),
                'multimedia' => $article['urlToImage'] ? [
                    [
                        'url' => $article['urlToImage'],
                        'format' => 'main',
                        'caption' => '',
                        'type' => 'image'
                    ]
                ] : [],
            ])
            ->toArray();
    }
}
