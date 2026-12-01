<?php

use App\Models\User;

test('the configured production super administrator bypasses directory role checks', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config()->set('services.directory.super_admin_email', 'ian.magonya@exotic-online.com');
    $superAdmin = User::factory()->create([
        'email' => 'ian.magonya@exotic-online.com',
        'role' => 'viewer',
    ]);

    expect($superAdmin->isSuperAdmin())->toBeTrue()
        ->and($superAdmin->hasRole('admin'))->toBeTrue()
        ->and($superAdmin->hasRole('moderator'))->toBeTrue();
});

test('Google OAuth routes are unavailable outside production', function () {
    $this->get(route('google.redirect'))->assertNotFound();
});

test('Google OAuth routes are unavailable when the feature is disabled', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config()->set('services.google.enabled', false);

    $this->get(route('google.redirect'))->assertNotFound();
});
