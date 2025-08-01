<?php

namespace App\Console\Commands;

use App\Models\Tixstock\Ftn\FtnOrders;
use App\Models\Tixstock\Ftn\FtnEventSection;
use App\Models\Tixstock\Ftn\FtnTixstockSectionPivot;
use App\Models\Tixstock\TixstockEventSection;
use App\Models\Tixstock\Ftn\FtnPreListing;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Console\Command;

class ProcessFtnOrderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'process:ftn_order';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        FtnOrders::where('push', 0)->where('id','>',196)->get()->each(function($order) {
            try {
                if($order->ticket_id) {
                    $matching_listing = FtnPreListing::where('ticket_id', $order->ticket_id)->withTrashed()->first();
                } else {
                    $matching_listing = FtnPreListing::where('event_name', $order->event_name)
                        ->where('category_id', $order->category_id)
                        ->where('block', $order->block)
                        ->whereRaw('FLOOR(price) = ?', [floor($order->ticket_price)])
                        ->orderBy('id', 'desc')
                        ->withTrashed()
                        ->first();
                }

                if($order->deliver_status == 'Delivered') {
                    $order_status = 'Completed';
                } else {
                    $order_status = 'Processed';
                }

                $payload = [
                    'results' => [
                        [
                            'id' => $order->order_no,
                            'listing_id' => $matching_listing->id,
                            'price' => number_format($order->ticket_price * $order->qty, 2),
                            'status' => $order_status,
                            'quantity' => $order->qty,
                            'section' => $matching_listing->tixstock_section,
                            'row' => $order->row,
                            'datetime' => Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('d/m/Y H:i'),
                            'customer_id' => '',
                            'customer_name' => $order->name,
                            'customer_email' => '',
                            'customer_phone' => $order->contact_numbers,
                            'customer_billing_address1' => $order->delivery_address,
                            'customer_billing_address2' => '',
                            'customer_billing_country' => '',
                            'customer_billing_city' => '',
                            'customer_billing_state' => 'N/A',
                            'customer_billing_postcode' => '',
                            'customer_shipping_address1' => '',
                            'customer_shipping_address2' => '',
                            'customer_shipping_country' => '',
                            'customer_shipping_city' => '',
                            'customer_shipping_state' => '',
                            'customer_shipping_postcode' => ''
                        ]
                    ]
                ];

                $response = Http::post('https://api.tixstock.com/api-connector/webhooks/01jerft8t5r2bm6e33zk6qeegv',  $payload);
                $responseBody = $response->json();

                if (isset($responseBody['body']) && isset($responseBody['body']['status']) && $responseBody['body']['status'] == true) {
                    FtnOrders::where('order_no', $order->order_no)->update(['ticket_id' => $matching_listing->ticket_id, 'push' => 1]);
                }
            } catch (\Exception $e) {
                logger('Error in ProcessFtnOrderCommand');
                logger($order->order_no);
                logger(json_encode($e));
            }
        });
        return Command::SUCCESS;
    }
}
