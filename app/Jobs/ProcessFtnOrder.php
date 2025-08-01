<?php

namespace App\Jobs;

use App\Models\Tixstock\Ftn\FtnOrders;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessFtnOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $payload;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($payload)
    {
        $this->payload = $payload;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if(!empty($this->payload)) {
            $response = Http::post('https://api.tixstock.com/api-connector/webhooks/01jerft8t5r2bm6e33zk6qeegv',  $this->payload);
            $responseBody = $response->json();

            if (isset($responseBody['body']) && isset($responseBody['body']['status']) && $responseBody['body']['status'] == true) {
                FtnOrders::where('order_no', $this->payload['id'])->update(['push' => 1]);
            } else {
            }
        }
    }
}
