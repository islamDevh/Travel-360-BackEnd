<?php

namespace App\Services;

use App\Http\Resources\UserPreferenceResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Supports\OtpSupport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    /**
     * Create a new user, register their device, and send a verification OTP.
     */
    public function register(array $data)
    {
        DB::beginTransaction();

        $user = User::create([
            'type'          => $data['type'],
            'first_name'    => $data['first_name'],
            'last_name'     => $data['last_name'],
            'full_name'     => $data['full_name'],
            'registered_by' => $data['registered_by'],
            'email'         => $data['email'] ?? null,
            'phone'         => $data['phone'] ?? null,
            'password'      => $data['password'],
        ]);

        $user->devices()->create([
            'fcm_token' => $data['fcm_token'],
            'device_type' => $data['device_type'],
        ]);

        DB::commit();

        // send otp
        app(OtpSupport::class)->send($data['registered_by'], $user->email);

        return new UserResource($user);
    }

    /**
     * Validate credentials, upsert the user's device, and return an access/refresh token pair.
     */
    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();

        abort_if(!$user || !Hash::check($data['password'], $user->password), 401, 'Invalid email or password.');

        // check account verification status
        abort_if(!$user->isVerified(), 403, 'Your ' . $user->registered_by . ' is not verified');

        $device = $user->devices()->where('device_type', $data['device_type'])->first();

        if ($device) {
            $device->update(['fcm_token' => $data['fcm_token']]);
        } else {
            $user->devices()->create([
                'fcm_token' => $data['fcm_token'],
                'device_type' => $data['device_type'],
            ]);
        }

        return $this->generateAuthTokens($user, $data['device_type']);
    }

    /**
     * Revoke the access/refresh token pair for the current device.
     */
    public function logout()
    {
        $token = auth()->user()->currentAccessToken();
        $deviceType = Str::after($token->name, ':');

        return auth()->user()->tokens()
            ->where('name', "access:{$deviceType}")
            ->orWhere('name', "refresh:{$deviceType}")
            ->delete();
    }

    /**
     * Return the authenticated user's data.
     */
    public function me()
    {
        return new UserResource(auth()->user());
    }

    /**
     * Validate a refresh token and issue a new rotated access/refresh token pair.
     */
    public function refreshToken(array $data)
    {
        $token = PersonalAccessToken::findToken($data['refresh_token']);

        abort_if(!$token || !$token->can('refresh') || $token->expires_at?->isPast(), 401, 'Refresh token invalid or expired.');

        $user = $token->tokenable;
        $deviceType = Str::after($token->name, ':');

        return $this->generateAuthTokens($user, $deviceType);
    }

    /**
     * Verify the OTP for a given user and mark their contact as verified.
     */
    public function verifyOtp(array $data)
    {
        $user = User::findOrFail($data['user_id']);
        $identifier = $user->registered_by === 'email' ? $user->email : $user->phone;

        app(OtpSupport::class)->validate($identifier, $data['otp']);

        if ($user->registered_by === 'email') {
            $user->email_verified_at = now();
        } else {
            $user->phone_verified_at = now();
        }

        $user->save();

        $deviceType = $user->devices()->latest()->first()->device_type;

        return $this->generateAuthTokens($user, $deviceType);
    }

    /**
     * Resend a verification OTP to the given user.
     */
    public function resendOtp(array $data)
    {
        $user = User::findOrFail($data['user_id']);
        $via = $user->registered_by === 'email' ? 'email' : 'sms';
        $identifier = $user->registered_by === 'email' ? $user->email : $user->phone;
        app(OtpSupport::class)->send($via, $identifier);
        return true;
    }

    /**
     * Look up the user by email or phone and send a password reset OTP.
     */
    public function forgotPassword(array $data)
    {
        if ($data['registered_by'] === 'email') {
            $user = User::where('email', $data['email'])->firstOrFail();
            app(OtpSupport::class)->send('email', $user->email);
        } else {
            $user = User::where('phone', $data['phone'])->firstOrFail();
            app(OtpSupport::class)->send('sms', $user->phone);
        }

        return ['user_id' => $user->id];
    }

    /**
     * Verify the OTP for the given identifier and set a new password.
     */
    public function resetPassword(array $data)
    {
        if ($data['registered_by'] === 'email') {
            $user = User::where('email', $data['email'])->firstOrFail();
            $identifier = $user->email;
        } else {
            $user = User::where('phone', $data['phone'])->firstOrFail();
            $identifier = $user->phone;
        }

        app(OtpSupport::class)->validate($identifier, $data['otp']);

        $user->update(['password' => $data['password']]);
        return true;
    }

    /**
     * Update the authenticated user's profile fields and avatar.
     */
    public function updateProfile(array $data)
    {
        $user = auth()->user();

        $user->update([
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'full_name'  => $data['full_name'],
            'gender'     => $data['gender'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
        ]);

        if (isset($data['image'])) {
            $user->clearMediaCollection('image');
            $user->addMedia($data['image'])->toMediaCollection('image');
        }

        return true;
    }

    /**
     * Verify the current password then update it to the new one.
     */
    public function changePassword(array $data)
    {
        $user = auth()->user();

        if (!Hash::check($data['current_password'], $user->password)) {
            abort(400, 'Current password is incorrect.');
        }

        $user->update(['password' => $data['password']]);
        return true;
    }

    /**
     * Generate a fresh access/refresh token pair for a user's device, revoking any existing pair for that device
     */
    public function generateAuthTokens(User $user, string $deviceType): array
    {
        $user->tokens()
            ->where('name', "access:{$deviceType}")
            ->orWhere('name', "refresh:{$deviceType}")
            ->delete();

        return [
            'access_token'  => $user->createToken("access:{$deviceType}", ['access'], now()->addMinutes(60))->plainTextToken,
            'refresh_token' => $user->createToken("refresh:{$deviceType}", ['refresh'], now()->addDays(7))->plainTextToken,
            'user'          => new UserResource($user),
        ];
    }

    /**
     * Return the authenticated user's preferences.
     */
    public function listSettings(): ?UserPreferenceResource
    {
        $preference = auth()->user()->preference;

        return $preference ? new UserPreferenceResource($preference) : null;
    }

    /**
     * Create or update the authenticated user's preferences.
     */
    public function updateSettings(array $data): UserPreferenceResource
    {
        $preference = auth()->user()->preference()->updateOrCreate(
            ['user_id' => auth()->id()],
            $data,
        );

        return new UserPreferenceResource($preference);
    }
}
