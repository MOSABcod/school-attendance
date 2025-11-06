<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'School Management';
    protected static ?string $pluralLabel = 'Students';
    protected static ?string $modelLabel = 'Student';

    // ✅ Admin و Teacher يشوفوا الطلاب في القائمة
    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['admin', 'teacher']);
    }

    // ✅ Admin و Teacher يقدروا يدخلوا على الصفحة
    public static function canViewAny(): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['admin', 'teacher']);
    }

    // ✅ بس Admin يقدر يضيف طالب
    public static function canCreate(): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasRole('admin');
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
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Student Name')
                    ->required()
                    ->maxLength(255),
                    
                TextInput::make('parent_phone')
                    ->label('Parent Phone')
                    ->tel()
                    ->placeholder('+962 7X XXX XXXX')
                    ->maxLength(20)
                    ->required()
                    ->rule('regex:/^\+9627\d{8}$/') // ✅ التحقق من الصيغة
                    ->helperText('Format: +962 7X XXX XXXX (must start with +9627)')
                    ->validationMessages([
                      'regex' => 'Phone number must be in format: +962 7X XXX XXXX',
                    ]),  
                    
                Select::make('class_room_id')
                    ->label('Class Room')
                    ->relationship('classRoom', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->label('ID'),
                    
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Student Name'),
                    
                TextColumn::make('parent_phone')
                    ->label('Parent Phone')
                    ->copyable(),
                    
                TextColumn::make('classRoom.name')
                    ->label('Class Room')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('info'),
                    
                TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('class_room_id')
                    ->label('Filter by Class')
                    ->relationship('classRoom', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}