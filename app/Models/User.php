<?php

namespace App\Models;

use Carbon\Carbon;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class User extends Authenticatable implements FilamentUser, HasMedia, HasName, MustVerifyEmail
{
    use HasFactory, Notifiable, InteractsWithMedia, HasApiTokens;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'full_name',
        'gender',
        'provider',
        'provider_id',
        'email',
        'email_verified_at',
        'phone',
        'password',
        'registered_by',
        'type', // user | guide | admin
    ];

    /**
     * attributes hidden from array/JSON output
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * attribute casts
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * check if user is verified based on registration method
     * @return bool
     */
    public function isVerified(): bool
    {
        return match ($this->registered_by) {
            'email' => !is_null($this->email_verified_at),
            'phone' => !is_null($this->phone_verified_at),
            default => false,
        };
    }

    /**
     * check if the user's type is admin
     */
    public function isAdmin(): bool
    {
        return $this->type === 'admin';
    }

    /**
     * check if the user's type is a regular user (not a guide or admin)
     */
    public function isUser(): bool
    {
        return $this->type === 'user';
    }

    /**
     * check if the user's type is a tourist guide
     */
    public function isGuide(): bool
    {
        return $this->type === 'guide';
    }

    /**
     * check if the user's guide profile has car data
     */
    public function hasCar(): bool
    {
        return filled($this->guide?->car_type);
    }

    /**
     * register the media collections used by the user's profile
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }

    /**
     * the devices registered by the user
     */
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    /**
     * the guide applications submitted by the user
     */
    public function guideApps()
    {
        return $this->hasMany(GuideApp::class);
    }

    /**
     * the guide profile belonging to the user
     */
    public function guide()
    {
        return $this->hasOne(Guide::class);
    }

    /**
     * the bookings made by the user
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * the preferences set by the user
     */
    public function preference()
    {
        return $this->hasOne(UserPreference::class);
    }

    /**
     * the activities this user offers as a guide
     */
    public function guideActivities()
    {
        return $this->hasMany(GuideActivity::class);
    }

    /**
     * only admins are allowed to access the Filament admin panel
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin();
    }

    /**
     * return the name displayed for the user inside Filament
     */
    public function getFilamentName(): string
    {
        return $this->full_name;
    }
}
