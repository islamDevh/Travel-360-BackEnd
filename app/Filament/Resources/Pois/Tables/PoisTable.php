<?php

namespace App\Filament\Resources\Pois\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('الصورة')
                    ->getStateUsing(fn ($record) => $record->getFirstMediaUrl('image') ?: null),

                TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('rating')
                    ->label('التقييم')
                    ->numeric(locale: 'en')
                    ->sortable(),

                TextColumn::make('poiCategories.title')
                    ->label('التصنيفات')
                    ->badge(),

                TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make()->label('تعديل'),
                DeleteAction::make()->label('حذف'),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا توجد نقاط اهتمام')
            ->emptyStateIcon('heroicon-o-map-pin');
    }
}
