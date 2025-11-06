<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use App\Models\Attendance;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class ParentStudentOverview extends BaseWidget
{
    protected static ?string $heading = 'أبنائي - سجل الحضور والغياب';
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 1;

    public function table(Table $table): Table
    {
        $user = Auth::user();
        
        // جيب الـ ParentModel الخاص بالمستخدم
        $parentModel = $user?->parentProfile;

        return $table
            ->query(
                // ✅ فقط الطلاب اللي ولي أمرهم هو المستخدم الحالي
                Student::query()
                    ->where('parent_id', $parentModel?->id)
                    ->with(['classRoom', 'attendances' => function ($query) {
                        $query->latest()->limit(10);
                    }])
            )
            ->columns([
                TextColumn::make('name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('classRoom.name')
                    ->label('الصف')
                    ->badge()
                    ->color('info'),

                TextColumn::make('latest_attendance')
                    ->label('آخر حضور')
                    ->getStateUsing(function (Student $record) {
                        $latest = $record->attendances()->latest()->first();
                        return $latest ? $latest->date->format('Y-m-d') : 'لا يوجد';
                    }),

                BadgeColumn::make('latest_status')
                    ->label('الحالة')
                    ->getStateUsing(function (Student $record) {
                        $latest = $record->attendances()->latest()->first();
                        return $latest ? $latest->status : 'unknown';
                    })
                    ->colors([
                        'success' => 'present',
                        'danger' => 'absent',
                        'warning' => 'late',
                        'secondary' => 'unknown',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'present' => 'حاضر',
                        'absent' => 'غائب',
                        'late' => 'متأخر',
                        default => 'غير معروف',
                    }),

                TextColumn::make('total_absent')
                    ->label('أيام الغياب')
                    ->getStateUsing(function (Student $record) {
                        return $record->attendances()
                            ->where('status', 'absent')
                            ->count();
                    })
                    ->badge()
                    ->color('danger'),

                TextColumn::make('total_late')
                    ->label('أيام التأخير')
                    ->getStateUsing(function (Student $record) {
                        return $record->attendances()
                            ->where('status', 'late')
                            ->count();
                    })
                    ->badge()
                    ->color('warning'),
            ])
            ->actions([
                Tables\Actions\Action::make('view_full_attendance')
                    ->label('سجل كامل')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Student $record): string => route('filament.parent.resources.students.view', $record))
                    ->openUrlInNewTab(),
            ])
            ->emptyStateHeading('لا يوجد أبناء مسجلين')
            ->emptyStateDescription('لم يتم ربط أي طالب بحسابك بعد.');
    }

    // ✅ فقط أولياء الأمور يشوفوا هالـ Widget
    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->hasRole('parent');
    }
}