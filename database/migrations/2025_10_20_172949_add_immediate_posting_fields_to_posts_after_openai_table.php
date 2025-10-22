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
            $table->string('immediate_posting_session_uuid', 36)->nullable()->after('hashtags');
            $table->timestamp('immediate_posted_at')->nullable()->after('immediate_posting_session_uuid');
            
            $table->index('immediate_posting_session_uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts_after_openai', function (Blueprint $table) {
            $table->dropIndex(['immediate_posting_session_uuid']);
            $table->dropColumn(['immediate_posting_session_uuid', 'immediate_posted_at']);
        });
    }
};
