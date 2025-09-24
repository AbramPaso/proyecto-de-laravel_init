<?php

namespace App\Filament\Resources\Productos\Schemas;

use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProductoForm extends Schema
{
    public function fields(): array
    {
        return [
            TextInput::make('nombre')
                ->label('Nombre')
                ->required()
                ->maxLength(255),
            Textarea::make('descripcion')
                ->label('Descripción')
                ->required(),
            TextInput::make('precio')
                ->label('Precio')
                ->numeric()
                ->required(),
            TextInput::make('stock')
                ->label('Stock')
                ->numeric()
                ->required(),
        ];
    }
}
