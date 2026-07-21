<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('donations', 'donation_duration')) {
            return;
        }

        Schema::table('donations', function (Blueprint $table) {
            $table->string('donation_duration')->nullable()->after('donation_type');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('donations', 'donation_duration')) {
            return;
        }

        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('donation_duration');
        });
    }
};
