<?php
namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;
use Exception;


class SmsService
{
     protected Client $client;
    protected string $from;

    public function __construct()
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $this->from = config('services.twilio.from');

        $this->client = new Client($sid, $token);
    }

    /**
     * إرسال رسالة عبر Twilio
     * يُرجع مصفوفة: ['success' => bool, 'sid' => string|null, 'response' => array|null, 'error' => string|null]
     */
    public function send(string $to, string $message, ?string $statusCallbackUrl = null): array
    {
        try {
            $options = [
                'from' => $this->from,
                'body' => $message,
            ];

            // إن وُجد callback ضعها لتلقّي حالة التسليم
            if ($statusCallbackUrl) {
                $options['statusCallback'] = $statusCallbackUrl;
            }

            $msg = $this->client->messages->create($to, $options);

            return [
                'success' => true,
                'sid' => $msg->sid ?? null,
                'response' => $msg->toArray(),
            ];
        } catch (\Throwable $e) {
            Log::error('Twilio send error: '.$e->getMessage(), ['to' => $to]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
