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
            $table->dropColumn([
                'tg_private_channel_id',
                'tg_private_bot_name',
                'tg_private_bot_username',
                'tg_private_bot_token',
                'tg_public_channel_id',
                'tg_public_bot_name',
                'tg_public_bot_username',
                'tg_public_bot_token',
                'tg_private_channel_name',
                'tg_private_channel_link',
                'tg_public_channel_name',
                'tg_public_channel_link',
                'tg_public_signature',
                'tg_public_signature_after_hashtags'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('tg_private_channel_id')->nullable();
            $table->string('tg_private_bot_name')->nullable();
            $table->string('tg_private_bot_username')->nullable();
            $table->text('tg_private_bot_token')->nullable();
            $table->string('tg_public_channel_id')->nullable();
            $table->string('tg_public_bot_name')->nullable();
            $table->string('tg_public_bot_username')->nullable();
            $table->text('tg_public_bot_token')->nullable();
            $table->string('tg_private_channel_name')->nullable();
            $table->text('tg_private_channel_link')->nullable();
            $table->string('tg_public_channel_name')->nullable();
            $table->text('tg_public_channel_link')->nullable();
            $table->text('tg_public_signature')->nullable();
            $table->integer('tg_public_signature_after_hashtags')->default(0);
        });
    }
};
