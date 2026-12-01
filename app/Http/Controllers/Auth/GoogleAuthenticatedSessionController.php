<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthenticatedSessionController extends Controller
{
    public function redirect(): RedirectResponse
    {
        abort_unless($this->isEnabled(), 404);

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless($this->isEnabled(), 404);

        $googleUser = Socialite::driver('google')->user();
        $email = $googleUser->getEmail();
        $verifiedEmail = $googleUser->getRaw()['email_verified'] ?? false;

        abort_unless(is_string($email) && $email !== '' && $verifiedEmail === true, 403);

        $user = User::where('email', $email)->first();

        if (! $user && strcasecmp($email, (string) config('services.directory.super_admin_email')) === 0) {
            $user = User::create([
                'name' => $googleUser->getName() ?: $email,
                'email' => $email,
                'password' => Hash::make(Str::random(64)),
                'role' => 'admin',
            ]);
        }

        abort_unless($user, 403);

        $user->forceFill([
            'name' => $googleUser->getName() ?: $user->name,
            'google_id' => $googleUser->getId(),
            'email_verified_at' => now(),
        ])->save();

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function isEnabled(): bool
    {
        return app()->isProduction() && config('services.google.enabled');
    }
}
