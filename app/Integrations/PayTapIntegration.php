<?php

namespace App\Integrations;

use Exception;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayTapIntegration
{
    /**
     * Determine API URL.
     */
    protected string $api_url;

    /**
     * Determine API Key.
     */
    protected string $api_key;

    /**
     * Process Construct.
     */
    public function __construct()
    {
        $this->api_url = config('services.paytap.url');
        $this->api_key = config('services.paytap.key');
    }

    /**
     * [POST] Create.
     * It is used to create a new payment session with PayTap.
     *
     * @param array $data
     * @return \Illuminate\Http\JsonResponse|array
     */
    public function create($data)
    {
        try {
            $response = Http::withoutVerifying()
                ->withToken($this->api_key)
                ->acceptJson()
                ->post("{$this->api_url}/payments/create", $data);

            $result = $response->json();

            if (!($result['success'] ?? false)) {
                $message = $result['message'] ?? 'Unknown error';

                Log::error('PayTap create failed', [
                    'data'     => $data,
                    'response' => $result,
                    'status'   => $response->status(),
                ]);

                throw new Exception("Can not handle PayTap Request [create]: {$message}", 500);
            }

            return $result['data'] ?? [];

        } catch (RequestException $rException) {
            Log::error('PayTap API connection failed', [
                'data'  => $data,
                'error' => $rException->getMessage(),
            ]);
            throw new Exception('PayTap connection error: ' . $rException->getMessage(), 500, $rException);

        } catch (Exception $exception) {
            Log::error('PayTap create Exception', [
                'data'  => $data,
                'error' => $exception->getMessage(),
            ]);
            throw $exception;
        }
    }

    /**
     * Handle the payment gateway callback and log the response.
     *
     * @param array $data
     * @return array
     */
    public function handleCallback(array $data): array
    {
        Log::info('PayTap Callback RAW: ' . request()->getContent());

        return $data;
    }

    /**
     * Handle the user return after completing or cancelling payment.
     *
     * @param array $data
     * @return array
     */
    public function handleReturn(array $data): array
    {
        Log::info('PayTap Return Data: ', $data);

        return $data;
    }

    /**
     * Handle an incoming PayTap webhook notification.
     *
     * @param array $payload
     * @return array
     */
    public function handleWebhook($payload)
    {
        // TODO: verify the PayTap webhook payload, then prepare the data
        // needed to create the corresponding payment record using the
        // information returned by PayTap after create().
    }
}
