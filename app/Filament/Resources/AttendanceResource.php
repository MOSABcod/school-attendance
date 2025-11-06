<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceResource\Pages;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'School Management';
    protected static ?string $navigationLabel = 'Attendance Records';
    protected static ?string $pluralLabel = 'Attendance Records';
    protected static ?string $modelLabel = 'Attendance Record';

    // ✅ Admin و Teacher يشوفوا الحضور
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

    // ✅ Admin و Teacher يقدروا يضيفوا
    public static function canCreate(): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['admin', 'teacher']);
    }

    // ✅ Admin و Teacher يقدروا يعدلوا
    public static function canEdit($record): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['admin', 'teacher']);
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
        return $form->schema([
            Forms\Components\Select::make('student_id')
                ->label('Student')
                ->relationship('student', 'name')
                ->searchable()
                ->preload()
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    // تلقائياً جيب الصف تبع الطالب
                    if ($state) {
                        $student = \App\Models\Student::find($state);
                        if ($student) {
                            $set('class_room_id', $student->class_room_id);
                        }
                    }
                }),

            Forms\Components\Select::make('class_room_id')
                ->label('Class Room')
                ->relationship('classRoom', 'name')
                ->searchable()
                ->preload()
                ->required()
                ->disabled(fn ($get) => !empty($get('student_id'))),

            Forms\Components\DatePicker::make('date')
                ->label('Date')
                ->required()
                ->default(now())
                ->maxDate(now()),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'present' => 'Present',
                    'absent' => 'Absent',
                    'late' => 'Late',
                ])
                ->required()
                ->default('present')
                ->reactive(),

            Forms\Components\Toggle::make('notified')
                ->label('Notified')
                ->default(false)
                ->disabled()
                ->dehydrated(false)
                ->helperText('Notifications are sent automatically'),

            Forms\Components\DateTimePicker::make('notified_at')
                ->label('Notified At')
                ->disabled()
                ->dehydrated(false)
                ->visible(fn ($record) => $record?->notified),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('classRoom.name')
                    ->label('Class Room')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\BadgeColumn::make('status')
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

                Tables\Columns\IconColumn::make('notified')
                    ->label('Notified')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date('Y-m-d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('markedBy.name')
                    ->label('Marked By')
                    ->sortable()
                    ->toggleable()
                    ->visible(fn () => Auth::user()?->hasRole('admin')),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'present' => 'Present',
                        'absent' => 'Absent',
                        'late' => 'Late',
                    ]),

                Tables\Filters\SelectFilter::make('class_room_id')
                    ->label('Class Room')
                    ->relationship('classRoom', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('today')
                    ->label('Today Only')
                    ->query(fn ($query) => $query->whereDate('date', today())),

                Tables\Filters\TernaryFilter::make('notified')
                    ->label('Notification Status')
                    ->placeholder('All')
                    ->trueLabel('Notified')
                    ->falseLabel('Not Notified'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => Auth::user()?->hasRole('admin')),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => Auth::user()?->hasRole('admin')),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        
        // إذا كان المستخدم معلم، يشوف بس السجلات اللي سجّلها هو
        if (Auth::user()?->hasRole('teacher')) {
            $query->where('marked_by', Auth::id());
        }
        
        return $query;
    }
}