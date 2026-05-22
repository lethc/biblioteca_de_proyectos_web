<?php

namespace App\Filament\Resources\Groups\Schemas;

use Filament\Schemas\Schema;
/* importamos */
use Filament\Forms;

class GroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->rows(4),
            ]);
    }
}
