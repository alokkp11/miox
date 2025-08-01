<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MarketplaceUrl;
use Carbon\Carbon;
use App\Jobs\StubhubScraper;

class Stubhub extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scrape:stubhub';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Stubhub Scraper';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        ini_set('memory_limit', '-1');
        $limit = 5;
        $send_data = MarketplaceUrl::FetchTickets(['domain'=>'www.stubhub','has_run'=>1,'limit'=>$limit]);
        if(count($send_data) > 0){
            
            $send_proxy = '';
            $proxy_type = '';
            $user_agent = '';            
            
            foreach ($send_data as $key => $event) {       
                $job = (new StubhubScraper($event,$send_proxy,$proxy_type,$user_agent))->delay(Carbon::now()->addSeconds(5))->onQueue('stubhub_scrap');
                dispatch($job);
            }
        }
        return Command::SUCCESS;
    }
}
