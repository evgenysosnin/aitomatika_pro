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
            $table->foreignId('content_source_id')->nullable()->constrained('content_sources')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts_after_openai', function (Blueprint $table) {
            $table->dropForeign(['content_source_id']);
            $table->dropColumn('content_source_id');
        });
    }
};
