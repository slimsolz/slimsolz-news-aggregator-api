<?php

namespace App\Providers;

use App\Services\Scraper\GuardianScraper;
use App\Services\Scraper\NewYorkTimesScraper;
use App\Services\Scraper\NewsApiScraper;
use App\Services\ScraperService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ScraperService::class, function ($app) {
            return new ScraperService([
                $app->make(NewYorkTimesScraper::class),
                $app->make(GuardianScraper::class),
                $app->make(NewsApiScraper::class),
            ]);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
