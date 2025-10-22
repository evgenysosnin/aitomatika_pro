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
            // Изменяем поля, чтобы они могли принимать null
            $table->string('title', 255)->nullable()->change();
            $table->text('content')->nullable()->change();
            $table->text('image_url')->nullable()->change();
            $table->string('hashtags', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts_after_openai', function (Blueprint $table) {
            // Возвращаем поля к состоянию NOT NULL
            $table->string('title', 255)->nullable(false)->change();
            $table->text('content')->nullable(false)->change();
            $table->text('image_url')->nullable(false)->change();
            $table->string('hashtags', 255)->nullable(false)->change();
        });
    }
};
