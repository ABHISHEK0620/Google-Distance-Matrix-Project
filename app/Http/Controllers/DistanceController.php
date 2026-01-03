<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Jobs\ProcessDistanceMatrixJob;

class DistanceController extends Controller
{
    /**
     * Validate input and dispatch async job
     */
    public function calculate(Request $request)
    {
        // Strict validation to prevent invalid or hacker input
        $validator = Validator::make($request->all(), [
            'origins' => 'required|array|min:1',
            'destinations' => 'required|array|min:1',
            'origins.*' => 'string|max:255',
            'destinations.*' => 'string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'validation_error',
                'message' => 'Invalid input detected',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Sanitize input (extra safety)
        $origins = array_map('strip_tags', $request->origins);
        $destinations = array_map('strip_tags', $request->destinations);

        // Dispatch job to queue
        ProcessDistanceMatrixJob::dispatch(
            $origins,
            $destinations,
            auth()->id() ?? 0
        );

        return response()->json([
            'status' => 'queued',
            'message' => 'Distance calculation started',
        ]);
    }

    /**
     * Poll async result
     */
    public function fetchResult()
    {
        $data = cache()->get('distance_result');

        if (!$data) {
            return response()->json([
                'status' => 'processing',
                'message' => 'Calculation in progress',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }
}
