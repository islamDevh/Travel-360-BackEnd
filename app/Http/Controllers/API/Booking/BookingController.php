<?php

namespace App\Http\Controllers\API\Booking;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Booking\FilterPoiRequest;
use App\Http\Requests\API\Booking\NearbyPoiRequest;
use App\Http\Requests\API\Booking\StoreActivityBookingRequest;
use App\Http\Requests\API\Booking\StoreGuideActivityBookingRequest;
use App\Services\BookingService;

class BookingController extends BaseController
{
    public function __construct(protected BookingService $bookingService)
    {
    }

    /**
     * Search/list the authenticated user's bookings.
     */
    public function index()
    {
        $data = $this->bookingService->list();
        return $this->successResponse($data, __('main.list'));
    }

    /**
     * Book a general activity/service.
     */
    public function storeActivityBooking(StoreActivityBookingRequest $request)
    {
        $data = $this->bookingService->storeActivityBooking($request->validated());
        return $this->successResponse($data, __('main.store'));
    }

    /**
     * Book a guide's own service/activity offering.
     */
    public function storeGuideActivityBooking(StoreGuideActivityBookingRequest $request)
    {
        $data = $this->bookingService->storeGuideActivityBooking($request->validated());
        return $this->successResponse($data, __('main.store'));
    }

    /**
     * Return the POIs nearest to the given coordinates.
     */
    public function nearbyPois(NearbyPoiRequest $request)
    {
        $data = $this->bookingService->nearbyPois($request->validated());
        return $this->successResponse($data, __('main.list'));
    }

    /**
     * Return the POIs belonging to the given category.
     */
    public function filterPoisByCategory(FilterPoiRequest $request)
    {
        $data = $this->bookingService->filterPoisByCategory($request->validated()['category_id']);
        return $this->successResponse($data, __('main.list'));
    }
}
