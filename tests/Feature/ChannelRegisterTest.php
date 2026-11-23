<?php

use App\Models\Category;
use App\Models\Channel;
use App\Models\Country;
use App\Models\User;

test('socials can create a channel and its primary join link', function () {
    $socialsUser = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $category = Category::create(['name' => 'Community', 'slug' => 'community']);

    $this->actingAs($socialsUser)->post('/admin/channels', [
        'title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official Nigerian community.',
        'country_id' => $country->id, 'category_id' => $category->id, 'locale' => 'en', 'owner_type' => 'exotic',
        'status' => 'live', 'is_featured' => true, 'primary_url' => 'https://t.me/exoticnigeria', 'link_is_active' => true,
    ])->assertRedirect(route('admin.channels.index'));

    $channel = Channel::query()->where('slug', 'exotic-nigeria')->firstOrFail();
    expect($channel->links()->where('is_primary', true)->value('url'))->toBe('https://t.me/exoticnigeria');
});

test('users without channel operations roles cannot access the register', function () {
    $user = User::factory()->create(['role' => 'viewer']);

    $this->actingAs($user)->get('/admin/channels')->assertForbidden();
});
