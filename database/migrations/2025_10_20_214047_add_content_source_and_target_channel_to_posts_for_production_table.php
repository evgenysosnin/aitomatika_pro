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
        Schema::table('posts_for_production', function (Blueprint $table) {
            $table->foreignId('content_source_id')->nullable()->constrained('content_sources')->onDelete('set null');
            $table->foreignId('target_tg_channel_id')->nullable()->constrained('target_tg_channels')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts_for_production', function (Blueprint $table) {
            $table->dropForeign(['content_source_id']);
            $table->dropForeign(['target_tg_channel_id']);
            $table->dropColumn(['content_source_id', 'target_tg_channel_id']);
        });
    }
};
