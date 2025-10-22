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
        Schema::table('target_tg_channels', function (Blueprint $table) {
            $table->string('preview_name', 255)->nullable();
            $table->text('preview_description')->nullable();
            $table->string('preview_link', 255)->nullable();
            $table->string('preview_channel_id', 255)->nullable();
            $table->integer('preview_is_active')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('target_tg_channels', function (Blueprint $table) {
            $table->dropColumn([
                'preview_name',
                'preview_description',
                'preview_link',
                'preview_channel_id',
                'preview_is_active'
            ]);
        });
    }
};
