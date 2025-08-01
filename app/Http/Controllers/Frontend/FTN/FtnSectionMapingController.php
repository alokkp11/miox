<?php

namespace App\Http\Controllers\Frontend\FTN;

use App\Models\Tixstock\Ftn\FtnTixstockSectionPivot;
use App\Models\Tixstock\Ftn\FtnEventSection;
use App\Models\Tixstock\Ftn\FtnEvent;
use App\Http\Controllers\Controller;
use App\Models\Tixstock\TixstockEventSection;
use Illuminate\Support\Facades\Request;
use Inertia\Inertia;

class FtnSectionMapingController extends Controller
{
    public function sectionMapping()
    {
        $mappedData = FtnTixstockSectionPivot::select('id', 'tixstock_section_id', 'ftn_section_id')->with('ftnEventSection', 'tixstockEventSection')
            ->when(request('searchQuery') ?? null, function ($query, $search) {
                $query->whereHas('tixstockEventSection', function ($subQuery) use ($search) {
                    $subQuery->where('home_club', 'LIKE', '%' . $search . '%')
                        ->orWhere('section', 'LIKE', '%' . $search . '%');
                });
            })
            ->when(request('selectClub') ?? null, function ($query, $homeClub) {
                $query->whereHas('tixstockEventSection', function ($subQuery) use ($homeClub) {
                    $subQuery->where('home_club', $homeClub);
                });
            })
            ->paginate(250);
        $ftnEventIds = $this->getFtnEventIdsFromMappedData($mappedData);
        $sections = $this->getAllFtnSections($ftnEventIds);
        $tixstockEvent = $this->getTixstockEvent();

        return Inertia::render('Tixstock/FTN/MapSection/FtnSectionMap', [
            'filters' => Request::all(['searchQuery', 'selectClub']),
            'mappingData' => $mappedData,
            'sections' => $sections,
            'tixstockEvents' => $tixstockEvent
        ]);
    }

    public function searchFtnSecton()
    {
        $tixstockSearch = request('search');
        $tixstockclub = request('tixstockclub');
        $home_club =$tixstockclub['home_club'];
        $mappedData = $this->getMappedData($tixstockSearch,$home_club);
        return response()->json([
            'status' => true,
            'mappingData' => $mappedData
        ]);
    }

    public function updateSection()
    {
        FtnTixstockSectionPivot::where('id', request('id'))
            ->update(['ftn_section_id' => request('ftn_section_id')]);
        $ftn_section = FtnEventSection::select('id', 'event_name', 'section', 'block')->where('id',request('ftn_section_id'))->first();
        return response()->json(['success' => true, 'message' => 'Section deleted successfully.', 'ftn_section' => $ftn_section]);
    }

    public function deleteSection($id)
    {
        $this->removeSectionMapping($id);
        return response()->json(['success' => true, 'message' => 'Section deleted successfully.']);
    }

    private function getMappedData($search, $homeClub = null)
    {
        return FtnTixstockSectionPivot::select('id', 'tixstock_section_id', 'ftn_section_id')->with('ftnEventSection', 'tixstockEventSection')
            ->when($search, function ($query, $search) {
                $query->whereHas('tixstockEventSection', function ($subQuery) use ($search) {
                    $subQuery->where('home_club', 'LIKE', '%' . $search . '%')
                        ->orWhere('section', 'LIKE', '%' . $search . '%');
                });
            })
            ->when($homeClub, function ($query, $homeClub) {
                $query->whereHas('tixstockEventSection', function ($subQuery) use ($homeClub) {
                    $subQuery->where('home_club', $homeClub);
                });
            })
            ->paginate(250);
    }

    private function getFtnEventIdsFromMappedData($mappedData)
    {
        $ftnEventIds = [];
        $homeClubMapping = [];

        collect($mappedData->items())->groupBy('tixstockEventSection.home_club')->keys()->each(function ($homeClub) use (&$ftnEventIds, &$homeClubMapping) {
            $event = FtnEvent::select('event_id')->where('event_name', 'LIKE', $homeClub . '%')->first();
            if ($event) {
                $ftnEventIds[] = $event->event_id;
                $homeClubMapping[$event->event_id] = $homeClub;
            }
        });

        return compact('ftnEventIds', 'homeClubMapping');
    }

    private function getAllFtnSections($ftnEventData)
    {
        $ftnEventIds = $ftnEventData['ftnEventIds'];
        $homeClubMapping = $ftnEventData['homeClubMapping'];

        return FtnEventSection::select('id', 'event_id', 'event_name', 'section_id', 'section', 'block')
            ->whereIn('event_id', $ftnEventIds)
            ->get()
            ->map(function ($item) use ($homeClubMapping) {
                $item->home_club = $homeClubMapping[$item->event_id] ?? null;
                $item->label = $item->section . ' - ' . $item->block . ' - ' . $item->home_club;
                return $item;
            })->toArray();
    }

    private function removeSectionMapping($id)
    {
        FtnTixstockSectionPivot::where('id', $id)->update(['ftn_section_id' => null]);
    }

    private function  getTixstockEvent()
    {
        return TixstockEventSection::select('home_club')->groupBy('home_club')->get()->toArray();
    }
}
