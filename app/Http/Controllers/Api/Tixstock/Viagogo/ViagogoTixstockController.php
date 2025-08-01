<?php

namespace App\Http\Controllers\Api\Tixstock\Viagogo;

use App\Http\Controllers\Controller;
use App\Models\Tixstock\Viagogo\EventData;
use App\Models\Tixstock\Viagogo\TixstockViagogoPreListing;
use App\Models\Tixstock\Viagogo\ViagogoListings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ViagogoTixstockController extends Controller
{
    public function getEvents() {
        try {
                $query = EventData::select(
                    'id',
                    DB::raw('REPLACE(EventLink, "https://api.viagogo.prod/v2/sellerevents/", "") as event_id'),
                    'EventName as event_name',
                    'VenueName as venue_name',
                    'VenueCity as city',
                    DB::raw("DATE_FORMAT(STR_TO_DATE(EventDateVal, '%Y-%m-%dT%H:%i:%s'), '%m/%d/%Y %H:%i:%s') AS DateTime")
                );
                if (request()->has('event_name')) {
                    $query->where('EventName', 'like', '%' . request('event_name') . '%');
                }
                if (request()->has('venue_name')) {
                    $query->where('VenueName', 'like', '%' . request('venue_name') . '%');
                }
                $listing = $query->paginate(request('per_page') ?? 50); 
                return response()->json(['success' => true,'message' => 'Events Fetch successfully.', 'events' => $listing], 200);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
            }
    }

    public function storeListing() {
        try {
            $viagogo_listing = TixstockViagogoPreListing::create([
                'viagogo_event_id' => request('viagogo_event_id'),
                'section' => request('section'),
                'quantity_available' => request('quantity_available'),
                'ticket_type' => 'E-Ticket',
                'face_value_amount' => request('face_value_amount'),
                'face_value_currency' => request('face_value_currency'),
                'proceed_price_currency' => request('proceed_price_currency'),
                'proceed_price_amount' => request('proceed_price_amount'),
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Data Saved Successfully, Listing is Queued to be posted on Viagogo.',
                'viagogo_listing' => $viagogo_listing
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false,'error' => $e->getMessage()], 500);
        }
    }

    public function deleteListing($id){
        try {
            TixstockViagogoPreListing::where('id', $id)->update(['is_delete' => '1']);
            ViagogoListings::where('viagogo_pre_listing_id', $id)->update(['is_delete' => '1']);
            
            return response()->json(['success' => true,'message' => 'Data Deleted Successfully!!'], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false,'error' => $e->getMessage()], 500);
        }
    }

}
