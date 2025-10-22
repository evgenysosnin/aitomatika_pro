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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('tg_private_channel_name')->nullable();
            $table->text('tg_private_channel_link')->nullable();
            $table->string('tg_public_channel_name')->nullable();
            $table->text('tg_public_channel_link')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'tg_private_channel_name',
                'tg_private_channel_link',
                'tg_public_channel_name',
                'tg_public_channel_link'
            ]);
        });
    }
};
