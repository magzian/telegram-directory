<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('moderation_reports', function (Blueprint $table) {
            $table->foreignId('reviewer_id')->nullable()->after('channel_id')->constrained('users')->nullOnDelete();
            $table->text('resolution')->nullable()->after('details');
        });
    }

    public function down(): void
    {
        Schema::table('moderation_reports', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewer_id');
            $table->dropColumn('resolution');
        });
    }
};
