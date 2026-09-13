<?php

namespace App\Http\Controllers\API\Guide;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Guide\StoreAppRequest;
use App\Http\Requests\API\Guide\UpdateRequest;
use App\Services\GuideService;

class GuideController extends BaseController
{
    public function __construct(protected GuideService $guideService)
    {
    }

    /**
     * Browse/search tourist guides.
     */
    public function index()
    {
        $data = $this->guideService->list();
        return $this->successResponse($data, __('main.list'));
    }

    /**
     * Return the authenticated user's last pending guide application, if any.
     */
    public function lastPendingApp()
    {
        $data = $this->guideService->lastPendingApp();
        return $this->successResponse($data, __('main.list'));
    }

    /**
     * Submit a new guide application.
     */
    public function storeApp(StoreAppRequest $request)
    {
        $data = $this->guideService->store($request->validated());
        return $this->successResponse($data, __('main.store'));
    }

    /**
     * Update the given pending guide application.
     */
    public function updateApp(UpdateRequest $request, int $guideAppId)
    {
        $data = $this->guideService->update($guideAppId, $request->validated());
        return $this->successResponse($data, __('main.update'));
    }

    /**
     * Delete the given pending guide application.
     */
    public function destroyApp(int $guideAppId)
    {
        $this->guideService->destroy($guideAppId);
        return $this->successResponse(null, __('main.destroy'));
    }

    /**
     * List all guide applications for the authenticated user.
     */
    public function listMyApps()
    {
        $data = $this->guideService->listMyApps();
        return $this->successResponse($data, __('main.list'));
    }

    /**
     * Show a single guide application belonging to the authenticated user.
     */
    public function showApp(int $guideAppId)
    {
        $data = $this->guideService->show($guideAppId);
        return $this->successResponse($data, __('main.show'));
    }
}
