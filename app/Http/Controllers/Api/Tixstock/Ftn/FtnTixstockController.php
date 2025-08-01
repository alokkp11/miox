<?php

namespace App\Http\Controllers\Api\Tixstock\Ftn;

use App\Models\Tixstock\Ftn\FtnTixstockSectionPivot;
use App\Models\Tixstock\TixstockEventSection;
use App\Models\Tixstock\Ftn\FtnEventSection;
use App\Models\Tixstock\Ftn\FtnPreListing;
use App\Models\Tixstock\Ftn\FtnEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FtnTixstockController extends Controller
{
    public function getEvents()
    {
        try {
            $query = FtnEvent::select(
                'id',
                'event_id',
                'event_name',
                'league_name',
                'venue_name'
            )->selectRaw("DATE_FORMAT(STR_TO_DATE(event_date, '%d/%b/%Y %H:%i:%s'), '%m/%d/%Y %H:%i:%s') AS event_date");

            if (request()->has('event_name')) {
                $query->where('event_name', 'like', '%' . request('event_name') . '%');
            }
            if (request()->has('event_type')) {
                $query->where('league_name', 'like', '%' . request('event_type') . '%');
            }
            if (request()->has('venue_name')) {
                $query->where('venue_name', 'like', '%' . request('venue_name') . '%');
            }
            $listing = $query->paginate(request('per_page') ?? 50);
            return response()->json(['message' => 'Events Fetch successfully.', 'events' => $listing], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function storeListing(Request $request)
    {
        try {
            $ftn_event = FtnEvent::where('event_id', $request->event_id)->first();

            if (is_null($ftn_event)) {
                $response = ['error_message' => 'Event not found. Check the event name, section and id.', 'error' => TRUE];
                return response()->json($response, 404);
            } else {

                //map ticket type
                if ($request->ticket_type == 'E-ticket') {
                    $ticket_type = 'Electronic Tickets';
                } else if ($request->ticket_type == 'Mobile Screenshot' || $request->ticket_type == 'Mobile' || $request->ticket_type == 'Mobile Link/PKPASS' || $request->ticket_type == 'External Transfer') {
                    $ticket_type = 'Mobile Tickets';
                }

                //map section
                $section = NULL;
                if (!empty($request->section)) {
                    $section = $request->section;

                    $home_club = explode('vs', $ftn_event->event_name);
                    $home_club = trim($home_club[0]);

                    $tixstock_section = TixstockEventSection::select('id')
                        ->where('home_club', $home_club)
                        ->where('section', 'like', '%' . $section . '%')
                        ->first();

                    $ftn_seat_details = FtnTixstockSectionPivot::select('ftn_section_id')->where('tixstock_section_id', $tixstock_section->id)->first();

                    $ftn_seat_details = FtnEventSection::select('section_id', 'block')->where('id', $ftn_seat_details->ftn_section_id)->first();
                }

                if (empty($section) || empty($ftn_seat_details)) {
                    return response()->json(['message' => 'Section not found, Please send correct Section value to proceed listing.', 'error' => TRUE], 422);
                }

                //map split types
                $ftn_split_type = 'Any (Singles Only)';
                if ($request->split_type == 'All together') {
                    $ftn_split_type = 'Must Buy All';
                } else if ($request->split_type == 'Avoid leaving one') {
                    $ftn_split_type = "Don't Leave One - No Singles (Together)";
                }

                $tixstock_r_and_b = explode(',', $request->benefits_and_restrictions);

                //handle FTN view type based on Tixstock restriction and benefits
                $ftn_view_type_for_tixstock_r_and_b = [
                    'Limited or Obstructed View (printed on ticket)' => 3,
                    'Limited rear view (printed on ticket)' => 3,
                    'Limited side view (printed on ticket)' => 3,
                    'Limited view of scoreboard (printed on ticket)' => 3,
                    'No view (printed on ticket)' => 3,
                    'Partial view (printed on ticket)' => 3,
                    'Rear stage/view (printed on ticket)' => 3,
                    'Restricted view (printed on ticket)' => 3,
                    'Side view (printed on ticket)' => 3,
                    'Partially Restricted View (printed on ticket)' => 2
                ];

                // Clear View - 1, Slightly Restricted View - 2, Restricted View - 3
                $view_type = NULL;
                if (!empty($tixstock_r_and_b)) {
                    foreach ($tixstock_r_and_b as $r_or_b) {
                        $r_or_b = trim($r_or_b);
                        if (isset($ftn_view_type_for_tixstock_r_and_b[$r_or_b])) {
                            $view_type = $ftn_view_type_for_tixstock_r_and_b[$r_or_b];
                        }
                        if ($view_type !== NULL) {
                            break;
                        }
                    }
                }
                if ($view_type === NULL) {
                    //default clear view
                    $view_type = 1;
                }

                //handle FTN age group based on Tixstock restriction and benefits
                $ftn_age_group_for_tixstock_r_and_b = [
                    'Under 18 ticket, Child ticket (ages 16 and under)' => 'JUNIOR',
                    'Child ticket ages 6-14' => 'JUNIOR',
                    'Senior ticket (65 and older)' => 'SENIOR',
                    'Child ticket (ages 16 and under) - Required to be accompanied by an adult' => 'ADULT_JUNIOR',
                    'Under 14s must be accompanied by an adult' => 'ADULT_JUNIOR',
                    'Under 16s must be accompanied by an adult' => 'ADULT_JUNIOR'
                ];

                // Adult Tickets - ADULT, Junior Tickets - JUNIOR, Senior Tickets - SENIOR, Adult + Junior Tickets - ADULT_JUNIOR
                $age_group = NULL;
                if (!empty($tixstock_r_and_b)) {
                    foreach ($tixstock_r_and_b as $r_or_b) {
                        $r_or_b = trim($r_or_b);
                        if (isset($ftn_age_group_for_tixstock_r_and_b[$r_or_b])) {
                            $age_group = $ftn_age_group_for_tixstock_r_and_b[$r_or_b];
                        }
                        if ($age_group !== NULL) {
                            break;
                        }
                    }
                }
                if ($age_group === NULL) {
                    //default Adult Tickets
                    $age_group = 'ADULT';
                }

                $existing_listings = FtnPreListing::whereIn('status',[0,1])
                    ->where('event_id', $request->event_id)
                    ->where('block', $ftn_seat_details->block)
                    ->get();

                $count_existing_listings = $existing_listings->count();

                $payload = [
                    'event_id' => $request->event_id,
                    'event_name' => $ftn_event->event_name,
                    'category_id' => $ftn_seat_details->section_id,
                    'tixstock_section' => $request->section,
                    'block' => $ftn_seat_details->block,
                    'row' => $request->row,
                    'eticket' => $ticket_type,
                    'split_type' => $ftn_split_type,
                    'age_group' => $age_group,
                    'view_type' => $view_type,
                    'max_ticket' => $request->quantity,
                    'price' => $request->proceed_price,
                    'face_value' => $request->face_value
                ];

                if ($count_existing_listings < 3) {
                    $ftn_listing = FtnPreListing::create($payload);
                } else if ($count_existing_listings == 3) {
                    $max_price = $existing_listings->max('price');
                    $payload['status'] = '3';
                    if($max_price > $request->proceed_price) {
                        $listing_to_be_deleted =  $existing_listings->where('price', $max_price)->first();
                        $ftn_listing = $queue_listing = FtnPreListing::create($payload);
                        FtnPreListing::where('id', $listing_to_be_deleted->id)->update(['to_be_deleted' => 1, 'queue_listing_id' => $queue_listing->id]);
                    } else {
                        $ftn_listing = FtnPreListing::create($payload);
                    }
                } else {
                    $ftn_listing = FtnPreListing::create($payload);
                }
                $response = ['message' => 'Listing queued for publishing on Ftn successfully.', 'listing_id' => $ftn_listing->id];
                return response()->json($response);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public  function deleteListing($id)
    {
        try {
            $listing =  FtnPreListing::where('id', $id)->update(['to_be_deleted'  => 1]);
            if ($listing) {
                return response()->json(['status' => true, 'message' => 'Listing queued to be deleted successfully.']);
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
