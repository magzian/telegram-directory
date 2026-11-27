<?php

namespace App\Domain\Editorial;

use App\Models\Country;
use App\Models\CountryContent;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CountryPageWriter
{
    public function save(array $attributes, ?Country $country = null): Country
    {
        return DB::transaction(function () use ($attributes, $country) {
            $countryData = Arr::only($attributes, ['name', 'iso_code', 'slug', 'default_locale', 'seo_state', 'is_active']);
            $countryData['iso_code'] = strtoupper($countryData['iso_code']);
            $countryData['supported_locales'] = [$countryData['default_locale']];
            $country = $country ? tap($country)->update($countryData) : Country::create($countryData);
            $this->saveContent($country, $attributes);

            return $country->refresh();
        });
    }

    private function saveContent(Country $country, array $attributes): void
    {
        $published = $attributes['seo_state'] === 'published';

        CountryContent::query()->updateOrCreate(
            ['country_id' => $country->id, 'locale' => $attributes['default_locale']],
            [
                'meta_title' => $attributes['meta_title'] ?: null,
                'meta_description' => $attributes['meta_description'] ?: null,
                'intro' => $attributes['intro'] ?: null,
                'review_state' => $published ? 'published' : 'draft',
                'published_at' => $published ? now() : null,
            ],
        );
    }
}
