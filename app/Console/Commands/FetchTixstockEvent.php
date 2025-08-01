<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\TixstockGetEvent;

class FetchTixstockEvent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:tixstock-events';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch Tixstock Event';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $total_page = 287;
        for($i=1; $i<=$total_page; $i++){
            $send_data = array();
            $send_data['page_no'] = $i;
            dispatch(new TixstockGetEvent($send_data))->delay(now()->addSecond(1))->onQueue('tixstock_event');
        }
    }
}
