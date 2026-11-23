<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('iso_code', 2)->unique();
            $table->string('slug')->unique();
            $table->string('default_locale', 10)->default('en');
            $table->json('supported_locales')->nullable();
            $table->string('seo_state')->default('draft');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('country_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 10);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->longText('intro')->nullable();
            $table->json('faqs')->nullable();
            $table->string('review_state')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['country_id', 'locale']);
        });

        Schema::create('channels', function (Blueprint $table) {
            $table->id();
            $table->string('telegram_chat_id')->nullable()->unique();
            $table->string('username')->nullable()->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary');
            $table->longText('description')->nullable();
            $table->string('locale', 10)->default('en');
            $table->foreignId('country_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('city')->nullable();
            $table->string('owner_type')->default('exotic');
            $table->string('status')->default('draft')->index();
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('feature_order')->nullable();
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('channel_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_id')->constrained()->cascadeOnDelete();
            $table->string('url', 2048);
            $table->string('purpose')->default('primary');
            $table->string('invite_source')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('channel_metric_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_id')->constrained()->cascadeOnDelete();
            $table->timestamp('observed_at');
            $table->unsignedBigInteger('subscriber_count')->nullable();
            $table->unsignedInteger('post_count')->nullable();
            $table->string('source')->default('telegram_bot_api');
            $table->string('sync_status')->default('unavailable');
            $table->timestamps();
            $table->unique(['channel_id', 'observed_at', 'source']);
        });

        Schema::create('click_event_aggregates', function (Blueprint $table) {
            $table->id();
            $table->date('event_date');
            $table->foreignId('channel_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_type');
            $table->string('placement')->nullable();
            $table->string('campaign')->nullable();
            $table->unsignedBigInteger('count')->default(0);
            $table->timestamps();
            $table->unique(['event_date', 'channel_id', 'country_id', 'event_type', 'placement', 'campaign'], 'click_event_rollup_unique');
        });

        Schema::create('moderation_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reason_category');
            $table->text('details')->nullable();
            $table->string('status')->default('open');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moderation_reports');
        Schema::dropIfExists('click_event_aggregates');
        Schema::dropIfExists('channel_metric_snapshots');
        Schema::dropIfExists('channel_links');
        Schema::dropIfExists('channels');
        Schema::dropIfExists('country_contents');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('countries');
    }
};
