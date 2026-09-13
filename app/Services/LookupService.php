<?php

namespace App\Services;

use App\Models\Area;
use App\Models\Category;
use App\Models\Country;
use App\Models\Language;
use App\Models\Poi;
use App\Models\Transportation;

class LookupService
{
    /**
     * Return the requested lookup type.
     */
    public function get(string $type)
    {
        return match ($type) {
            'languages'       => $this->listLanguages(),
            'countries'       => $this->listCountries(),
            'areas'           => $this->listSaudiAreas(),
            'categories'      => $this->listCategories(),
            'transportations' => $this->listTransportations(),
            'pois'            => $this->listPois(),
            default           => abort(404, 'Invalid lookup type.'),
        };
    }

    /**
     * Return all languages for the multi-select picker.
     */
    public function listLanguages()
    {
        return Language::select('id', 'name')->get();
    }

    /**
     * Return the list of supported countries.
     */
    public function listCountries()
    {
        return Country::select('id', 'name')->get();
    }

    /**
     * Return all Saudi Arabia areas.
     */
    public function listSaudiAreas()
    {
        return Area::select('id', 'name')->get();
    }

    /**
     * Return all general categories.
     */
    public function listCategories()
    {
        return Category::select('id', 'title')->get();
    }

    /**
     * Return all transportation methods.
     */
    public function listTransportations()
    {
        return Transportation::select('id', 'name')->get();
    }

    /**
     * Return all points of interest created by the admin.
     */
    public function listPois()
    {
        return Poi::with('poiCategories')->get();
    }
}
