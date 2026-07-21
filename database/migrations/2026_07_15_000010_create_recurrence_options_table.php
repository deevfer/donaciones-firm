<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurrence_options', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->unsignedSmallInteger('months')->nullable();
            $table->unsignedSmallInteger('interval_count')->default(1);
            $table->string('interval_unit', 20)->default('months');
            $table->boolean('is_protected')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        DB::table('recurrence_options')->insert([
            [
                'key' => '3_months',
                'name' => '3 meses',
                'months' => 3,
                'interval_count' => 1,
                'interval_unit' => 'months',
                'is_protected' => false,
                'sort_order' => 10,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => '6_months',
                'name' => '6 meses',
                'months' => 6,
                'interval_count' => 1,
                'interval_unit' => 'months',
                'is_protected' => false,
                'sort_order' => 20,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => '12_months',
                'name' => '12 meses',
                'months' => 12,
                'interval_count' => 1,
                'interval_unit' => 'months',
                'is_protected' => false,
                'sort_order' => 30,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'until_cancelled',
                'name' => 'Hasta cancelar',
                'months' => null,
                'interval_count' => 1,
                'interval_unit' => 'months',
                'is_protected' => true,
                'sort_order' => 40,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('recurrence_options');
    }
};
