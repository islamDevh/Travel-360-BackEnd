<?php

namespace App\Filament\Resources\TouristGuides\Schemas;

use App\Models\Language;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TouristGuideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات مقدم الطلب')
                ->schema([
                    Select::make('user_id')
                        ->label('اختر مستخدم موجود (اختياري)')
                        ->relationship('user', 'full_name', fn ($query) => $query->where('type', '!=', 'admin'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->columnSpanFull(),

                    TextInput::make('new_user_first_name')
                        ->label('الاسم الأول (لمستخدم جديد)')
                        ->maxLength(255)
                        ->visible(fn (callable $get): bool => blank($get('user_id')))
                        ->required(fn (callable $get): bool => blank($get('user_id'))),

                    TextInput::make('new_user_last_name')
                        ->label('اسم العائلة (لمستخدم جديد)')
                        ->maxLength(255)
                        ->visible(fn (callable $get): bool => blank($get('user_id')))
                        ->required(fn (callable $get): bool => blank($get('user_id'))),

                    TextInput::make('new_user_email')
                        ->label('البريد الإلكتروني (لمستخدم جديد)')
                        ->email()
                        ->maxLength(255)
                        ->visible(fn (callable $get): bool => blank($get('user_id'))),

                    TextInput::make('new_user_password')
                        ->label('كلمة المرور (لمستخدم جديد)')
                        ->password()
                        ->revealable()
                        ->maxLength(255)
                        ->visible(fn (callable $get): bool => blank($get('user_id')))
                        ->required(fn (callable $get): bool => blank($get('user_id'))),

                    TextInput::make('phone')
                        ->label('الهاتف')
                        ->required()
                        ->maxLength(20),

                    TextInput::make('address')
                        ->label('العنوان')
                        ->required()
                        ->maxLength(255),

                    Select::make('country_id')
                        ->label('الدولة')
                        ->relationship('country', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('area_id')
                        ->label('المنطقة')
                        ->relationship('area', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    SpatieMediaLibraryFileUpload::make('image')
                        ->label('الصورة الشخصية')
                        ->collection('image')
                        ->image()
                        ->downloadable()
                        ->openable()
                        ->required(fn (string $operation): bool => $operation === 'create'),
                ])
                ->columns(2),

            Section::make('الخبرة')
                ->schema([
                    Textarea::make('experience')
                        ->label('الخبرات والشهادات')
                        ->required()
                        ->columnSpanFull(),

                    TextInput::make('years_experience')
                        ->label('سنين الخبرة')
                        ->numeric()
                        ->minValue(0)
                        ->required(),

                    Select::make('langs')
                        ->label('اللغات')
                        ->multiple()
                        ->options(Language::pluck('name', 'id'))
                        ->required(),

                    SpatieMediaLibraryFileUpload::make('cv')
                        ->label('السيرة الذاتية (CV)')
                        ->collection('cv')
                        ->acceptedFileTypes(['application/pdf'])
                        ->downloadable()
                        ->openable()
                        ->required(fn (string $operation): bool => $operation === 'create'),
                ])
                ->columns(2),

            Section::make('السيارة ورخصة القيادة')
                ->schema([
                    Toggle::make('has_car')
                        ->label('يمتلك سيارة')
                        ->live()
                        ->dehydrated(false)
                        ->afterStateHydrated(fn (Toggle $component, $record) => $component->state($record ? filled($record->car_type) : false)),

                    TextInput::make('car_type')
                        ->label('نوع السيارة')
                        ->maxLength(100)
                        ->visible(fn (callable $get): bool => (bool) $get('has_car'))
                        ->required(fn (callable $get): bool => (bool) $get('has_car')),

                    TextInput::make('car_number')
                        ->label('رقم لوحة السيارة')
                        ->maxLength(50)
                        ->visible(fn (callable $get): bool => (bool) $get('has_car'))
                        ->required(fn (callable $get): bool => (bool) $get('has_car')),

                    DatePicker::make('driving_license_expiry')
                        ->label('تاريخ انتهاء الرخصة')
                        ->native(false)
                        ->visible(fn (callable $get): bool => (bool) $get('has_car'))
                        ->required(fn (callable $get): bool => (bool) $get('has_car')),

                    SpatieMediaLibraryFileUpload::make('driving_license')
                        ->label('رخصة القيادة')
                        ->collection('driving_license')
                        ->image()
                        ->downloadable()
                        ->openable()
                        ->visible(fn (callable $get): bool => (bool) $get('has_car'))
                        ->required(fn (callable $get, string $operation): bool => $operation === 'create' && (bool) $get('has_car')),
                ])
                ->columns(2),
        ]);
    }
}
