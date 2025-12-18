<?php

namespace App\Jobs;

use App\Models\SmsQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $queueItemId;

    public $backoff = 900; // retry in 1 min
    public $tries = 5;    // max retries

    public function __construct($queueItemId)
    {
        $this->queueItemId = $queueItemId;
    }

    public function handle()
    {
        // Fetch the database record
        $queueItem = SmsQueue::find($this->queueItemId);

        if (!$queueItem) {
            throw new \Exception("SMS Queue record not found");
        }

        $apiUrl = env('SMS_SERVER_URL') . '/api/send-sms';

        $response = Http::post($apiUrl, [
            'phone_no'     => $queueItem->phone_no,
            'message_text' => $queueItem->message_text,
            'project_name' => $queueItem->project_name,
            'api_key'      => env('SMS_SERVER_API_KEY'),
            'secret_key'   => env('SMS_SERVER_SECRET_KEY'),
        ]);

        if ($response->successful()) {

            $queueItem->update([
                'status' => 'sent',
                'api_response' => $response->body(),
            ]);

        } else {

            $queueItem->update([
                'status' => 'failed',
                'api_response' => $response->body(),
            ]);

            throw new \Exception("SMS failed");
        }
    }
}
