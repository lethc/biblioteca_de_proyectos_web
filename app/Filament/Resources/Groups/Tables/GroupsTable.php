<?php

namespace App\Filament\Resources\Groups\Tables;

use Filament\Tables\Table;
/* importamos */
use Filament\Tables;

class GroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado en')
                    ->dateTime()
                    ->sortable(),
            ]);
    }
}
