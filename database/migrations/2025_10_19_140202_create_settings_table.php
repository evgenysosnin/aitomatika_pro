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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('updated_by_user_id')->nullable();
            $table->string('tg_private_channel_id')->nullable();
            $table->string('tg_private_bot_name')->nullable();
            $table->string('tg_private_bot_username')->nullable();
            $table->text('tg_private_bot_token')->nullable();
            $table->string('tg_public_channel_id')->nullable();
            $table->string('tg_public_bot_name')->nullable();
            $table->string('tg_public_bot_username')->nullable();
            $table->text('tg_public_bot_token')->nullable();
            $table->string('n8n_private_workflow_name')->nullable();
            $table->text('n8n_private_workflow_link')->nullable();
            $table->string('n8n_public_workflow_name')->nullable();
            $table->text('n8n_public_workflow_link')->nullable();
            
            $table->foreign('updated_by_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
