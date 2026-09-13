<?php

namespace App\Filament\Resources\TouristGuides\Pages;

use App\Filament\Resources\TouristGuides\TouristGuideResource;
use App\Models\GuideApp;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class EditTouristGuide extends EditRecord
{
    protected static string $resource = TouristGuideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('previousApplications')
                ->label('طلبات التقديم السابقة')
                ->icon('heroicon-o-clock')
                ->color('gray')
                ->visible(fn (): bool => filled($this->record->user_id) && GuideApp::where('user_id', $this->record->user_id)->exists())
                ->modalHeading('طلبات التقديم السابقة')
                ->modalWidth('3xl')
                ->modalContent(fn () => view('filament.guide-previous-applications', [
                    'applications' => GuideApp::where('user_id', $this->record->user_id)->with('reviewer')->latest()->get(),
                ]))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('إغلاق'),

            DeleteAction::make()->label('حذف'),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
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

        $record->update($data);

        $record->user?->update(['type' => 'guide']);

        return $record;
    }
}
