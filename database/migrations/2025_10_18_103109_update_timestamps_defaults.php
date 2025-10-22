<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Сначала обновляем существующие NULL значения
        DB::table('processed_articles')
            ->whereNull('created_at')
            ->update(['created_at' => now()]);
        
        DB::table('processed_articles')
            ->whereNull('updated_at')
            ->update(['updated_at' => now()]);

        DB::table('posts_after_openai')
            ->whereNull('created_at')
            ->update(['created_at' => now()]);
        
        DB::table('posts_after_openai')
            ->whereNull('updated_at')
            ->update(['updated_at' => now()]);

        DB::table('launches')
            ->whereNull('created_at')
            ->update(['created_at' => now()]);
        
        DB::table('launches')
            ->whereNull('updated_at')
            ->update(['updated_at' => now()]);

        // Теперь обновляем структуру таблиц
        Schema::table('processed_articles', function (Blueprint $table) {
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'))->change();
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'))->change();
        });

        Schema::table('posts_after_openai', function (Blueprint $table) {
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'))->change();
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'))->change();
        });

        Schema::table('launches', function (Blueprint $table) {
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'))->change();
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'))->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Возвращаем processed_articles к исходному состоянию
        Schema::table('processed_articles', function (Blueprint $table) {
            $table->timestamp('created_at')->nullable()->change();
            $table->timestamp('updated_at')->nullable()->change();
        });

        // Возвращаем posts_after_openai к исходному состоянию
        Schema::table('posts_after_openai', function (Blueprint $table) {
            $table->timestamp('created_at')->nullable()->change();
            $table->timestamp('updated_at')->nullable()->change();
        });

        // Возвращаем launches к исходному состоянию
        Schema::table('launches', function (Blueprint $table) {
            $table->timestamp('created_at')->nullable()->change();
            $table->timestamp('updated_at')->nullable()->change();
        });
    }
};
