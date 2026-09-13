<?php

namespace App\Filament\Resources\TouristGuides\RelationManagers;

use App\Models\Activity;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GuideActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'guideActivities';

    protected static ?string $title = 'خدمات وأنشطة المرشد';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('activity_id')
                ->label('الخدمة/النشاط')
                ->options(Activity::pluck('title', 'id'))
                ->searchable()
                ->required(),

            TextInput::make('price')
                ->label('السعر')
                ->numeric()
                ->minValue(0)
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('activity.title')
                    ->label('الخدمة/النشاط')
                    ->searchable(),

                TextColumn::make('price')
                    ->label('السعر')
                    ->numeric(locale: 'en'),
            ])
            ->headerActions([
                CreateAction::make()->label('إضافة'),
            ])
            ->recordActions([
                EditAction::make()->label('تعديل'),
                DeleteAction::make()->label('حذف'),
            ]);
    }
}
