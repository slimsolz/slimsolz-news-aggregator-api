<?php

namespace App\Interfaces;

interface NewsScraperInterface
{
    /**
     * Fetch articles from source.
     *
     * @param int $limit Number of articles to fetch
     * @return array
     */
    public function fetchArticles(int $limit = 20): array;
}
