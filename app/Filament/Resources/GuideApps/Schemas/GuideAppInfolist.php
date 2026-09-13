<?php

namespace App\Filament\Resources\GuideApps\Schemas;

use App\Models\Language;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GuideAppInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات مقدم الطلب')
                ->schema([
                    TextEntry::make('user.full_name')->label('الاسم'),
                    TextEntry::make('user.email')->label('البريد الإلكتروني'),
                    TextEntry::make('phone')->label('الهاتف'),
                    TextEntry::make('address')->label('العنوان'),
                    TextEntry::make('country.name')->label('الدولة'),
                    TextEntry::make('area.name')->label('المنطقة'),
                ])
                ->columns(2),

            Section::make('الخبرة')
                ->schema([
                    TextEntry::make('experience')->label('الخبرات والشهادات')->columnSpanFull(),
                    TextEntry::make('years_experience')->label('سنين الخبرة'),
                    TextEntry::make('langs')
                        ->label('اللغات')
                        ->badge()
                        ->formatStateUsing(fn ($state) => Language::find($state)?->name ?? $state),
                    ImageEntry::make('image')->label('الصورة الشخصية')->getStateUsing(fn ($record) => $record->getFirstMediaUrl('image')),
                    TextEntry::make('cv')
                        ->label('السيرة الذاتية (CV)')
                        ->getStateUsing(fn ($record) => $record->getFirstMediaUrl('cv'))
                        ->url(fn ($record) => $record->getFirstMediaUrl('cv'))
                        ->openUrlInNewTab(),
                ])
                ->columns(2),

            Section::make('السيارة ورخصة القيادة')
                ->schema([
                    TextEntry::make('car_type')->label('نوع السيارة'),
                    TextEntry::make('car_number')->label('رقم لوحة السيارة'),
                    TextEntry::make('driving_license_expiry')->label('تاريخ انتهاء الرخصة')->date('Y-m-d'),
                    ImageEntry::make('driving_license')->label('رخصة القيادة')->getStateUsing(fn ($record) => $record->getFirstMediaUrl('driving_license')),
                ])
                ->columns(2)
                ->visible(fn ($record) => filled($record->car_type)),

            Section::make('حالة الطلب')
                ->schema([
                    TextEntry::make('status')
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
                        }),
                    TextEntry::make('comment')->label('سبب الرفض')->visible(fn ($record) => filled($record->comment)),
                    TextEntry::make('reviewer.full_name')->label('تمت المراجعة بواسطة')->visible(fn ($record) => filled($record->reviewed_by)),
                    TextEntry::make('reviewed_at')->label('تاريخ المراجعة')->dateTime('Y-m-d H:i')->visible(fn ($record) => filled($record->reviewed_at)),
                    TextEntry::make('created_at')->label('تاريخ التقديم')->dateTime('Y-m-d H:i'),
                ])
                ->columns(3),
        ]);
    }
}
