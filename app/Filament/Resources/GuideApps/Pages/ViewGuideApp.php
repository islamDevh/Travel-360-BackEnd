<?php

namespace App\Filament\Resources\GuideApps\Pages;

use App\Actions\SendEmailAction;
use App\Filament\Resources\GuideApps\GuideAppResource;
use App\Models\Guide;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewGuideApp extends ViewRecord
{
    protected static string $resource = GuideAppResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label('قبول')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->visible(fn (): bool => $this->record->status !== 'approved')
                ->requiresConfirmation()
                ->modalHeading('قبول طلب المرشد السياحي')
                ->action(function (SendEmailAction $sendEmailAction): void {
                    $this->record->update([
                        'status'       => 'approved',
                        'comment'      => null,
                        'reviewed_by'  => auth()->id(),
                        'reviewed_at'  => now(),
                    ]);

                    $this->record->user->update(['type' => 'guide']);

                    $guide = Guide::updateOrCreate(
                        ['user_id' => $this->record->user_id],
                        [
                            'phone'                  => $this->record->phone,
                            'address'                => $this->record->address,
                            'experience'             => $this->record->experience,
                            'langs'                  => $this->record->langs,
                            'years_experience'       => $this->record->years_experience,
                            'driving_license_expiry' => $this->record->driving_license_expiry,
                            'car_type'               => $this->record->car_type,
                            'car_number'             => $this->record->car_number,
                            'country_id'             => $this->record->country_id,
                            'area_id'                => $this->record->area_id,
                        ]
                    );

                    foreach (['image', 'cv', 'driving_license'] as $collection) {
                        if ($media = $this->record->getFirstMedia($collection)) {
                            $guide->clearMediaCollection($collection);
                            $media->copy($guide, $collection);
                        }
                    }

                    if ($email = $this->record->user->email) {
                        $sendEmailAction->execute(
                            $email,
                            'تم قبولك كمرشد سياحي',
                            'يسعدنا إبلاغك بأنه تم قبول طلبك للانضمام كمرشد سياحي بنجاح. يمكنك الآن البدء في استخدام مزايا المرشدين السياحيين داخل التطبيق.'
                        );
                    }

                    Notification::make()
                        ->title('تم قبول الطلب')
                        ->success()
                        ->send();

                    $this->refreshFormData(['status', 'comment', 'reviewed_by', 'reviewed_at']);
                }),

            Action::make('reject')
                ->label('رفض')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->visible(fn (): bool => $this->record->status !== 'rejected')
                ->requiresConfirmation()
                ->modalHeading('رفض طلب المرشد السياحي')
                ->schema([
                    Textarea::make('comment')
                        ->label('سبب الرفض')
                        ->required()
                        ->rows(4),
                ])
                ->action(function (array $data, SendEmailAction $sendEmailAction): void {
                    $this->record->update([
                        'status'      => 'rejected',
                        'comment'     => $data['comment'],
                        'reviewed_by' => auth()->id(),
                        'reviewed_at' => now(),
                    ]);

                    if ($email = $this->record->user->email) {
                        $sendEmailAction->execute(
                            $email,
                            'تم رفض طلبك للانضمام كمرشد سياحي',
                            "نأسف لإبلاغك بأنه تم رفض طلبك للانضمام كمرشد سياحي للسبب التالي:<br><br>{$data['comment']}"
                        );
                    }

                    Notification::make()
                        ->title('تم رفض الطلب')
                        ->success()
                        ->send();

                    $this->refreshFormData(['status', 'comment', 'reviewed_by', 'reviewed_at']);
                }),
        ];
    }
}
