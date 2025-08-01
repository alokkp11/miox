<?php

namespace App\Http\Controllers\Frontend\FTN;

use App\Http\Controllers\Controller;
use App\Models\Tixstock\Ftn\FtnOrders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Inertia\Response;

class FtnOrderController extends Controller
{
    public function orderTable(): Response
    {
        $orders = FtnOrders::orderBy('id','desc')->paginate(10);
        return Inertia::render('Tixstock/FTN/Order/Order',['orders' => $orders]);
    }

    public function fetchOrderStatus($order_id)
    {
        $response = Http::withToken('4a76090d20ca38bd856fa810ab')
            ->get('https://api.tixstock.com/v1/order/get', [
                'order_id' => $order_id
            ]);
    
        if ($response->successful() && !empty($response->json()['data'])) {
            $matching_listing = $response->json();
            $ftnListingId = FtnOrders::where('order_no', $matching_listing['data'][0]['id'])->first();
    
            if ($ftnListingId) {
                $updateSuccessful = FtnOrders::where('order_no', $matching_listing['data'][0]['id'])->update([
                    'tixstock_order_status' => $matching_listing['data'][0]['status'],
                    'updated_at' => now(), 
                ]);
    
                if ($updateSuccessful) {
                    return response()->json([
                        'message' => 'Order status updated successfully.',
                        'Order_status' => $matching_listing['data'][0]['status'],
                        'status' => true,
                    ]);
                } else {
                    return response()->json([
                        'message' => 'Failed to update the order status in the database.',
                        'Order_status' => '',
                        'status' => false,
                    ]);
                }
            }
        } else {
            return response()->json([
                'message' => 'Not found order no: ' . $order_id,
                'status' => false,
            ]);
        }
    }
}
