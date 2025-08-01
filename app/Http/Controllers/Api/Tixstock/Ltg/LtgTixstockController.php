<?php

namespace App\Http\Controllers\Api\Tixstock\Ltg;

use App\Models\Tixstock\Ltg\LtgPreListing;
use App\Models\Tixstock\Ltg\LiveTgEvents;
use App\Http\Controllers\Controller;
use App\Models\Tixstock\TixstockEventSection;
use Illuminate\Http\Request;

class LtgTixstockController extends Controller
{
    public function getEvents()
    {
        try {
            $query = LiveTgEvents::select(
                'id',
                'Unique_id as event_id',
                'name as event_name',
                'type as event_type',
                'venue as venue_name',
                'city'
            )->selectRaw("DATE_FORMAT(STR_TO_DATE(DateTime, '%d/%m/%Y %H:%i:%s'), '%m/%d/%Y %H:%i:%s') AS DateTime");
            if (request()->has('event_name')) {
                $query->where('name', 'like', '%' . request('event_name') . '%');
            }
            if (request()->has('event_type')) {
                $query->where('type', 'like', '%' . request('event_type') . '%');
            }
            if (request()->has('venue_name')) {
                $query->where('venue', 'like', '%' . request('venue_name') . '%');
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
            $ltg_event = LiveTgEvents::where('Unique_id', $request->event_id)->first();

            if (is_null($ltg_event)) {
                $response = ['error_message' => 'Event or Section not found. Check the event name, section and id.', 'error' => TRUE];
                return response()->json($response, 404);
            } else {
                $ltg_ticket_type = 3;
                $shipping = 'Other';
                // ltg ticket types => 3 - Other, 2 - Collection, 4 - Mobile, 1 - ETicket
                if ($request->ticket_type == 'E-ticket') {
                    $ltg_ticket_type = 1;
                    $shipping = 'ETicket';
                } else if ($request->ticket_type == 'Mobile Screenshot' || $request->ticket_type == 'Mobile' || $request->ticket_type == 'Mobile Link/PKPASS' || $request->ticket_type == 'External Transfer') {
                    $ltg_ticket_type = 4;
                    $shipping = 'Mobile';
                }

                //pairs -> up to 2 , full set - all together , leaving one - pair, other - single
                $ticketOptionsType = 1;
                $ticketOptionsName = "All Together";
                $ticketOptionsDescription = "All seats will be next to each other.";
                $ticketOptionsCode = "1SA";
                // $ticketOptionsType = 2;
                // $ticketOptionsName = "Single Seat(s)";
                // $ticketOptionsDescription = "Seats will NOT be next to each other.";
                // $ticketOptionsCode = "1S1";
                $ltg_split_type = 2;
                // ltg split types => 1 - Pairs, 0 - FullSet, 2 - Singles, 3 - AvoidLeavingOne
                if ($request->split_type == 'All together') {
                    $ltg_split_type = 0;
                    $ticketOptionsType = 1;
                    $ticketOptionsName = "All Together";
                    $ticketOptionsDescription = "All seats will be next to each other.";
                    $ticketOptionsCode = "1SA";
                } else if ($request->split_type == 'Avoid leaving one') {
                    $ltg_split_type = 3;
                    $ticketOptionsType = 1;
                    $ticketOptionsName = "All Together";
                    $ticketOptionsDescription = "All seats will be next to each other.";
                    $ticketOptionsCode = "1SA";
                } else if ($request->split_type == 'None') {
                    $ltg_split_type = 2;
                    $ticketOptionsType = 1;
                    $ticketOptionsName = "All Together";
                    $ticketOptionsDescription = "All seats will be next to each other.";
                    $ticketOptionsCode = "1SA";
                } else if ($request->split_type == 'Singles') {
                    $ltg_split_type = 2;
                    $ticketOptionsType = 1;
                    $ticketOptionsName = "Single Seat(s)";
                    $ticketOptionsDescription = "Seats will NOT be next to each other.";
                    $ticketOptionsCode = "1S1";
                }

                $section = NULL;
                if (!empty($request->section)) {
                    $section = $request->section;

                    $home_club = explode('vs', $ltg_event->Name);
                    $home_club = trim($home_club[0]);

                    $ltg_tixstock_event_section = TixstockEventSection::where('home_club', $home_club)
                        ->where('section', 'like', '%' . $section . '%')
                        ->first();

                    if (empty($ltg_tixstock_event_section)) {
                        $response = ['error_message' => 'Section not found, Please send correct Section value to proceed listing.', 'error' => TRUE];
                        return response()->json($response, 422);
                    }

                    $ltg_seat_details = DB::table('live_tixstock_cat_mapping')
                        ->where('tixstock_cat_id', $ltg_tixstock_event_section->id)
                        ->first();
                    $ltg_seat_details = DB::table('live_tg_event_sections')
                        ->where('id', $ltg_seat_details->ltg_cat_id)
                        ->first();
                }

                if (empty($section) || empty($ltg_seat_details)) {
                    $response = ['error_message' => 'Section not found, Please send correct Section value to proceed listing.', 'error' => TRUE];
                    return response()->json($response, 422);
                }

                //handle restriction and benefits
                $ltg_r_and_b = [
                    'Restricted view (printed on ticket)' => [
                        'Name' => 'Restricted View',
                        'Description' => 'Pitch view will be partially obstructed.',
                        'Code' => '1R1'
                    ],
                    //   'Severely Restricted View' => [
                    //       'Name' => 'Severely Restricted View',
                    //       'Description' => 'Pitch view will be severely obstructed.',
                    //       'Code' => '1R2'
                    //   ],
                    'Home Fans Section' => [
                        'Name' => 'Home Fans Only',
                        'Description' => 'Ticket can only be used by home team supporters or neutral fans.',
                        'Code' => '1R3'
                    ],
                    'Away Fans Section' => [
                        'Name' => 'Away Fans Only',
                        'Description' => 'Ticket can only be used by away team supporters.',
                        'Code' => '1R4'
                    ],
                    'Off-Site Hospitality' => [
                        'Name' => 'No Hospitality Included',
                        'Description' => 'Seats are located in a hospitality area, but hospitality (food and/or drinks) is NOT included in the price.',
                        'Code' => '1R10'
                    ],
                    'Child ticket (ages 16 and under) - Required to be accompanied by an adult' => [
                        'Name' => 'Junior Ticket',
                        'Description' => 'Age restriction applies, only usable for juniors below 20 years of age.',
                        'Code' => '1R5'
                    ],
                    'Young Adult (18 to 21)' => [
                        'Name' => 'Adult + Junior (Under 21yrs)',
                        'Description' => 'Age restriction applies, only usable for an adult and a junior 21 years of age and under.',
                        'Code' => '1R21'
                    ],
                    //   'Adult + Junior (Under 20yrs)' => [
                    //       'Name' => 'Adult + Junior (Under 20yrs)',
                    //       'Description' => 'Age restriction applies, only usable for an adult and a junior 20 years of age and under.',
                    //       'Code' => '1R22'
                    //   ],
                    //   'Adult + Junior (Under 18yrs)' => [
                    //       'Name' => 'Adult + Junior (Under 18yrs)',
                    //       'Description' => 'Age restriction applies, only usable for an adult and a junior 18 years of age and under.',
                    //       'Code' => '1R23'
                    //   ],
                    'Under 15s must be accompanied by an adult' => [
                        'Name' => 'Adult + Junior (Under 16yrs)',
                        'Description' => 'Age restriction applies, only usable for an adult and a junior 16 years of age and under.',
                        'Code' => '1R25'
                    ]
                ];
                $r_and_b_options = [];
                if (isset($request->benefits_and_restrictions)) {
                    foreach (explode(',', $request->benefits_and_restrictions) as $restriction_or_benefit) {
                        if (isset($ltg_r_and_b[$restriction_or_benefit])) {
                            array_push($r_and_b_options, $ltg_r_and_b[$restriction_or_benefit]);
                        }
                    }
                }

                // $final_section = $ltg_seat_details->Section=='Null'? $ltg_seat_details->Category : $ltg_seat_details->Section.'-'.$ltg_seat_details->Category;

                if ($ltg_seat_details->Section == 'Null' || is_null($ltg_seat_details->Section)) {
                    $final_section =  $ltg_seat_details->Category;
                } else {
                    $final_section = $ltg_seat_details->Section . ' - ' . $ltg_seat_details->Category;
                }



                $sell_amount = ceil(number_format($request->proceed_price, 2, '.', ''));
                $row = !empty($request->row) ? $request->row : '-';

                $same_listing_found = LtgPreListing::where('event_type', $ltg_event->Type)
                    ->where('event_name', $ltg_event->Name)
                    ->where('venue_name', $ltg_event->Venue)
                    ->where('city', $ltg_event->City)
                    ->where('country', $ltg_event->Country)
                    ->where('section', $final_section)
                    ->where('layout_category_id', $ltg_seat_details->layoutCategoryId)
                    ->where('layout_section_id', $ltg_seat_details->layoutSectionId)
                    ->where('row', $row)
                    ->where('quantity', $request->quantity)
                    ->where('sell_amount', $sell_amount)
                    ->whereNull('deleted_at')
                    ->exists();

                if ($same_listing_found) {
                    $response = ['error_message' => 'Listing with same details was already submitted before.', 'error' => TRUE];
                    return response()->json($response, 422);
                }

                $ltg_pre_listing = LtgPreListing::create([
                    'event_type' => $ltg_event->Type,
                    'event_name' => $ltg_event->Name,
                    'venue_name' => $ltg_event->Venue,
                    'city' => $ltg_event->City,
                    'country' => $ltg_event->Country,
                    'section' => $final_section,
                    'layout_category_id' => $ltg_seat_details->layoutCategoryId,
                    'layout_section_id' => $ltg_seat_details->layoutSectionId,
                    'row' => $row,
                    'quantity' => $request->quantity,
                    'sell_amount' => $sell_amount,
                    'face_amount' => number_format($request->face_value, 2, '.', ''),
                    'split_as' => $ltg_split_type,
                    'is_packetge' => TRUE,
                    'notes' => $request->benefits_and_restrictions ?? 'notes',
                    'live' => TRUE,
                    'shipping' => $shipping,
                    'currency_id' => 1,
                    'type' => $ltg_ticket_type,
                    'seating_arrangement_name' => $ltg_seat_details->Category . ' ' . $ltg_seat_details->Section,
                    'description' => $request->description,
                    'ticketOptionsType' => $ticketOptionsType,
                    'ticketOptionsName' => $ticketOptionsName,
                    'ticketOptionsDescription' => $ticketOptionsDescription,
                    'ticketOptionsCode' => $ticketOptionsCode,
                    'restrictions_and_benefits' => json_encode($r_and_b_options)
                ]);
                $response = ['message' => 'Listing queued for publishing on livefootball successfully.', 'listing_id' => $ltg_pre_listing->id];
                return response()->json($response);
            }
        } catch (\Exception $e) {
            return response()->json(['error_message' => 'Something went wrong.', 'error' => $e->getMessage()]);
        }
    }

    public function deleteListing($id = NULL)
    {
        try {
            if(empty($id) || !isset($id) || $id == '') {
                $response = ['error_message' => 'Please send correct listing id.', 'error' => TRUE,'success'=>TRUE];
                return response()->json($response, 200);
            }
            $ltg_pre_listing =  LtgPreListing::where('id', $id)->update([
                'is_delete' => 1,
                'is_delete_timestamp' => now()
            ]);
            if($ltg_pre_listing) {
                $response = ['message' => 'Listing successfully queued to be deleted', 'pre_listing' => $id,'success'=>TRUE];
                return response()->json($response);
            } else {
                $response = ['message' => 'Listing not found in delete list.', 'pre_listing' => $id,'success'=>TRUE];
                return response()->json($response, 200);
            }

        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 500);
        }
    }
}
