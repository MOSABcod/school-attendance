<?php

namespace App\Filament\Resources\AttendanceResource\Pages;

use App\Filament\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\SmsLog;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Actions\Action::make('notifyParent')
                ->label('إرسال إشعار لولي الأمر')
                ->icon('heroicon-o-paper-airplane')
                ->requiresConfirmation()
                ->action(function (Attendance $record) {

                    // ✅ التحقق من حالة الغياب
                    if ($record->status !== 'absent') {
                        Notification::make()
                            ->title('هذا الطالب ليس غائبًا')
                            ->warning()
                            ->send();
                        return;
                    }

                    // ✅ الحصول على رقم ولي الأمر
                    $student = $record->student;
                    $phone = $student->parent_phone ?? null;

                    if (!$phone) {
                        Notification::make()
                            ->title('رقم ولي الأمر غير متوفر لهذا الطالب')
                            ->danger()
                            ->send();
                        return;
                    }

                    // ✅ محتوى الرسالة
                    $message = "تنبيه: الطالب {$student->name} غاب عن المدرسة بتاريخ {$record->date}.";

                    // ✅ إنشاء سجل في sms_logs (بدون إرسال فعلي)
                    SmsLog::create([
                        'attendance_id' => $record->id,
                        'to' => $phone,
                        'message' => $message,
                        'status' => 'pending',
                        'provider' => 'test-mode',
                        'provider_message_id' => 'manual-' . uniqid(),
                        'provider_response' => json_encode(['simulated' => true]),
                        'sent_at' => now(),
                    ]);

                    // ✅ تحديث حالة الإشعار
                    $record->update([
                        'notified' => true,
                        'notified_at' => now(),
                    ]);

                    // ✅ إشعار Filament
                    Notification::make()
                        ->title('تم إرسال إشعار لولي الأمر بنجاح')
                        ->success()
                        ->send();
                }),
        ];
    }
}
