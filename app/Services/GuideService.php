<?php

namespace App\Services;

use App\Http\Resources\GuideActivityResource;
use App\Http\Resources\GuideAppResource;
use App\Http\Resources\GuideResource;
use App\Models\Guide;
use App\Models\GuideApp;
use App\Models\Language;
use Illuminate\Support\Facades\DB;

class GuideService
{
    /**
     * Store a new guide application and attach all uploaded media.
     */
    public function store(array $data): GuideAppResource
    {
        abort_if(auth()->user()->isGuide(), 422, __('main.already_guide'));

        $pendingAppExists = GuideApp::where('user_id', $data['user_id'])
            ->where('status', 'pending')
            ->exists();

        abort_if($pendingAppExists, 422, __('main.pending_application_exists'));

        DB::beginTransaction();

        $guideApp = GuideApp::create([
            'user_id'                => $data['user_id'],
            'phone'                  => $data['phone'],
            'address'                => $data['address'],
            'experience'             => $data['experience'],
            'years_experience'       => $data['years_experience'],
            'langs'                  => $data['langs'],
            'car_type'               => $data['car_type'],
            'driving_license_expiry' => $data['driving_license_expiry'],
            'car_number'             => $data['car_number'],
            'country_id'             => $data['country_id'],
            'area_id'                => $data['area_id'],
            'status'                 => 'pending',
        ]);

        $this->syncMedia($guideApp, $data);

        DB::commit();

        return new GuideAppResource($this->prepareForResource($guideApp));
    }

    /**
     * Update the given pending guide application belonging to the authenticated user.
     */
    public function update(int $guideAppId, array $data): GuideAppResource
    {
        $guideApp = GuideApp::findOrFail($guideAppId);

        abort_if($guideApp->user_id !== auth()->id(), 403, __('main.not_owner'));
        abort_if(auth()->user()->isGuide(), 422, __('main.already_guide'));
        abort_if($guideApp->status !== 'pending', 422, __('main.no_pending_application'));

        DB::beginTransaction();

        $guideApp->update([
            'phone'                  => $data['phone'],
            'address'                => $data['address'],
            'experience'             => $data['experience'],
            'years_experience'       => $data['years_experience'],
            'langs'                  => $data['langs'],
            'car_type'               => $data['car_type'] ?? null,
            'driving_license_expiry' => $data['driving_license_expiry'] ?? null,
            'car_number'             => $data['car_number'] ?? null,
            'country_id'             => $data['country_id'],
            'area_id'                => $data['area_id'],
        ]);

        $this->syncMedia($guideApp, $data);

        DB::commit();

        return new GuideAppResource($this->prepareForResource($guideApp));
    }

    /**
     * Delete the given pending guide application belonging to the authenticated user.
     */
    public function destroy(int $guideAppId): void
    {
        $guideApp = GuideApp::findOrFail($guideAppId);

        abort_if($guideApp->user_id !== auth()->id(), 403, __('main.not_owner'));
        abort_if(auth()->user()->isGuide(), 422, __('main.already_guide'));
        abort_if($guideApp->status !== 'pending', 422, __('main.no_pending_application_destroy'));

        $guideApp->delete();
    }

    /**
     * Return all guide applications submitted by the authenticated user.
     */
    public function listMyApps()
    {
        $applications = GuideApp::where('user_id', auth()->id())
            ->latest()
            ->get()
            ->map(fn (GuideApp $guideApp) => $this->prepareForResource($guideApp));

        return GuideAppResource::collection($applications);
    }

    /**
     * Show a single guide application belonging to the authenticated user.
     */
    public function show(int $guideAppId): GuideAppResource
    {
        $guideApp = GuideApp::findOrFail($guideAppId);

        abort_if($guideApp->user_id !== auth()->id(), 403, __('main.not_owner'));

        return new GuideAppResource($this->prepareForResource($guideApp));
    }

