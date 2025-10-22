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
            // Сначала удаляем внешний ключ
            $table->dropForeign(['processed_article_id']);
            
            // Удаляем старые поля
            $table->dropColumn([
                'processed_article_id',
                'original_content',
                'processed_content',
                'openai_response',
                'telegram_channel',
                'posted_at',
                'status',
                'error_message'
            ]);
            
            // Добавляем новые поля из processed_articles
            $table->string('role', 24)->after('id');
            $table->string('title', 255)->after('role');
            $table->text('content')->after('title');
            $table->string('finish_reason', 16)->after('content');
            $table->unsignedBigInteger('launch_id')->after('finish_reason');
            $table->string('photo_keywords', 255)->nullable()->after('launch_id');
            $table->text('image_url')->nullable()->after('photo_keywords');
            $table->string('brand', 32)->nullable()->after('image_url');
            $table->tinyInteger('adv_eval')->nullable()->after('brand');
            $table->string('hashtags', 255)->nullable()->after('adv_eval');
            
            // Добавляем индексы
            $table->index('launch_id');
            $table->index('role');
            $table->index('finish_reason');
            $table->index('brand');
            $table->index('adv_eval');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts_after_openai', function (Blueprint $table) {
            // Удаляем новые поля
            $table->dropColumn([
                'role',
                'title',
                'content',
                'finish_reason',
                'launch_id',
                'photo_keywords',
                'image_url',
                'brand',
                'adv_eval',
                'hashtags'
            ]);
            
            // Восстанавливаем старые поля
            $table->foreignId('processed_article_id')->constrained()->onDelete('cascade');
            $table->text('original_content');
            $table->text('processed_content');
            $table->json('openai_response')->nullable();
            $table->string('telegram_channel')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->enum('status', ['pending', 'posted', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
        });
    }
};
