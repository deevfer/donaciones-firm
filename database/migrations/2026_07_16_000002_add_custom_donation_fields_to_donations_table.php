<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('custom_token')->nullable()->unique()->after('session_id');
            $table->foreignId('custom_created_by')->nullable()->after('custom_token')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('custom_created_by');
            $table->dropUnique(['custom_token']);
            $table->dropColumn('custom_token');
        });
    }
};
