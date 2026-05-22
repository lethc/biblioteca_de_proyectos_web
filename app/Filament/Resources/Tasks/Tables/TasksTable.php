<?php

namespace App\Filament\Resources\Tasks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

/* importamos */
use Filament\Tables;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('project.title')
                    ->label('Proyecto')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                    }),

                Tables\Columns\TextColumn::make('progress')
                    ->label('Progreso')
                    ->suffix('%')
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('Fecha de inicio')
                    ->date(),

                Tables\Columns\TextColumn::make('due_date')
                    ->label('Fecha de entrega')
                    ->date(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->since(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Eliminar seleccionados'),
                ]),
            ]);
    }
}
