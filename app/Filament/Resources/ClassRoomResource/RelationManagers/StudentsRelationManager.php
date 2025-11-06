<?php

namespace App\Filament\Resources\ClassRoomResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';
    protected static ?string $recordTitleAttribute = 'name';

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('parent_phone')->label('Parent Phone'),
            ])
            ->actions([
                Tables\Actions\Action::make('markAbsent')
                    ->label('Mark Absent')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        try {
                            // تأكد إن العلاقة attendances معرفة على الـ Student
                            if (! method_exists($record, 'attendances')) {
                                Log::error('Student model has no attendances() relation', ['student_id' => $record->id]);
                                return;
                            }

                            $today = now()->toDateString();

                            // حجز معرف المستخدم بشكل آمن (يرجع null لو مش مسجل)
                            $markedBy = Auth::id() ?? null;

                            // للتتبُّع: تسجيل في اللوق
                            Log::debug('StudentsRelationManager.markAbsent called', [
                                'student_id' => $record->id,
                                'marked_by' => $markedBy,
                                'date' => $today,
                            ]);

                            // أنشئ أو حدّث سجل الحضور/الغياب لليوم
                            $attendance = $record->attendances()->updateOrCreate(
                                ['date' => $today],
                                [
                                    'status' => 'absent',
                                    'marked_by' => $markedBy,
                                ]
                            );

                            Log::info('Attendance saved', ['attendance_id' => $attendance->id]);
                        } catch (\Throwable $e) {
                            Log::error('Error in markAbsent action: '.$e->getMessage(), [
                                'student_id' => $record->id,
                                'exception' => $e,
                            ]);

                            // لإعادة رمي الخطأ في حال تريده يظهر للمطور
                            throw $e;
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('markAbsentSelected')
                    ->label('Mark Absent Selected')
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {
                        $today = now()->toDateString();
                        $markedBy = Auth::id() ?? null;

                        foreach ($records as $student) {
                            // تحقق سريع من العلاقة قبل التنفيذ
                            if (! method_exists($student, 'attendances')) {
                                Log::warning('Skipping student: no attendances relation', ['student_id' => $student->id]);
                                continue;
                            }

                            $student->attendances()->updateOrCreate(
                                ['date' => $today],
                                [
                                    'status' => 'absent',
                                    'marked_by' => $markedBy,
                                ]
                            );
                        }

                        Log::info('Bulk markAbsentSelected completed', ['count' => count($records), 'marked_by' => $markedBy]);
                    }),
            ]);
    }
}
