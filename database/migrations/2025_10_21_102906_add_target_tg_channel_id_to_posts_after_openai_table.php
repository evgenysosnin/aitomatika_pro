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
        Schema::table('posts_after_openai', function (Blueprint $table) {
            $table->foreignId('target_tg_channel_id')->nullable()->constrained('target_tg_channels')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts_after_openai', function (Blueprint $table) {
            $table->dropForeign(['target_tg_channel_id']);
            $table->dropColumn('target_tg_channel_id');
        });
    }
};
