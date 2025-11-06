<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SmsLogResource\Pages;
use App\Models\SmsLog;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class SmsLogResource extends Resource
{
    protected static ?string $model = SmsLog::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $navigationLabel = 'SMS Logs';
    protected static ?string $pluralLabel = 'SMS Logs';
    protected static ?string $modelLabel = 'SMS Log';

    // ✅ Admin و Teacher يشوفوا SMS Logs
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

    // ✅ ما حد يقدر يضيف (للعرض فقط)
    public static function canCreate(): bool
    {
        return false;
    }

    // ✅ ما حد يقدر يعدّل (للعرض فقط)
    public static function canEdit($record): bool
    {
        return false;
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('attendance.student.name')
                    ->label('Student')
                    ->sortable()
                    ->searchable()
                    ->placeholder('-')
                    ->description(fn ($record) => $record->attendance?->classRoom?->name),
                    
                TextColumn::make('to')
                    ->label('Phone Number')
                    ->sortable()
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-phone'),

                TextColumn::make('message')
                    ->label('Message')
                    ->limit(50)
                    ->wrap()
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'sent',
                        'danger' => 'failed',
                        'warning' => 'pending',
                        'info' => 'retrying',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'sent' => 'Sent',
                        'failed' => 'Failed',
                        'pending' => 'Pending',
                        'retrying' => 'Retrying',
                        default => $state,
                    }),

                TextColumn::make('provider')
                    ->label('Provider')
                    ->badge()
                    ->color('info')
                    ->toggleable(),

                TextColumn::make('provider_message_id')
                    ->label('Message ID')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('provider_response')
                    ->label('Provider Response')
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 30 ? $state : null;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sent_at')
                    ->label('Sent At')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'sent' => '✅ Sent',
                        'failed' => '❌ Failed',
                        'pending' => '⏳ Pending',
                        'retrying' => '🔄 Retrying',
                    ]),

                SelectFilter::make('provider')
                    ->label('Provider')
                    ->options([
                        'twilio' => 'Twilio',
                    ]),

                Tables\Filters\Filter::make('today')
                    ->label('Today Only')
                    ->query(fn ($query) => $query->whereDate('created_at', today())),

                Tables\Filters\Filter::make('date_range')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('from')
                            ->label('From Date'),
                        \Filament\Forms\Components\DatePicker::make('to')
                            ->label('To Date'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q) => $q->whereDate('created_at', '>=', $data['from']))
                            ->when($data['to'], fn($q) => $q->whereDate('created_at', '<=', $data['to']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                
                Tables\Actions\Action::make('retry')
                    ->label('Retry')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Retry sending SMS')
                    ->modalDescription('Are you sure you want to retry sending this message?')
                    ->visible(fn($record) => in_array($record->status, ['failed', 'pending']))
                    ->action(function($record) {
                        \App\Jobs\SendSmsJob::dispatch(
                            $record->to, 
                            $record->message, 
                            $record->attendance_id
                        );
                        
                        $record->update([
                            'status' => 'retrying',
                            'provider_response' => 'Retry queued at ' . now()->format('Y-m-d H:i:s'),
                        ]);
                    })
                    ->successNotificationTitle('Message queued for retry')
                    ->successNotification(
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('SMS Retry Queued')
                            ->body('The message has been queued for resending.')
                    ),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => Auth::user()?->hasRole('admin')),
                    
                    Tables\Actions\BulkAction::make('retry_all')
                        ->label('Retry Selected')
                        ->icon('heroicon-o-arrow-path')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if (in_array($record->status, ['failed', 'pending'])) {
                                    \App\Jobs\SendSmsJob::dispatch(
                                        $record->to,
                                        $record->message,
                                        $record->attendance_id
                                    );
                                    
                                    $record->update([
                                        'status' => 'retrying',
                                        'provider_response' => 'Bulk retry queued at ' . now()->format('Y-m-d H:i:s'),
                                    ]);
                                }
                            }
                        })
                        ->successNotificationTitle('Messages queued for retry'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSmsLogs::route('/'),
        ];
    }

    // ✅ المعلم يشوف بس الرسائل اللي أرسلها هو
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        $user = Auth::user();
        
        // إذا كان المستخدم معلم، يشوف بس الرسائل المرتبطة بسجلات الحضور اللي سجّلها
        if ($user && $user->hasRole('teacher')) {
            $query->whereHas('attendance', function (Builder $q) use ($user) {
                $q->where('marked_by', $user->id);
            });
        }
        
        return $query;
    }
}