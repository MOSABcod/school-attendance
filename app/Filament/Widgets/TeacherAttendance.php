<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class TeacherAttendance extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // ✅ جيب الحضور اللي سجّله المعلم الحالي فقط
                Attendance::query()
                    ->where('marked_by', Auth::id())
                    ->with(['student', 'classRoom'])
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('student.name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('classRoom.name')
                    ->label('الصف')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'success' => 'present',
                        'danger' => 'absent',
                        'warning' => 'late',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'present' => 'حاضر',
                        'absent' => 'غائب',
                        'late' => 'متأخر',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('date')
                    ->label('التاريخ')
                    ->date('Y-m-d')
                    ->sortable(),

                Tables\Columns\IconColumn::make('notified')
                    ->label('تم الإشعار')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('وقت التسجيل')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'present' => 'حاضر',
                        'absent' => 'غائب',
                        'late' => 'متأخر',
                    ]),

                Tables\Filters\Filter::make('today')
                    ->label('اليوم فقط')
                    ->query(fn (Builder $query): Builder => $query->whereDate('date', today())),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->heading('سجل الحضور والغياب')
            ->description('آخر السجلات التي قمت بإدخالها');
    }

    // ✅ فقط المعلمين يشوفوا هالـ Widget
    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->hasRole('teacher');
    }
}