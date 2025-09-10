<?php

namespace App\Console\Commands;

use App\Jobs\ScrapeArticles;
use Illuminate\Console\Command;

class ScrapeNews extends Command
{
    protected $signature = 'scrape:articles';
    protected $description = 'Scrape news from multiple sources';

    public function handle()
    {
        ScrapeArticles::dispatch();
        $this->info('Scraping job dispatched.');
    }
}
