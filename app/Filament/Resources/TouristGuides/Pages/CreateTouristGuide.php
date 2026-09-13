<?php

namespace App\Filament\Resources\TouristGuides\Pages;

use App\Filament\Resources\TouristGuides\TouristGuideResource;
use App\Models\Guide;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreateTouristGuide extends CreateRecord
{
    protected static string $resource = TouristGuideResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إضافة المرشد السياحي';
    }

    protected function handleRecordCreation(array $data): Model
    {
        $newUserFirstName = $data['new_user_first_name'] ?? null;
        $newUserLastName  = $data['new_user_last_name'] ?? null;
        $newUserEmail     = $data['new_user_email'] ?? null;
        $newUserPassword  = $data['new_user_password'] ?? null;

        unset(
            $data['new_user_first_name'], $data['new_user_last_name'],
            $data['new_user_email'], $data['new_user_password']
        );

        if (blank($data['user_id'] ?? null)) {
            $user = User::create([
                'first_name'        => $newUserFirstName,
                'last_name'         => $newUserLastName,
                'full_name'         => trim($newUserFirstName . ' ' . $newUserLastName),
                'email'             => $newUserEmail,
                'phone'             => $data['phone'] ?? null,
                'password'          => Hash::make($newUserPassword),
                'registered_by'     => filled($newUserEmail) ? 'email' : 'phone',
                'email_verified_at' => now(),
                'type'              => 'guide',
            ]);

            $data['user_id'] = $user->id;
        }

        /** @var Guide $guide */
        $guide = Guide::create($data);

        $guide->user?->update(['type' => 'guide']);

        return $guide;
    }
}
