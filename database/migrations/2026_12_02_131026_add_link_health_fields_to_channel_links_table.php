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
        Schema::table('channel_links', function (Blueprint $table): void {
            $table->timestamp('last_checked_at')->nullable()->after('verified_at');
            $table->unsignedSmallInteger('last_check_status')->nullable()->after('last_checked_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('channel_links', function (Blueprint $table): void {
            $table->dropColumn(['last_checked_at', 'last_check_status']);
        });
    }
};
