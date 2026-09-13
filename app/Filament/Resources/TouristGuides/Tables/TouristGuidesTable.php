<?php

namespace App\Filament\Resources\TouristGuides\Tables;

use App\Models\Language;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TouristGuidesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'country', 'area']))
            ->columns([
                TextColumn::make('user.full_name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->label('الهاتف')
                    ->searchable(),

                TextColumn::make('country.name')
                    ->label('الدولة')
                    ->searchable(),

                TextColumn::make('area.name')
                    ->label('المنطقة')
                    ->searchable(),

                TextColumn::make('years_experience')
                    ->label('سنين الخبرة')
                    ->numeric(locale: 'en')
                    ->sortable(),

                TextColumn::make('driving_license_expiry')
                    ->label('تاريخ انتهاء الرخصة')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn ($state) => $state && $state->isPast() ? 'danger' : 'success'),

                TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('country_id')
                    ->label('الدولة')
                    ->relationship('country', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('area_id')
                    ->label('المنطقة')
                    ->relationship('area', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('lang_id')
                    ->label('اللغة')
                    ->options(fn () => Language::pluck('name', 'id'))
                    ->searchable()
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $query, $value): Builder => $query->whereJsonContains('langs', (string) $value),
                    )),

                Filter::make('years_experience')
                    ->label('سنين الخبرة (على الأقل)')
                    ->schema([
                        TextInput::make('min_years_experience')
                            ->label('سنين الخبرة (على الأقل)')
                            ->numeric(),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['min_years_experience'] ?? null,
                        fn (Builder $query, $value): Builder => $query->where('years_experience', '>=', $value),
                    )),

                Filter::make('driving_license_expired')
                    ->label('رخصة القيادة منتهية')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('driving_license_expiry')->where('driving_license_expiry', '<', now())),
            ])
            ->recordActions([
                EditAction::make()->label('تعديل'),
                DeleteAction::make()->label('حذف'),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا يوجد مرشدون سياحيون')
            ->emptyStateDescription('ابدأ بإضافة أول مرشد سياحي')
            ->emptyStateIcon('heroicon-o-user-group');
    }
}
