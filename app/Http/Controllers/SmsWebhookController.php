<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SmsLog;
use Illuminate\Http\Response;

class SmsWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Twilio يرسل parameters مثل MessageSid و MessageStatus
        $messageSid = $request->input('MessageSid') ?? $request->input('messageSid');
        $status = $request->input('MessageStatus') ?? $request->input('status');

        if ($messageSid) {
            $log = SmsLog::where('provider_message_id', $messageSid)->first();
            if ($log) {
                $log->update([
                    'status' => $status,
                    'provider_response' => json_encode($request->all()),
                    'delivered_at' => $status === 'delivered' ? now() : $log->delivered_at,
                ]);
            }
        }

        // Twilio يتوقع 200 OK
        return response('OK', Response::HTTP_OK);
    }
}
