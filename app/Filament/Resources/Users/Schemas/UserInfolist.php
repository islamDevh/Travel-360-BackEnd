<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات المستخدم')
                ->schema([
                    ImageEntry::make('image')
                        ->label('الصورة الشخصية')
                        ->getStateUsing(fn ($record) => $record->getFirstMediaUrl('image'))
                        ->circular(),

                    TextEntry::make('full_name')->label('الاسم الكامل'),
                    TextEntry::make('email')->label('البريد الإلكتروني'),
                    TextEntry::make('phone')->label('الهاتف'),

                    TextEntry::make('gender')
                        ->label('الجنس')
                        ->formatStateUsing(fn ($state) => match ($state) {
                            'male'   => 'ذكر',
                            'female' => 'أنثى',
                            default  => '-',
                        }),

                    TextEntry::make('type')
                        ->label('نوع الحساب')
                        ->badge()
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            'admin' => 'أدمن',
                            default => 'مستخدم',
                        })
                        ->color(fn (string $state): string => match ($state) {
                            'admin' => 'danger',
                            default => 'gray',
                        }),

                    TextEntry::make('registered_by')
                        ->label('طريقة التسجيل')
                        ->formatStateUsing(fn ($state) => match ($state) {
                            'email' => 'البريد الإلكتروني',
                            'phone' => 'الهاتف',
                            default => '-',
                        }),

                    TextEntry::make('created_at')->label('تاريخ التسجيل')->dateTime('Y-m-d H:i'),
                ])
                ->columns(2),
        ]);
    }
}
