<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Schemas\Schema;

/* importamos */
use Filament\Forms;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                /* USUARIO */
                Forms\Components\Select::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Descripción')
                    ->rows(4),

                Forms\Components\Textarea::make('objectives')
                    ->label('Objetivos')
                    ->rows(4),

                Forms\Components\TextInput::make('repository_url')
                    ->label('Repositorio')
                    ->url(),

                Forms\Components\Select::make('status')
                    ->label('Estado')
                    ->options([
                        'pending' => 'Pendiente',
                        'in_progress' => 'En progreso',
                        'completed' => 'Completado',
                    ])
                    ->required(),

                Forms\Components\Select::make('group_id')
                    ->label('Grupo')
                    ->relationship('group', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Select::make('technologies')
                    ->label('Tecnologías')
                    ->relationship('technologies', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload(),
            ]);
    }
}
