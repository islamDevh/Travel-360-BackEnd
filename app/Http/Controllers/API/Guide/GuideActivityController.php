<?php

namespace App\Http\Controllers\API\Guide;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Guide\StoreGuideActivityRequest;
use App\Services\GuideService;

class GuideActivityController extends BaseController
{
    public function __construct(protected GuideService $guideService)
    {
    }

    /**
     * List the authenticated guide's services/activities.
     */
    public function index()
    {
        $data = $this->guideService->listMyActivities();
        return $this->successResponse($data, __('main.list'));
    }

    /**
     * Add a new service/activity to the authenticated guide's profile.
     */
    public function store(StoreGuideActivityRequest $request)
    {
        $data = $this->guideService->storeActivity($request->validated());
        return $this->successResponse($data, __('main.store'));
    }

    /**
     * Update a service/activity belonging to the authenticated guide's profile.
     */
    public function update(StoreGuideActivityRequest $request, int $guideActivityId)
    {
        $data = $this->guideService->updateActivity($guideActivityId, $request->validated());
        return $this->successResponse($data, __('main.update'));
    }

    /**
     * Delete a service/activity belonging to the authenticated guide's profile.
     */
    public function destroy(int $guideActivityId)
    {
        $this->guideService->destroyActivity($guideActivityId);
        return $this->successResponse(null, __('main.destroy'));
    }
}
