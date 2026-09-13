<?php

namespace App\Filament\Resources\Pois;

use App\Filament\Resources\Pois\Pages\CreatePoi;
use App\Filament\Resources\Pois\Pages\EditPoi;
use App\Filament\Resources\Pois\Pages\ListPois;
use App\Filament\Resources\Pois\Schemas\PoiForm;
use App\Filament\Resources\Pois\Tables\PoisTable;
use App\Models\Poi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PoiResource extends Resource
{
    protected static ?string $model = Poi::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static string|UnitEnum|null $navigationGroup = 'الإعدادات';

    protected static ?int $navigationSort = 16;

    protected static ?string $navigationLabel = 'نقاط الاهتمام';

    protected static ?string $modelLabel = 'نقطة اهتمام';

    protected static ?string $pluralModelLabel = 'نقاط الاهتمام';

    public static function form(Schema $schema): Schema
    {
        return PoiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoisTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPois::route('/'),
            'create' => CreatePoi::route('/create'),
            'edit'   => EditPoi::route('/{record}/edit'),
        ];
    }
}
