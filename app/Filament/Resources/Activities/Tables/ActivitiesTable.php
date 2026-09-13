<?php

namespace App\Filament\Resources\Activities\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('السعر')
                    ->numeric(locale: 'en')
                    ->sortable(),

                TextColumn::make('categories.title')
                    ->label('التصنيفات')
                    ->badge(),

                TextColumn::make('creator.full_name')
                    ->label('أضيف بواسطة'),
            ])
            ->recordActions([
                EditAction::make()->label('تعديل'),
                DeleteAction::make()->label('حذف'),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا توجد خدمات أو أنشطة')
            ->emptyStateIcon('heroicon-o-sparkles');
    }
}
