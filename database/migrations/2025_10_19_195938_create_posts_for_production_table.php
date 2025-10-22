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
        Schema::create('posts_for_production', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_draft')->default(true);
            $table->foreignId('creator_user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->text('image_url')->nullable();
            $table->timestamp('publish_time')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->string('hash_tags')->nullable();
            $table->foreignId('post_after_ai_id')->nullable()->constrained('posts_after_openai')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
            
            // Индексы
            $table->index(['is_draft', 'created_at']);
            $table->index('creator_user_id');
            $table->index('publish_time');
            $table->index('published_at');
            $table->index('post_after_ai_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts_for_production');
    }
};
