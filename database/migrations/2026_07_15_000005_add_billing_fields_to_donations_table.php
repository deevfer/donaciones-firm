<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            if (! Schema::hasColumn('donations', 'billing_country')) {
                $table->string('billing_country', 2)->default('GT')->after('city');
            }

            if (! Schema::hasColumn('donations', 'billing_department')) {
                $table->string('billing_department')->nullable()->after('billing_country');
            }
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            if (Schema::hasColumn('donations', 'billing_department')) {
                $table->dropColumn('billing_department');
            }

            if (Schema::hasColumn('donations', 'billing_country')) {
                $table->dropColumn('billing_country');
            }
        });
    }
};
