<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TixstockEvent;
use App\Models\TixstockEventCatSection;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $events = TixstockEvent::with(['homeclub', 'awayclub', 'venue:id,name'])->withCount('allCategory')
            ->select('id', 'event_id', 'name', 'formatted_event_date', 'venue_id', 'club_1_id', 'club_2_id')
            ->where('formatted_event_date', '>', date('Y-m-d'));
        if ($request->has('category')) {
            $events->where('category_id', $request->get('category'));
        }
        $events = $events->orderBy('formatted_event_date')->paginate(20)->withQueryString();
        return Inertia::render('Dashboard/dashboard', ['events' => $events]);
    }

    public function get_cat_section(Request $request)
    {
        $event_id = $request->event_id;
        $cat_sections = TixstockEventCatSection::where('event_id', $event_id)->get();
        return Inertia::render('Dashboard/cat_section', ['cat_sections' => $cat_sections]);
    }

    public function  get_event_section(Request $request)
    {
        $event_id = $request->event_id;
        $cat_sections = TixstockEventCatSection::where('event_id', $event_id)->get();
        return response()->json(['status' => TRUE, 'data' => $cat_sections, 200]);
    }
}
