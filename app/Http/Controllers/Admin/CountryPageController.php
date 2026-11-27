<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Editorial\CountryPageWriter;
use App\Http\Controllers\Controller;
use App\Http\Requests\CountryPageRequest;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CountryPageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Countries/Index', [
            'countries' => Country::query()->orderBy('name')->get(['id', 'name', 'iso_code', 'slug', 'seo_state', 'is_active']),
        ]);
    }

    public function create(): Response
    {
        return $this->form();
    }

    public function store(CountryPageRequest $request, CountryPageWriter $writer): RedirectResponse
    {
        $writer->save($request->validated());

        return to_route('admin.countries.index')->with('success', 'Country page created.');
    }

    public function edit(Country $country): Response
    {
        $content = $country->contents()->where('locale', $country->default_locale)->first();

        return $this->form($country, $content);
    }

    public function update(CountryPageRequest $request, Country $country, CountryPageWriter $writer): RedirectResponse
    {
        $writer->save($request->validated(), $country);

        return to_route('admin.countries.index')->with('success', 'Country page updated.');
    }

    private function form(?Country $country = null, mixed $content = null): Response
    {
        return Inertia::render('Admin/Countries/Form', [
            'country' => $country ? [...$country->only(['id', 'name', 'iso_code', 'slug', 'default_locale', 'seo_state', 'is_active']), 'meta_title' => $content?->meta_title, 'meta_description' => $content?->meta_description, 'intro' => $content?->intro] : null,
        ]);
    }
}
