<?php

namespace App\Http\Controllers\Api\Tixstock\Ftn;

use App\Models\Tixstock\Ftn\FtnEventSection;
use App\Models\Tixstock\Ftn\FtnPreListing;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use App\Models\Tixstock\Ftn\FtnEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;

class FtnAutomationController extends Controller
{
    public function insertFtnEventData(Request $request)
    {
        try {
            $event = FtnEvent::create([
                'event_id' => $request->event_id,
                'event_name' => $request->event_name,
                'event_date' => $request->event_date,
                'event_url' => $request->event_url,
                'league_name' => $request->league_name,
                'venue_name' => $request->venue_name
            ]);
            return response()->json(['status' => 'success', 'message' => 'Event data inserted successfully', 'data' => $event], 200);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    public function insertFtnSectionData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required',
            'event_name' => 'required',
            'section' => 'required',
            'section_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 400);
        }

        $event_id = $request->event_id;
        $event_name = $request->event_name;
        $section = $request->section;
        $section_id = $request->section_id;
        $blocks = explode(',', $request->block);

        $inserted = [];

        try {
            foreach ($blocks as $block_data) {
                $data = FtnEventSection::create([
                    'event_id' => $event_id,
                    'event_name' => $event_name,
                    'section' => $section,
                    'section_id' => $section_id,
                    'block' => $block_data,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                if ($data) {
                    $inserted[] = $data;
                }
            }
            return response()->json(['status' => 'success', 'data' => $inserted], 200);
        } catch (QueryException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Database error occurred.',
                'error' => $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function addListingQueue()
    {
        $listing = FtnPreListing::select(['id', 'event_id', 'event_name', 'category_id', 'block', 'row', 'eticket', 'view_type', 'split_type', 'age_group', 'max_ticket', 'price', 'face_value'])
            ->whereStatus(0)->limit(10)->get();
        return response()->json(['message' => 'Listing Fetch successfully.', 'listing' => $listing]);
    }

    public function addListingQueueResponse(Request $request)
    {
        try {
            $listing = FtnPreListing::where('id', $request->id)->update(['status' => 1, 'ticket_id' => $request->ticket_id]);
            if ($listing) {
                return response()->json(['status' => true, 'message' => 'Listing added successfully.', 'listing' => $listing]);
            } else {
                return response()->json(['status' => false, 'message' => 'Listing update failed.']);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function addListingQueueErrorResponse(Request $request)
    {
        try {
            $listing = FtnPreListing::where('id', $request->id)->update(['status' => 2, 'error' => $request->error]);
            if ($listing) {
                return response()->json(['status' => true, 'message' => 'Listing removed successfully.', 'listing' => $listing]);
            } else {
                return response()->json(['status' => false, 'message' => 'Listing update failed.']);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteListingQueue()
    {
        $listing = FtnPreListing::select(['id', 'ticket_id'])->where('to_be_deleted', 1)
            ->where('status', 1)
            ->limit(50)->get();
        return response()->json(['message' => 'Listing to be deleted queue fetched successfully.', 'listing' => $listing]);
    }

    public function deleteListingQueueResponse(Request $request)
    {
        try {
            $listing = FtnPreListing::where('id', $request->id);
            $existing_listing = $listing->first();
            $queue_listing_id = $existing_listing->queue_listing_id;
            
            if($queue_listing_id) {
                FtnPreListing::where('id', $queue_listing_id)->update(['status' => 0]);
                $listing->update(['to_be_deleted' => 0, 'status' => 3, 'queue_listing_id' => NULL]);
            } else {
                FtnPreListing::where('id',$request->id)->update(['status'=> 4,'to_be_deleted'=>0,'deleted_at'=>now()]);
                FtnPreListing::where('event_id', $existing_listing->event_id)
                    ->where('block', $existing_listing->block)
                    ->where('status', 3)
                    ->orderBy('price', 'asc') 
                    ->limit(1)
                    ->update(['status' => 0]);
            }
            

            if ($listing) {
                return response()->json(['status' => true, 'message' => 'Listing deleted successfully.']);
            } else {
                return response()->json(['status' => false, 'message' => 'Listing update failed.']);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
