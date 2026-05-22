<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Schemas\Schema;

/* importamos */
use Filament\Forms;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Descripción')
                    ->rows(4),

                Forms\Components\Select::make('status')
                    ->label('Estado')
                    ->options([
                        'pending' => 'Pendiente',
                        'in_progress' => 'En progreso',
                        'completed' => 'Completado',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('progress')
                    ->label('Progreso')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->maxValue(100),

                Forms\Components\DatePicker::make('start_date')
                    ->label('Fecha de inicio'),

                Forms\Components\DatePicker::make('due_date')
                    ->label('Fecha de entrega'),

                Forms\Components\Select::make('project_id')
                    ->label('Proyecto')
                    ->relationship('project', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
