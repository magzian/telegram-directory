<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdultAcknowledgementController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate(['acknowledged' => ['accepted']]);

        return back()->withCookie(cookie(
            'directory_adult_acknowledged', '1', 60 * 24 * 365, '/', null, $request->isSecure(), true, false, 'lax',
        ));
    }
}
