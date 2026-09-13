<?php

namespace App\Services;

use App\Http\Resources\BookingResource;
use App\Http\Resources\PoiResource;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\GuideActivity;
use App\Models\Poi;

class BookingService
{
    /**
     * Search/list the authenticated user's bookings.
     */
    public function list()
    {
        $filters = request()->input('filters', []);
        $perPage = $filters['per_page'] ?? 20;

        $query = Booking::where('user_id', auth()->id())->with('bookable');

        // search by the booked activity's title
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHasMorph('bookable', [Activity::class, GuideActivity::class], function ($query, $type) use ($search) {
                if ($type === Activity::class) {
                    $query->where('title', 'like', "%{$search}%");
                } else {
                    $query->whereHas('activity', fn ($query) => $query->where('title', 'like', "%{$search}%"));
                }
            });
        }

        // filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $bookings = $query->latest()->paginate($perPage);

        return $bookings->through(fn (Booking $booking) => new BookingResource($booking));
    }

    /**
     * Book a general activity/service.
     */
    public function storeActivityBooking(array $data): BookingResource
    {
        $activity = Activity::findOrFail($data['activity_id']);

        $booking = Booking::create([
            'user_id'       => auth()->id(),
            'bookable_id'   => $activity->id,
            'bookable_type' => Activity::class,
            'status'        => 'pending',
            'price'         => $activity->price,
            'notes'         => $data['notes'] ?? null,
        ]);

        // TODO: integrate payment gateway app(App\Services\PaymentService::create) once payments are wired up.

        return new BookingResource($booking->setRelation('bookable', $activity));
    }

    /**
     * Book a guide's own service/activity offering.
     */
    public function storeGuideActivityBooking(array $data): BookingResource
    {
        $guideActivity = GuideActivity::with('activity')->findOrFail($data['guide_activity_id']);

        $booking = Booking::create([
            'user_id'       => auth()->id(),
            'bookable_id'   => $guideActivity->id,
            'bookable_type' => GuideActivity::class,
            'status'        => 'pending',
            'price'         => $guideActivity->price,
            'notes'         => $data['notes'] ?? null,
        ]);

        // TODO: integrate payment gateway app(App\Services\PaymentService::create) once payments are wired up.

        return new BookingResource($booking->setRelation('bookable', $guideActivity));
    }

    /**
     * Return the POIs nearest to the given coordinates.
     */
    public function nearbyPois(array $data)
    {
        $lat = $data['lat'];
        $lng = $data['lng'];
        $limit = $data['limit'] ?? 20;

        $pois = Poi::selectRaw(
            'pois.*, (6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))) AS distance',
            [$lat, $lng, $lat],
        )
            ->with('poiCategories')
            ->orderBy('distance')
            ->limit($limit)
            ->get();

        return PoiResource::collection($pois);
    }

    /**
     * Return the POIs belonging to the given category.
     */
    public function filterPoisByCategory(int $categoryId)
    {
        $pois = Poi::whereHas('poiCategories', fn ($query) => $query->where('categories.id', $categoryId))
            ->with('poiCategories')
            ->get();

        return PoiResource::collection($pois);
    }
}
