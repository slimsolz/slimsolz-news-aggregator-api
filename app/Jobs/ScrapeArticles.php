<?php

namespace App\Jobs;

use App\Services\ScraperService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ScrapeArticles implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $scrapers = [
            new \App\Services\Scraper\NewsApiScraper(),
            new \App\Services\Scraper\NewYorkTimesScraper(),
            new \App\Services\Scraper\GuardianScraper(),
        ];

        $scraperService = new ScraperService($scrapers);
        $scraperService->scrapeAll(50);
    }
}
