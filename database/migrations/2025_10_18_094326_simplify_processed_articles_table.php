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
        Schema::table('processed_articles', function (Blueprint $table) {
            // Удаляем все поля кроме id, created_at, updated_at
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
            
            // Добавляем новые поля
            $table->string('link', 255)->after('id');
            $table->string('title', 255)->after('link');
            $table->unsignedBigInteger('launch_id')->after('title');
            
            // Добавляем индексы
            $table->index('launch_id');
            $table->index('link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('processed_articles', function (Blueprint $table) {
            // Удаляем новые поля
            $table->dropColumn([
                'link',
                'title',
                'launch_id'
            ]);
            
            // Восстанавливаем старые поля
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
        });
    }
};
