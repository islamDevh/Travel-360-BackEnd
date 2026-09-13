<?php

namespace App\Http\Controllers\API\Payment;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Payment\CreateRequest;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends BaseController
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    /**
     * Create a new PayTap payment session and return the payment data.
     */
    public function create(CreateRequest $request)
    {
        return $this->paymentService->create($request->validated());
    }

    /**
     * Handle the payment gateway callback and log the response.
     */
    public function paymentCallback(Request $request)
    {
        $data = $this->paymentService->handlePaytabsCallback($request->all());
        return $this->successResponse($data);
    }

    /**
     * Handle the user return after completing or cancelling payment.
     */
    public function paymentReturn(Request $request)
    {
        $data = $this->paymentService->handlePaytabsReturn($request->all());
        return $this->successResponse($data);
    }
}
