<?php

namespace App\Services;

use App\Integrations\PayTapIntegration;

class PaymentService
{
    /**
     * Create a new PayTap payment session and return the payment data.
     */
    public function create(array $data)
    {
        return app(PayTapIntegration::class)->create($data);
    }

    /**
     * Handle the payment gateway callback and log the response.
     */
    public function handlePaytabsCallback(array $data): array
    {
        return app(PayTapIntegration::class)->handleCallback($data);
    }

    /**
     * Handle the user return after completing or cancelling payment.
     */
    public function handlePaytabsReturn(array $data): array
    {
        return app(PayTapIntegration::class)->handleReturn($data);
    }

    /**
     * Handle an incoming payment webhook notification.
     */
    public function handlePaytapWebhook(array $payload)
    {
        return app(PayTapIntegration::class)->handleWebhook($payload);
    }
}
