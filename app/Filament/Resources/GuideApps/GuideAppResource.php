<?php

namespace App\Filament\Resources\GuideApps;

use App\Filament\Resources\GuideApps\Pages\ListGuideApps;
use App\Filament\Resources\GuideApps\Pages\ViewGuideApp;
use App\Filament\Resources\GuideApps\Schemas\GuideAppInfolist;
use App\Filament\Resources\GuideApps\Tables\GuideAppsTable;
use App\Models\GuideApp;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class GuideAppResource extends Resource
{
    protected static ?string $model = GuideApp::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'طلبات المرشدين السياحيين';

    protected static ?string $modelLabel = 'طلب مرشد سياحي';

    protected static ?string $pluralModelLabel = 'طلبات المرشدين السياحيين';

    public static function infolist(Schema $schema): Schema
    {
        return GuideAppInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuideAppsTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGuideApps::route('/'),
            'view'  => ViewGuideApp::route('/{record}'),
        ];
    }
}
