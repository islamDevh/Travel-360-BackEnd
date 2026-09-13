<?php

namespace App\Integrations;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Support\Str;

class SocialAuthIntegration
{
    public function __construct(
        protected GoogleIntegration $googleIntegration,
        protected AppleIntegration $appleIntegration,
        protected FacebookIntegration $facebookIntegration,
        protected AuthService $authService
    ) {
    }

    /**
     * Authenticate via a social provider token and return an access/refresh token pair.
     */
    public function socialLogin(string $token, string $provider, string $fcmToken, string $deviceType)
    {
        $socialUser = $this->fetchUserFromProvider($provider, $token);
        $user       = $this->firstOrCreateUser($socialUser, $provider);

        $device = $user->devices()->where('device_type', $deviceType)->first();

        if ($device) {
            $device->update(['fcm_token' => $fcmToken]);
        } else {
            $user->devices()->create([
                'fcm_token'   => $fcmToken,
                'device_type' => $deviceType,
            ]);
        }

        return $this->authService->generateAuthTokens($user, $deviceType);
    }

    /**
     * Delegate token verification to the correct provider service.
     */
    private function fetchUserFromProvider(string $provider, string $token): array
    {
        return match ($provider) {
            'google'   => $this->googleIntegration->fetchUser($token),
            'apple'    => $this->appleIntegration->fetchUser($token),
            'facebook' => $this->facebookIntegration->fetchUser($token),
            default    => abort(400, 'Invalid provider.'),
        };
    }

    /**
     * Find an existing user by provider ID or email, or create a new one.
     */
    private function firstOrCreateUser(array $socialUser, string $provider): User
    {
        $user = User::where('provider_id', $socialUser['id'])
            ->where('provider', $provider)
            ->first();

        if ($user) {
            return $user;
        }

        if (!empty($socialUser['email'])) {
            $user = User::where('email', $socialUser['email'])->first();

            if ($user) {
                $user->update([
                    'provider_id' => $socialUser['id'],
                    'provider'    => $provider,
                ]);
                return $user;
            }
        }

        return User::create([
            'first_name'        => $socialUser['first_name'] ?? 'User',
            'last_name'         => $socialUser['last_name'] ?? '',
            'full_name'         => $socialUser['name'] ?? 'User',
            'email'             => $socialUser['email'] ?? null,
            'provider_id'       => $socialUser['id'],
            'provider'          => $provider,
            'registered_by'     => 'email',
            'email_verified_at' => !empty($socialUser['email']) ? now() : null,
            'password'          => Str::random(16),
        ]);
    }
}
