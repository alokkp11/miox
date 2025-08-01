<?php

namespace App\Http\Controllers\Api\Tixstock\Ftn;

use App\Models\Tixstock\Ftn\FtnOrders;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessFtnOrder;
use App\Models\Tixstock\Ftn\FtnPreListing;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FtnOrderController extends Controller
{
    public function insertFtnOrderData(Request $request)
    {
        try {
            $order = FtnOrders::where('order_no', $request->order_no)->first();
            $request->merge([
                'attendee_info' => json_encode($request->attendee_info),
            ]);

            if($order) {
                $is_status_updated = $request->deliver_status != $order->deliver_status;
                FtnOrders::where('order_no', $request->order_no)->update($request->all());
                if($is_status_updated) {
                    $order->fresh();
                    if($order->created_at > '2024-12-13 10:30:41') {
                        FtnOrders::where('order_no', $request->order_no)->update(['push' => 0]);
                        $matchingListing = $this->findMatchingListing($order);
                        if ($matchingListing) {
                            $order->update(['ticket_id' => $matchingListing->ticket_id]);
                            $this->dispatchTixstockOrder($order, $matchingListing->id);
                        }
                    }
                }
            } else {
                $order = FtnOrders::create($request->all());
                $matchingListing = $this->findMatchingListing($order);
                if ($matchingListing) {
                    $order->update(['ticket_id' => $matchingListing->ticket_id]);
                    $this->dispatchTixstockOrder($order, $matchingListing->id);
                }
            }
            return response()->json(['status' => 'success', 'data' => $order], 200);
        } catch (\Exception $e) {

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    private function findMatchingListing($order)
    {
        return FtnPreListing::where([
            ['event_name', $order->event_name],
            ['category_id', $order->category_id],
            ['block', $order->block],
            ['price', $order->ticket_price]
        ])->first();
    }

    private function dispatchTixstockOrder($order, $listing_id) {
        if($order->deliver_status == 'Delivered') {
            $order_status = 'Completed';
        } else {
            $order_status = 'Processed';
        }
        $payload = [
            'results' => [
                [
                    'id' => $order->order_no,
                    'listing_id' => $listing_id,
                    'price' => number_format($order->ticket_price * $order->qty, 2),
                    'status' => $order_status,
                    'quantity' => $order->qty,
                    'section' => $order->tixstock_section,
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
        ProcessFtnOrder::dispatch($payload);
    }




}
