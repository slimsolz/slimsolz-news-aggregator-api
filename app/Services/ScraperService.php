<?php

namespace App\Services;

use App\Interfaces\NewsScraperInterface;
use App\Models\Article;
use Illuminate\Support\Facades\Log;

class ScraperService
{
    protected array $scrapers = [];

    public function __construct(array $scrapers = [])
    {
        $this->scrapers = $scrapers;
    }

    public function scrapeAll(int $limitPerSource = 20): array
    {
        $allArticles = [];

        foreach ($this->scrapers as $scraper) {
            if (!$scraper instanceof NewsScraperInterface) {
                Log::warning('Skipped invalid scraper: ' . get_class($scraper));
                continue;
            }

            try {
                Log::info('Fetching articles from ' . get_class($scraper));
                $articles = $scraper->fetchArticles($limitPerSource);
            } catch (\Exception $e) {
                Log::error('Error fetching from ' . get_class($scraper) . ': ' . $e->getMessage());
                continue;
            }

            $toInsert = [];
            foreach ($articles as $article) {
                $exists = Article::where('url', $article['url'])->exists();
                if ($exists) {
                    Log::info('Skipped existing article: ' . $article['title']);
                    continue;
                }

                $article['created_at'] = now();
                $article['updated_at'] = now();
                $toInsert[] = $article;
            }

            if (!empty($toInsert)) {
                Article::insert($toInsert);
            }
        }

        Log::info('Scraping completed. Total articles saved: ' . count($allArticles));
        return $allArticles;
    }
}
