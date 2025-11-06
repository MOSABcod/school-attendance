<?php

namespace App\Filament\Resources\AttendanceResource\Pages;

use App\Filament\Resources\AttendanceResource;
use App\Jobs\SendSmsJob;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class CreateAttendance extends CreateRecord
{
    protected static string $resource = AttendanceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // ✅ احفظ المعلم اللي سجّل الحضور
        $data['marked_by'] = Auth::id();

        return $data;
    }

    // ✅ بعد الحفظ، أرسل الإشعار تلقائياً
    protected function afterCreate(): void
    {
        $attendance = $this->record;

        // ✅ أرسل رسالة فقط إذا كان الطالب غائب أو متأخر
        if (in_array($attendance->status, ['absent', 'late'])) {
            $this->sendSmsNotification($attendance);
        }
    }

    /**
     * إرسال إشعار SMS لولي الأمر
     */
    protected function sendSmsNotification($attendance): void
    {
        try {
            $student = $attendance->student;
            
            // ✅ تحقق من وجود رقم الهاتف
            if (!$student || !$student->parent_phone) {
                Notification::make()
                    ->warning()
                    ->title('No Phone Number')
                    ->body("Student {$student->name} doesn't have a parent phone number.")
                    ->send();
                return;
            }

            // ✅ إنشاء الرسالة
            $statusArabic = match($attendance->status) {
                'absent' => 'غائب',
                'late' => 'متأخر',
                default => $attendance->status,
            };

            $message = "عزيزي ولي الأمر،\n";
            $message .= "نود إعلامكم بأن الطالب/ة: {$student->name}\n";
            $message .= "الصف: {$student->classRoom->name}\n";
            $message .= "الحالة: {$statusArabic}\n";
            $message .= "التاريخ: " . $attendance->date->format('Y-m-d') . "\n";
            $message .= "\nشكراً لتعاونكم.";

            // ✅ إرسال الرسالة عبر Queue
            SendSmsJob::dispatch(
                $student->parent_phone,
                $message,
                $attendance->id
            );

            // ✅ إشعار نجاح
            Notification::make()
                ->success()
                ->title('SMS Notification Queued')
                ->body("A notification has been sent to {$student->name}'s parent.")
                ->send();

        } catch (\Exception $e) {
            // ✅ إشعار خطأ
            Notification::make()
                ->danger()
                ->title('SMS Sending Failed')
                ->body('Error: ' . $e->getMessage())
                ->send();
        }
    }

    // ✅ رسالة نجاح مخصصة
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Attendance recorded successfully';
    }

    // ✅ إعادة توجيه بعد الحفظ
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}