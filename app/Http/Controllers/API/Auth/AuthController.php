<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\ChangePasswordRequest;
use App\Http\Requests\API\Auth\ForgotPasswordRequest;
use App\Http\Requests\API\Auth\LoginUserRequest;
use App\Http\Requests\API\Auth\RefreshTokenRequest;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Http\Requests\API\Auth\ResendOtpRequest;
use App\Http\Requests\API\Auth\ResetPasswordRequest;
use App\Http\Requests\API\Auth\UpdateProfileRequest;
use App\Http\Requests\API\Auth\VerifyOtpRequest;
use App\Http\Requests\API\User\UpdateUserSettingsRequest;
use App\Services\AuthService;

class AuthController extends BaseController
{
    public function __construct(protected AuthService $authService)
    {
    }

    /**
     * Register a new user.
     */
    public function register(RegisterRequest $request)
    {
        $data = $this->authService->register($request->validated());

        $message = $request->validated('registered_by') === 'email'
            ? __('auth.register_verify_email')
            : __('auth.register_verify_phone');

        return $this->successResponse($data, $message);
    }

    /**
     * Authenticate a user and return an access/refresh token pair.
     */
    public function login(LoginUserRequest $request)
    {
        $data = $this->authService->login($request->validated());
        return $this->successResponse($data, __('auth.login_success'));
    }

    /**
     * Invalidate the current user's token.
     */
    public function logout()
    {
        $data = $this->authService->logout();
        return $this->successResponse($data, __('auth.logout_success'));
    }

    /**
     * Exchange a refresh token for a new access/refresh token pair.
     */
    public function refreshToken(RefreshTokenRequest $request)
    {
        $data = $this->authService->refreshToken($request->validated());
        return $this->successResponse($data, __('auth.token_refreshed'));
    }

    /**
     * Return the authenticated user's profile data.
     */
    public function me()
    {
        $data = $this->authService->me();
        return $this->successResponse($data);
    }

    /**
     * Update the authenticated user's profile information.
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        $data = $this->authService->updateProfile($request->validated());
        return $this->successResponse($data, __('main.update'));
    }

    /**
     * Change the authenticated user's password.
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        $data = $this->authService->changePassword($request->validated());
        return $this->successResponse($data, __('main.update'));
    }

    /**
     * Verify the OTP submitted by the user.
     */
    public function verifyOtp(VerifyOtpRequest $request)
    {
        $data = $this->authService->verifyOtp($request->validated());
        return $this->successResponse($data, __('auth.otp_verified'));
    }

    /**
     * Resend a verification OTP to an unverified user.
     */
    public function resendOtp(ResendOtpRequest $request)
    {
        $data = $this->authService->resendOtp($request->validated());
        return $this->successResponse($data, __('auth.otp_resent'));
    }

    /**
     * Send a password reset OTP to the user.
     */
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $data = $this->authService->forgotPassword($request->validated());
        return $this->successResponse($data, __('auth.password_reset_sent'));
    }

    /**
     * Reset the user's password using a verified OTP.
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $data = $this->authService->resetPassword($request->validated());
        return $this->successResponse($data, __('auth.password_reset_success'));
    }

    /**
     * Return the authenticated user's preferences.
     */
    public function listSettings()
    {
        $data = $this->authService->listSettings();
        return $this->successResponse($data, __('main.show'));
    }

    /**
     * Create or update the authenticated user's preferences.
     */
    public function updateSettings(UpdateUserSettingsRequest $request)
    {
        $data = $this->authService->updateSettings($request->validated());
        return $this->successResponse($data, __('main.update'));
    }
}
