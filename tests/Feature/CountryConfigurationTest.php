<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('socials can publish a country page with local copy', function () {
    $user = User::factory()->create(['role' => 'socials']);

    $this->actingAs($user)->post(route('admin.countries.store'), [
        'name' => 'Nigeria', 'iso_code' => 'ng', 'slug' => 'nigeria', 'default_locale' => 'en',
        'seo_state' => 'published', 'is_active' => true, 'meta_title' => 'Telegram channels in Nigeria',
        'meta_description' => 'Verified channels for Nigeria.', 'intro' => 'Find reviewed Telegram communities for Nigeria.',
    ])->assertRedirect(route('admin.countries.index'));

    $country = Country::query()->where('slug', 'nigeria')->firstOrFail();
    expect($country->iso_code)->toBe('NG')
        ->and($country->contents()->where('locale', 'en')->value('intro'))->toBe('Find reviewed Telegram communities for Nigeria.');

    $this->get('/nigeria')->assertInertia(fn (Assert $page) => $page
        ->component('Directory/Country')
        ->where('country.intro', 'Find reviewed Telegram communities for Nigeria.')
        ->where('country.meta_title', 'Telegram channels in Nigeria'));
});

test('a published country requires local introduction copy', function () {
    $user = User::factory()->create(['role' => 'socials']);

    $this->actingAs($user)->post(route('admin.countries.store'), [
        'name' => 'Kenya', 'iso_code' => 'KE', 'slug' => 'kenya', 'default_locale' => 'en',
        'seo_state' => 'published', 'is_active' => true,
    ])->assertSessionHasErrors('intro');
});

test('socials can maintain categories but viewers cannot', function () {
    $socials = User::factory()->create(['role' => 'socials']);

    $this->actingAs($socials)->post(route('admin.categories.store'), [
        'name' => 'Community', 'slug' => 'community', 'is_active' => true,
    ])->assertRedirect(route('admin.categories.index'));

    $category = Category::query()->where('slug', 'community')->firstOrFail();
    $this->actingAs($socials)->patch(route('admin.categories.update', $category), [
        'name' => 'Local communities', 'slug' => 'community', 'is_active' => false,
    ])->assertRedirect(route('admin.categories.index'));

    expect($category->refresh()->is_active)->toBeFalse();

    $this->actingAs(User::factory()->create(['role' => 'viewer']))
        ->get(route('admin.countries.index'))
        ->assertForbidden();
});
