<?php

namespace App\Http\Controllers\Api\Tixstock\Ltg;

use App\Models\Tixstock\Ltg\LtgPreListing;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LtgAutomationController extends Controller
{
    public function addListingQueue()
    {
        $ltg_pre_listing = LtgPreListing::whereStatus(0)->limit(50)->get()
            ->map(function ($item) {
                $item->restrictions_and_benefits = json_decode($item->restrictions_and_benefits, true);
                return $item;
            });
        return response()->json(['message' => 'Pre Listing Fetch successfully.', 'pre_listing' => $ltg_pre_listing]);
    }

    public function addListingQueueResponse($id)
    {
        $ltg_pre_listing = LtgPreListing::where('id', $id)->update(['status' => 1, 'listing_pushed_timestamp' => date('Y-m-d H:i:s')]);
        if ($ltg_pre_listing) {
            return response()->json(['message' => 'Status updated successfully.', 'pre_listing' => $ltg_pre_listing]);
        }
    }

    public function ticketIdQueue()
    {
        $ltg_pre_listing = LtgPreListing::where('status', 1)
            ->where('duplicate_ticket_id', 0)
            ->whereNull('ticket_id')
            ->whereNull('deleted_at')
            ->limit(50)
            ->get();

        return response()->json([
            'message' => 'Pre Listing fetched successfully.',
            'Listings' => $ltg_pre_listing
        ]);
    }

    public function ticketIdQueueResponse(Request $request)
    {

        if (LtgPreListing::where('ticket_id', $request->ticket_id)->exists()) {
            $ltg_pre_listing = LtgPreListing::where('id', $request->id)->first()->update(['duplicate_ticket_id' => 1]);
            $message = 'Ticket already exists';
        } else {
            $ltg_pre_listing = LtgPreListing::where('id', $request->id)->first()->update(['ticket_id' => $request->ticket_id, 'duplicate_ticket_id' => 1]);
            $message = 'Ticket Id updated successfully.';
        }
        if ($ltg_pre_listing) {
            return response()->json(['message' => $message, 'pre_listing' => $ltg_pre_listing, 'status' => true]);
        } else {
            return response()->json(['error_message' => 'Ticket Id update failed.', 'status' => false]);
        }
    }

    public function deleteListingQueue()
    {
        $ltg_pre_listing = LtgPreListing::where('is_delete', 1)
            ->where('status', 1)
            ->where('delete_error', 0)
            ->whereNotNull('ticket_id')
            ->limit(50)
            ->get();

        return response()->json(['message' => 'Pre Listing in delete List (ticket_id not null).', 'pre_listing' => $ltg_pre_listing]);
    }

    public function deleteListingQueueResponse($id)
    {
        try {
            LtgPreListing::where('id', $id)->update([
                'is_delete' => 0,
            ]);
            LtgPreListing::destroy($id);
            return response()->json(['message' => 'Pre Listing deleted successfully.']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 500);
        }
    }

    public function removeListingFromDeleteQueue(Request $request)
    {
        $ltg_pre_listing = LtgPreListing::where('id', $request->id)->update([
            'delete_error' => 1
        ]);
        if ($ltg_pre_listing) {
            return response()->json(['message' => 'Error flag updated successfully.', 'pre_listing' => $ltg_pre_listing, 'status' => true]);
        } else {
            return response()->json(['message' => 'Error flag not updated !', 'status' => false]);
        }
    }
}
