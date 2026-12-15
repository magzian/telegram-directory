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
        Schema::create('telegram_post_campaign_template', function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_post_campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('telegram_post_template_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['telegram_post_campaign_id', 'telegram_post_template_id'], 'telegram_post_campaign_template_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telegram_post_campaign_template');
    }
};
