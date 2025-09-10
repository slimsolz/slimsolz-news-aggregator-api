<?php

namespace App\Services\Scraper;

use App\Interfaces\NewsScraperInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GuardianScraper implements NewsScraperInterface
{
    public function fetchArticles(int $limit = 20): array
    {
        $apiKey = config('services.guardian.key');
        $response = Http::get('https://content.guardianapis.com/search', [
            'api-key' => $apiKey,
            'page-size' => $limit,
        ]);

        $data = $response->json();

        if (!isset($data['response']['results'])) {
            return [];
        }

        return collect($data['response']['results'])
            ->map(fn($article) => [
                'title' => $article['webTitle'],
                'slug' => Str::slug($article['webTitle']) . '-' . rand(1000, 9999),
                'url' => $article['webUrl'],
                'summary' => $article['fields']['headline'] ?? null,
                'content' => $article['fields']['body'] ?? null,
                'source' => 'The Guardian',
                'author' => $article['fields']['byline'] ?? null,
                'category' => $article['sectionName'] ?? null,
                'language' => 'en',
                'published_at' => $article['webPublicationDate'] ?? now(),
                'scraped_at' => now(),
                'multimedia' => isset($article['fields']['thumbnail'])
                    ? [['url' => $article['fields']['thumbnail']]]
                    : [],
            ])
            ->toArray();
    }
}
