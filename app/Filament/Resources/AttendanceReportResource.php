<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceReportResource\Pages;
use App\Filament\Resources\AttendanceReportResource\RelationManagers;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class AttendanceReportResource extends Resource
{
    protected static ?string $model = Attendance::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Attendance Reports';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $pluralLabel = 'Attendance Reports';
    protected static ?string $modelLabel = 'Attendance Report';

    // ✅ Admin و Teacher يشوفوا التقارير
    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['admin', 'teacher']);
    }

    // ✅ Admin و Teacher يقدروا يدخلوا
    public static function canViewAny(): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['admin', 'teacher']);
    }

    // ✅ ما حد يقدر يضيف من التقارير (للعرض فقط)
    public static function canCreate(): bool
    {
        return false;
    }

    // ✅ بس Admin يقدر يعدّل
    public static function canEdit($record): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasRole('admin');
    }

    // ✅ بس Admin يقدر يحذف
    public static function canDelete($record): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasRole('admin');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // للعرض فقط
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')
                    ->label('Student')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('student.classRoom.name')
                    ->label('Class Room')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('date')
                    ->label('Date')
                    ->date('Y-m-d')
                    ->sortable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'present',
                        'danger' => 'absent',
                        'warning' => 'late',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'present' => 'Present',
                        'absent' => 'Absent',
                        'late' => 'Late',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('markedBy.name')
                    ->label('Marked By')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('notified')
                    ->label('Notified')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Recorded At')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                // فلتر حسب الصف
                Tables\Filters\SelectFilter::make('class_room_id')
                    ->label('Class Room')
                    ->relationship('student.classRoom', 'name')
                    ->searchable()
                    ->preload(),

                // فلتر حسب الطالب
                Tables\Filters\SelectFilter::make('student_id')
                    ->label('Student')
                    ->relationship('student', 'name')
                    ->searchable()
                    ->preload(),
                
                // فلتر حسب الحالة
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'present' => 'Present',
                        'absent' => 'Absent',
                        'late' => 'Late',
                    ]),

                // فلتر حسب المعلم
                Tables\Filters\SelectFilter::make('marked_by')
                    ->label('Marked By')
                    ->relationship('markedBy', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => Auth::user()?->hasRole('admin')),

                // فلتر حسب التاريخ
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('From Date')
                            ->default(now()->startOfMonth()),
                        Forms\Components\DatePicker::make('to')
                            ->label('To Date')
                            ->default(now()),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q) => $q->whereDate('date', '>=', $data['from']))
                            ->when($data['to'], fn($q) => $q->whereDate('date', '<=', $data['to']));
                    }),

                // فلتر للإشعارات
                Tables\Filters\TernaryFilter::make('notified')
                    ->label('Notification Status')
                    ->placeholder('All')
                    ->trueLabel('Notified')
                    ->falseLabel('Not Notified'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn () => Auth::user()?->hasRole('admin')),
            ])
            ->headerActions([
                \pxlrbt\FilamentExcel\Actions\Tables\ExportAction::make()
                    ->label('Export')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->exports([
                        \pxlrbt\FilamentExcel\Exports\ExcelExport::make()
                            ->label('Export as Excel (XLSX)')
                            ->fromTable()
                            ->withFilename(fn () => 'attendance_report_' . now()->format('Y-m-d'))
                            ->withWriterType(\Maatwebsite\Excel\Excel::XLSX),

                        \pxlrbt\FilamentExcel\Exports\ExcelExport::make()
                            ->label('Export as CSV')
                            ->fromTable()
                            ->withFilename(fn () => 'attendance_report_' . now()->format('Y-m-d'))
                            ->withWriterType(\Maatwebsite\Excel\Excel::CSV),

                        \pxlrbt\FilamentExcel\Exports\ExcelExport::make()
                            ->label('Export as PDF')
                            ->fromTable()
                            ->withFilename(fn () => 'attendance_report_' . now()->format('Y-m-d'))
                            ->withWriterType(\Maatwebsite\Excel\Excel::DOMPDF),
                    ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => Auth::user()?->hasRole('admin')),
                    \pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction::make()
                        ->label('Export Selected')
                        ->icon('heroicon-o-arrow-down-tray'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendanceReports::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // إذا كان المستخدم معلم، يشوف بس السجلات اللي سجّلها هو
        if (Auth::user()?->hasRole('teacher')) {
            $query->where('marked_by', Auth::id());
        }
        
        return $query;
    }
}