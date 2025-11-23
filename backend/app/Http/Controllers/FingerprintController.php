<?php

namespace App\Http\Controllers;

use App\Models\FingerprintRequest;
use App\Services\FpjsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class FingerprintController extends Controller
{
    protected FpjsService $fpjsService;

    public function __construct(FpjsService $fpjsService)
    {
        $this->fpjsService = $fpjsService;
    }

    public function getEvent(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'fpRequestId' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $fpRequestId = $request->input('fpRequestId');

        try {
            $eventData = $this->fpjsService->getEvent($fpRequestId);

            if (!$eventData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to retrieve event data from Fingerprint API'
                ], 404);
            }

            $formattedData = $this->fpjsService->formatResponse($eventData);

            try {
                FingerprintRequest::create([
                    'fp_request_id' => $fpRequestId,
                    'visitor_id' => $formattedData['visitor_id'],
                    'ip_address' => $formattedData['ip_address'],
                    'city' => $formattedData['city'],
                    'country' => $formattedData['country'],
                    'raw_data' => $eventData,
                    'request_timestamp' => $formattedData['timestamp'] ? 
                        \Carbon\Carbon::parse($formattedData['timestamp']) : null,
                ]);
            } catch (\Exception $e) {
                Log::warning('Failed to save fingerprint request to database', [
                    'error' => $e->getMessage(),
                    'fp_request_id' => $fpRequestId
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $formattedData
            ], 200);

        } catch (\Exception $e) {
            Log::error('Fingerprint controller error', [
                'message' => $e->getMessage(),
                'fp_request_id' => $fpRequestId,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request'
            ], 500);
        }
    }
}
