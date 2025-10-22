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
        Schema::create('posts_after_openai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processed_article_id')->constrained()->onDelete('cascade');
            $table->text('original_content');
            $table->text('processed_content');
            $table->json('openai_response')->nullable();
            $table->string('telegram_channel')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->enum('status', ['pending', 'posted', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index('posted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts_after_openai');
    }
};
