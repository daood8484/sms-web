<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SmsQueue;
use App\Jobs\SendSmsJob;

class SmsQueueController extends Controller
{
    /**
     * Submit SMS → Validate → Insert → Dispatch Job
     */
    public function submitSms(Request $request)
    {
         
        $request->validate([
            'phone_no'     => 'required|string',
            'message_text' => 'required|string',
            'project_name' => 'required|string',
            'api_key'      => 'required|string',
            'secret_key'   => 'required|string'
        ]);

        // Validate INTERNAL API Keys
        if (
            $request->api_key !== env('INTERNAL_API_KEY') ||
            $request->secret_key !== env('INTERNAL_SECRET_KEY')
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API credentials'
            ], 401);
        }

        // Create receipt ID
        $receiptId = 'SMS-' . uniqid();

        // Insert SMS into queue
        $sms = SmsQueue::create([
            'phone_no'     => $request->phone_no,
            'message_text' => $request->message_text,
            'project_name' => $request->project_name,
            'status'       => 'pending',
            'receipt_id'   => $receiptId
        ]);

        // Dispatch the job (async)
        dispatch(new SendSmsJob($sms->id));

        return response()->json([
            'success' => true,
            'message' => 'SMS queued successfully',
            'receipt_id' => $receiptId
        ]);
    }

    /**
     * Track SMS by receipt ID
     */
    public function checkStatus($receiptId)
    {
        $sms = SmsQueue::where('receipt_id', $receiptId)->first();

        if (!$sms) {
            return response()->json([
                'success' => false,
                'message' => 'SMS not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $sms
        ]);
    }
}
