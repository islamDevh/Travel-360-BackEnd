<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['full_name'] = trim($data['first_name'].' '.$data['last_name']);
        $data['registered_by'] = filled($data['email'] ?? null) ? 'email' : 'phone';
        $data['email_verified_at'] = now();

        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إضافة المستخدم';
    }
}
