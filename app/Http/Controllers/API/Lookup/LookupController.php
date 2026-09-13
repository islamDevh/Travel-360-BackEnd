<?php

namespace App\Http\Controllers\API\Lookup;

use App\Http\Controllers\API\BaseController;
use App\Services\LookupService;

class LookupController extends BaseController
{
    public function __construct(protected LookupService $lookupService)
    {
    }

    /**
     * Return the requested lookup type (languages, countries, saudi-areas).
     */
    public function index(string $type)
    {
        $data = $this->lookupService->get($type);
        return $this->successResponse($data, __('main.list'));
    }
}
