<?php

namespace App\Http\Controllers\Api\Tixstock\FP;

use App\Http\Controllers\Controller;
use App\Models\Tixstock\FP\FPEvent;
use App\Models\Tixstock\FP\FPSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FPAutomationController extends Controller
{
    /**
     * Create a new event section.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createSections(Request $request)
    {
        // Validate the incoming request using Validator
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|max:45',
            'section' => 'required|max:255',
            'section_id' => 'required|max:45',
            'block' => 'max:255',
            'block_id' => 'max:45',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $eventSection = FPSection::create($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Event section created successfully.',
                'data' => $eventSection,
            ], 201); // Status code 201 for resource creation
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create event section.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new event.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createEvents(Request $request)
    {
        // Validate the incoming request using Validator
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|max:45',
            'event_name' => 'required|max:255',
            'event_date' => 'required',
            'venue_name' => 'required|max:245',
            'event_type' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $event = FPEvent::create($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Event created successfully.',
                'data' => $event,
            ], 201); // Status code 201 for resource creation
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create event.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}