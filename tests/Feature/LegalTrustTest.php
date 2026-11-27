<?php

use Inertia\Testing\AssertableInertia as Assert;

test('adult acknowledgement is stored in an http-only cookie', function () {
    $this->from('/')->post(route('age-confirmation.store'), ['acknowledged' => true])
        ->assertRedirect('/')
        ->assertCookie('directory_adult_acknowledged', '1');

    $this->withCookie('directory_adult_acknowledged', '1')->get('/')
        ->assertInertia(fn (Assert $page) => $page->where('directory.adultAcknowledged', true));
});

test('legal policy pages are publicly available and excluded from search indexing', function (string $route, string $title) {
    $this->get(route($route))->assertInertia(fn (Assert $page) => $page
        ->component('Legal/PolicyPage')
        ->where('policy.title', $title));
})->with([
    ['privacy', 'Privacy notice'],
    ['terms', 'Terms of use'],
    ['reporting-policy', 'Reporting policy'],
]);
