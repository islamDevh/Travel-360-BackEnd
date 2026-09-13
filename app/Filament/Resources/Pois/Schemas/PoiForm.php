<?php

namespace App\Filament\Resources\Pois\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PoiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('الاسم')
                ->required()
                ->maxLength(255),

            TextInput::make('lat')
                ->label('خط العرض')
                ->numeric()
                ->required(),

            TextInput::make('lng')
                ->label('خط الطول')
                ->numeric()
                ->required(),

            TextInput::make('rating')
                ->label('التقييم')
                ->numeric()
                ->minValue(0)
                ->maxValue(5),

            Select::make('poiCategories')
                ->label('التصنيفات')
                ->relationship('poiCategories', 'title')
                ->multiple()
                ->searchable()
                ->preload(),

            SpatieMediaLibraryFileUpload::make('image')
                ->label('الصورة')
                ->collection('image')
                ->image()
                ->downloadable()
                ->openable()
                ->required(fn (string $operation): bool => $operation === 'create')
                ->columnSpanFull(),
        ]);
    }
}
