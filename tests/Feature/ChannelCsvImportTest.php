<?php

use App\Models\Category;
use App\Models\Channel;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\UploadedFile;

function channelCsv(array $rows): UploadedFile
{
    $headers = ['title', 'slug', 'summary', 'description', 'telegram_chat_id', 'username', 'country_iso_code', 'category_slug', 'locale', 'city', 'owner_type', 'status', 'is_featured', 'feature_order', 'primary_url', 'link_is_active'];
    $contents = implode(',', $headers)."\n";

    foreach ($rows as $row) {
        $contents .= implode(',', $row)."\n";
    }

    return UploadedFile::fake()->createWithContent('channels.csv', $contents);
}

test('socials can validate then import reviewed channel CSV rows', function () {
    $user = User::factory()->create(['role' => 'socials']);
    Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    Category::create(['name' => 'Community', 'slug' => 'community']);
    $csv = channelCsv([['Exotic Nigeria', 'exotic-nigeria', 'Official Nigerian community', '', '', 'exoticnigeria', 'NG', 'community', 'en', '', 'exotic', 'live', 'true', '1', 'https://t.me/exoticnigeria', 'true']]);

    $this->actingAs($user)->post(route('admin.channels.import.store'), ['csv' => $csv, 'dry_run' => true])
        ->assertRedirect(route('admin.channels.import.create'));
    expect(Channel::query()->count())->toBe(0);

    $this->actingAs($user)->post(route('admin.channels.import.store'), [
        'csv' => channelCsv([['Exotic Nigeria', 'exotic-nigeria', 'Official Nigerian community', '', '', 'exoticnigeria', 'NG', 'community', 'en', '', 'exotic', 'live', 'true', '1', 'https://t.me/exoticnigeria', 'true']]),
    ])->assertRedirect(route('admin.channels.import.create'));

    $channel = Channel::query()->where('slug', 'exotic-nigeria')->firstOrFail();
    expect($channel->status)->toBe('live')
        ->and($channel->links()->where('is_primary', true)->value('url'))->toBe('https://t.me/exoticnigeria');
});

test('CSV import rejects unknown countries without importing partial records', function () {
    $user = User::factory()->create(['role' => 'socials']);
    $csv = channelCsv([['Exotic Elsewhere', 'exotic-elsewhere', 'Official community', '', '', 'exoticelsewhere', 'XX', '', 'en', '', 'exotic', 'live', 'false', '', 'https://t.me/exoticelsewhere', 'true']]);

    $this->actingAs($user)->post(route('admin.channels.import.store'), ['csv' => $csv])
        ->assertSessionHasErrors('csv');

    expect(Channel::query()->count())->toBe(0);
});

test('viewers cannot import the channel register', function () {
    $this->actingAs(User::factory()->create(['role' => 'viewer']))
        ->get(route('admin.channels.import.create'))
        ->assertForbidden();
});
