<?php

namespace App\Filament\Resources\GuideApps\Pages;

use App\Filament\Resources\GuideApps\GuideAppResource;
use Filament\Resources\Pages\ListRecords;

class ListGuideApps extends ListRecords
{
    protected static string $resource = GuideAppResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
