<?php

namespace App\Filament\Resources\Technologies\Schemas;

use Filament\Schemas\Schema;
/* importamos */
use Filament\Forms;

class TechnologyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('category')
                    ->label('Categoría')
                    ->maxLength(255),
            ]);
    }
}
