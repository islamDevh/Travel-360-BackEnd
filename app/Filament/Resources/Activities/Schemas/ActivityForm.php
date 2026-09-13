<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('العنوان')
                ->required()
                ->maxLength(255),

            TextInput::make('price')
                ->label('السعر')
                ->numeric()
                ->minValue(0)
                ->required(),

            Select::make('categories')
                ->label('التصنيفات')
                ->relationship('categories', 'title')
                ->multiple()
                ->searchable()
                ->preload(),

            Textarea::make('description')
                ->label('الوصف')
                ->columnSpanFull(),
        ]);
    }
}
