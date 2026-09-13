<?php

namespace App\Filament\Resources\GuideApps\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GuideAppsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'country', 'area']))
            ->columns([
                TextColumn::make('user.full_name')
                    ->label('مقدم الطلب')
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

                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'approved' => 'مقبول',
                        'rejected' => 'مرفوض',
                        default    => 'قيد الانتظار',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default    => 'warning',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاريخ التقديم')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'pending'  => 'قيد الانتظار',
                        'approved' => 'مقبول',
                        'rejected' => 'مرفوض',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('عرض'),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا توجد طلبات مرشدين سياحيين')
            ->emptyStateIcon('heroicon-o-identification');
    }
}