    /**
     * Return the authenticated user's last pending guide application, if any.
     */
    public function lastPendingApp(): ?GuideAppResource
    {
        $guideApp = GuideApp::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->latest()
            ->first();

        return $guideApp ? new GuideAppResource($this->prepareForResource($guideApp)) : null;
    }

    /**
     * Search/browse the tourist guides.
     */
    public function list()
    {
        $filters = request()->input('filters', []);
        $perPage = $filters['per_page'] ?? 20;

        $query = Guide::query()->with(['user', 'country', 'area']);

        // filter by country
        if (!empty($filters['country_id'])) {
            $query->where('country_id', $filters['country_id']);
        }

        // filter by area
        if (!empty($filters['area_id'])) {
            $query->where('area_id', $filters['area_id']);
        }

        // filter by lang
        if (!empty($filters['lang_id'])) {
            $query->whereJsonContains('langs', (string) $filters['lang_id']);
        }

        // search by guide name
        if (!empty($filters['name'])) {
            $query->whereHas('user', fn ($userQuery) => $userQuery->where('full_name', 'like', "%{$filters['name']}%"));
        }

        $guides = $query->latest()->paginate($perPage);

        return $guides->through(fn (Guide $guide) => new GuideResource($this->prepareGuideForResource($guide)));
    }

    /**
     * Eager-load the country/area relations and resolve the langs ids into their names.
     */
    protected function prepareForResource(GuideApp $guideApp): GuideApp
    {
        $guideApp->load(['country', 'area']);
        $guideApp->setAttribute('langs', Language::whereIn('id', $guideApp->langs ?? [])->get(['id', 'name']));

        return $guideApp;
    }

    /**
     * Resolve the langs ids of a guide into their names for the directory listing.
     */
    protected function prepareGuideForResource(Guide $guide): Guide
    {
        $guide->setAttribute('langs', Language::whereIn('id', $guide->langs ?? [])->get(['id', 'name']));

        return $guide;
    }

    /**
     * List the authenticated guide's services/activities.
     */
    public function listMyActivities()
    {
        $activities = auth()->user()->guideActivities()->with('activity')->latest()->get();
        
        return GuideActivityResource::collection($activities);
    }

    /**
     * Add a new service/activity to the authenticated guide's profile.
     */
    public function storeActivity(array $data): GuideActivityResource
    {
        auth()->user()->guide()->firstOrFail();

        $guideActivity = auth()->user()->guideActivities()->create($data);

        return new GuideActivityResource($guideActivity->load('activity'));
    }

    /**
     * Update a service/activity belonging to the authenticated guide's profile.
     */
    public function updateActivity(int $guideActivityId, array $data): GuideActivityResource
    {
        $guideActivity = auth()->user()->guideActivities()->findOrFail($guideActivityId);
        $guideActivity->update($data);

        return new GuideActivityResource($guideActivity->load('activity'));
    }

    /**
     * Delete a service/activity belonging to the authenticated guide's profile.
     */
    public function destroyActivity(int $guideActivityId): void
    {
        auth()->user()->guideActivities()->findOrFail($guideActivityId)->delete();
    }

    /**
     * Attach any uploaded files present in the request to the guide application.
     */
    protected function syncMedia(GuideApp $guideApp, array $data): void
    {
        if (array_key_exists('image', $data) && $data['image'] != null) {
            $guideApp->clearMediaCollection('image');
            $guideApp->addMediaFromRequest('image')->toMediaCollection('image');
        }

        if (array_key_exists('cv', $data) && $data['cv'] != null) {
            $guideApp->clearMediaCollection('cv');
            $guideApp->addMediaFromRequest('cv')->toMediaCollection('cv');
        }

        if (array_key_exists('driving_license', $data) && $data['driving_license'] != null) {
            $guideApp->clearMediaCollection('driving_license');
            $guideApp->addMediaFromRequest('driving_license')->toMediaCollection('driving_license');
        }
    }
}
