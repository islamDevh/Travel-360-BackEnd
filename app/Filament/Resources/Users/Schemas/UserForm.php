<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('بيانات المستخدم')
                ->columnSpanFull()
                ->schema([
                    TextInput::make('first_name')
                        ->label('الاسم الأول')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('last_name')
                        ->label('اسم العائلة')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->label('البريد الإلكتروني')
                        ->email()
                        ->maxLength(255),

                    TextInput::make('phone')
                        ->label('الهاتف')
                        ->tel()
                        ->maxLength(255),

                    TextInput::make('password')
                        ->label('كلمة المرور')
                        ->password()
                        ->revealable()
                        ->maxLength(255)
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state)),

                    Select::make('gender')
                        ->label('الجنس')
                        ->options([
                            'male'   => 'ذكر',
                            'female' => 'أنثى',
                        ]),

                    Select::make('type')
                        ->label('نوع الحساب')
                        ->options([
                            'user'  => 'مستخدم',
                            'admin' => 'أدمن',
                        ])
                        ->required(),
                ])
                ->columns(3),
        ]);
    }
}
