<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnalyticsConsentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['consent' => ['required', 'in:granted,denied']]);

        return back()->withCookie(cookie('directory_analytics_consent', $data['consent'], 60 * 24 * 365, '/', null, $request->isSecure(), true, false, 'lax'));
    }
}
