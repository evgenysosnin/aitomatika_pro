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
            $table->dropColumn([
                'n8n_private_workflow_name',
                'n8n_private_workflow_link',
                'n8n_public_workflow_name',
                'n8n_public_workflow_link'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('n8n_private_workflow_name')->nullable();
            $table->text('n8n_private_workflow_link')->nullable();
            $table->string('n8n_public_workflow_name')->nullable();
            $table->text('n8n_public_workflow_link')->nullable();
        });
    }
};
