<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseController;
use App\Integrations\SocialAuthIntegration;
use Illuminate\Http\Request;

class SocialAuthController extends BaseController
{
    public function __construct(protected SocialAuthIntegration $socialAuthService)
    {
    }

    /**
     * Authenticate a user via a third-party social provider.
     */
    public function socialLogin(Request $request, string $provider)
    {
        $data = $request->validate([
            'token'       => 'required|string',
            'fcm_token'   => 'required|string',
            'device_type' => 'required|string|in:android,ios',
        ]);

        $result = $this->socialAuthService->socialLogin($data['token'], $provider, $data['fcm_token'], $data['device_type']);
        return $this->successResponse($result);
    }
}
