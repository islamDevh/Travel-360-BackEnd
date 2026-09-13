<?php

use App\Http\Controllers\API\Webhook\WebhookController;
use Illuminate\Support\Facades\Route;

/**
 * Payment Webhook APIs.
 */
Route::post('webhook/paytap', [WebhookController::class, 'paytap']);
