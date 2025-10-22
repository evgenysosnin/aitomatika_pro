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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('unsplash_app_id')->nullable();
            $table->string('unsplash_access_key')->nullable();
            $table->text('unsplash_secret_key')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'unsplash_app_id',
                'unsplash_access_key',
                'unsplash_secret_key',
            ]);
        });
    }
};
