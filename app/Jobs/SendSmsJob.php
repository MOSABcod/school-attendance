<?php

namespace App\Jobs;

use App\Services\SmsService;
use App\Models\SmsLog;
use App\Models\Attendance;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $phone;
    protected string $message;
    protected ?int $attendanceId;

    public function __construct(string $phone, string $message, ?int $attendanceId = null)
    {
        $this->phone = $phone;
        $this->message = $message;
        $this->attendanceId = $attendanceId;
    }

    public function handle(SmsService $sms)
    {
        // سجل محاولة
        $log = SmsLog::create([
            'attendance_id' => $this->attendanceId,
            'to' => $this->phone,
            'message' => $this->message,
            'provider' => 'twilio',
            'status' => 'pending',
        ]);

        // رابط الـ statusCallback لـ Twilio
        $statusCallback = config('app.url') . '/api/sms/twilio/callback';

        $result = $sms->send($this->phone, $this->message, $statusCallback);

        if (!empty($result['success'])) {
            $log->update([
                'provider_message_id' => $result['sid'] ?? null,
                'status' => 'sent',
                'provider_response' => json_encode($result['response'] ?? $result),
                'sent_at' => now(),
            ]);

            // ✅ تحديث حالة Attendance
            if ($this->attendanceId) {
                Attendance::find($this->attendanceId)?->update([
                    'notified' => true,
                    'notified_at' => now(),
                ]);
            }
        } else {
            $log->update([
                'status' => 'failed',
                'provider_response' => $result['error'] ?? 'Unknown error',
            ]);
        }
    }

    /**
     * معالجة الفشل
     */
    public function failed(\Throwable $exception)
    {
        SmsLog::where('attendance_id', $this->attendanceId)
            ->where('to', $this->phone)
            ->latest()
            ->first()
            ?->update([
                'status' => 'failed',
                'provider_response' => 'Job failed: ' . $exception->getMessage(),
            ]);
    }
}