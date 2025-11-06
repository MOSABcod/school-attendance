<?php

namespace App\Filament\Resources\ParentModelResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';
    protected static ?string $recordTitleAttribute = 'name';

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Student Name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('classRoom.name')
                    ->label('Classroom'),
            ])
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}
