<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Channel;
use App\Models\ChannelLink;
use App\Models\Country;
use App\Models\CountryContent;
use Illuminate\Database\Seeder;

class DirectorySampleSeeder extends Seeder
{
    public function run(): void
    {
        $nigeria = Country::query()->updateOrCreate(['iso_code' => 'NG'], ['name' => 'Nigeria', 'slug' => 'nigeria', 'default_locale' => 'en', 'supported_locales' => ['en'], 'seo_state' => 'published', 'is_active' => true]);
        CountryContent::query()->updateOrCreate(['country_id' => $nigeria->id, 'locale' => 'en'], ['meta_title' => 'Telegram channels in Nigeria', 'meta_description' => 'Example local content for development.', 'intro' => 'Example country content for local development only. Replace it with reviewed launch-market copy.', 'review_state' => 'published', 'published_at' => now()]);
        $category = Category::query()->updateOrCreate(['slug' => 'community'], ['name' => 'Community', 'is_active' => true]);
        $channel = Channel::query()->updateOrCreate(['slug' => 'exotic-nigeria-demo'], ['title' => 'Exotic Nigeria', 'summary' => 'Example official channel record for local development only.', 'description' => 'Replace this demonstration record with the verified Socials-owned channel register before launch.', 'country_id' => $nigeria->id, 'category_id' => $category->id, 'owner_type' => 'exotic', 'status' => 'live', 'is_featured' => true, 'feature_order' => 1, 'last_verified_at' => now()]);
        ChannelLink::query()->updateOrCreate(['channel_id' => $channel->id, 'purpose' => 'primary'], ['url' => 'https://t.me/example', 'is_primary' => true, 'is_active' => true, 'verified_at' => now()]);
    }
}
