<?php

namespace App\Http\Controllers\API\Webhook;

use App\Http\Controllers\API\BaseController;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class WebhookController extends BaseController
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    /**
     * Handle the PayTap payment webhook.
     */
    public function paytap(Request $request)
    {
        $data = $this->paymentService->handlePaytapWebhook($request->all());
        return $this->successResponse($data);
    }
}
