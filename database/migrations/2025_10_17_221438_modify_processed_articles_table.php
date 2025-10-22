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
            // Добавляем недостающие поля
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
        Schema::table('processed_articles', function (Blueprint $table) {
            // Удаляем добавленные поля
            $table->dropColumn([
                'finish_reason',
                'launch_id',
                'photo_keywords',
                'image_url',
                'brand',
                'adv_eval',
                'hashtags'
            ]);
        });
    }
};
