<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recurrence_options', function (Blueprint $table) {
            $table->unsignedSmallInteger('interval_count')->default(1)->after('months');
            $table->string('interval_unit', 20)->default('months')->after('interval_count');
        });

        DB::table('recurrence_options')
            ->whereRaw('LOWER(name) = ?', ['prueba'])
            ->update([
                'months' => null,
                'interval_count' => 5,
                'interval_unit' => 'minutes',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('recurrence_options', function (Blueprint $table) {
            $table->dropColumn(['interval_count', 'interval_unit']);
        });
    }
};
