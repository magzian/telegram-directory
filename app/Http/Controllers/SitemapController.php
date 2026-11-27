<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\Country;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $countries = Country::query()->where('is_active', true)->where('seo_state', 'published')->orderBy('slug')->get(['id', 'slug', 'updated_at']);
        $channels = Channel::query()->live()->whereHas('country', fn ($query) => $query->where('is_active', true)->where('seo_state', 'published'))
            ->orderBy('slug')->get(['id', 'slug', 'updated_at']);

        return response()->view('sitemap', compact('countries', 'channels'), 200, ['Content-Type' => 'application/xml']);
    }
}
