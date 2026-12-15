<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('telegram_channel_posts', function (Blueprint $table) {
            $table->foreignId('telegram_post_template_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('telegram_post_campaign_id')->nullable()->after('telegram_post_template_id')->constrained()->nullOnDelete();
            $table->string('button_label')->nullable()->after('cta_url');
            $table->string('media_path')->nullable()->after('button_label');
            $table->string('media_type')->nullable()->after('media_path');
            $table->string('media_name')->nullable()->after('media_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('telegram_channel_posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('telegram_post_template_id');
            $table->dropConstrainedForeignId('telegram_post_campaign_id');
            $table->dropColumn(['button_label', 'media_path', 'media_type', 'media_name']);
        });
    }
};
